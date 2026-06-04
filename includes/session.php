<?php
// ============================================================
//  SIMPUS – Helper Session & Autentikasi
//  Lokasi: simpus/includes/session.php
//
//  Di-include oleh:
//    • login.php          (root)
//    • logout.php         (root)
//    • auth/proses_login.php
//    • Setiap halaman yang memerlukan requireLogin()
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,           // tutup browser = session habis
        'path'     => '/',
        'secure'   => false,       // ubah ke true jika pakai HTTPS
        'httponly' => true,        // cegah akses JS ke cookie
        'samesite' => 'Strict',
    ]);
    session_start();
}

// ──────────────────────────────────────────────────────────────
//  Fungsi-fungsi helper
// ──────────────────────────────────────────────────────────────

/**
 * Cek apakah user sudah login.
 */
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Paksa login – redirect ke halaman login jika belum masuk.
 * Pakai di setiap halaman yang butuh autentikasi:
 *   require_once __DIR__ . '/../includes/session.php';
 *   requireLogin();
 */
function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: /simpus/login.php');
        exit;
    }
}

/**
 * Simpan data user ke session setelah login berhasil.
 *
 * @param array $user  Baris dari tabel `user` hasil query PDO
 */
function setUserSession(array $user): void
{
    session_regenerate_id(true);            // cegah session-fixation attack
    $_SESSION['user_id']    = $user['id_user'];
    $_SESSION['user_nama']  = $user['nama'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role']  = $user['role'];
}

/**
 * Hapus semua data session (logout).
 */
function destroySession(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(), '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    session_destroy();
}

/**
 * Kembalikan role user yang sedang login.
 *
 * @return string  'admin' | 'petugas' | 'anggota' | ''
 */
function getUserRole(): string
{
    return $_SESSION['user_role'] ?? '';
}

/**
 * Kembalikan nama user yang sedang login.
 */
function getUserNama(): string
{
    return $_SESSION['user_nama'] ?? '';
}

/**
 * Kembalikan ID user yang sedang login.
 */
function getUserId(): int
{
    return (int) ($_SESSION['user_id'] ?? 0);
}
