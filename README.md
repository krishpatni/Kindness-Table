# The Kindness Table — Food Waste Management & Redistribution System

A real-time, multi-role web platform connecting surplus food donors (hotels, restaurants, caterers, and individuals) with verified NGOs and volunteer delivery riders using live GPS tracking.

## Key Features

- **Donor Portal (`pages/donor-dashboard.html`)**: Publish surplus food listings with category (`veg` / `nonveg` / `mixed`), portion counts, expiry countdown, pickup location, and food photo.
- **NGO Hub (`pages/ngo-dashboard.html`)**: Real-time broadcast feed of nearby available food donations with one-click claiming and shelter tracking.
- **Delivery Partner Dashboard (`pages/delivery-dashboard.html`)**: Live pickup/drop-off dispatch, interactive map routing, and GPS location updates.
- **Admin Operations Hub (`pages/admin-dashboard.html`)**: Central oversight across stakeholders, active deliveries, and platform impact metrics.
- **Role-Based Access & Google Sign-In**: Secure session authentication with BCrypt password hashing and Google OAuth 2.0 integration (`php/google_login.php`).

## Tech Stack

- **Backend**: PHP 8, MySQL (InnoDB relational schema)
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Maps & GPS**: Leaflet / OpenStreetMap & Nominatim (with optional Google Maps API support)
- **Authentication**: Session RBAC + Google Identity Services (OAuth 2.0)

## Local Setup (XAMPP)

1. Clone or copy this repository into your XAMPP `htdocs` directory (e.g., `C:\xampp\htdocs\kindness-table`).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) and import `database/kindness_table_v2.sql`.
4. Copy `php/config.example.php` to `php/config.php` and update database / Google Client ID values if needed.
5. Open `http://localhost/kindness-table/` in your browser.

## Project Structure

```text
kindness-table/
├── index.html                  # Public landing page & auth modal
├── pages/                      # Role dashboards (Donor, NGO, Delivery, Admin)
├── php/                        # Backend REST endpoints & DB config template
├── database/
│   └── kindness_table_v2.sql   # MySQL schema
├── assets/                     # Icons, logos, webmanifest
└── screenshots/                # Application UI previews
```

## Team

- **Krish Patni** — Full-Stack Lead & System Architect
- **Rudra Goswami** — Frontend & UI Integration
- **Manush Shah** — Quality Assurance & Testing
- **Rudra Patel** — Database Administration & Documentation

*Parul Institute of Engineering and Technology, Parul University*
