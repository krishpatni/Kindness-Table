<?php
// Mock Data Provider for Kindness Table local testing / screenshot generation when offline
if (!isset($action)) {
    $action = $_REQUEST['action'] ?? '';
}

$mock_users = [
    ['id' => 1, 'name' => 'Grand Palace Hotel', 'email' => 'hotel@grandpalace.com', 'role' => 'donor', 'phone' => '+91 98765 43210', 'address' => 'MG Road, Vadodara', 'latitude' => 22.3072, 'longitude' => 73.1812, 'is_active' => 1, 'created_at' => '2026-03-01 10:00:00'],
    ['id' => 2, 'name' => 'City Shelter NGO', 'email' => 'admin@cityshelter.org', 'role' => 'ngo', 'phone' => '+91 91234 56780', 'address' => 'Alkapuri, Vadodara', 'latitude' => 22.3217, 'longitude' => 73.1851, 'is_active' => 1, 'created_at' => '2026-03-02 11:30:00'],
    ['id' => 3, 'name' => 'Ravi Kumar', 'email' => 'ravi@delivery.com', 'role' => 'delivery', 'phone' => '+91 90000 12345', 'address' => 'Fatehgunj, Vadodara', 'latitude' => 22.3119, 'longitude' => 73.1723, 'is_active' => 1, 'created_at' => '2026-03-03 09:15:00'],
    ['id' => 4, 'name' => 'Admin User', 'email' => 'admin@kindnesstable.com', 'role' => 'admin', 'phone' => '+91 99999 99999', 'address' => 'Vadodara Central', 'latitude' => 22.3072, 'longitude' => 73.1812, 'is_active' => 1, 'created_at' => '2026-01-01 08:00:00']
];

$mock_donations = [
    [
        'id' => 1,
        'donation_id' => 1,
        'donor_id' => 1,
        'donor_name' => 'Grand Palace Hotel',
        'donor_phone' => '+91 98765 43210',
        'food_name' => 'Leftover Biryani (Special Dum)',
        'category' => 'nonveg',
        'portions' => 40,
        'description' => 'Freshly prepared dum biryani from corporate banquet. Packed hygienically.',
        'expiry_time' => date('Y-m-d H:i:s', time() + 7200),
        'pickup_address' => 'Grand Palace Hotel, MG Road, Vadodara',
        'pickup_lat' => 22.3072,
        'pickup_lng' => 73.1812,
        'photo' => null,
        'status' => 'available',
        'created_at' => date('Y-m-d H:i:s', time() - 3600)
    ],
    [
        'id' => 2,
        'donation_id' => 2,
        'donor_id' => 1,
        'donor_name' => 'Grand Palace Hotel',
        'donor_phone' => '+91 98765 43210',
        'food_name' => 'Deluxe Veg Pulao & Raita',
        'category' => 'veg',
        'portions' => 30,
        'description' => 'Steamed fragrant basmati pulao with vegetables.',
        'expiry_time' => date('Y-m-d H:i:s', time() + 10800),
        'pickup_address' => 'Grand Palace Hotel, MG Road, Vadodara',
        'pickup_lat' => 22.3072,
        'pickup_lng' => 73.1812,
        'photo' => null,
        'status' => 'available',
        'created_at' => date('Y-m-d H:i:s', time() - 7200)
    ],
    [
        'id' => 3,
        'donation_id' => 3,
        'donor_id' => 1,
        'donor_name' => 'Grand Palace Hotel',
        'donor_phone' => '+91 98765 43210',
        'food_name' => 'Paneer Butter Masala & Rotis',
        'category' => 'veg',
        'portions' => 25,
        'description' => 'Fresh paneer curry with whole wheat rotis.',
        'expiry_time' => date('Y-m-d H:i:s', time() + 14400),
        'pickup_address' => 'Grand Palace Hotel, MG Road, Vadodara',
        'pickup_lat' => 22.3072,
        'pickup_lng' => 73.1812,
        'photo' => null,
        'status' => 'claimed',
        'created_at' => date('Y-m-d H:i:s', time() - 10800)
    ],
    [
        'id' => 4,
        'donation_id' => 4,
        'donor_id' => 1,
        'donor_name' => 'Grand Palace Hotel',
        'donor_phone' => '+91 98765 43210',
        'food_name' => 'Mixed Event Lunch Boxes',
        'category' => 'mixed',
        'portions' => 80,
        'description' => 'Complete lunch boxes containing dal, sabzi, roti, and dessert.',
        'expiry_time' => date('Y-m-d H:i:s', time() + 5400),
        'pickup_address' => 'Grand Palace Hotel, MG Road, Vadodara',
        'pickup_lat' => 22.3072,
        'pickup_lng' => 73.1812,
        'photo' => null,
        'status' => 'in_transit',
        'delivery_id' => 1,
        'rider_name' => 'Ravi Kumar',
        'rider_phone' => '+91 90000 12345',
        'ngo_name' => 'City Shelter NGO',
        'created_at' => date('Y-m-d H:i:s', time() - 14400)
    ]
];

$mock_deliveries = [
    [
        'id' => 1,
        'delivery_id' => 1,
        'donation_id' => 4,
        'rider_id' => 3,
        'food_name' => 'Mixed Event Lunch Boxes',
        'portions' => 80,
        'category' => 'mixed',
        'pickup_address' => 'Grand Palace Hotel, MG Road, Vadodara',
        'pickup_lat' => 22.3072,
        'pickup_lng' => 73.1812,
        'dropoff_address' => 'City Shelter NGO, Alkapuri, Vadodara',
        'dropoff_lat' => 22.3217,
        'dropoff_lng' => 73.1851,
        'status' => 'in_transit',
        'distance_km' => 3.2,
        'eta_minutes' => 14,
        'rider_name' => 'Ravi Kumar',
        'rider_phone' => '+91 90000 12345',
        'donor_name' => 'Grand Palace Hotel',
        'donor_phone' => '+91 98765 43210',
        'ngo_name' => 'City Shelter NGO',
        'ngo_phone' => '+91 91234 56780',
        'created_at' => date('Y-m-d H:i:s', time() - 1800)
    ]
];

if ($action === 'get_settings') {
    sendResponse(true, 'Settings fetched.', [
        'meals_redistributed' => '2400',
        'gps_deliveries' => '1850',
        'ngo_partners' => '180',
        'co2_saved' => '1200'
    ]);
}

if ($action === 'get_profile') {
    $uid = intval($_SESSION['user_id'] ?? 1);
    $user = $mock_users[0];
    foreach ($mock_users as $u) {
        if ($u['id'] === $uid) { $user = $u; break; }
    }
    sendResponse(true, 'Profile fetched.', $user);
}

if ($action === 'get_stats') {
    $role = $_SESSION['user_role'] ?? 'donor';
    if ($role === 'donor') {
        sendResponse(true, 'Stats fetched.', [
            'total_donations' => 14,
            'claimed_donations' => 5,
            'delivered_donations' => 9,
            'people_fed' => 850
        ]);
    } elseif ($role === 'ngo') {
        sendResponse(true, 'Stats fetched.', [
            'total_claims' => 28,
            'delivered_claims' => 24,
            'people_fed' => 1650,
            'donor_partners' => 12
        ]);
    } elseif ($role === 'delivery') {
        sendResponse(true, 'Stats fetched.', [
            'total_deliveries' => 45,
            'completed_today' => 6,
            'in_progress' => 1,
            'people_helped' => 1125
        ]);
    } else {
        sendResponse(true, 'Stats fetched.', [
            'meals_redistributed' => 2400,
            'active_deliveries' => 8,
            'ngo_partners' => 180,
            'co2_saved' => 1200
        ]);
    }
}

if ($action === 'get_donations') {
    // Only available donations for public / NGO feed
    $avail = array_values(array_filter($mock_donations, function($d) { return $d['status'] === 'available'; }));
    sendResponse(true, 'Available donations fetched.', $avail);
}

if ($action === 'get_donor_donations') {
    sendResponse(true, 'Donor donations fetched.', $mock_donations);
}

if ($action === 'get_ngo_claims') {
    sendResponse(true, 'NGO claims fetched.', [
        'claims' => [
            [
                'claim_id' => 1,
                'donation_id' => 4,
                'food_name' => 'Mixed Event Lunch Boxes',
                'portions' => 80,
                'category' => 'mixed',
                'donor_name' => 'Grand Palace Hotel',
                'donor_phone' => '+91 98765 43210',
                'pickup_address' => 'Grand Palace Hotel, MG Road',
                'delivery_id' => 1,
                'status' => 'in_transit',
                'delivery_status' => 'in_transit',
                'claimed_at' => date('Y-m-d H:i:s', time() - 3600),
                'rider_name' => 'Ravi Kumar',
                'rider_phone' => '+91 90000 12345',
                'eta_minutes' => 14,
                'distance_km' => 3.2
            ],
            [
                'claim_id' => 2,
                'donation_id' => 3,
                'food_name' => 'Paneer Butter Masala & Rotis',
                'portions' => 25,
                'category' => 'veg',
                'donor_name' => 'Grand Palace Hotel',
                'donor_phone' => '+91 98765 43210',
                'pickup_address' => 'Grand Palace Hotel, MG Road',
                'delivery_id' => null,
                'status' => 'confirmed',
                'delivery_status' => 'assigned',
                'claimed_at' => date('Y-m-d H:i:s', time() - 7200),
                'rider_name' => null,
                'rider_phone' => null,
                'eta_minutes' => null,
                'distance_km' => null
            ]
        ],
        'active_deliveries' => $mock_deliveries
    ]);
}

if ($action === 'get_rider_deliveries') {
    sendResponse(true, 'Deliveries fetched.', [
        'active' => $mock_deliveries,
        'history' => [
            [
                'delivery_id' => 99,
                'food_name' => 'Veg Sandwiches & Fruit Packs',
                'portions' => 50,
                'pickup_address' => 'Sayaji Hotel, Bhimnath Bridge',
                'dropoff_address' => 'Akshaya Patra Foundation, Karelibaug',
                'status' => 'delivered',
                'distance_km' => 4.5,
                'eta_minutes' => 0,
                'created_at' => date('Y-m-d H:i:s', time() - 86400)
            ]
        ]
    ]);
}

if ($action === 'get_rider_location') {
    sendResponse(true, 'Live location fetched.', [
        'rider' => [
            'name' => 'Ravi Kumar',
            'phone' => '+91 90000 12345'
        ],
        'latitude' => 22.3140,
        'longitude' => 73.1830,
        'speed_kmh' => 24.5,
        'status' => 'in_transit',
        'eta_minutes' => 14,
        'distance_km' => 3.2,
        'pickup_lat' => 22.3072,
        'pickup_lng' => 73.1812,
        'pickup_address' => 'Grand Palace Hotel, MG Road',
        'dropoff_lat' => 22.3217,
        'dropoff_lng' => 73.1851,
        'dropoff_address' => 'City Shelter NGO, Alkapuri',
        'remaining_km' => 1.8
    ]);
}

if ($action === 'get_all_users') {
    sendResponse(true, 'Users fetched.', $mock_users);
}

if ($action === 'get_all_donations') {
    sendResponse(true, 'Donations fetched.', $mock_donations);
}

if ($action === 'get_all_deliveries') {
    sendResponse(true, 'All deliveries fetched.', $mock_deliveries);
}

if ($action === 'get_notifications') {
    sendResponse(true, 'Notifications fetched.', [
        ['id' => 1, 'message' => '🚴 Rider Ravi Kumar is in transit with "Mixed Event Lunch Boxes" (ETA: 14 mins).', 'type' => 'gps', 'is_read' => 0, 'created_at' => '10 mins ago'],
        ['id' => 2, 'message' => '🍱 City Shelter NGO claimed your donation "Mixed Event Lunch Boxes".', 'type' => 'claim', 'is_read' => 0, 'created_at' => '25 mins ago'],
        ['id' => 3, 'message' => '✨ New surplus food posted: Leftover Biryani (40 portions).', 'type' => 'donation', 'is_read' => 1, 'created_at' => '1 hour ago']
    ]);
}
