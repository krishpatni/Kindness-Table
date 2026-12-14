<div align="center">

<img src="assets/logo-full.png" alt="The Kindness Table Logo" width="280" />

# The Kindness Table — Food Waste Management & Redistribution System

**A real-time, multi-role web platform connecting surplus food donors with verified NGOs and volunteer delivery riders using live GPS tracking.**

[![Live Website](https://img.shields.io/badge/Live_Demo-kindnesstable.great--site.net-2d6a4f?style=for-the-badge)](https://kindnesstable.great-site.net)
[![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-InnoDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![License: MIT](https://img.shields.io/badge/License-MIT-f4a35a?style=for-the-badge)](LICENSE)

[Explore Live Platform](https://kindnesstable.great-site.net) · [Report a Bug](https://github.com/krishpatni/Kindness-Table/issues) · [Contribute](CONTRIBUTING.md)

<br />

<img src="screenshots/fig_b1_landing_hero.png" alt="The Kindness Table Landing Page" width="90%" />

</div>

---

## Why The Kindness Table?

Every day, edible surplus food from hotels, restaurants, and banquets goes to waste while nearby shelters face food insecurity. The bottleneck isn't food scarcity—it's **coordination speed and delivery logistics**.

**The Kindness Table** solves this with a 4-role real-time workflow:

1. **List (`Available`)** — Donors register surplus meals in under 60 seconds with portions, food category (`veg` / `nonveg` / `mixed`), and an expiry window.
2. **Claim (`Claimed`)** — Verified NGOs browse a live feed of nearby donations and claim meals with atomic status locking so two shelters never double-claim the same parcel.
3. **Dispatch (`In-Transit`)** — Delivery riders pick up the donation and broadcast live GPS updates along an interactive map route.
4. **Handover (`Delivered`)** — Safe delivery confirmation closes the loop and updates platform impact statistics.

---

## Platform Preview

| Donor Portal — Surplus Food Listing | NGO Hub — Real-Time Donation Feed |
| :---: | :---: |
| <img src="screenshots/fig_b4_donor_donate.png" alt="Donor Portal" width="100%" /> | <img src="screenshots/fig_b6_ngo_feed.png" alt="NGO Feed" width="100%" /> |

| Delivery Partner — Live GPS Dispatch | Admin Hub — Operations & Impact Overview |
| :---: | :---: |
| <img src="screenshots/fig_b7_delivery_dashboard.png" alt="Delivery Dashboard" width="100%" /> | <img src="screenshots/fig_b8_admin_dashboard.png" alt="Admin Dashboard" width="100%" /> |

---

## Key Features

- **4 Dedicated Role Portals**: Separate dashboards for **Donors**, **NGOs**, **Delivery Partners**, and **Admins** (`pages/`).
- **Live Map & GPS Tracking**: Interactive Leaflet / OpenStreetMap routing and Nominatim geocoding with periodic rider location updates (`php/gps.php`), plus optional Google Maps API support.
- **Google Sign-In & RBAC**: Session-based Role-Based Access Control, BCrypt password hashing, and Google Identity Services OAuth 2.0 login (`php/google_login.php`).
- **Auto-Fallback & Schema Safety**: MySQL InnoDB relational database (`database/kindness_table_v2.sql`) with local offline fallback support (`php/mock_data.php`).

---

## Tech Stack

- **Backend**: PHP 8, MySQL (InnoDB)
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Maps & Geolocation**: Leaflet.js, OpenStreetMap, Nominatim, Haversine distance calculation
- **Authentication**: PHP Sessions + Google OAuth 2.0

---

## Local Setup (XAMPP)

1. **Clone the repository** into your XAMPP `htdocs` directory:
   ```bash
   git clone https://github.com/krishpatni/Kindness-Table.git kindness-table
   ```
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) and import `database/kindness_table_v2.sql`.
4. Copy `php/config.example.php` to `php/config.php` and update database or Google Client ID settings if needed.
5. Visit `http://localhost/kindness-table/` in your browser.

---

## Project Structure

```text
kindness-table/
├── index.html                  # Public landing page & authentication modal
├── pages/                      # Role dashboards (Donor, NGO, Delivery, Admin)
├── php/                        # Backend REST endpoints & config template
├── database/
│   └── kindness_table_v2.sql   # MySQL schema
├── assets/                     # Icons, logos, webmanifest
├── screenshots/                # Application UI previews
├── CONTRIBUTING.md             # Contribution guide
└── LICENSE                     # MIT License
```

---

## Contributing & Support

Contributions, issues, and feature requests are welcome! See [CONTRIBUTING.md](CONTRIBUTING.md) to get started.

If you find this project helpful, please consider giving it a **Star** on GitHub!

Licensed under the [MIT License](LICENSE).
