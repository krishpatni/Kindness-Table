<?php
// ============================================
//  KINDNESS TABLE V2 — Post Food Donation
//  File: php/donate.php  |  Method: POST
//  Includes GPS pickup coordinates
// ============================================
header('Content-Type: application/json');
require_once 'config.php';
requireRole('donor');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Invalid request method.');
}

$donor_id   = intval($_SESSION['user_id']);
$food_name  = clean($conn, $_POST['food_name']      ?? '');
$category   = clean($conn, $_POST['category']       ?? '');
$portions   = intval($_POST['portions']             ?? 0);
$description= clean($conn, $_POST['description']   ?? '');
$expiry     = clean($conn, $_POST['expiry_time']    ?? '');
$address    = clean($conn, $_POST['pickup_address'] ?? '');
$lat        = floatval($_POST['pickup_lat']         ?? 0);
$lng        = floatval($_POST['pickup_lng']         ?? 0);

// Validate
if (!$food_name || !$category || !$portions || !$expiry || !$address) {
    sendResponse(false, 'All required fields must be filled.');
}
if (!in_array($category, ['veg','nonveg','mixed'])) {
    sendResponse(false, 'Invalid food category.');
}
if ($portions < 1) {
    sendResponse(false, 'Portions must be at least 1.');
}
if ($lat == 0 || $lng == 0) {
    sendResponse(false, 'Please provide GPS coordinates for pickup location.');
}

// Handle photo upload
$photo = null;
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
    $ext     = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','webp'];
    if (!in_array($ext, $allowed)) {
        sendResponse(false, 'Only JPG, PNG, WEBP images allowed.');
    }
    $fname = 'food_' . time() . '_' . $donor_id . '.' . $ext;
    move_uploaded_file($_FILES['photo']['tmp_name'], UPLOAD_DIR . $fname);
    $photo = $fname;
}

$photo_sql = $photo ? "'$photo'" : "NULL";

// Insert donation with GPS
$sql = "INSERT INTO donations
        (donor_id, food_name, category, portions, description, expiry_time,
         pickup_address, pickup_lat, pickup_lng, photo)
        VALUES
        ($donor_id, '$food_name', '$category', $portions, '$description', '$expiry',
         '$address', $lat, $lng, $photo_sql)";

if ($conn->query($sql)) {
    $donation_id = $conn->insert_id;

    // Notify all active NGOs
    $ngos = $conn->query("SELECT id FROM users WHERE role='ngo' AND is_active=1");
    while ($ngo = $ngos->fetch_assoc()) {
        notifyUser(
            $conn,
            $ngo['id'],
            "🍱 New donation: '$food_name' ($portions portions) near $address — claim now!",
            'donation'
        );
    }

    sendResponse(true, 'Donation posted! NGOs have been notified.', [
        'donation_id' => $donation_id,
        'gps'         => ['lat' => $lat, 'lng' => $lng]
    ]);
} else {
    sendResponse(false, 'Failed to post donation. Try again.');
}
?>
