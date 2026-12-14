<?php
error_reporting(E_ERROR | E_PARSE);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$role = $_GET['role'] ?? 'donor';
$tab = $_GET['tab'] ?? '';

if ($role === 'donor') {
    $_SESSION['user_id'] = 1;
    $_SESSION['user_name'] = 'Grand Palace Hotel';
    $_SESSION['user_role'] = 'donor';
    $_SESSION['user_email'] = 'hotel@grandpalace.com';
    ob_start();
    require 'donor-dashboard.html';
    $html = ob_get_clean();

    $inject = "
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // Immediate stat rendering
        const st1 = document.getElementById('st1'); if (st1) st1.textContent = '14';
        const st2 = document.getElementById('st2'); if (st2) st2.textContent = '5';
        const st3 = document.getElementById('st3'); if (st3) st3.textContent = '9';
        const st4 = document.getElementById('st4'); if (st4) st4.textContent = '850';
        
        // Active GPS delivery display
        const tc = document.querySelector('.gps-track-card');
        if (tc) tc.style.display = 'block';
        const riderName = document.getElementById('donorOverviewRiderName');
        if (riderName) riderName.textContent = 'Ravi Kumar';
        const eta = document.getElementById('overviewEta');
        if (eta) eta.textContent = '14 mins';
        const dist = document.getElementById('donorOverviewDist');
        if (dist) dist.textContent = '3.2 km';

        // Set user badge
        const uinfo = document.querySelector('.sb-user-info strong');
        if (uinfo) uinfo.textContent = 'Grand Palace Hotel';
        const urole = document.querySelector('.sb-user-info p');
        if (urole) urole.textContent = 'Food Donor (Verified)';
        const dlabel = document.querySelector('.donor-info-badge, #donorUserBadge');
        if (dlabel) dlabel.textContent = 'Grand Palace Hotel';
    });
    </script>
    ";
    echo str_replace('</body>', $inject . '</body>', $html);

} elseif ($role === 'ngo') {
    $_SESSION['user_id'] = 2;
    $_SESSION['user_name'] = 'City Shelter NGO';
    $_SESSION['user_role'] = 'ngo';
    $_SESSION['user_email'] = 'admin@cityshelter.org';
    ob_start();
    require 'ngo-dashboard.html';
    $html = ob_get_clean();

    $inject = "
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const s1 = document.getElementById('st1'); if (s1) s1.textContent = '28';
        const s2 = document.getElementById('st2'); if (s2) s2.textContent = '24';
        const s3 = document.getElementById('st3'); if (s3) s3.textContent = '1,650';
        const s4 = document.getElementById('st4'); if (s4) s4.textContent = '12';

        const uinfo = document.querySelector('.sb-user-info strong');
        if (uinfo) uinfo.textContent = 'City Shelter NGO';
        const urole = document.querySelector('.sb-user-info p');
        if (urole) urole.textContent = 'Verified NGO Partner';
    });
    </script>
    ";
    echo str_replace('</body>', $inject . '</body>', $html);

} elseif ($role === 'delivery') {
    $_SESSION['user_id'] = 3;
    $_SESSION['user_name'] = 'Ravi Kumar';
    $_SESSION['user_role'] = 'delivery';
    $_SESSION['user_email'] = 'ravi@delivery.com';
    ob_start();
    require 'delivery-dashboard.html';
    $html = ob_get_clean();

    $inject = "
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const s1 = document.getElementById('st1'); if (s1) s1.textContent = '45';
        const s2 = document.getElementById('st2'); if (s2) s2.textContent = '6';
        const s3 = document.getElementById('st3'); if (s3) s3.textContent = '1';
        const s4 = document.getElementById('st4'); if (s4) s4.textContent = '1,125';

        const uinfo = document.querySelector('.sb-user-info strong');
        if (uinfo) uinfo.textContent = 'Ravi Kumar';
        const urole = document.querySelector('.sb-user-info p');
        if (urole) urole.textContent = 'Express Delivery Partner';
    });
    </script>
    ";
    echo str_replace('</body>', $inject . '</body>', $html);

} elseif ($role === 'admin') {
    $_SESSION['user_id'] = 4;
    $_SESSION['user_name'] = 'Admin User';
    $_SESSION['user_role'] = 'admin';
    $_SESSION['user_email'] = 'admin@kindnesstable.com';
    ob_start();
    require 'admin-dashboard.html';
    $html = ob_get_clean();

    $inject = "
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const s1 = document.getElementById('mealsCount'); if (s1) s1.textContent = '2,400+';
        const s2 = document.getElementById('deliveriesCount'); if (s2) s2.textContent = '1,850+';
        const s3 = document.getElementById('ngosCount'); if (s3) s3.textContent = '180+';
        const s4 = document.getElementById('co2Count'); if (s4) s4.textContent = '1,200 kg';

        const uinfo = document.querySelector('.sb-user-info strong');
        if (uinfo) uinfo.textContent = 'System Administrator';
        const urole = document.querySelector('.sb-user-info p');
        if (urole) urole.textContent = 'Central Operations';
    });
    </script>
    ";
    echo str_replace('</body>', $inject . '</body>', $html);
}
