<?php
// ============================================
//  KINDNESS TABLE — Fix Passwords Script
//  Run this ONCE in browser:
//  http://localhost/kindness-table/php/fix_passwords.php
//  DELETE this file after running!
// ============================================

$conn = new mysqli('localhost', 'root', '', 'kindness_table_v2');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Update each user with correct bcrypt password
$users = [
    ['email' => 'hotel@grandpalace.com',   'password' => 'hotel123'],
    ['email' => 'admin@cityshelter.org',   'password' => 'ngo123'],
    ['email' => 'ravi@delivery.com',       'password' => 'delivery123'],
    ['email' => 'admin@kindnesstable.com', 'password' => 'admin123'],
];

echo "<h2>🔧 Kindness Table — Password Fix</h2>";
echo "<pre>";

foreach ($users as $user) {
    $hashed = password_hash($user['password'], PASSWORD_BCRYPT);
    $email  = $conn->real_escape_string($user['email']);
    $result = $conn->query("UPDATE users SET password='$hashed' WHERE email='$email'");

    if ($result && $conn->affected_rows > 0) {
        echo "✅ Fixed: " . $user['email'] . " → password: " . $user['password'] . "\n";
    } else {
        echo "⚠️ Not found or already fixed: " . $user['email'] . "\n";
    }
}

echo "</pre>";
echo "<h3 style='color:green'>✅ All passwords fixed! You can now login.</h3>";
echo "<p><strong>Test logins:</strong></p>";
echo "<table border='1' cellpadding='8'>";
echo "<tr><th>Email</th><th>Password</th><th>Role</th></tr>";
echo "<tr><td>hotel@grandpalace.com</td><td>hotel123</td><td>Donor</td></tr>";
echo "<tr><td>admin@cityshelter.org</td><td>ngo123</td><td>NGO</td></tr>";
echo "<tr><td>ravi@delivery.com</td><td>delivery123</td><td>Delivery</td></tr>";
echo "<tr><td>admin@kindnesstable.com</td><td>admin123</td><td>Admin</td></tr>";
echo "</table>";
echo "<br/><p style='color:red'>⚠️ DELETE this file (fix_passwords.php) after use!</p>";
echo "<br/><a href='../index.html'>→ Go to Website</a>";

$conn->close();
?>
