<?php
error_reporting(E_ERROR | E_PARSE);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$view = $_GET['view'] ?? 'landing_hero';

if ($view === 'landing_hero') {
    require 'index.html';
    exit;
}

if ($view === 'landing_how') {
    ob_start();
    require 'index.html';
    $html = ob_get_clean();
    $script = "<script>window.addEventListener('DOMContentLoaded', () => { setTimeout(() => { const el = document.getElementById('how'); if (el) el.scrollIntoView({ behavior: 'instant' }); }, 200); });</script>";
    echo str_replace('</body>', $script . '</body>', $html);
    exit;
}

if ($view === 'landing_auth') {
    ob_start();
    require 'index.html';
    $html = ob_get_clean();
    $script = "<script>window.addEventListener('DOMContentLoaded', () => { setTimeout(() => { if (typeof openAuthModal === 'function') openAuthModal('login'); }, 200); });</script>";
    echo str_replace('</body>', $script . '</body>', $html);
    exit;
}

if ($view === 'donor_overview') {
    $_SESSION['user_id'] = 1;
    $_SESSION['user_name'] = 'Grand Palace Hotel';
    $_SESSION['user_role'] = 'donor';
    $_SESSION['user_email'] = 'hotel@grandpalace.com';
    chdir('pages');
    ob_start();
    require 'donor-dashboard.html';
    $html = ob_get_clean();
    chdir('..');
    $script = "<script>
    window.addEventListener('DOMContentLoaded', () => {
        const s1 = document.getElementById('st1'); if (s1) s1.textContent = '14';
        const s2 = document.getElementById('st2'); if (s2) s2.textContent = '5';
        const s3 = document.getElementById('st3'); if (s3) s3.textContent = '9';
        const s4 = document.getElementById('st4'); if (s4) s4.textContent = '850';
        const tc = document.querySelector('.gps-track-card'); if (tc) tc.style.display = 'block';
        const rn = document.getElementById('donorOverviewRiderName'); if (rn) rn.textContent = 'Ravi Kumar';
        const eta = document.getElementById('overviewEta'); if (eta) eta.textContent = '14 mins';
        const dst = document.getElementById('donorOverviewDist'); if (dst) dst.textContent = '3.2 km';
        const uinfo = document.querySelector('.sb-user-info strong'); if (uinfo) uinfo.textContent = 'Grand Palace Hotel';
        const urole = document.querySelector('.sb-user-info p'); if (urole) urole.textContent = 'Food Donor (Verified)';
    });
    </script>";
    echo str_replace('</body>', $script . '</body>', $html);
    exit;
}

if ($view === 'donor_donate') {
    $_SESSION['user_id'] = 1;
    $_SESSION['user_name'] = 'Grand Palace Hotel';
    $_SESSION['user_role'] = 'donor';
    $_SESSION['user_email'] = 'hotel@grandpalace.com';
    chdir('pages');
    ob_start();
    require 'donor-dashboard.html';
    $html = ob_get_clean();
    chdir('..');
    $script = "<script>
    window.addEventListener('DOMContentLoaded', () => {
        const uinfo = document.querySelector('.sb-user-info strong'); if (uinfo) uinfo.textContent = 'Grand Palace Hotel';
        const urole = document.querySelector('.sb-user-info p'); if (urole) urole.textContent = 'Food Donor (Verified)';
        if (typeof showPage === 'function') {
            showPage('donate', null);
            document.getElementById('foodName').value = 'Fresh Vegetable Biryani & Raita';
            document.getElementById('portions').value = '45';
            document.getElementById('pickupAddress').value = 'Grand Palace Hotel, MG Road, Vadodara';
        }
    });
    </script>";
    echo str_replace('</body>', $script . '</body>', $html);
    exit;
}

if ($view === 'ngo_overview') {
    $_SESSION['user_id'] = 2;
    $_SESSION['user_name'] = 'City Shelter NGO';
    $_SESSION['user_role'] = 'ngo';
    $_SESSION['user_email'] = 'admin@cityshelter.org';
    chdir('pages');
    ob_start();
    require 'ngo-dashboard.html';
    $html = ob_get_clean();
    chdir('..');
    $script = "<script>
    window.addEventListener('DOMContentLoaded', () => {
        const s1 = document.getElementById('s1'); if (s1) s1.textContent = '14';
        const s2 = document.getElementById('s2'); if (s2) s2.textContent = '13';
        const s3 = document.getElementById('s3'); if (s3) s3.textContent = '546';
        const s4 = document.getElementById('s4'); if (s4) s4.textContent = '12';
        const uinfo = document.querySelector('.sb-user-info strong'); if (uinfo) uinfo.textContent = 'City Shelter NGO';
        const urole = document.querySelector('.sb-user-info p'); if (urole) urole.textContent = 'Verified NGO Partner';
    });
    </script>";
    echo str_replace('</body>', $script . '</body>', $html);
    exit;
}

if ($view === 'ngo_feed') {
    $_SESSION['user_id'] = 2;
    $_SESSION['user_name'] = 'City Shelter NGO';
    $_SESSION['user_role'] = 'ngo';
    $_SESSION['user_email'] = 'admin@cityshelter.org';
    chdir('pages');
    ob_start();
    require 'ngo-dashboard.html';
    $html = ob_get_clean();
    chdir('..');
    $script = "<script>
    window.addEventListener('DOMContentLoaded', () => {
        const uinfo = document.querySelector('.sb-user-info strong'); if (uinfo) uinfo.textContent = 'City Shelter NGO';
        const urole = document.querySelector('.sb-user-info p'); if (urole) urole.textContent = 'Verified NGO Partner';
        if (typeof showPage === 'function') {
            showPage('feed', null);
            feedData = [
                {id: 1, food_name: 'Leftover Biryani (Special Dum)', category: 'nonveg', portions: 40, donor_name: 'Grand Palace Hotel', pickup_address: 'MG Road, Vadodara', expiry_time: '2026-10-15 18:00:00'},
                {id: 2, food_name: 'Deluxe Veg Pulao & Raita', category: 'veg', portions: 30, donor_name: 'Sayaji Hotel', pickup_address: 'Bhimnath Bridge, Vadodara', expiry_time: '2026-10-15 19:30:00'},
                {id: 3, food_name: 'Paneer Butter Masala & Rotis', category: 'veg', portions: 25, donor_name: 'Surya Palace', pickup_address: 'Sayajigunj, Vadodara', expiry_time: '2026-10-15 20:00:00'}
            ];
            renderFeed(feedData);
        }
    });
    </script>";
    echo str_replace('</body>', $script . '</body>', $html);
    exit;
}

if ($view === 'delivery_dashboard') {
    $_SESSION['user_id'] = 3;
    $_SESSION['user_name'] = 'Ravi Kumar';
    $_SESSION['user_role'] = 'delivery';
    $_SESSION['user_email'] = 'ravi@delivery.com';
    chdir('pages');
    ob_start();
    require 'delivery-dashboard.html';
    $html = ob_get_clean();
    chdir('..');
    $script = "<script>
    window.addEventListener('DOMContentLoaded', () => {
        const s1 = document.getElementById('st1'); if (s1) s1.textContent = '10';
        const s2 = document.getElementById('st2'); if (s2) s2.textContent = '5';
        const s3 = document.getElementById('st3'); if (s3) s3.textContent = '1';
        const s4 = document.getElementById('st4'); if (s4) s4.textContent = '145';
        const uinfo = document.querySelector('.sb-user-info strong'); if (uinfo) uinfo.textContent = 'Ravi Kumar';
        const urole = document.querySelector('.sb-user-info p'); if (urole) urole.textContent = 'Express Delivery Partner';
    });
    </script>";
    echo str_replace('</body>', $script . '</body>', $html);
    exit;
}

if ($view === 'admin_dashboard') {
    $_SESSION['user_id'] = 4;
    $_SESSION['user_name'] = 'Admin User';
    $_SESSION['user_role'] = 'admin';
    $_SESSION['user_email'] = 'admin@kindnesstable.com';
    chdir('pages');
    ob_start();
    require 'admin-dashboard.html';
    $html = ob_get_clean();
    chdir('..');
    $script = "<script>
    window.addEventListener('DOMContentLoaded', () => {
        const s1 = document.getElementById('mealsCount'); if (s1) s1.textContent = '2,400+';
        const s2 = document.getElementById('deliveriesCount'); if (s2) s2.textContent = '1,850+';
        const s3 = document.getElementById('ngosCount'); if (s3) s3.textContent = '180+';
        const s4 = document.getElementById('co2Count'); if (s4) s4.textContent = '1,200 kg';
        const uinfo = document.querySelector('.sb-user-info strong'); if (uinfo) uinfo.textContent = 'Admin User';
        const urole = document.querySelector('.sb-user-info p'); if (urole) urole.textContent = 'Central Operations';
    });
    </script>";
    echo str_replace('</body>', $script . '</body>', $html);
    exit;
}
