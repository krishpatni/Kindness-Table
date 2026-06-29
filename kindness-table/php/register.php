<?php
// ============================================
//  KINDNESS TABLE V2 — Register
//  File: php/register.php  |  Method: POST
// ============================================
header('Content-Type: application/json');
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Invalid request method.');
}

$name    = clean($conn, $_POST['name']     ?? '');
$email   = clean($conn, $_POST['email']    ?? '');
$password= clean($conn, $_POST['password'] ?? '');
$role    = clean($conn, $_POST['role']     ?? '');
$phone   = clean($conn, $_POST['phone']    ?? '');
$address = clean($conn, $_POST['address']  ?? '');
$lat     = floatval($_POST['latitude']     ?? 0);
$lng     = floatval($_POST['longitude']    ?? 0);

// Validate
if (!$name || !$email || !$password || !$role) {
    sendResponse(false, 'Name, email, password and role are required.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    sendResponse(false, 'Invalid email address.');
}
if (!in_array($role, ['donor','ngo','delivery'])) {
    sendResponse(false, 'Invalid role selected.');
}
if (strlen($password) < 6) {
    sendResponse(false, 'Password must be at least 6 characters.');
}

// Check duplicate email
$check = $conn->query("SELECT id FROM users WHERE email = '$email'");
if ($check->num_rows > 0) {
    sendResponse(false, 'An account with this email already exists.');
}

// Hash password & insert
$hashed = password_hash($password, PASSWORD_BCRYPT);
$sql = "INSERT INTO users (name, email, password, role, phone, address, latitude, longitude)
        VALUES ('$name','$email','$hashed','$role','$phone','$address',$lat,$lng)";

if ($conn->query($sql)) {
    $uid = $conn->insert_id;

    // Start session
    $_SESSION['user_id']   = $uid;
    $_SESSION['user_name'] = $name;
    $_SESSION['user_role'] = $role;
    $_SESSION['user_email']= $email;

    // Welcome notification
    notifyUser($conn, $uid, "Welcome to Kindness Table, $name! 🎉", 'system');

    sendResponse(true, 'Account created successfully!', [
        'user_id'   => $uid,
        'name'      => $name,
        'role'      => $role,
        'redirect'  => getDashboard($role)
    ]);
} else {
    sendResponse(false, 'Registration failed. Please try again.');
}
?>
