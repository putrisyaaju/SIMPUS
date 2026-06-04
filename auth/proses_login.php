<?php
// ============================================================
//  SIMPUS – Proses Login
//  Lokasi  : simpus/auth/proses_login.php
//  Dipanggil via AJAX fetch() dari: simpus/login.php
//
//  Dependency:
//    • simpus/config/database.php  → getDB()
//    • simpus/includes/session.php → setUserSession()
// ============================================================

// auth/ berada satu level di bawah root, jadi naik dulu ke root dengan ../
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';

header('Content-Type: application/json; charset=utf-8');

// ── Tolak method selain POST ─────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan.']);
    exit;
}

// ── Ambil & bersihkan input ──────────────────────────────────
$email    = trim($_POST['email']    ?? '');
$password = trim($_POST['password'] ?? '');

// ── Validasi sisi server ─────────────────────────────────────
$errors = [];

if (empty($email)) {
    $errors[] = 'Email tidak boleh kosong.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Format email tidak valid.';
}

if (empty($password)) {
    $errors[] = 'Password tidak boleh kosong.';
} elseif (strlen($password) < 6) {
    $errors[] = 'Password minimal 6 karakter.';
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

// ── Cek user di database ─────────────────────────────────────
try {
    $pdo  = getDB();
    $stmt = $pdo->prepare(
        'SELECT id_user, nama, email, password, role FROM user WHERE email = ? LIMIT 1'
    );
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Verifikasi password (bcrypt via password_hash)
    if (!$user || !password_verify($password, $user['password'])) {
        echo json_encode(['success' => false, 'message' => 'Email atau password salah.']);
        exit;
    }

    // ── Login berhasil ───────────────────────────────────────
    setUserSession($user);

    // Tentukan halaman dashboard berdasarkan role
    $redirect = match ($user['role']) {
        'admin'   => 'dashboard_admin.php',
        'petugas' => 'dashboard_petugas.php',
        'anggota' => 'dashboard_anggota.php',
        default   => 'dashboard.php',
    };

    echo json_encode([
        'success'  => true,
        'message'  => 'Login berhasil! Mengalihkan...',
        'redirect' => $redirect,
        'user'     => [
            'nama'  => $user['nama'],
            'role'  => $user['role'],
            'email' => $user['email'],
        ],
    ]);

} catch (PDOException $e) {
    error_log('Login error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan server. Coba lagi.']);
}
