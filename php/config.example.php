<?php
// ============================================
//  KINDNESS TABLE V2 — Config Template
//  Copy this file to php/config.php and update with your credentials
// ============================================

// ── DATABASE CONFIGURATION (Auto-detect Local vs Live) ───────────────────
$is_local = (isset($_SERVER['HTTP_HOST']) && (strpos($_SERVER['HTTP_HOST'], 'localhost') !== false || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false)) || (php_sapi_name() === 'cli');

if ($is_local) {
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'kindness_table_v2');
    define('APP_URL', 'http://localhost/kindness-table');
} else {
    define('DB_HOST', 'YOUR_PRODUCTION_DB_HOST');
    define('DB_USER', 'YOUR_PRODUCTION_DB_USER');
    define('DB_PASS', 'YOUR_PRODUCTION_DB_PASSWORD');
    define('DB_NAME', 'YOUR_PRODUCTION_DB_NAME');
    define('APP_URL', 'https://your-domain.example.com');
}

// ── MAPS CONFIGURATION (Optional Google Maps API Key) ────────
// Note: Kindness Table uses OpenStreetMap, Nominatim & Leaflet (zero-cost, no key required).
// If you wish to use Google Maps services in future, set your key below:
define('GOOGLE_MAPS_API_KEY', getenv('GOOGLE_MAPS_API_KEY') ?: '');

// ── GOOGLE CLIENT ID ────────────────────────
define('GOOGLE_CLIENT_ID', getenv('GOOGLE_CLIENT_ID') ?: 'YOUR_GOOGLE_OAUTH_CLIENT_ID');

// ── APP SETTINGS ────────────────────────────
define('APP_NAME',    'Kindness Table');
define('UPLOAD_DIR',  '../uploads/');
define('GPS_UPDATE_INTERVAL', 10); // seconds between GPS updates

// ── DATABASE CONNECTION ──────────────────────
mysqli_report(MYSQLI_REPORT_OFF);

$db_fallback = false;
try {
    $conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error && $is_local) {
        $conn = @new mysqli('127.0.0.1', DB_USER, DB_PASS, DB_NAME, 3307);
    }
    if ($conn->connect_error) {
        if ($is_local) {
            $conn = false;
            $db_fallback = true;
        } else {
            header('Content-Type: application/json');
            die(json_encode([
                'success' => false,
                'message' => 'Database connection failed: ' . $conn->connect_error
            ]));
        }
    } else {
        $conn->set_charset('utf8mb4');
    }
} catch (Throwable $e) {
    if ($is_local) {
        $conn = false;
        $db_fallback = true;
    } else {
        header('Content-Type: application/json');
        die(json_encode([
            'success' => false,
            'message' => 'Database connection exception: ' . $e->getMessage()
        ]));
    }
}

// Auto-initialize system settings table if not exists
if ($conn instanceof mysqli) {
    @$conn->query("CREATE TABLE IF NOT EXISTS system_settings (
        setting_key   VARCHAR(50) PRIMARY KEY,
        setting_value VARCHAR(255) NOT NULL
    )");
    $checkSettings = @$conn->query("SELECT COUNT(*) AS cnt FROM system_settings");
    if ($checkSettings) {
        $row = $checkSettings->fetch_assoc();
        if ($row && intval($row['cnt']) === 0) {
            @$conn->query("INSERT INTO system_settings (setting_key, setting_value) VALUES
                ('meals_redistributed', '2400'),
                ('gps_deliveries', '1850'),
                ('ngo_partners', '180'),
                ('co2_saved', '1200')");
        }
    }
}

// ── SESSION ──────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── HELPERS ──────────────────────────────────

function sendResponse($success, $message, $data = []) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data'    => $data
    ]);
    exit;
}

function clean($conn, $val) {
    if (!$conn || !($conn instanceof mysqli)) {
        return trim((string)$val);
    }
    return $conn->real_escape_string(trim((string)$val));
}

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        sendResponse(false, 'Unauthorized. Please log in.');
    }
}

function requireRole($role) {
    requireLogin();
    if ($_SESSION['user_role'] !== $role && $_SESSION['user_role'] !== 'admin') {
        sendResponse(false, 'Access denied. Wrong role.');
    }
}

function getDashboard($role) {
    switch ($role) {
        case 'donor':    return 'pages/donor-dashboard.html';
        case 'ngo':      return 'pages/ngo-dashboard.html';
        case 'delivery': return 'pages/delivery-dashboard.html';
        case 'admin':    return 'pages/admin-dashboard.html';
        default:         return 'index.html';
    }
}

function calcDistance($lat1, $lon1, $lat2, $lon2) {
    $R = 6371;
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat/2) * sin($dLat/2) +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($dLon/2) * sin($dLon/2);
    $c = 2 * atan2(sqrt($a), sqrt(1-$a));
    return round($R * $c, 2);
}

function notifyUser($conn, $user_id, $message, $type = 'system') {
    $user_id = intval($user_id);
    $message = $conn->real_escape_string($message);
    $type    = $conn->real_escape_string($type);
    $conn->query("INSERT INTO notifications (user_id, message, type)
                  VALUES ($user_id, '$message', '$type')");
}

// CORS headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
?>
