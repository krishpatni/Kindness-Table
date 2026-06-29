<?php
// ============================================
//  KINDNESS TABLE V2 — Config & DB Connection
//  File: php/config.php
// ============================================

// ── DATABASE ────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // XAMPP default
define('DB_PASS', '');            // XAMPP default
define('DB_NAME', 'kindness_table_v2');

// ── GOOGLE MAPS API KEY ──────────────────────
// Get your free API key from:
// https://console.cloud.google.com/
// Enable: Maps JavaScript API, Directions API, Geocoding API
define('GOOGLE_MAPS_API_KEY', 'YOUR_GOOGLE_MAPS_API_KEY_HERE');

// ── GOOGLE CLIENT ID ────────────────────────
define('GOOGLE_CLIENT_ID', 'YOUR_GOOGLE_CLIENT_ID_HERE');

// ── APP SETTINGS ────────────────────────────
define('APP_NAME',    'Kindness Table');
define('APP_URL',     'http://localhost/kindness-table');
define('UPLOAD_DIR',  '../uploads/');
define('GPS_UPDATE_INTERVAL', 10); // seconds between GPS updates

// ── DATABASE CONNECTION ──────────────────────
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die(json_encode([
        'success' => false,
        'message' => 'DB connection failed: ' . $conn->connect_error
    ]));
}
$conn->set_charset('utf8');

// ── SESSION ──────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── HELPERS ──────────────────────────────────

// Send JSON response
function sendResponse($success, $message, $data = []) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data'    => $data
    ]);
    exit;
}

// Sanitize input
function clean($conn, $val) {
    return $conn->real_escape_string(trim($val));
}

// Check login
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        sendResponse(false, 'Unauthorized. Please log in.');
    }
}

// Check role
function requireRole($role) {
    requireLogin();
    if ($_SESSION['user_role'] !== $role && $_SESSION['user_role'] !== 'admin') {
        sendResponse(false, 'Access denied. Wrong role.');
    }
}

// Redirect to correct dashboard
function getDashboard($role) {
    switch ($role) {
        case 'donor':    return APP_URL . '/pages/donor-dashboard.html';
        case 'ngo':      return APP_URL . '/pages/ngo-dashboard.html';
        case 'delivery': return APP_URL . '/pages/delivery-dashboard.html';
        case 'admin':    return APP_URL . '/pages/donor-dashboard.html';
        default:         return APP_URL . '/index.html';
    }
}

// Calculate distance between two GPS points (Haversine formula)
function calcDistance($lat1, $lon1, $lat2, $lon2) {
    $R = 6371; // Earth radius in km
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat/2) * sin($dLat/2) +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($dLon/2) * sin($dLon/2);
    $c = 2 * atan2(sqrt($a), sqrt(1-$a));
    return round($R * $c, 2);
}

// Notify a user
function notifyUser($conn, $user_id, $message, $type = 'system') {
    $user_id = intval($user_id);
    $message = $conn->real_escape_string($message);
    $type    = $conn->real_escape_string($type);
    $conn->query("INSERT INTO notifications (user_id, message, type)
                  VALUES ($user_id, '$message', '$type')");
}

// CORS headers (for API calls from frontend)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
?>
