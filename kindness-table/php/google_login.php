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

// Decode Google JWT payload
$parts = explode('.', $credential);
if (count($parts) !== 3) {
    sendResponse(false, 'Invalid token format.');
}

$payload = json_decode(base64_decode(strtr($parts[1], '-_', '+/')), true);
if (!$payload) {
    sendResponse(false, 'Failed to parse token payload.');
}

// Basic validation
if ($payload['iss'] !== 'accounts.google.com' && $payload['iss'] !== 'https://accounts.google.com') {
    sendResponse(false, 'Invalid token issuer.');
}

$email = clean($conn, $payload['email'] ?? '');
$name  = clean($conn, $payload['name']  ?? '');

if (!$email) {
    sendResponse(false, 'Email not provided by Google account.');
}

// Check if user exists
$result = $conn->query("SELECT * FROM users WHERE email='$email' AND is_active=1 LIMIT 1");

if ($result->num_rows > 0) {
    // Existing user
    $user = $result->fetch_assoc();
} else {
    // New user auto-registration (default role: donor)
    $hashed = password_hash(bin2hex(random_bytes(16)), PASSWORD_BCRYPT);
    $role = 'donor';
    $conn->query("INSERT INTO users (name, email, password, role)
                  VALUES ('$name', '$email', '$hashed', '$role')");
    if ($conn->affected_rows > 0) {
        $uid = $conn->insert_id;
        // Welcome notification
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
