<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/db.php';

echo "<h2>Login Debug Information</h2>";

// Check if admin_users table exists
$db = new Database();
$tables = $db->fetchAll("SHOW TABLES LIKE 'admin_users'");
echo "Table exists: " . (count($tables) > 0 ? "YES" : "NO") . "<br><br>";

// Check table structure
echo "<h3>Table Structure:</h3>";
try {
    $structure = $db->fetchAll("DESCRIBE admin_users");
    echo "<pre>";
    print_r($structure);
    echo "</pre>";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "<br>";
}

// Check if admin user exists
echo "<h3>Admin Users in Database:</h3>";
try {
    $users = $db->fetchAll("SELECT id, username, email, role, LENGTH(password) as pass_length, 
                           LEFT(password, 10) as pass_preview FROM admin_users");
    if (count($users) > 0) {
        echo "<pre>";
        print_r($users);
        echo "</pre>";
        
        // Show first user's password format
        echo "<h4>Password Analysis for first user:</h4>";
        $firstUser = $users[0];
        $password = $db->fetch("SELECT password FROM admin_users WHERE id = ?", [$firstUser['id']]);
        echo "Full password hash: " . htmlspecialchars($password['password']) . "<br>";
        echo "Starts with $2y$: " . (strpos($password['password'], '$2y$') === 0 ? "YES" : "NO") . "<br>";
        echo "Is MD5 (32 chars): " . (strlen($password['password']) === 32 ? "YES" : "NO") . "<br>";
        
        // Test password verification
        echo "<h4>Testing password 'admin123':</h4>";
        if (strpos($password['password'], '$2y$') === 0) {
            echo "Using bcrypt verification...<br>";
            $valid = password_verify('admin123', $password['password']);
            echo "Password matches: " . ($valid ? "YES" : "NO") . "<br>";
        } elseif (strlen($password['password']) === 32) {
            echo "Using MD5 verification...<br>";
            $valid = (md5('admin123') === $password['password']);
            echo "Password matches: " . ($valid ? "YES" : "NO") . "<br>";
        }
    } else {
        echo "No users found in admin_users table.<br>";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "<br>";
}

// Test the adminLogin function directly
echo "<h3>Testing adminLogin function:</h3>";
require_once '../includes/auth.php';

$result = adminLogin('admin', 'admin123');
echo "<pre>";
print_r($result);
echo "</pre>";

// Show session info
echo "<h3>Session Information:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";
?>