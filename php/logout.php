<?php
// ============================================
//  KINDNESS TABLE V2 — Logout
//  File: php/logout.php
// ============================================
require_once 'config.php';

$_SESSION = [];
if (session_id() !== '' || isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}
if (session_status() === PHP_SESSION_ACTIVE) {
    session_destroy();
}

$redirect = defined('APP_URL') ? APP_URL . '/index.html' : '../index.html';
header('Location: ' . $redirect);
exit;
?>
