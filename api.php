<?php
// ============================================
// api.php - Backend API Handler (FIXED)
// Catch PHP fatal errors and return JSON instead of HTML 500
register_shutdown_function(function () {
    $err = error_get_last();
    if ($err && in_array($err['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        if (!headers_sent()) header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'PHP Error: ' . $err['message']]);
    }
});

// ============================================
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once 'config.php';
require_once 'auth.php';

// Proteksi API: harus sudah login
if (empty($_SESSION['logged_in'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized. Silakan login terlebih dahulu.']);
    exit;
}


$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {

    // ---- Get all components with latest status ----
    case 'get_komponen':
        $db = getDB();
        $sql = "
            SELECT
                k.id, k.kategori, k.nama,
                k.pin_trig, k.pin_echo, k.pin_sda, k.pin_scl, k.pin_servo,
                COALESCE(cl.status, 'PERLU_PERIKSA') AS status,
                cl.catatan, cl.dicek_oleh, cl.dicek_pada,
                (SELECT COUNT(*) FROM checklist_log WHERE komponen_id = k.id) AS total_checks
            FROM komponen k
            LEFT JOIN checklist_log cl ON cl.id = (
                SELECT id FROM checklist_log
                WHERE komponen_id = k.id
                ORDER BY dicek_pada DESC LIMIT 1
            )
            ORDER BY k.kategori, k.id
        ";
        $result = $db->query($sql);
        if (!$result) {
            echo json_encode(['success' => false, 'message' => 'Query error: ' . $db->error]);
            $db->close(); break;
        }
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        echo json_encode(['success' => true, 'data' => $data]);
        $db->close();
        break;

    // ---- Get dashboard stats ----
    case 'get_stats':
        $db = getDB();
        $sql = "
            SELECT
                SUM(CASE WHEN latest.status = 'OK'            THEN 1 ELSE 0 END) AS ok_count,
                SUM(CASE WHEN latest.status = 'RUSAK'         THEN 1 ELSE 0 END) AS rusak_count,
                SUM(CASE WHEN latest.status = 'PERLU_PERIKSA' THEN 1 ELSE 0 END) AS periksa_count,
                COUNT(*) AS total
            FROM (
                SELECT k.id,
                    COALESCE((
                        SELECT status FROM checklist_log
                        WHERE komponen_id = k.id
                        ORDER BY dicek_pada DESC LIMIT 1
                    ), 'PERLU_PERIKSA') AS status
                FROM komponen k
            ) AS latest
        ";
        $result = $db->query($sql);
        $stats  = $result->fetch_assoc();
        $stats['ok_count']      = $stats['ok_count']      ?? 0;
        $stats['rusak_count']   = $stats['rusak_count']   ?? 0;
        $stats['periksa_count'] = $stats['periksa_count'] ?? 0;
        $stats['total']         = $stats['total']         ?? 0;

        $sql2 = "
            SELECT cl.*, k.nama, k.kategori
            FROM checklist_log cl
            JOIN komponen k ON k.id = cl.komponen_id
            ORDER BY cl.dicek_pada DESC LIMIT 8
        ";
        $result2  = $db->query($sql2);
        $activity = [];
        while ($row = $result2->fetch_assoc()) {
            $activity[] = $row;
        }
        echo json_encode(['success' => true, 'stats' => $stats, 'activity' => $activity]);
        $db->close();
        break;

    // ---- Add new component ----
    case 'add_komponen':
        $db = getDB();
        $kategori  = trim($_POST['kategori']  ?? '');
        $nama      = trim($_POST['nama']      ?? '');
        // Use null for empty/zero pin values so they store as NULL in DB
        $pin_trig  = isset($_POST['pin_trig'])  && $_POST['pin_trig']  !== '' ? intval($_POST['pin_trig'])  : null;
        $pin_echo  = isset($_POST['pin_echo'])  && $_POST['pin_echo']  !== '' ? intval($_POST['pin_echo'])  : null;
        $pin_sda   = isset($_POST['pin_sda'])   && $_POST['pin_sda']   !== '' ? intval($_POST['pin_sda'])   : null;
        $pin_scl   = isset($_POST['pin_scl'])   && $_POST['pin_scl']   !== '' ? intval($_POST['pin_scl'])   : null;
        $pin_servo = isset($_POST['pin_servo']) && $_POST['pin_servo'] !== '' ? intval($_POST['pin_servo']) : null;

        if (empty($kategori)) {
            echo json_encode(['success' => false, 'message' => 'Kategori tidak boleh kosong']);
            $db->close(); break;
        }
        if (empty($nama)) {
            echo json_encode(['success' => false, 'message' => 'Nama tidak boleh kosong']);
            $db->close(); break;
        }

        $stmt = $db->prepare("
            INSERT INTO komponen (kategori, nama, pin_trig, pin_echo, pin_sda, pin_scl, pin_servo)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Prepare error: ' . $db->error]);
            $db->close(); break;
        }
        // 2 strings + 5 ints = "ssiiiii"
        $stmt->bind_param("ssiiiii",
            $kategori, $nama,
            $pin_trig, $pin_echo, $pin_sda, $pin_scl, $pin_servo
        );

        if ($stmt->execute()) {
            $new_id = $db->insert_id;
            echo json_encode(['success' => true, 'message' => 'Komponen berhasil ditambahkan', 'id' => $new_id]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan: ' . $stmt->error]);
        }
        $stmt->close();
        $db->close();
        break;

    // ---- Edit component ----
    case 'edit_komponen':
        $db = getDB();
        $id        = intval($_POST['id']       ?? 0);
        $kategori  = trim($_POST['kategori']   ?? '');
        $nama      = trim($_POST['nama']       ?? '');
        $pin_trig  = isset($_POST['pin_trig'])  && $_POST['pin_trig']  !== '' ? intval($_POST['pin_trig'])  : null;
        $pin_echo  = isset($_POST['pin_echo'])  && $_POST['pin_echo']  !== '' ? intval($_POST['pin_echo'])  : null;
        $pin_sda   = isset($_POST['pin_sda'])   && $_POST['pin_sda']   !== '' ? intval($_POST['pin_sda'])   : null;
        $pin_scl   = isset($_POST['pin_scl'])   && $_POST['pin_scl']   !== '' ? intval($_POST['pin_scl'])   : null;
        $pin_servo = isset($_POST['pin_servo']) && $_POST['pin_servo'] !== '' ? intval($_POST['pin_servo']) : null;

        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
            $db->close(); break;
        }
        if (empty($nama)) {
            echo json_encode(['success' => false, 'message' => 'Nama tidak boleh kosong']);
            $db->close(); break;
        }

        $stmt = $db->prepare("
            UPDATE komponen
            SET kategori=?, nama=?, pin_trig=?, pin_echo=?, pin_sda=?, pin_scl=?, pin_servo=?
            WHERE id=?
        ");
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Prepare error: ' . $db->error]);
            $db->close(); break;
        }
        // 2 strings + 5 ints + 1 int (id) = "ssiiiiii"
        $stmt->bind_param("ssiiiiii",
            $kategori, $nama,
            $pin_trig, $pin_echo, $pin_sda, $pin_scl, $pin_servo,
            $id
        );

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Komponen berhasil diperbarui']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal update: ' . $stmt->error]);
        }
        $stmt->close();
        $db->close();
        break;

    // ---- Delete component ----
    case 'delete_komponen':
        $db = getDB();
        $id = intval($_POST['id'] ?? 0);
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
            $db->close(); break;
        }
        // Delete checklist logs first (FK constraint)
        $db->query("DELETE FROM checklist_log WHERE komponen_id = $id");
        // Delete component
        $result = $db->query("DELETE FROM komponen WHERE id = $id");
        if ($result && $db->affected_rows > 0) {
            echo json_encode(['success' => true, 'message' => 'Komponen berhasil dihapus']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Komponen tidak ditemukan atau gagal dihapus']);
        }
        $db->close();
        break;

    // ---- Submit single checklist ----
    case 'submit_checklist':
        $db = getDB();
        $komponen_id = intval($_POST['komponen_id'] ?? 0);
        $status      = $_POST['status']    ?? 'PERLU_PERIKSA';
        $catatan     = trim($_POST['catatan']    ?? '');
        $dicek_oleh  = trim($_POST['dicek_oleh'] ?? 'Admin');

        if (!$komponen_id) {
            echo json_encode(['success' => false, 'message' => 'komponen_id tidak valid']);
            $db->close(); break;
        }
        if (!in_array($status, ['OK', 'RUSAK', 'PERLU_PERIKSA'])) {
            $status = 'PERLU_PERIKSA';
        }

        $stmt = $db->prepare("
            INSERT INTO checklist_log (komponen_id, status, catatan, dicek_oleh)
            VALUES (?, ?, ?, ?)
        ");
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Prepare error: ' . $db->error]);
            $db->close(); break;
        }
        // 1 int + 3 strings = "isss"
        $stmt->bind_param("isss", $komponen_id, $status, $catatan, $dicek_oleh);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Checklist berhasil disimpan']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan: ' . $stmt->error]);
        }
        $stmt->close();
        $db->close();
        break;

    // ---- Bulk submit all ----
    case 'bulk_submit':
        $db    = getDB();
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            echo json_encode(['success' => false, 'message' => 'Invalid JSON input']);
            $db->close(); break;
        }
        $dicek_oleh = trim($input['dicek_oleh'] ?? 'Admin');
        $checks     = $input['checks'] ?? [];
        $success    = 0;

        $stmt = $db->prepare("
            INSERT INTO checklist_log (komponen_id, status, catatan, dicek_oleh)
            VALUES (?, ?, ?, ?)
        ");
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Prepare error: ' . $db->error]);
            $db->close(); break;
        }
        foreach ($checks as $check) {
            $cid     = intval($check['komponen_id'] ?? 0);
            $cstatus = in_array($check['status'] ?? '', ['OK','RUSAK','PERLU_PERIKSA'])
                       ? $check['status'] : 'PERLU_PERIKSA';
            $ccat    = trim($check['catatan'] ?? '');
            $stmt->bind_param("isss", $cid, $cstatus, $ccat, $dicek_oleh);
            if ($stmt->execute()) $success++;
        }
        $stmt->close();
        echo json_encode(['success' => true, 'message' => "$success komponen berhasil disimpan"]);
        $db->close();
        break;

    // ---- Get history for one component ----
    case 'get_history':
        $db = getDB();
        $id = intval($_GET['id'] ?? 0);
        if (!$id) {
            echo json_encode(['success' => false, 'data' => []]);
            $db->close(); break;
        }
        // Use direct query with escaped id (safe, id is already intval)
        $sql    = "SELECT id, komponen_id, status, catatan, dicek_oleh, dicek_pada
                   FROM checklist_log
                   WHERE komponen_id = $id
                   ORDER BY dicek_pada DESC LIMIT 20";
        $result = $db->query($sql);
        if (!$result) {
            echo json_encode(['success' => false, 'message' => 'Query error: ' . $db->error]);
            $db->close(); break;
        }
        $data = [];
        while ($row = $result->fetch_assoc()) $data[] = $row;
        echo json_encode(['success' => true, 'data' => $data]);
        $db->close();
        break;

    default:
        echo json_encode(['success' => false, 'error' => 'Action tidak dikenal: ' . htmlspecialchars($action)]);
}
?>