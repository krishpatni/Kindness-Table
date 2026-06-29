<?php
// ============================================
//  KINDNESS TABLE V2 — Login
//  File: php/login.php  |  Method: POST
// ============================================
header('Content-Type: application/json');
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Invalid request method.');
}

$email    = clean($conn, $_POST['email']    ?? '');
$password = clean($conn, $_POST['password'] ?? '');

if (!$email || !$password) {
    sendResponse(false, 'Email and password are required.');
}

// Fetch user
$result = $conn->query("SELECT * FROM users WHERE email='$email' AND is_active=1 LIMIT 1");
if ($result->num_rows === 0) {
    sendResponse(false, 'No active account found with this email.');
}

$user = $result->fetch_assoc();

if (!password_verify($password, $user['password'])) {
    sendResponse(false, 'Incorrect password. Please try again.');
}

// Set session
$_SESSION['user_id']   = $user['id'];
$_SESSION['user_name'] = $user['name'];
$_SESSION['user_role'] = $user['role'];
$_SESSION['user_email']= $user['email'];

sendResponse(true, 'Login successful!', [
    'user_id'  => $user['id'],
    'name'     => $user['name'],
    'role'     => $user['role'],
    'redirect' => getDashboard($user['role'])
]);
?>
