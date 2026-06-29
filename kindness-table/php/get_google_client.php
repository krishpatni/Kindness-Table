<?php
// ============================================
//  KINDNESS TABLE V2 — Get Google Client ID
//  File: php/get_google_client.php | Method: GET
// ============================================
header('Content-Type: application/json');
require_once 'config.php';

sendResponse(true, 'Google Client ID fetched.', [
    'google_client_id' => defined('GOOGLE_CLIENT_ID') ? GOOGLE_CLIENT_ID : ''
]);
?>
