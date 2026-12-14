-- ============================================
--  KINDNESS TABLE V2 — MySQL Database Schema
--  With GPS / Google Maps Support
--  Import this file in phpMyAdmin
-- ============================================

CREATE DATABASE IF NOT EXISTS kindness_table_v2;
USE kindness_table_v2;

-- ── USERS ──────────────────────────────────────────────
CREATE TABLE users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(150)  NOT NULL,
    email         VARCHAR(150)  NOT NULL UNIQUE,
    password      VARCHAR(255)  NOT NULL,
    role          ENUM('donor','ngo','delivery','admin') NOT NULL,
    phone         VARCHAR(20),
    address       TEXT,
    -- GPS: user's saved location
    latitude      DECIMAL(10,8) DEFAULT NULL,
    longitude     DECIMAL(11,8) DEFAULT NULL,
    profile_photo VARCHAR(255)  DEFAULT NULL,
    is_active     TINYINT(1)    DEFAULT 1,
    created_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
);

-- ── DONATIONS ──────────────────────────────────────────
CREATE TABLE donations (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    donor_id      INT           NOT NULL,
    food_name     VARCHAR(200)  NOT NULL,
    category      ENUM('veg','nonveg','mixed') NOT NULL,
    portions      INT           NOT NULL,
    description   TEXT,
    expiry_time   DATETIME      NOT NULL,
    -- GPS: exact pickup location
    pickup_address TEXT         NOT NULL,
    pickup_lat    DECIMAL(10,8) NOT NULL DEFAULT 0,
    pickup_lng    DECIMAL(11,8) NOT NULL DEFAULT 0,
    photo         VARCHAR(255)  DEFAULT NULL,
    status        ENUM('available','claimed','picked_up','in_transit','delivered','expired') DEFAULT 'available',
    created_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ── CLAIMS ─────────────────────────────────────────────
CREATE TABLE claims (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    donation_id   INT NOT NULL,
    ngo_id        INT NOT NULL,
    claimed_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status        ENUM('pending','confirmed','cancelled') DEFAULT 'confirmed',
    FOREIGN KEY (donation_id) REFERENCES donations(id) ON DELETE CASCADE,
    FOREIGN KEY (ngo_id)      REFERENCES users(id)     ON DELETE CASCADE
);

-- ── DELIVERIES (with full GPS tracking) ────────────────
CREATE TABLE deliveries (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    donation_id      INT           NOT NULL,
    rider_id         INT           DEFAULT NULL,
    -- Pickup GPS
    pickup_address   TEXT,
    pickup_lat       DECIMAL(10,8) DEFAULT NULL,
    pickup_lng       DECIMAL(11,8) DEFAULT NULL,
    -- Dropoff GPS
    dropoff_address  TEXT,
    dropoff_lat      DECIMAL(10,8) DEFAULT NULL,
    dropoff_lng      DECIMAL(11,8) DEFAULT NULL,
    -- Delivery status
    status           ENUM('assigned','picked_up','in_transit','delivered') DEFAULT 'assigned',
    -- Distance & ETA from Google Maps API
    distance_km      DECIMAL(6,2)  DEFAULT NULL,
    eta_minutes      INT           DEFAULT NULL,
    -- Confirmation
    confirmed_at     TIMESTAMP     NULL,
    created_at       TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donation_id) REFERENCES donations(id)  ON DELETE CASCADE,
    FOREIGN KEY (rider_id)    REFERENCES users(id)       ON DELETE SET NULL
);

-- ── RIDER GPS LOCATION (live tracking) ─────────────────
CREATE TABLE rider_locations (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    rider_id    INT           NOT NULL,
    delivery_id INT           NOT NULL,
    latitude    DECIMAL(10,8) NOT NULL,
    longitude   DECIMAL(11,8) NOT NULL,
    speed_kmh   DECIMAL(5,2)  DEFAULT NULL,
    updated_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (rider_id)    REFERENCES users(id)      ON DELETE CASCADE,
    FOREIGN KEY (delivery_id) REFERENCES deliveries(id) ON DELETE CASCADE
);

-- ── NOTIFICATIONS ───────────────────────────────────────
CREATE TABLE notifications (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT  NOT NULL,
    message     TEXT NOT NULL,
    type        ENUM('donation','claim','delivery','gps','system') DEFAULT 'system',
    is_read     TINYINT(1) DEFAULT 0,
    created_at  TIMESTAMP  DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ── SYSTEM SETTINGS (Impact Metrics) ───────────────────
CREATE TABLE IF NOT EXISTS system_settings (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    setting_key   VARCHAR(100) NOT NULL UNIQUE,
    setting_value VARCHAR(255) NOT NULL,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ── SAMPLE DATA ─────────────────────────────────────────
-- Vadodara, Gujarat coordinates used as sample GPS data
-- Passwords are bcrypt hashed (password_hash() compatible)
-- hotel123   = $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
-- ngo123     = $2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIXFlpBh9NnFhea
-- delivery123= $2y$10$gg8x.V7vBPCFNkkbB1jJMO3R8u7LWRRmk7LIz3lSCb5kPFpVZ5yS
-- admin123   = $2y$10$e0NRm8zJNsCkY2lQ3uFXwOEBT9a59BYKuGfJFQVBXSzWeFCkGHNIm

INSERT INTO users (name, email, password, role, phone, address, latitude, longitude) VALUES
('Grand Palace Hotel',  'hotel@grandpalace.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'donor',    '9876543210', 'MG Road, Vadodara',    22.3072, 73.1812),
('City Shelter NGO',    'admin@cityshelter.org',  '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIXFlpBh9NnFhea', 'ngo',      '9123456780', 'Alkapuri, Vadodara',   22.3217, 73.1851),
('Ravi Kumar',          'ravi@delivery.com',      '$2y$10$gg8x.V7vBPCFNkkbB1jJMO3R8u7LWRRmk7LIz3lSCb5kPFpVZ5yS', 'delivery', '9000012345', 'Fatehgunj, Vadodara',  22.3119, 73.1723),
('Admin User',          'admin@kindnesstable.com','$2y$10$e0NRm8zJNsCkY2lQ3uFXwOEBT9a59BYKuGfJFQVBXSzWeFCkGHNIm', 'admin',    '9999999999', 'Vadodara',             22.3072, 73.1812);

INSERT INTO donations (donor_id, food_name, category, portions, expiry_time, pickup_address, pickup_lat, pickup_lng, status) VALUES
(1, 'Leftover Biryani',        'nonveg', 40, DATE_ADD(NOW(), INTERVAL 2 HOUR), 'MG Road, Vadodara',      22.3072, 73.1812, 'available'),
(1, 'Veg Pulao',               'veg',    30, DATE_ADD(NOW(), INTERVAL 3 HOUR), 'MG Road, Vadodara',      22.3072, 73.1812, 'available'),
(1, 'Paneer Butter Masala',    'veg',    25, DATE_ADD(NOW(), INTERVAL 4 HOUR), 'MG Road, Vadodara',      22.3072, 73.1812, 'claimed'),
(1, 'Mixed Event Lunch Boxes', 'mixed',  80, DATE_ADD(NOW(), INTERVAL 1 HOUR), 'MG Road, Vadodara',      22.3072, 73.1812, 'in_transit');

INSERT INTO deliveries (donation_id, rider_id, pickup_address, pickup_lat, pickup_lng, dropoff_address, dropoff_lat, dropoff_lng, status, distance_km, eta_minutes) VALUES
(4, 3, 'Grand Palace Hotel, MG Road', 22.3072, 73.1812, 'City Shelter, Alkapuri', 22.3217, 73.1851, 'in_transit', 3.2, 18);

INSERT INTO rider_locations (rider_id, delivery_id, latitude, longitude) VALUES
(3, 1, 22.3140, 73.1830);

INSERT INTO system_settings (setting_key, setting_value) VALUES
('meals_redistributed', '2400'),
('gps_deliveries', '1850'),
('ngo_partners', '180'),
('co2_saved', '1200')
ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value);

INSERT INTO notifications (user_id, message, type, is_read) VALUES
(1, 'Your donation "Mixed Event Lunch Boxes" was claimed by City Shelter NGO.', 'claim', 0),
(1, 'Rider Ravi Kumar picked up your food donation from MG Road.', 'delivery', 0),
(2, '🍱 New food donation available: "Leftover Biryani" (40 portions) near MG Road.', 'donation', 0),
(2, 'Rider Ravi Kumar is in transit with "Mixed Event Lunch Boxes" (ETA: 18 mins).', 'gps', 0),
(3, '🚴 New delivery assigned: Mixed Event Lunch Boxes from MG Road to Alkapuri.', 'delivery', 0);

