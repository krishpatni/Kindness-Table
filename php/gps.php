<?php
// ============================================
//  KINDNESS TABLE V2 — GPS Tracking Engine
//  File: php/gps.php  |  Method: POST/GET
//  This is the core of the GPS system
// ============================================
header('Content-Type: application/json');
require_once 'config.php';

$action = clean($conn, $_REQUEST['action'] ?? '');

if (!empty($db_fallback)) {
    require_once 'mock_data.php';
}

// Public read-only actions (landing page, no login required)
$public_actions = ['get_donations', 'get_settings'];
if (!in_array($action, $public_actions, true)) {
    requireLogin();
}

// ══════════════════════════════════════════════════
// ACTION 0.1: Get User Profile
// ══════════════════════════════════════════════════
if ($action === 'get_profile') {
    $uid = intval($_SESSION['user_id'] ?? 0);
    if ($uid <= 0) {
        sendResponse(false, 'Unauthorized. Please log in.');
    }
    $result = $conn->query("SELECT id, name, email, role, phone, address, latitude, longitude FROM users WHERE id=$uid LIMIT 1");
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        sendResponse(true, 'Profile fetched.', $user);
    } else {
        sendResponse(true, 'Profile fetched from session.', [
            'id'        => $uid,
            'name'      => $_SESSION['user_name'] ?? 'User',
            'role'      => $_SESSION['user_role'] ?? 'donor',
            'email'     => $_SESSION['user_email'] ?? '',
            'phone'     => '',
            'address'   => '',
            'latitude'  => 0,
            'longitude' => 0
        ]);
    }
}

// ══════════════════════════════════════════════════
// ACTION 0.11: Update User Profile
// ══════════════════════════════════════════════════
if ($action === 'update_profile') {
    $uid = intval($_SESSION['user_id'] ?? 0);
    if ($uid <= 0) {
        sendResponse(false, 'Unauthorized. Please log in.');
    }
    $name = clean($conn, $_POST['name'] ?? '');
    $phone = clean($conn, $_POST['phone'] ?? '');
    $address = clean($conn, $_POST['address'] ?? '');
    $lat = isset($_POST['latitude']) ? floatval($_POST['latitude']) : null;
    $lng = isset($_POST['longitude']) ? floatval($_POST['longitude']) : null;

    if (!$name) {
        sendResponse(false, 'Name is required.');
    }

    if ($lat !== null && $lng !== null && $lat != 0 && $lng != 0) {
        $conn->query("UPDATE users SET name='$name', phone='$phone', address='$address', latitude=$lat, longitude=$lng WHERE id=$uid");
    } else {
        $conn->query("UPDATE users SET name='$name', phone='$phone', address='$address' WHERE id=$uid");
    }
    $_SESSION['user_name'] = $name;
    sendResponse(true, 'Profile updated successfully.');
}

// ══════════════════════════════════════════════════
// ACTION 0.12: Get Settings / Impact Stats (Public)
// ══════════════════════════════════════════════════
if ($action === 'get_settings') {
    $res = $conn->query("SELECT * FROM system_settings");
    $settings = [];
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
    }
    sendResponse(true, 'Settings fetched.', $settings);
}

// ══════════════════════════════════════════════════
// ACTION 0.13: Update Settings / Impact Stats (Admin Only)
// ══════════════════════════════════════════════════
if ($action === 'update_settings') {
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
        sendResponse(false, 'Access denied. Admin role required.');
    }

    $meals = clean($conn, $_POST['meals_redistributed'] ?? '');
    $gps = clean($conn, $_POST['gps_deliveries'] ?? '');
    $ngo = clean($conn, $_POST['ngo_partners'] ?? '');
    $co2 = clean($conn, $_POST['co2_saved'] ?? '');

    $conn->query("UPDATE system_settings SET setting_value='$meals' WHERE setting_key='meals_redistributed'");
    $conn->query("UPDATE system_settings SET setting_value='$gps' WHERE setting_key='gps_deliveries'");
    $conn->query("UPDATE system_settings SET setting_value='$ngo' WHERE setting_key='ngo_partners'");
    $conn->query("UPDATE system_settings SET setting_value='$co2' WHERE setting_key='co2_saved'");

    sendResponse(true, 'Settings updated successfully.');
}

// ══════════════════════════════════════════════════
// ACTION 0.2: Get All Deliveries (Admin Only)
// ══════════════════════════════════════════════════
if ($action === 'get_all_deliveries') {
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
        sendResponse(false, 'Access denied. Admin role required.');
    }

    $result = $conn->query("
        SELECT dl.id AS delivery_id, dl.status, dl.pickup_address, dl.dropoff_address, dl.eta_minutes, dl.distance_km,
               dn.food_name, dn.portions,
               u_donor.name AS donor_name, u_donor.phone AS donor_phone,
               u_ngo.name AS ngo_name, u_ngo.phone AS ngo_phone,
               u_rider.name AS rider_name, u_rider.phone AS rider_phone
        FROM deliveries dl
        JOIN donations dn ON dl.donation_id = dn.id
        LEFT JOIN claims c      ON c.donation_id = dn.id
        LEFT JOIN users u_donor ON dn.donor_id = u_donor.id
        LEFT JOIN users u_ngo   ON c.ngo_id = u_ngo.id
        LEFT JOIN users u_rider ON dl.rider_id = u_rider.id
        ORDER BY dl.created_at DESC
    ");

    $rows = [];
    if ($result) {
        while ($r = $result->fetch_assoc()) {
            $r['id'] = $r['delivery_id']; // expose as id for frontend
            $rows[] = $r;
        }
    }

    sendResponse(true, 'All deliveries fetched.', $rows);
}

// ══════════════════════════════════════════════════
// ACTION 0.14: Get All Users (Admin Only)
// ══════════════════════════════════════════════════
if ($action === 'get_all_users') {
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
        sendResponse(false, 'Access denied. Admin role required.');
    }

    $result = $conn->query("SELECT id, name, email, role, phone, created_at FROM users ORDER BY id ASC");
    $users = [];
    if ($result) {
        while ($r = $result->fetch_assoc()) {
            $users[] = $r;
        }
    }
    sendResponse(true, 'Users fetched.', $users);
}

// ══════════════════════════════════════════════════
// ACTION 1: RIDER updates their live GPS location
// Called every 10 seconds from rider's browser
// ══════════════════════════════════════════════════
if ($action === 'update_location') {
    requireRole('delivery');

    $rider_id    = intval($_SESSION['user_id']);
    $delivery_id = intval($_POST['delivery_id'] ?? 0);
    $lat         = floatval($_POST['latitude']   ?? 0);
    $lng         = floatval($_POST['longitude']  ?? 0);
    $speed       = floatval($_POST['speed']      ?? 0);

    if (!$delivery_id || !$lat || !$lng) {
        sendResponse(false, 'delivery_id, latitude, longitude required.');
    }

    // Check if rider location record exists
    $exists = $conn->query("SELECT id FROM rider_locations
                             WHERE rider_id=$rider_id AND delivery_id=$delivery_id");

    if ($exists->num_rows > 0) {
        // Update existing record
        $conn->query("UPDATE rider_locations
                      SET latitude=$lat, longitude=$lng, speed_kmh=$speed,
                          updated_at=NOW()
                      WHERE rider_id=$rider_id AND delivery_id=$delivery_id");
    } else {
        // Insert new record
        $conn->query("INSERT INTO rider_locations
                      (rider_id, delivery_id, latitude, longitude, speed_kmh)
                      VALUES ($rider_id, $delivery_id, $lat, $lng, $speed)");
    }

    // Get delivery info to calculate remaining distance
    $del = $conn->query("SELECT * FROM deliveries WHERE id=$delivery_id")->fetch_assoc();
    if ($del) {
        $remaining_km  = calcDistance($lat, $lng, $del['dropoff_lat'], $del['dropoff_lng']);
        $remaining_eta = $speed > 0 ? round(($remaining_km / $speed) * 60) : round(($remaining_km / 25) * 60);

        // Update ETA in deliveries table
        $conn->query("UPDATE deliveries SET eta_minutes=$remaining_eta WHERE id=$delivery_id");

        sendResponse(true, 'Location updated.', [
            'remaining_km'  => $remaining_km,
            'remaining_eta' => $remaining_eta
        ]);
    }

    sendResponse(true, 'Location updated.');
}

// ══════════════════════════════════════════════════
// ACTION 2: Get LIVE rider location (for NGO/Donor)
// Called every 10 seconds to show rider on map
// ══════════════════════════════════════════════════
if ($action === 'get_rider_location') {
    $delivery_id = intval($_REQUEST['delivery_id'] ?? 0);

    if (!$delivery_id) {
        sendResponse(false, 'delivery_id is required.');
    }

    $result = $conn->query("
        SELECT rl.latitude, rl.longitude, rl.speed_kmh, rl.updated_at,
               d.status, d.eta_minutes, d.distance_km,
               d.pickup_lat, d.pickup_lng, d.dropoff_lat, d.dropoff_lng,
               d.pickup_address, d.dropoff_address,
               u.name AS rider_name, u.phone AS rider_phone
        FROM deliveries d
        LEFT JOIN rider_locations rl ON rl.delivery_id = d.id
        LEFT JOIN users u            ON d.rider_id = u.id
        WHERE d.id = $delivery_id
        LIMIT 1
    ");

    if ($result->num_rows === 0) {
        sendResponse(false, 'Delivery not found.');
    }

    $loc = $result->fetch_assoc();

    $remaining_km = null;
    if ($loc['latitude'] !== null && $loc['longitude'] !== null) {
        $remaining_km = calcDistance(
            floatval($loc['latitude']), floatval($loc['longitude']),
            floatval($loc['dropoff_lat']), floatval($loc['dropoff_lng'])
        );
    }

    sendResponse(true, 'Live location fetched.', [
        'rider' => $loc['rider_name'] ? [
            'name'  => $loc['rider_name'],
            'phone' => $loc['rider_phone'],
            'lat'   => $loc['latitude'] !== null ? floatval($loc['latitude']) : null,
            'lng'   => $loc['longitude'] !== null ? floatval($loc['longitude']) : null,
            'speed' => $loc['speed_kmh'] !== null ? floatval($loc['speed_kmh']) : null,
            'last_updated' => $loc['updated_at']
        ] : null,
        'delivery' => [
            'status'       => $loc['status'],
            'eta_minutes'  => $loc['eta_minutes'] !== null ? intval($loc['eta_minutes']) : null,
            'distance_km'  => $loc['distance_km'] !== null ? floatval($loc['distance_km']) : null,
            'remaining_km' => $remaining_km,
        ],
        'pickup'  => ['lat' => floatval($loc['pickup_lat']),  'lng' => floatval($loc['pickup_lng']),  'address' => $loc['pickup_address']],
        'dropoff' => ['lat' => floatval($loc['dropoff_lat']), 'lng' => floatval($loc['dropoff_lng']), 'address' => $loc['dropoff_address']],
    ]);
}

// ══════════════════════════════════════════════════
// ACTION 3: Update delivery STATUS
// picked_up → in_transit → delivered
// ══════════════════════════════════════════════════
if ($action === 'update_status') {
    requireRole('delivery');

    $rider_id    = intval($_SESSION['user_id']);
    $delivery_id = intval($_POST['delivery_id'] ?? 0);
    $new_status  = clean($conn, $_POST['status'] ?? '');
    $allowed     = ['picked_up', 'in_transit', 'delivered'];

    if (!$delivery_id || !in_array($new_status, $allowed)) {
        sendResponse(false, 'Invalid delivery ID or status.');
    }

    $conn->query("UPDATE deliveries SET status='$new_status' WHERE id=$delivery_id AND rider_id=$rider_id");

    // If delivered — finalize everything
    if ($new_status === 'delivered') {
        $conn->query("UPDATE deliveries SET confirmed_at=NOW() WHERE id=$delivery_id");

        // Get info for notifications
        $info = $conn->query("
            SELECT dn.donor_id, dn.food_name, c.ngo_id
            FROM deliveries dl
            JOIN donations dn ON dl.donation_id = dn.id
            JOIN claims    c  ON c.donation_id  = dn.id
            WHERE dl.id = $delivery_id LIMIT 1
        ")->fetch_assoc();

        if ($info) {
            $conn->query("UPDATE donations SET status='delivered' WHERE id=(SELECT donation_id FROM deliveries WHERE id=$delivery_id)");
            $msg = "🎉 '{$info['food_name']}' has been successfully delivered!";
            notifyUser($conn, $info['donor_id'], $msg, 'delivery');
            notifyUser($conn, $info['ngo_id'],   $msg, 'delivery');
        }
    } else {
        // Update donation status to match
        $don_status = $new_status === 'picked_up' ? 'picked_up' : 'in_transit';
        $conn->query("UPDATE donations SET status='$don_status'
                      WHERE id=(SELECT donation_id FROM deliveries WHERE id=$delivery_id)");
    }

    sendResponse(true, "Status updated to: $new_status");
}

// ══════════════════════════════════════════════════
// ACTION 4: Assign rider to a delivery
// ══════════════════════════════════════════════════
if ($action === 'assign_rider') {
    requireRole('delivery');

    $rider_id    = intval($_SESSION['user_id']);
    $delivery_id = intval($_POST['delivery_id'] ?? 0);

    if (!$delivery_id) {
        sendResponse(false, 'delivery_id required.');
    }

    $conn->query("UPDATE deliveries SET rider_id=$rider_id WHERE id=$delivery_id AND rider_id IS NULL");

    if ($conn->affected_rows > 0) {
        sendResponse(true, 'Delivery assigned to you!', ['delivery_id' => $delivery_id]);
    } else {
        sendResponse(false, 'Delivery already assigned or not found.');
    }
}

// ══════════════════════════════════════════════════
// ACTION 5: Get all active deliveries for rider
// ══════════════════════════════════════════════════
if ($action === 'get_my_deliveries') {
    requireRole('delivery');
    $rider_id = intval($_SESSION['user_id']);

    $result = $conn->query("
        SELECT dl.*, dn.food_name, dn.portions, dn.category,
               u.name AS donor_name, u.phone AS donor_phone
        FROM deliveries dl
        JOIN donations dn ON dl.donation_id = dn.id
        JOIN users u      ON dn.donor_id    = u.id
        WHERE dl.rider_id = $rider_id
        ORDER BY dl.created_at DESC
    ");

    $rows = [];
    while ($r = $result->fetch_assoc()) $rows[] = $r;

    sendResponse(true, 'Deliveries fetched.', $rows);
}

// ══════════════════════════════════════════════════
// ACTION 6: Get available donations (NGO feed)
// ══════════════════════════════════════════════════
if ($action === 'get_donations') {
    $category = clean($conn, $_REQUEST['category'] ?? 'all');
    $where    = $category !== 'all' ? "AND dn.category='$category'" : '';

    $result = $conn->query("
        SELECT dn.*, u.name AS donor_name, u.phone AS donor_phone
        FROM donations dn
        JOIN users u ON dn.donor_id = u.id
        WHERE dn.status = 'available'
          AND dn.expiry_time > NOW()
          $where
        ORDER BY dn.created_at DESC
    ");

    $rows = [];
    while ($r = $result->fetch_assoc()) $rows[] = $r;

    sendResponse(true, 'Donations fetched.', $rows);
}

// ══════════════════════════════════════════════════
// ACTION 7: Get notifications
// ══════════════════════════════════════════════════
if ($action === 'get_notifications') {
    $uid    = intval($_SESSION['user_id']);
    $result = $conn->query("SELECT * FROM notifications
                             WHERE user_id=$uid ORDER BY created_at DESC LIMIT 25");
    $rows = [];
    while ($r = $result->fetch_assoc()) $rows[] = $r;

    $conn->query("UPDATE notifications SET is_read=1 WHERE user_id=$uid");

    sendResponse(true, 'Notifications fetched.', $rows);
}

// ══════════════════════════════════════════════════
// ACTION 8: Get donations for current Donor
// ══════════════════════════════════════════════════
if ($action === 'get_donor_donations') {
    requireRole('donor');
    $donor_id = intval($_SESSION['user_id']);
    $result = $conn->query("
        SELECT dn.*, dl.status AS delivery_status, dl.eta_minutes, dl.distance_km, dl.id AS delivery_id, dl.dropoff_address,
               u.name AS rider_name, u.phone AS rider_phone,
               u_ngo.name AS ngo_name, u_ngo.phone AS ngo_phone
        FROM donations dn
        LEFT JOIN deliveries dl ON dl.donation_id = dn.id
        LEFT JOIN claims c      ON c.donation_id = dn.id
        LEFT JOIN users u_ngo   ON c.ngo_id = u_ngo.id
        LEFT JOIN users u       ON dl.rider_id = u.id
        WHERE dn.donor_id = $donor_id
        ORDER BY dn.created_at DESC
    ");
    $rows = [];
    while ($r = $result->fetch_assoc()) $rows[] = $r;

    sendResponse(true, 'Donor donations fetched.', $rows);
}

// ══════════════════════════════════════════════════
// ACTION 9: Get claims for current NGO
// ══════════════════════════════════════════════════
if ($action === 'get_ngo_claims') {
    requireRole('ngo');
    $ngo_id = intval($_SESSION['user_id']);
    $result = $conn->query("
        SELECT c.id AS claim_id, c.claimed_at, dn.food_name, dn.portions, dn.pickup_address,
               u.name AS donor_name, u.phone AS donor_phone,
               dl.status AS delivery_status, dl.distance_km, dl.eta_minutes, dl.id AS delivery_id,
               r.name AS rider_name, r.phone AS rider_phone
        FROM claims c
        JOIN donations dn ON c.donation_id = dn.id
        JOIN users u      ON dn.donor_id = u.id
        LEFT JOIN deliveries dl ON dl.donation_id = dn.id
        LEFT JOIN users r      ON dl.rider_id = r.id
        WHERE c.ngo_id = $ngo_id
        ORDER BY c.claimed_at DESC
    ");
    $rows = [];
    while ($r = $result->fetch_assoc()) $rows[] = $r;

    sendResponse(true, 'NGO claims fetched.', $rows);
}

// ══════════════════════════════════════════════════
// ACTION 10: Get unassigned deliveries (available jobs for riders)
// ══════════════════════════════════════════════════
if ($action === 'get_unassigned_deliveries') {
    requireRole('delivery');
    $result = $conn->query("
        SELECT dl.*, dn.food_name, dn.portions, dn.category,
               u.name AS donor_name, u.phone AS donor_phone
        FROM deliveries dl
        JOIN donations dn ON dl.donation_id = dn.id
        JOIN users u      ON dn.donor_id = u.id
        WHERE dl.rider_id IS NULL AND dl.status = 'assigned'
        ORDER BY dl.created_at DESC
    ");
    $rows = [];
    while ($r = $result->fetch_assoc()) $rows[] = $r;

    sendResponse(true, 'Unassigned deliveries fetched.', $rows);
}

// ══════════════════════════════════════════════════
// ACTION 11: Get statistics for current user role
// ══════════════════════════════════════════════════
if ($action === 'get_stats') {
    $uid  = intval($_SESSION['user_id']);
    $role = $_SESSION['user_role'];
    $stats = [];

    if ($role === 'donor') {
        $total     = $conn->query("SELECT COUNT(*) AS cnt FROM donations WHERE donor_id=$uid")->fetch_assoc()['cnt'];
        $claimed   = $conn->query("SELECT COUNT(*) AS cnt FROM donations WHERE donor_id=$uid AND status IN ('claimed','picked_up','in_transit')")->fetch_assoc()['cnt'];
        $delivered = $conn->query("SELECT COUNT(*) AS cnt FROM donations WHERE donor_id=$uid AND status='delivered'")->fetch_assoc()['cnt'];
        $portions  = $conn->query("SELECT SUM(portions) AS pts FROM donations WHERE donor_id=$uid AND status='delivered'")->fetch_assoc()['pts'] ?? 0;
        $stats = [
            'total_donations'   => intval($total),
            'claimed_donations' => intval($claimed),
            'delivered_donations'=> intval($delivered),
            'people_fed'        => intval($portions) * 25
        ];
    } elseif ($role === 'ngo') {
        $total     = $conn->query("SELECT COUNT(*) AS cnt FROM claims WHERE ngo_id=$uid")->fetch_assoc()['cnt'];
        $delivered = $conn->query("SELECT COUNT(c.id) AS cnt FROM claims c JOIN donations d ON c.donation_id = d.id WHERE c.ngo_id=$uid AND d.status='delivered'")->fetch_assoc()['cnt'];
        $portions  = $conn->query("SELECT SUM(d.portions) AS pts FROM claims c JOIN donations d ON c.donation_id = d.id WHERE c.ngo_id=$uid AND d.status='delivered'")->fetch_assoc()['pts'] ?? 0;
        $donors    = $conn->query("SELECT COUNT(DISTINCT d.donor_id) AS cnt FROM claims c JOIN donations d ON c.donation_id = d.id WHERE c.ngo_id=$uid")->fetch_assoc()['cnt'];
        $stats = [
            'total_claims'     => intval($total),
            'delivered_claims' => intval($delivered),
            'people_fed'       => intval($portions) * 25,
            'donor_partners'   => intval($donors)
        ];
    } elseif ($role === 'delivery') {
        $total     = $conn->query("SELECT COUNT(*) AS cnt FROM deliveries WHERE rider_id=$uid")->fetch_assoc()['cnt'];
        $completed = $conn->query("SELECT COUNT(*) AS cnt FROM deliveries WHERE rider_id=$uid AND status='delivered'")->fetch_assoc()['cnt'];
        $progress  = $conn->query("SELECT COUNT(*) AS cnt FROM deliveries WHERE rider_id=$uid AND status IN ('assigned','picked_up','in_transit')")->fetch_assoc()['cnt'];
        $portions  = $conn->query("SELECT SUM(dn.portions) AS pts FROM deliveries dl JOIN donations dn ON dl.donation_id = dn.id WHERE dl.rider_id=$uid AND dl.status='delivered'")->fetch_assoc()['pts'] ?? 0;
        $stats = [
            'total_deliveries' => intval($total),
            'completed_today'  => intval($completed),
            'in_progress'      => intval($progress),
            'people_helped'    => intval($portions) * 25
        ];
    }

    sendResponse(true, 'Stats fetched.', $stats);
}

sendResponse(false, 'Unknown action.');
?>
