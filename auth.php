<?php
// ============================================
// auth.php - Simple Session Middleware
// ============================================

// Credentials (hardcoded seeder)
define('AUTH_USERNAME', 'admin');
define('AUTH_PASSWORD', 'iot555');
define('SESSION_NAME', 'iot_checker_sess');

session_name(SESSION_NAME);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Cek apakah user sudah login.
 * Jika belum, redirect ke login.php
 */
function requireLogin(): void {
    if (empty($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        $redirect = urlencode($_SERVER['REQUEST_URI'] ?? '/');
        header('Location: login.php?redirect=' . $redirect);
        exit;
    }
}

/**
 * Proses login: validasi kredensial, set session.
 * Return true jika berhasil, false jika gagal.
 */
function attemptLogin(string $username, string $password): bool {
    if ($username === AUTH_USERNAME && $password === AUTH_PASSWORD) {
        session_regenerate_id(true); // Hindari session fixation
        $_SESSION['logged_in']  = true;
        $_SESSION['username']   = $username;
        $_SESSION['login_time'] = time();
        return true;
    }
    return false;
}

/**
 * Logout: hapus session
 */
function doLogout(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

/**
 * Ambil username yang sedang login
 */
function getLoggedInUser(): string {
    return $_SESSION['username'] ?? 'Admin';
}
?>