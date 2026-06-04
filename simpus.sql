-- ============================================================
--   LIBRARY MANAGEMENT SYSTEM
--   Sistem Informasi Manajemen Perpustakaan
--   Institut Teknologi Bacharuddin Jusuf Habibie
-- ============================================================

CREATE DATABASE IF NOT EXISTS simpus
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE simpus;

-- ------------------------------------------------------------
-- 1. Tabel USER
--    Menyimpan data akun seluruh pengguna sistem
--    (admin, petugas, anggota)
-- ------------------------------------------------------------
CREATE TABLE user (
  id_user     INT          NOT NULL AUTO_INCREMENT,
  nama        VARCHAR(100) NOT NULL,
  email       VARCHAR(150) NOT NULL UNIQUE,
  password    VARCHAR(255) NOT NULL,           -- disimpan dalam bentuk hash
  role        ENUM('admin','petugas','anggota') NOT NULL DEFAULT 'anggota',
  created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_user)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 2. Tabel ANGGOTA
--    Data profil anggota perpustakaan
--    Relasi 1:1 dengan tabel USER
-- ------------------------------------------------------------
CREATE TABLE anggota (
  id_anggota  INT          NOT NULL AUTO_INCREMENT,
  nama        VARCHAR(100) NOT NULL,
  alamat      TEXT,
  no_hp       VARCHAR(20),
  id_user     INT          NOT NULL,
  PRIMARY KEY (id_anggota),
  CONSTRAINT fk_anggota_user
    FOREIGN KEY (id_user) REFERENCES user (id_user)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 3. Tabel BUKU
--    Koleksi buku yang tersedia di perpustakaan
-- ------------------------------------------------------------
CREATE TABLE buku (
  id_buku      INT          NOT NULL AUTO_INCREMENT,
  judul        VARCHAR(255) NOT NULL,
  penulis      VARCHAR(150) NOT NULL,
  penerbit     VARCHAR(150),
  tahun_terbit YEAR,
  kategori     VARCHAR(100),
  stok         INT          NOT NULL DEFAULT 0,
  PRIMARY KEY (id_buku)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 4. Tabel PEMINJAMAN
--    Mencatat setiap transaksi peminjaman buku
--    Relasi N:1 dengan ANGGOTA, N:1 dengan BUKU
-- ------------------------------------------------------------
CREATE TABLE peminjaman (
  id_peminjaman   INT     NOT NULL AUTO_INCREMENT,
  id_anggota      INT     NOT NULL,
  id_buku         INT     NOT NULL,
  tanggal_pinjam  DATE    NOT NULL,
  tanggal_kembali DATE    NOT NULL,           -- batas waktu pengembalian
  status          ENUM('dipinjam','selesai','terlambat') NOT NULL DEFAULT 'dipinjam',
  PRIMARY KEY (id_peminjaman),
  CONSTRAINT fk_peminjaman_anggota
    FOREIGN KEY (id_anggota) REFERENCES anggota (id_anggota)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_peminjaman_buku
    FOREIGN KEY (id_buku) REFERENCES buku (id_buku)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 5. Tabel PENGEMBALIAN
--    Mencatat proses pengembalian buku & perhitungan denda
--    Relasi 1:1 dengan PEMINJAMAN
-- ------------------------------------------------------------
CREATE TABLE pengembalian (
  id_pengembalian      INT          NOT NULL AUTO_INCREMENT,
  id_peminjaman        INT          NOT NULL UNIQUE,  -- UNIQUE → 1:1
  tanggal_dikembalikan DATE         NOT NULL,
  denda                DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (id_pengembalian),
  CONSTRAINT fk_pengembalian_peminjaman
    FOREIGN KEY (id_peminjaman) REFERENCES peminjaman (id_peminjaman)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;


-- ============================================================
--   DATA AWAL (SEED)
-- ============================================================

-- Admin default (password: admin123 → bcrypt hash sebagai contoh)
INSERT INTO user (nama, email, password, role) VALUES
  ('Administrator', 'admin@perpustakaan.ac.id',
   '$2y$10$exampleHashForAdmin123456789012345678901234567', 'admin'),
  ('Petugas Satu',  'petugas@perpustakaan.ac.id',
   '$2y$10$exampleHashForPetugas12345678901234567890123', 'petugas'),
  ('Budi Santoso',  'budi@email.com',
   '$2y$10$exampleHashForAnggota12345678901234567890123', 'anggota'),
  ('Siti Rahayu',   'siti@email.com',
   '$2y$10$exampleHashForAnggota22345678901234567890123', 'anggota');

-- Data anggota (hanya user dengan role 'anggota')
INSERT INTO anggota (nama, alamat, no_hp, id_user) VALUES
  ('Budi Santoso', 'Jl. Merdeka No. 10, Parepare', '081234567890', 3),
  ('Siti Rahayu',  'Jl. Pattimura No. 5, Parepare', '082345678901', 4);

-- Koleksi buku contoh
INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, kategori, stok) VALUES
  ('Pemrograman Web dengan PHP & MySQL', 'Budi Raharjo', 'Informatika', 2020, 'Pemrograman', 5),
  ('Rekayasa Perangkat Lunak',           'Roger Pressman', 'Andi Publisher', 2019, 'Teknik Informatika', 3),
  ('Basis Data',                         'Fathansyah',    'Informatika', 2018, 'Basis Data', 4),
  ('Algoritma dan Pemrograman',          'Rinaldi Munir', 'Informatika', 2021, 'Pemrograman', 6),
  ('Jaringan Komputer',                  'Andrew Tanenbaum', 'Andi Publisher', 2017, 'Jaringan', 2);

-- Contoh transaksi peminjaman
INSERT INTO peminjaman (id_anggota, id_buku, tanggal_pinjam, tanggal_kembali, status) VALUES
  (1, 1, '2026-05-01', '2026-05-15', 'selesai'),
  (2, 2, '2026-05-10', '2026-05-24', 'dipinjam'),
  (1, 3, '2026-05-20', '2026-06-03', 'dipinjam');

-- Contoh pengembalian (hanya untuk peminjaman yg sudah selesai)
INSERT INTO pengembalian (id_peminjaman, tanggal_dikembalikan, denda) VALUES
  (1, '2026-05-14', 0.00);   -- dikembalikan tepat waktu, denda = 0


-- ============================================================
--   VIEW BERGUNA
-- ============================================================

-- View: daftar peminjaman aktif lengkap dengan nama anggota & judul buku
CREATE OR REPLACE VIEW v_peminjaman_aktif AS
SELECT
  p.id_peminjaman,
  a.nama            AS nama_anggota,
  b.judul           AS judul_buku,
  b.penulis,
  p.tanggal_pinjam,
  p.tanggal_kembali,
  p.status,
  DATEDIFF(CURDATE(), p.tanggal_kembali) AS hari_terlambat
FROM peminjaman p
JOIN anggota a ON p.id_anggota = a.id_anggota
JOIN buku    b ON p.id_buku    = b.id_buku
WHERE p.status IN ('dipinjam', 'terlambat');

-- View: riwayat pengembalian lengkap
CREATE OR REPLACE VIEW v_riwayat_pengembalian AS
SELECT
  pgb.id_pengembalian,
  a.nama              AS nama_anggota,
  b.judul             AS judul_buku,
  p.tanggal_pinjam,
  p.tanggal_kembali   AS batas_kembali,
  pgb.tanggal_dikembalikan,
  pgb.denda
FROM pengembalian pgb
JOIN peminjaman p ON pgb.id_peminjaman = p.id_peminjaman
JOIN anggota    a ON p.id_anggota      = a.id_anggota
JOIN buku       b ON p.id_buku         = b.id_buku;

-- View: stok buku tersedia
CREATE OR REPLACE VIEW v_stok_buku AS
SELECT
  id_buku,
  judul,
  penulis,
  kategori,
  stok,
  CASE WHEN stok > 0 THEN 'Tersedia' ELSE 'Habis' END AS ketersediaan
FROM buku;


-- ============================================================
--   STORED PROCEDURE
-- ============================================================

DELIMITER $$

-- Prosedur: proses peminjaman buku (cek stok, simpan, kurangi stok)
CREATE PROCEDURE sp_pinjam_buku(
  IN  p_id_anggota      INT,
  IN  p_id_buku         INT,
  IN  p_tanggal_pinjam  DATE,
  IN  p_tanggal_kembali DATE,
  OUT p_hasil           VARCHAR(100)
)
BEGIN
  DECLARE v_stok INT;

  SELECT stok INTO v_stok FROM buku WHERE id_buku = p_id_buku;

  IF v_stok IS NULL THEN
    SET p_hasil = 'ERROR: Buku tidak ditemukan';
  ELSEIF v_stok <= 0 THEN
    SET p_hasil = 'ERROR: Stok buku habis';
  ELSE
    INSERT INTO peminjaman (id_anggota, id_buku, tanggal_pinjam, tanggal_kembali, status)
    VALUES (p_id_anggota, p_id_buku, p_tanggal_pinjam, p_tanggal_kembali, 'dipinjam');

    UPDATE buku SET stok = stok - 1 WHERE id_buku = p_id_buku;

    SET p_hasil = 'SUKSES: Peminjaman berhasil dicatat';
  END IF;
END$$

-- Prosedur: proses pengembalian buku (hitung denda Rp5.000/hari, update stok)
CREATE PROCEDURE sp_kembalikan_buku(
  IN  p_id_peminjaman        INT,
  IN  p_tanggal_dikembalikan DATE,
  OUT p_denda                DECIMAL(10,2),
  OUT p_hasil                VARCHAR(100)
)
BEGIN
  DECLARE v_tanggal_kembali DATE;
  DECLARE v_id_buku         INT;
  DECLARE v_hari_terlambat  INT;

  SELECT tanggal_kembali, id_buku
    INTO v_tanggal_kembali, v_id_buku
    FROM peminjaman
   WHERE id_peminjaman = p_id_peminjaman AND status = 'dipinjam';

  IF v_tanggal_kembali IS NULL THEN
    SET p_denda  = 0;
    SET p_hasil  = 'ERROR: Data peminjaman tidak ditemukan atau sudah dikembalikan';
  ELSE
    SET v_hari_terlambat = GREATEST(0, DATEDIFF(p_tanggal_dikembalikan, v_tanggal_kembali));
    SET p_denda = v_hari_terlambat * 5000.00;

    INSERT INTO pengembalian (id_peminjaman, tanggal_dikembalikan, denda)
    VALUES (p_id_peminjaman, p_tanggal_dikembalikan, p_denda);

    UPDATE peminjaman SET status = 'selesai' WHERE id_peminjaman = p_id_peminjaman;
    UPDATE buku       SET stok   = stok + 1  WHERE id_buku       = v_id_buku;

    SET p_hasil = CONCAT('SUKSES: Pengembalian dicatat. Denda = Rp ', FORMAT(p_denda, 0));
  END IF;
END$$

DELIMITER ;


-- ============================================================
--   INDEX TAMBAHAN (performa pencarian)
-- ============================================================
CREATE INDEX idx_buku_judul    ON buku (judul);
CREATE INDEX idx_buku_penulis  ON buku (penulis);
CREATE INDEX idx_buku_kategori ON buku (kategori);
CREATE INDEX idx_peminjaman_status ON peminjaman (status);
