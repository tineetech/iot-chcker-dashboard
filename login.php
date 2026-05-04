<?php
require_once 'auth.php';

// Jika sudah login, langsung ke dashboard
if (!empty($_SESSION['logged_in'])) {
    header('Location: index.php');
    exit;
}

$error    = '';
$redirect = $_GET['redirect'] ?? 'index.php';

// Proses form POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi.';
    } elseif (attemptLogin($username, $password)) {
        header('Location: ' . $redirect);
        exit;
    } else {
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — Smart Parking IoT Equipment Checker</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root {
  --bg:      #f4f6fb;
  --bg2:     #eef1f8;
  --panel:   #ffffff;
  --border:  #dde3ef;
  --accent:  #2563eb;
  --accent2: #1d4ed8;
  --accent-bg: #eff4ff;
  --green:   #16a34a;
  --red:     #dc2626;
  --red-bg:  #fef2f2;
  --red-bd:  #fecaca;
  --text:    #1e293b;
  --text2:   #475569;
  --text3:   #94a3b8;
  --mono: 'JetBrains Mono', monospace;
  --head: 'Plus Jakarta Sans', sans-serif;
  --shadow:  0 4px 24px rgba(37,99,235,.10), 0 1px 4px rgba(0,0,0,.06);
  --shadow-lg: 0 16px 48px rgba(37,99,235,.12), 0 4px 12px rgba(0,0,0,.08);
}
*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
html, body { height:100%; }
body {
  font-family: var(--head);
  background: var(--bg);
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 100vh;
  -webkit-font-smoothing: antialiased;
  position: relative;
  overflow: hidden;
}

/* Background pattern */
body::before {
  content: '';
  position: fixed; inset: 0;
  background-image:
    radial-gradient(circle at 20% 20%, rgba(37,99,235,.06) 0%, transparent 50%),
    radial-gradient(circle at 80% 80%, rgba(37,99,235,.04) 0%, transparent 50%),
    linear-gradient(rgba(37,99,235,.025) 1px, transparent 1px),
    linear-gradient(90deg, rgba(37,99,235,.025) 1px, transparent 1px);
  background-size: 100% 100%, 100% 100%, 36px 36px, 36px 36px;
  pointer-events: none;
  z-index: 0;
}

.login-wrap {
  position: relative; z-index: 1;
  width: 100%; max-width: 420px;
  padding: 20px;
  animation: fadeUp .4s ease both;
}
@keyframes fadeUp {
  from { opacity:0; transform:translateY(20px); }
  to   { opacity:1; transform:translateY(0); }
}

/* Logo area */
.login-logo {
  text-align: center;
  margin-bottom: 28px;
}
.logo-icon-lg {
  width: 60px; height: 60px;
  background: var(--accent);
  border-radius: 16px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 28px;
  box-shadow: 0 8px 24px rgba(37,99,235,.35);
  margin-bottom: 14px;
}
.login-logo h1 {
  font-size: 22px;
  font-weight: 800;
  color: var(--text);
  letter-spacing: -.4px;
  margin-bottom: 4px;
}
.login-logo p {
  font-size: 13px;
  color: var(--text3);
  font-weight: 500;
}

/* Card */
.login-card {
  background: var(--panel);
  border: 1px solid var(--border);
  border-radius: 16px;
  padding: 32px;
  box-shadow: var(--shadow-lg);
}

/* Error */
.error-box {
  display: flex;
  align-items: center;
  gap: 10px;
  background: var(--red-bg);
  border: 1px solid var(--red-bd);
  border-radius: 8px;
  padding: 11px 14px;
  margin-bottom: 20px;
  font-size: 13.5px;
  color: var(--red);
  font-weight: 500;
  animation: shake .3s ease;
}
@keyframes shake {
  0%,100%{transform:translateX(0)}
  25%{transform:translateX(-6px)}
  75%{transform:translateX(6px)}
}
.error-icon { font-size: 16px; flex-shrink: 0; }

/* Form */
.form-group {
  margin-bottom: 16px;
}
.form-group label {
  display: block;
  font-family: var(--mono);
  font-size: 11px;
  font-weight: 600;
  color: var(--text2);
  letter-spacing: 1px;
  text-transform: uppercase;
  margin-bottom: 6px;
}
.input-wrap {
  position: relative;
}
.input-wrap .input-icon {
  position: absolute;
  left: 12px; top: 50%;
  transform: translateY(-50%);
  font-size: 16px;
  pointer-events: none;
  opacity: .5;
}
.input-wrap input {
  width: 100%;
  background: var(--bg);
  border: 1.5px solid var(--border);
  color: var(--text);
  padding: 11px 14px 11px 38px;
  border-radius: 8px;
  font-family: var(--head);
  font-size: 14.5px;
  outline: none;
  transition: border-color .2s, box-shadow .2s;
}
.input-wrap input:focus {
  border-color: var(--accent);
  box-shadow: 0 0 0 3px rgba(37,99,235,.1);
  background: #fff;
}
.input-wrap input::placeholder {
  color: var(--text3);
}

/* Toggle password */
.toggle-pw {
  position: absolute;
  right: 12px; top: 50%;
  transform: translateY(-50%);
  background: none;
  border: none;
  cursor: pointer;
  font-size: 16px;
  color: var(--text3);
  padding: 4px;
  transition: color .15s;
  line-height: 1;
}
.toggle-pw:hover { color: var(--text2); }

/* Submit btn */
.btn-login {
  width: 100%;
  padding: 13px;
  background: var(--accent);
  color: white;
  border: none;
  border-radius: 8px;
  font-family: var(--head);
  font-weight: 700;
  font-size: 15px;
  letter-spacing: .3px;
  cursor: pointer;
  margin-top: 6px;
  transition: background .2s, transform .15s, box-shadow .2s;
  box-shadow: 0 4px 14px rgba(37,99,235,.35);
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}
.btn-login:hover {
  background: var(--accent2);
  transform: translateY(-1px);
  box-shadow: 0 6px 20px rgba(37,99,235,.4);
}
.btn-login:active { transform: translateY(0); }
.btn-login:disabled {
  opacity: .7; cursor: not-allowed;
  transform: none;
}

/* Footer */
.login-footer {
  margin-top: 20px;
  text-align: center;
  font-family: var(--mono);
  font-size: 11px;
  color: var(--text3);
  letter-spacing: .5px;
}

/* Spinner */
.spin { animation: spin .7s linear infinite; display:inline-block; }
@keyframes spin { to { transform: rotate(360deg); } }
</style>
</head>
<body>

<div class="login-wrap">
  <div class="login-logo">
    <div class="logo-icon-lg">⬡</div>
    <h1>Smart Parking IoT Equipment Checker</h1>
    <p>Masuk untuk mengakses dashboard monitoring</p>
  </div>

  <div class="login-card">
    <?php if ($error): ?>
    <div class="error-box">
      <span class="error-icon">⚠️</span>
      <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="" id="loginForm">
      <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">

      <div class="form-group">
        <label for="username">Username</label>
        <div class="input-wrap">
          <span class="input-icon">👤</span>
          <input
            type="text"
            id="username"
            name="username"
            placeholder="Masukkan username"
            value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
            autocomplete="username"
            autofocus
            required
          >
        </div>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <div class="input-wrap">
          <span class="input-icon">🔒</span>
          <input
            type="password"
            id="password"
            name="password"
            placeholder="Masukkan password"
            autocomplete="current-password"
            required
          >
          <button type="button" class="toggle-pw" onclick="togglePw()" title="Tampilkan/sembunyikan password">
            <span id="pwEye">👁</span>
          </button>
        </div>
      </div>

      <button type="submit" class="btn-login" id="submitBtn">
        <span id="btnText">🔑 Masuk</span>
      </button>
    </form>
  </div>

  <div class="login-footer">
    IoT Checker v1.0 &nbsp;·&nbsp; <?= date('Y') ?>
  </div>
</div>

<script>
function togglePw() {
  const inp = document.getElementById('password');
  const eye = document.getElementById('pwEye');
  if (inp.type === 'password') {
    inp.type = 'text';
    eye.textContent = '🙈';
  } else {
    inp.type = 'password';
    eye.textContent = '👁';
  }
}

document.getElementById('loginForm').addEventListener('submit', function() {
  const btn  = document.getElementById('submitBtn');
  const text = document.getElementById('btnText');
  btn.disabled = true;
  text.innerHTML = '<span class="spin">⟳</span> Memproses...';
});
</script>
</body>
</html>