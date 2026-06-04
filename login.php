<?php
// ============================================================
//  SIMPUS – Halaman Login
// ============================================================
require_once __DIR__ . '/includes/session.php';

// Jika sudah login, langsung redirect ke dashboard
if (isLoggedIn()) {
    $redirect = match (getUserRole()) {
        'admin'   => 'dashboard_admin.php',
        'petugas' => 'dashboard_petugas.php',
        default   => 'dashboard_anggota.php',
    };
    header('Location: ' . $redirect);
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SIMPUS – Login</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet" />

  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --blue-dark:   #1a2e6b;
      --blue-main:   #1e3a8a;
      --blue-mid:    #2550c0;
      --blue-light:  #3b6fd4;
      --blue-glow:   #4f83e8;
      --white:       #ffffff;
      --gray-50:     #f8fafc;
      --gray-100:    #f1f5f9;
      --gray-200:    #e2e8f0;
      --gray-400:    #94a3b8;
      --gray-500:    #64748b;
      --gray-700:    #334155;
      --gray-900:    #0f172a;
      --red:         #dc2626;
      --green:       #16a34a;
      --radius-lg:   16px;
      --radius-xl:   24px;
      --shadow-card: 0 24px 60px rgba(15,23,42,.14), 0 4px 16px rgba(15,23,42,.08);
    }

    html, body {
      height: 100%;
      font-family: 'DM Sans', sans-serif;
      background: #dde8f8;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      padding: 24px;
    }

    body::before {
      content: '';
      position: fixed; inset: 0;
      background:
        radial-gradient(ellipse 80% 60% at 20% 30%, rgba(99,148,255,.25) 0%, transparent 60%),
        radial-gradient(ellipse 60% 70% at 80% 70%, rgba(59,111,212,.18) 0%, transparent 55%),
        linear-gradient(135deg, #c9d9f5 0%, #dde8f8 50%, #e8edf8 100%);
      z-index: 0;
      animation: bgShift 12s ease-in-out infinite alternate;
    }
    @keyframes bgShift {
      from { filter: hue-rotate(0deg) brightness(1); }
      to   { filter: hue-rotate(8deg) brightness(1.03); }
    }

    .card {
      position: relative; z-index: 1;
      display: grid;
      grid-template-columns: 1fr 1fr;
      width: 100%;
      max-width: 960px;
      min-height: 560px;
      border-radius: var(--radius-xl);
      overflow: hidden;
      box-shadow: var(--shadow-card);
      animation: cardIn .65s cubic-bezier(.22,.68,0,1.2) both;
    }
    @keyframes cardIn {
      from { opacity: 0; transform: translateY(28px) scale(.97); }
      to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    /* LEFT */
    .panel-left {
      background: linear-gradient(145deg, var(--blue-dark) 0%, var(--blue-main) 45%, var(--blue-mid) 100%);
      padding: 40px 44px;
      display: flex;
      flex-direction: column;
      gap: 28px;
      position: relative;
      overflow: hidden;
    }
    .panel-left::before, .panel-left::after {
      content: ''; position: absolute; border-radius: 50%; opacity: .12;
    }
    .panel-left::before {
      width: 340px; height: 340px;
      background: radial-gradient(circle, var(--blue-glow), transparent);
      top: -80px; right: -80px;
    }
    .panel-left::after {
      width: 220px; height: 220px;
      background: radial-gradient(circle, #93c5fd, transparent);
      bottom: -60px; left: -60px;
    }

    .logo {
      display: flex; align-items: center; gap: 10px;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 800; font-size: 1.25rem;
      color: var(--white); letter-spacing: .5px;
      animation: fadeUp .5s .15s both;
    }

    .left-headline { animation: fadeUp .5s .25s both; }
    .left-headline h1 {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 2.1rem; font-weight: 800;
      color: var(--white); line-height: 1.2; margin-bottom: 12px;
    }
    .left-headline p { font-size: .93rem; color: rgba(255,255,255,.72); line-height: 1.6; max-width: 280px; }

    .library-img-wrap { flex: 1; display: flex; align-items: flex-end; animation: fadeUp .5s .35s both; }
    .library-illus {
      width: 100%; border-radius: 12px; overflow: hidden;
      background: linear-gradient(135deg, rgba(255,255,255,.08), rgba(255,255,255,.02));
      border: 1px solid rgba(255,255,255,.12);
      height: 200px; display: flex; align-items: center; justify-content: center;
    }

    /* RIGHT */
    .panel-right {
      background: var(--white);
      padding: 48px 52px;
      display: flex; flex-direction: column; justify-content: center;
    }

    .right-head { margin-bottom: 28px; animation: fadeUp .5s .2s both; }
    .right-head h2 {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 1.7rem; font-weight: 700; color: var(--gray-900); margin-bottom: 6px;
    }
    .right-head p { font-size: .875rem; color: var(--gray-500); }

    .form { display: flex; flex-direction: column; gap: 18px; }

    .field { display: flex; flex-direction: column; gap: 6px; animation: fadeUp .5s .3s both; }
    .field:nth-child(2) { animation-delay: .38s; }

    .field-label-row { display: flex; justify-content: space-between; align-items: center; }
    label { font-size: .825rem; font-weight: 600; color: var(--gray-700); letter-spacing: .2px; }
    .forgot { font-size: .8rem; color: var(--blue-mid); text-decoration: none; font-weight: 500; transition: color .2s; }
    .forgot:hover { color: var(--blue-dark); text-decoration: underline; }

    .input-wrap { position: relative; display: flex; align-items: center; }
    .input-icon { position: absolute; left: 14px; color: var(--gray-400); display: flex; pointer-events: none; }
    .input-wrap input {
      width: 100%; padding: 12px 14px 12px 42px;
      border: 1.5px solid var(--gray-200); border-radius: 10px;
      font-family: 'DM Sans', sans-serif; font-size: .9rem; color: var(--gray-900);
      background: var(--gray-50); outline: none;
      transition: border-color .2s, box-shadow .2s, background .2s;
    }
    .input-wrap input::placeholder { color: var(--gray-400); }
    .input-wrap input:focus {
      border-color: var(--blue-mid); background: var(--white);
      box-shadow: 0 0 0 3px rgba(37,80,192,.12);
    }
    .input-wrap input.error { border-color: var(--red); box-shadow: 0 0 0 3px rgba(220,38,38,.1); }

    .toggle-pw {
      position: absolute; right: 14px; background: none; border: none;
      cursor: pointer; color: var(--gray-400); display: flex; padding: 0; transition: color .2s;
    }
    .toggle-pw:hover { color: var(--gray-700); }

    /* Alert */
    .alert {
      display: none;
      padding: 11px 14px;
      border-radius: 10px;
      font-size: .85rem;
      font-weight: 500;
      animation: fadeUp .3s both;
    }
    .alert.show { display: flex; align-items: center; gap: 8px; }
    .alert.error   { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
    .alert.success { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }

    /* Button */
    .btn-masuk {
      margin-top: 4px; width: 100%; padding: 13px;
      background: linear-gradient(135deg, var(--blue-main) 0%, var(--blue-mid) 100%);
      color: var(--white); border: none; border-radius: 10px;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: .95rem; font-weight: 700; cursor: pointer;
      display: flex; align-items: center; justify-content: center; gap: 8px;
      letter-spacing: .3px;
      transition: transform .15s, box-shadow .2s, filter .2s;
      box-shadow: 0 4px 16px rgba(30,58,138,.35);
      animation: fadeUp .5s .44s both;
    }
    .btn-masuk:hover:not(:disabled) {
      filter: brightness(1.08); transform: translateY(-1px);
      box-shadow: 0 8px 24px rgba(30,58,138,.4);
    }
    .btn-masuk:active:not(:disabled) { transform: translateY(0); }
    .btn-masuk:disabled { opacity: .75; cursor: not-allowed; }

    .divider {
      display: flex; align-items: center; gap: 12px; margin: 4px 0;
      animation: fadeUp .5s .5s both;
    }
    .divider span { font-size: .78rem; color: var(--gray-400); white-space: nowrap; }
    .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: var(--gray-200); }

    .social-btns { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; animation: fadeUp .5s .54s both; }
    .btn-social {
      display: flex; align-items: center; justify-content: center; gap: 8px;
      padding: 10px 14px; border: 1.5px solid var(--gray-200); border-radius: 10px;
      background: var(--white); font-family: 'DM Sans', sans-serif;
      font-size: .85rem; font-weight: 500; color: var(--gray-700); cursor: pointer;
      transition: border-color .2s, background .2s, transform .15s;
    }
    .btn-social:hover { border-color: var(--blue-light); background: var(--gray-50); transform: translateY(-1px); }

    .card-footer {
      margin-top: 20px; display: flex; justify-content: space-between;
      font-size: .77rem; color: var(--gray-400);
      animation: fadeUp .5s .6s both;
    }
    .card-footer a { color: var(--gray-400); text-decoration: none; }
    .card-footer a:hover { color: var(--blue-mid); }

    /* Spinner */
    .spinner {
      width: 18px; height: 18px; border: 2.5px solid rgba(255,255,255,.3);
      border-top-color: #fff; border-radius: 50%;
      animation: spin .7s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(14px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 700px) {
      .card { grid-template-columns: 1fr; }
      .panel-left { display: none; }
      .panel-right { padding: 40px 28px; }
    }
  </style>
</head>
<body>

<div class="card">

  <!-- LEFT -->
  <div class="panel-left">
    <div class="logo">
      <svg width="28" height="28" viewBox="0 0 28 28" fill="none">
        <rect width="28" height="28" rx="8" fill="rgba(255,255,255,.18)"/>
        <path d="M7 20V10l7-3 7 3v10" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M14 7v13M10 11v6M18 11v6" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/>
        <rect x="11" y="17" width="6" height="3" rx="1" fill="#fff" opacity=".9"/>
      </svg>
      SIMPUS
    </div>
    <div class="left-headline">
      <h1>Selamat Datang.</h1>
      <p>Silakan masuk menggunakan Email anda untuk mengakses portal perpustakaan.</p>
    </div>
    <div class="library-img-wrap">
      <div class="library-illus">
        <svg width="280" height="160" viewBox="0 0 280 160" fill="none">
          <rect x="0" y="130" width="280" height="30" fill="rgba(255,255,255,.05)" rx="2"/>
          <rect x="180" y="20" width="80" height="110" rx="4" fill="rgba(147,197,253,.12)" stroke="rgba(255,255,255,.2)" stroke-width="1"/>
          <line x1="220" y1="20" x2="220" y2="130" stroke="rgba(255,255,255,.15)" stroke-width="1"/>
          <line x1="180" y1="75" x2="260" y2="75" stroke="rgba(255,255,255,.15)" stroke-width="1"/>
          <rect x="20" y="40" width="14" height="90" fill="rgba(255,255,255,.08)" rx="2"/>
          <rect x="22" y="44" width="2" height="12" fill="#60a5fa" rx="1"/>
          <rect x="25" y="44" width="2" height="10" fill="#93c5fd" rx="1"/>
          <rect x="28" y="44" width="2" height="14" fill="#bfdbfe" rx="1"/>
          <rect x="22" y="62" width="2" height="11" fill="#93c5fd" rx="1"/>
          <rect x="25" y="60" width="2" height="13" fill="#60a5fa" rx="1"/>
          <rect x="28" y="62" width="2" height="10" fill="#dbeafe" rx="1"/>
          <rect x="22" y="80" width="2" height="12" fill="#bfdbfe" rx="1"/>
          <rect x="25" y="79" width="2" height="14" fill="#60a5fa" rx="1"/>
          <rect x="28" y="81" width="2" height="11" fill="#93c5fd" rx="1"/>
          <rect x="20" y="56" width="14" height="1.5" fill="rgba(255,255,255,.2)"/>
          <rect x="20" y="76" width="14" height="1.5" fill="rgba(255,255,255,.2)"/>
          <rect x="20" y="96" width="14" height="1.5" fill="rgba(255,255,255,.2)"/>
          <rect x="155" y="30" width="14" height="100" fill="rgba(255,255,255,.08)" rx="2"/>
          <rect x="157" y="34" width="2" height="14" fill="#3b82f6" rx="1"/>
          <rect x="160" y="34" width="2" height="11" fill="#60a5fa" rx="1"/>
          <rect x="163" y="34" width="2" height="15" fill="#93c5fd" rx="1"/>
          <rect x="157" y="54" width="2" height="12" fill="#bfdbfe" rx="1"/>
          <rect x="160" y="52" width="2" height="14" fill="#60a5fa" rx="1"/>
          <rect x="163" y="54" width="2" height="11" fill="#3b82f6" rx="1"/>
          <rect x="157" y="73" width="2" height="13" fill="#93c5fd" rx="1"/>
          <rect x="160" y="72" width="2" height="14" fill="#60a5fa" rx="1"/>
          <rect x="163" y="74" width="2" height="11" fill="#bfdbfe" rx="1"/>
          <rect x="155" y="49" width="14" height="1.5" fill="rgba(255,255,255,.2)"/>
          <rect x="155" y="69" width="14" height="1.5" fill="rgba(255,255,255,.2)"/>
          <rect x="155" y="89" width="14" height="1.5" fill="rgba(255,255,255,.2)"/>
          <rect x="60" y="100" width="100" height="6" fill="rgba(255,255,255,.18)" rx="2"/>
          <rect x="65" y="106" width="6" height="24" fill="rgba(255,255,255,.12)" rx="1"/>
          <rect x="149" y="106" width="6" height="24" fill="rgba(255,255,255,.12)" rx="1"/>
          <rect x="85" y="90" width="50" height="10" fill="rgba(255,255,255,.12)" rx="4"/>
          <rect x="95" y="100" width="6" height="20" fill="rgba(255,255,255,.08)" rx="1"/>
          <rect x="119" y="100" width="6" height="20" fill="rgba(255,255,255,.08)" rx="1"/>
          <rect x="75" y="90" width="12" height="10" fill="rgba(255,255,255,.15)" rx="1"/>
          <rect x="130" y="93" width="8" height="7" fill="rgba(147,197,253,.3)" rx="1"/>
          <ellipse cx="140" cy="135" rx="60" ry="8" fill="rgba(99,148,255,.08)"/>
        </svg>
      </div>
    </div>
  </div>

  <!-- RIGHT -->
  <div class="panel-right">
    <div class="right-head">
      <h2>Selamat Datang</h2>
      <p>Silahkan masukkan Email anda untuk mengakses portal</p>
    </div>

    <div class="form" id="loginForm">

      <!-- Alert box -->
      <div class="alert" id="alertBox" role="alert"></div>

      <!-- Email -->
      <div class="field">
        <label for="email">Email</label>
        <div class="input-wrap">
          <span class="input-icon">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="4"/><path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-3.92 7.94"/>
            </svg>
          </span>
          <input type="email" id="email" name="email" placeholder="contoh@email.com" autocomplete="email" required />
        </div>
      </div>

      <!-- Password -->
      <div class="field">
        <div class="field-label-row">
          <label for="password">Password</label>
          <a href="#" class="forgot">Lupa kata sandi</a>
        </div>
        <div class="input-wrap">
          <span class="input-icon">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
              <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
          </span>
          <input type="password" id="password" name="password" placeholder="••••••••" autocomplete="current-password" required />
          <button type="button" class="toggle-pw" id="togglePw" aria-label="Tampilkan password">
            <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
            </svg>
          </button>
        </div>
      </div>

      <!-- Submit -->
      <button class="btn-masuk" type="button" id="btnMasuk">
        <span id="btnText">Masuk</span>
        <svg id="btnIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
          <polyline points="10 17 15 12 10 7"/>
          <line x1="15" y1="12" x2="3" y2="12"/>
        </svg>
      </button>

      <!-- Divider -->
      <div class="divider"><span>atau masuk dengan</span></div>

      <!-- Social -->
      <div class="social-btns">
        <button class="btn-social" type="button">
          <svg width="18" height="18" viewBox="0 0 24 24">
            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
          </svg>
          Google
        </button>
        <button class="btn-social" type="button">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
            <polyline points="9 22 9 12 15 12 15 22"/>
          </svg>
          EduID
        </button>
      </div>

      <!-- Footer -->
      <div class="card-footer">
        <span>© 2024 Academia LMS</span>
        <a href="#">Privasi</a>
      </div>

    </div><!-- /form -->
  </div>
</div>

<script>
  // ── Toggle Password ──────────────────────────────────────
  const togglePw = document.getElementById('togglePw');
  const pwInput  = document.getElementById('password');
  const eyeIcon  = document.getElementById('eyeIcon');
  const eyeOpen   = `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
  const eyeClosed = `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>`;

  togglePw.addEventListener('click', () => {
    const isHidden = pwInput.type === 'password';
    pwInput.type   = isHidden ? 'text' : 'password';
    eyeIcon.innerHTML = isHidden ? eyeClosed : eyeOpen;
  });

  // ── Alert helper ─────────────────────────────────────────
  function showAlert(type, msg) {
    const box = document.getElementById('alertBox');
    const icon = type === 'error'
      ? `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>`
      : `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>`;
    box.className = `alert show ${type}`;
    box.innerHTML = icon + msg;
  }
  function hideAlert() {
    document.getElementById('alertBox').className = 'alert';
  }

  // ── Set loading state ────────────────────────────────────
  function setLoading(loading) {
    const btn     = document.getElementById('btnMasuk');
    const btnText = document.getElementById('btnText');
    const btnIcon = document.getElementById('btnIcon');
    btn.disabled  = loading;
    if (loading) {
      btnText.textContent = 'Memproses...';
      btnIcon.outerHTML   = `<div id="btnIcon" class="spinner"></div>`;
    } else {
      btnText.textContent = 'Masuk';
      document.getElementById('btnIcon').outerHTML =
        `<svg id="btnIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>`;
    }
  }

  // ── Submit Login ─────────────────────────────────────────
  document.getElementById('btnMasuk').addEventListener('click', async () => {
    hideAlert();

    const email    = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;

    // Validasi sisi client
    if (!email || !password) {
      showAlert('error', 'Email dan password wajib diisi.');
      return;
    }

    setLoading(true);

    try {
      const formData = new FormData();
      formData.append('email',    email);
      formData.append('password', password);

      const res  = await fetch('auth/proses_login.php', {
        method: 'POST',
        body:   formData,
      });

      const data = await res.json();

      if (data.success) {
        showAlert('success', data.message);
        // Redirect sesuai role setelah 800 ms
        setTimeout(() => {
          window.location.href = data.redirect;
        }, 800);
      } else {
        showAlert('error', data.message);
        setLoading(false);
      }

    } catch (err) {
      showAlert('error', 'Tidak dapat terhubung ke server. Periksa koneksi Anda.');
      setLoading(false);
    }
  });

  // Enter key submit
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') document.getElementById('btnMasuk').click();
  });
</script>

</body>
</html>
