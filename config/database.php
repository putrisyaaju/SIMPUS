<?php
// ============================================================
//  SIMPUS – Konfigurasi & Koneksi Database
//  Lokasi: simpus/config/database.php
//
//  File ini menggabungkan dua koneksi:
//    1. $conn  → MySQLi  (dipakai modul lama / legacy)
//    2. getDB() → PDO singleton (dipakai proses_login.php, dll)
// ============================================================

// ── Konstanta koneksi ────────────────────────────────────────
define('DB_HOST',    'localhost');
define('DB_PORT',    '3306');
define('DB_NAME',    'simpus');
define('DB_USER',    'root');   // ← ganti username MySQL kamu
define('DB_PASS',    '');       // ← ganti password MySQL kamu
define('DB_CHARSET', 'utf8mb4');

// ── 1. Koneksi MySQLi ($conn) ────────────────────────────────
//  Tetap tersedia agar file-file lain yang memakai $conn tidak perlu diubah.
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, (int) DB_PORT);

if ($conn->connect_error) {
    http_response_code(500);
    die("
    <div style='
        font-family: sans-serif; max-width: 520px; margin: 60px auto;
        background: #fef2f2; border: 1px solid #fecaca;
        border-radius: 12px; padding: 24px; color: #991b1b;
    '>
        <h3 style='margin:0 0 8px'>❌ Koneksi Database Gagal</h3>
        <p style='margin:0; font-size:.9rem'>
            Error: <strong>" . htmlspecialchars($conn->connect_error) . "</strong><br><br>
            Pastikan:<br>
            &bull; MySQL / XAMPP sudah berjalan<br>
            &bull; Database <code>" . DB_NAME . "</code> sudah dibuat<br>
            &bull; Username &amp; password di <code>config/database.php</code> sudah benar
        </p>
    </div>
    ");
}

$conn->set_charset(DB_CHARSET);

// ── 2. Koneksi PDO singleton – getDB() ──────────────────────
/**
 * Mengembalikan objek PDO yang terhubung ke database simpus.
 * Koneksi dibuat sekali dan di-cache dalam static variable.
 *
 * @return PDO
 */
function getDB(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST, DB_PORT, DB_NAME, DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log('DB Connection Error: ' . $e->getMessage());
            http_response_code(500);
            die(json_encode([
                'success' => false,
                'message' => 'Koneksi database gagal. Silakan hubungi administrator.',
            ]));
        }
    }

    return $pdo;
}
