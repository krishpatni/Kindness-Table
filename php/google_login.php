<?php
// ============================================
//  KINDNESS TABLE V2 — Google Authentication
//  File: php/google_login.php | Method: POST
// ============================================
header('Content-Type: application/json');
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Invalid request method.');
}

$credential = $_POST['credential'] ?? '';
if (!$credential) {
    sendResponse(false, 'Google credential token is required.');
}

// Verify token with Google (cURL with SSL & timeout + file_get_contents fallback)
$verifyUrl = 'https://oauth2.googleapis.com/tokeninfo?id_token=' . urlencode($credential);
$verifyRaw = false;

if (function_exists('curl_init')) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $verifyUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'KindnessTable-Auth/2.0');
    $verifyRaw = curl_exec($ch);
    $curlErr   = curl_error($ch);
    curl_close($ch);
}

if ($verifyRaw === false || empty($verifyRaw)) {
    $verifyCtx = stream_context_create([
        'http' => ['timeout' => 10, 'user_agent' => 'KindnessTable-Auth/2.0'],
        'ssl'  => ['verify_peer' => true, 'verify_peer_name' => true]
    ]);
    $verifyRaw = @file_get_contents($verifyUrl, false, $verifyCtx);
}

if ($verifyRaw === false || empty($verifyRaw)) {
    sendResponse(false, 'Could not verify Google token. Check your internet connection.');
}

$verified = json_decode($verifyRaw, true);
if (!$verified || isset($verified['error'])) {
    sendResponse(false, 'Invalid or expired Google token: ' . ($verified['error_description'] ?? 'verification failed'));
}

// 1. Verify Audience (aud)
$expectedClientId = defined('GOOGLE_CLIENT_ID') ? GOOGLE_CLIENT_ID : '';
if ($expectedClientId && ($verified['aud'] ?? '') !== $expectedClientId) {
    sendResponse(false, 'Google token audience mismatch.');
}

// 2. Verify Issuer (iss)
$issuer = $verified['iss'] ?? '';
if (!in_array($issuer, ['accounts.google.com', 'https://accounts.google.com'], true)) {
    sendResponse(false, 'Invalid Google token issuer.');
}

// 3. Verify Expiration (exp)
$exp = intval($verified['exp'] ?? 0);
if ($exp > 0 && $exp < (time() - 30)) { // 30s clock skew tolerance
    sendResponse(false, 'Google token has expired.');
}

// 4. Verify Email
$email = clean($conn, $verified['email'] ?? '');
$name  = clean($conn, $verified['name']  ?? '');

if (!$email) {
    sendResponse(false, 'Email not provided by Google account.');
}

if (isset($verified['email_verified']) && $verified['email_verified'] !== 'true' && $verified['email_verified'] !== true) {
    sendResponse(false, 'Google email is not verified.');
}


// Check if user exists
$result = $conn->query("SELECT * FROM users WHERE email='$email' AND is_active=1 LIMIT 1");

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    // New user auto-registration (default role: donor)
    $hashed = password_hash(bin2hex(random_bytes(16)), PASSWORD_BCRYPT);
    $role = 'donor';
    $conn->query("INSERT INTO users (name, email, password, role)
                  VALUES ('$name', '$email', '$hashed', '$role')");
    if ($conn->affected_rows > 0) {
        $uid = $conn->insert_id;
        notifyUser($conn, $uid, "Welcome to Kindness Table, $name! Registered via Google. 🎉", 'system');

        $result = $conn->query("SELECT * FROM users WHERE id=$uid LIMIT 1");
        $user = $result->fetch_assoc();
    } else {
        sendResponse(false, 'Google auto-registration failed.');
    }
}

// Set session
$_SESSION['user_id']   = $user['id'];
$_SESSION['user_name'] = $user['name'];
$_SESSION['user_role'] = $user['role'];
$_SESSION['user_email']= $user['email'];

sendResponse(true, 'Google Login successful!', [
    'user_id'  => $user['id'],
    'name'     => $user['name'],
    'role'     => $user['role'],
    'redirect' => getDashboard($user['role'])
]);
?>
