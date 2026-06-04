<?php
// ============================================================
//  SIMPUS – Logout
//  Lokasi: simpus/logout.php
//
//  Dependency:
//    • simpus/includes/session.php → destroySession()
// ============================================================

require_once __DIR__ . '/includes/session.php';

destroySession();

// Kembali ke halaman login
header('Location: login.php');
exit;
