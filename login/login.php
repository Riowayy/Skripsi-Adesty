<?php

require __DIR__ . '/../app/bootstrap.php';
require __DIR__ . '/../app/order-payment-proof.php';

$method = $_SERVER['REQUEST_METHOD'];
if (!in_array($method, ['GET', 'HEAD', 'POST'], true)) {
    header('Allow: GET, HEAD, POST');
    rejectAuthRequest(405, 'Metode tidak diizinkan.');
}

$username = '';
$error = '';
$proof = $_GET['proof'] ?? null;
$proofRole = $_GET['role'] ?? null;
$proofQuery = validOrderNumber($proof) && is_string($proofRole) && isset(ORDER_PROOF_QUEUE_PATHS[$proofRole])
    ? '?' . http_build_query(['proof' => $proof, 'role' => $proofRole])
    : '';
$redirectAfterLogin = static function (string $role) use ($proof, $proofRole, $proofQuery): never {
    if ($proofQuery !== '') {
        if ($role !== $proofRole) {
            rejectAuthRequest(403, 'Anda tidak memiliki akses ke bukti pembayaran ini.');
        }
        redirectTo('../' . ORDER_PROOF_QUEUE_PATHS[$role] . '?view_proof=' . rawurlencode($proof));
    }
    redirectToRoleHome($role);
};
if ($method === 'POST' && !hasValidCsrfToken($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    $error = 'Permintaan tidak valid. Silakan coba lagi.';
} else {
    $user = authenticatedUser();
    if ($user !== null) {
        $redirectAfterLogin($user['role']);
    }

    if ($method === 'POST') {
        $username = is_string($_POST['username'] ?? null) ? strtolower(trim($_POST['username'])) : '';
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        if (!consumeLoginAttempt()) {
            http_response_code(429);
            header('Retry-After: ' . (LOGIN_WINDOW_MINUTES * 60));
            $error = 'Terlalu banyak percobaan login. Silakan coba lagi nanti.';
        } else {
            $account = validUsername($username) && supportedPassword($password)
                ? verifyCredentials($username, $password)
                : null;
            if ($account !== null) {
                signIn($account);
                $redirectAfterLogin($account['role']);
            }
            http_response_code(401);
            $error = 'Username atau password tidak valid.';
        }
    }
}

$csrf = csrfToken();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#FCFBF7">
  <title>Login Sistem Toko | Toko Berkat Ikhtiar</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/pages/login.css?v=<?= filemtime(__DIR__ . '/../assets/css/pages/login.css') ?>">
</head>
<body>
  <main class="page">
    <img class="login-banner" src="../assets/img/foto-kue-tradisional.jpg" alt="Aneka kue tradisional Toko Berkat Ikhtiar">
    <!-- Foto asli sebagai aset mandiri, bukan screenshot desain. SVG path ini membentuk lengkungan yang dapat diskalakan. -->
    <svg class="photo-scene" viewBox="0 0 1440 900" preserveAspectRatio="none" role="img" aria-label="Aneka kue tradisional untuk latar visual toko">
      <defs>
        <clipPath id="scene-clip"><path d="M0 0 H545 C645 42 723 105 709 204 C697 315 665 342 677 475 C682 566 667 640 684 715 C698 800 644 861 580 900 H0 Z"/></clipPath>
        <linearGradient id="photo-overlay" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#042b1c" stop-opacity=".77"/><stop offset=".43" stop-color="#083a28" stop-opacity=".37"/><stop offset=".65" stop-color="#11492b" stop-opacity=".04"/><stop offset="1" stop-color="#062a17" stop-opacity=".07"/></linearGradient>
        <linearGradient id="right-arc" x1="0" y1="0" x2="1" y2="0"><stop stop-color="#728869" stop-opacity=".55"/><stop offset="1" stop-color="#728869" stop-opacity="0"/></linearGradient>
      </defs>
      <g clip-path="url(#scene-clip)">
        <image href="../assets/img/foto-kue-tradisional.jpg" x="0" y="0" width="760" height="900" preserveAspectRatio="xMidYMid slice" />
        <path d="M0 0 H545 C645 42 723 105 709 204 C697 315 665 342 677 475 C682 566 667 640 684 715 C698 800 644 861 580 900 H0 Z" fill="url(#photo-overlay)" />
      </g>
      <path d="M545 0 C645 42 723 105 709 204 C697 315 665 342 677 475 C682 566 667 640 684 715 C698 800 644 861 580 900" fill="none" stroke="url(#right-arc)" stroke-width="13"/>
    </svg>
    <svg class="leaves leaves-top" viewBox="0 0 250 260" aria-hidden="true"><path d="M20 212 C93 168 129 103 235 18 M77 169 C37 163 24 137 19 116 C46 114 76 129 96 150 M118 126 C77 119 61 91 57 67 C91 68 118 89 133 105 M151 89 C185 84 208 61 219 35 C186 36 158 57 143 77 M178 59 C164 22 147 9 126 0 C121 28 139 55 158 74" /></svg>
    <svg class="leaves leaves-bottom" viewBox="0 0 250 260" aria-hidden="true"><path d="M20 212 C93 168 129 103 235 18 M77 169 C37 163 24 137 19 116 C46 114 76 129 96 150 M118 126 C77 119 61 91 57 67 C91 68 118 89 133 105 M151 89 C185 84 208 61 219 35 C186 36 158 57 143 77" /></svg>

    <header class="brand">
      <div class="brand-symbol" aria-hidden="true">
        <svg viewBox="0 0 64 64"><path d="M13 29 C3 24 8 12 21 13 C24 3 38 3 42 14 C54 12 59 22 51 29 L48 47 Q47 53 42 53 H21 Q16 53 15 47 Z"/><path d="M14 30 Q24 34 31 28 Q39 35 51 29 M25 35 L27 47 M39 35 L37 47 M24 53 H40" fill="none" stroke="#00623f" stroke-width="2.7"/></svg>
      </div>
      <div class="brand-copy"><div class="brand-name">Toko Berkat Ikhtiar</div><div class="brand-sub">Kue Basah &amp; Pesanan</div></div>
    </header>
    <section class="brand-message" aria-label="Tentang sistem">
      <div class="brand-title-wrap"><div class="brand-accent" aria-hidden="true"></div><h1 class="brand-title">Sistem<br>Manajemen Toko</h1></div>
      <p class="brand-text">Akses khusus untuk Admin Toko dan Kasir dalam mengelola data kue, pesanan, dan operasional harian.</p>
    </section>

    <section class="login-area" aria-label="Formulir login sistem toko">
      <div class="login-card">
        <div class="login-icon" aria-hidden="true">
          <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3.3" stroke-linecap="round" stroke-linejoin="round"><path d="M10 28 L16 14 H48 L54 28"/><path d="M10 28 C10 39 21 39 22 29 C22 40 32 40 32 29 C32 40 43 40 43 29 C44 39 54 39 54 28"/><path d="M14 39 V52 H50 V39 M32 52 V41 M27 45 L32 40 L37 45"/></svg>
        </div>
        <h2 class="login-title">Login Sistem Toko</h2>
        <p class="login-description">Masuk untuk mengelola operasional Toko Berkat Ikhtiar.</p>
        <form id="loginForm" method="post" action="login.php<?= escapeHtml($proofQuery) ?>" autocomplete="on">
          <input type="hidden" name="csrf_token" value="<?= escapeHtml($csrf) ?>">
          <div class="field">
            <label class="field-label" for="username">Username</label>
            <div class="input-wrap">
              <svg class="field-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="7" r="4"/><path d="M4 21v-2a7 7 0 0 1 7-7h2a7 7 0 0 1 7 7v2"/></svg>
              <input class="form-input" id="username" type="text" name="username" placeholder="Masukkan username" autocomplete="username" maxlength="80" value="<?= escapeHtml(substr($username, 0, 80)) ?>" required>
            </div>
          </div>
          <div class="field">
            <label class="field-label" for="password">Password</label>
            <div class="input-wrap">
              <svg class="field-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="4" y="10" width="16" height="12" rx="2"/><path d="M7 10V7a5 5 0 0 1 10 0v3"/></svg>
              <input class="form-input" id="password" type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required>
              <button type="button" class="toggle-visibility" id="togglePassword" aria-label="Tampilkan password" aria-pressed="false">
                <svg id="eyeOff" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="m3 3 18 18"/><path d="M10.6 5.1 12 5c7 0 10 7 10 7-.6 1.3-1.8 2.9-3.5 4.2M6.2 6.2C3.6 7.7 2 12 2 12s3 7 10 7c1.7 0 3.2-.4 4.4-1.1"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                <svg id="eyeOn" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" hidden><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
            </div>
          </div>
          <button type="submit" class="login-button"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M13 3h7v18h-7M3 12h13M11 7l5 5-5 5"/></svg> Login</button>
          <p class="helper-status" id="statusText" role="status" aria-live="polite"><?= escapeHtml($error) ?></p>
        </form>
      </div>
    </section>
  </main>
  <script src="../assets/js/pages/login.js?v=2" defer></script>
</body>
</html>
