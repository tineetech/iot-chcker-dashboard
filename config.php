<?php
// ============================================
// config.php - Database Configuration
// ============================================
define('DB_HOST', 'localhost');
define('DB_USER', 'cibunarh_amjqq');        // Ganti dengan username MySQL Anda
define('DB_PASS', 'c,GSD_NdjZU1PY~(');
define('DB_NAME', 'cibunarh_iot_checker');

function getDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die(json_encode(['error' => 'Koneksi database gagal: ' . $conn->connect_error]));
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}
?>