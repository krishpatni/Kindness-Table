<?php
// ============================================
//  KINDNESS TABLE V2 — Claim Donation (NGO)
//  File: php/claim.php  |  Method: POST
// ============================================
header('Content-Type: application/json');
require_once 'config.php';
requireRole('ngo');

$ngo_id      = intval($_SESSION['user_id']);
$donation_id = intval($_POST['donation_id'] ?? 0);

if (!$donation_id) {
    sendResponse(false, 'Donation ID is required.');
}

// Check donation is still available
$res = $conn->query("SELECT d.*, u.name AS donor_name, u.phone AS donor_phone
                     FROM donations d
                     JOIN users u ON d.donor_id = u.id
                     WHERE d.id = $donation_id AND d.status = 'available'");
if ($res->num_rows === 0) {
    sendResponse(false, 'This donation is no longer available.');
}
$donation = $res->fetch_assoc();

// Prevent duplicate claims
$dup = $conn->query("SELECT id FROM claims WHERE donation_id=$donation_id AND ngo_id=$ngo_id");
if ($dup->num_rows > 0) {
    sendResponse(false, 'You have already claimed this donation.');
}

// Get NGO dropoff GPS
$ngo = $conn->query("SELECT * FROM users WHERE id=$ngo_id")->fetch_assoc();

// Create claim
$conn->query("INSERT INTO claims (donation_id, ngo_id, status)
              VALUES ($donation_id, $ngo_id, 'confirmed')");

// Update donation status
$conn->query("UPDATE donations SET status='claimed' WHERE id=$donation_id");

// Calculate distance (GPS)
$dist = calcDistance(
    $donation['pickup_lat'], $donation['pickup_lng'],
    $ngo['latitude'],        $ngo['longitude']
);
$eta = round(($dist / 25) * 60); // estimate 25 km/h average speed

// Create delivery record with full GPS
$pickup_addr  = $conn->real_escape_string($donation['pickup_address']);
$dropoff_addr = $conn->real_escape_string($ngo['address']);
$pickup_lat   = $donation['pickup_lat'];
$pickup_lng   = $donation['pickup_lng'];
$dropoff_lat  = $ngo['latitude'];
$dropoff_lng  = $ngo['longitude'];

$conn->query("INSERT INTO deliveries
              (donation_id, pickup_address, pickup_lat, pickup_lng,
               dropoff_address, dropoff_lat, dropoff_lng,
               distance_km, eta_minutes, status)
              VALUES
              ($donation_id, '$pickup_addr', $pickup_lat, $pickup_lng,
               '$dropoff_addr', $dropoff_lat, $dropoff_lng,
               $dist, $eta, 'assigned')");

$delivery_id = $conn->insert_id;

// Notify donor
$ngo_name = clean($conn, $_SESSION['user_name']);
notifyUser($conn, $donation['donor_id'],
    "✅ '{$donation['food_name']}' claimed by $ngo_name! Rider will pick up soon.",
    'claim'
);

// Notify available riders
$riders = $conn->query("SELECT id FROM users WHERE role='delivery' AND is_active=1");
while ($rider = $riders->fetch_assoc()) {
    notifyUser($conn, $rider['id'],
        "🚴 New delivery assigned: '{$donation['food_name']}' — {$dist}km, ETA ~{$eta} min",
        'delivery'
    );
}

sendResponse(true, 'Donation claimed! Delivery arranged.', [
    'donation_id' => $donation_id,
    'delivery_id' => $delivery_id,
    'food_name'   => $donation['food_name'],
    'distance_km' => $dist,
    'eta_minutes' => $eta,
    'pickup_gps'  => ['lat' => $pickup_lat,  'lng' => $pickup_lng],
    'dropoff_gps' => ['lat' => $dropoff_lat, 'lng' => $dropoff_lng]
]);
?>
