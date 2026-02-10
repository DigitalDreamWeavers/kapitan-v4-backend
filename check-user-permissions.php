<?php
// Database credentials
$host = '127.0.0.1';
$port = 3306;
$db = 'kapitanph_revamped';
$user = 'root';
$pass = '';

$mysqli = new mysqli($host, $user, $pass, $db, $port);
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

echo "Connected to database\n\n";

// Get barangay profile
$barangayResult = $mysqli->query("SELECT id FROM barangay_profiles LIMIT 1");
$barangay = $barangayResult->fetch_assoc();
$barangayId = $barangay['id'];
echo "Barangay Profile ID: {$barangayId}\n\n";

// Check users table structure
$cols = $mysqli->query("SHOW COLUMNS FROM users");
echo "=== USERS TABLE COLUMNS ===\n";
while ($col = $cols->fetch_assoc()) {
    echo $col['Field'] . "\n";
}
echo "\n";

// List all users
$result = $mysqli->query("
    SELECT u.id, u.username, u.email, u.role_id, r.name as role_name
    FROM users u
    LEFT JOIN roles r ON u.role_id = r.id
    WHERE 1=1
");

echo "=== USERS AND THEIR ROLES ===\n";
while ($row = $result->fetch_assoc()) {
    echo "User ID: {$row['id']}\n";
    echo "Username: {$row['username']}\n";
    echo "Email: {$row['email']}\n";
    echo "Role: {$row['role_name']} (ID: {$row['role_id']})\n";
    
    if ($row['role_id']) {
        // Get permissions for this role
        $perms = $mysqli->query("
            SELECT p.name 
            FROM permissions p
            JOIN roles_permissions rp ON p.id = rp.permission_id
            WHERE rp.role_id = {$row['role_id']} AND p.barangay_profile_id = {$barangayId}
        ");
        
        echo "Permissions:\n";
        $hasCaseTemplate = false;
        while ($perm = $perms->fetch_assoc()) {
            echo "  - {$perm['name']}\n";
            if ($perm['name'] === 'manage barangay case templates') {
                $hasCaseTemplate = true;
            }
        }
        
        if ($row['role_name'] === 'Administrator') {
            if ($hasCaseTemplate) {
                echo "✅ Has 'manage barangay case templates'\n";
            } else {
                echo "❌ MISSING 'manage barangay case templates'!\n";
            }
        }
    }
    echo "\n";
}

$mysqli->close();
