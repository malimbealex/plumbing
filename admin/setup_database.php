<?php
// setup_database.php
session_start();

require_once '../includes/config.php';
require_once '../includes/db.php';

$db = new Database();

echo "<h2>Database Setup</h2>";

// Create admin_users table if it doesn't exist
$sql = "CREATE TABLE IF NOT EXISTS `admin_users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) UNIQUE NOT NULL,
    `email` VARCHAR(100) UNIQUE NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(100),
    `role` ENUM('admin', 'manager') DEFAULT 'manager',
    `last_login` DATETIME NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

try {
    $db->query($sql);
    echo "✓ Table 'admin_users' created or already exists<br>";
} catch (Exception $e) {
    echo "✗ Error creating table: " . $e->getMessage() . "<br>";
}

// Check if admin exists
$admin = $db->fetch("SELECT * FROM admin_users WHERE username = 'admin' OR email = 'admin@proflow.com'");

if (!$admin) {
    echo "No admin user found. Creating default admin...<br>";
    
    // Create with MD5 password for compatibility
    $md5Password = md5('admin123');
    $adminData = [
        'username' => 'admin',
        'email' => 'admin@proflow.com',
        'password' => $md5Password,
        'full_name' => 'Administrator',
        'role' => 'admin',
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    try {
        $adminId = $db->insert('admin_users', $adminData);
        echo "✓ Default admin created with ID: $adminId<br>";
        echo "Username: admin<br>";
        echo "Password: admin123 (MD5: $md5Password)<br>";
    } catch (Exception $e) {
        echo "✗ Error creating admin: " . $e->getMessage() . "<br>";
    }
} else {
    echo "✓ Admin user already exists:<br>";
    echo "Username: " . $admin['username'] . "<br>";
    echo "Email: " . $admin['email'] . "<br>";
    echo "Password format: ";
    
    if (strpos($admin['password'], '$2y$') === 0) {
        echo "bcrypt<br>";
        echo "To test login with 'admin123', use this:<br>";
        echo "password_verify('admin123', '" . $admin['password'] . "')<br>";
    } elseif (strlen($admin['password']) === 32) {
        echo "MD5<br>";
        echo "MD5 Hash: " . $admin['password'] . "<br>";
        echo "Expected MD5 of 'admin123': " . md5('admin123') . "<br>";
        
        if (md5('admin123') === $admin['password']) {
            echo "✓ Password matches 'admin123'<br>";
        } else {
            echo "✗ Password does NOT match 'admin123'<br>";
        }
    } else {
        echo "Unknown (" . strlen($admin['password']) . " chars)<br>";
    }
}

echo "<hr>";

// Test login directly
echo "<h3>Direct Login Test:</h3>";

require_once '../includes/auth.php';

$result = adminLogin('admin', 'admin123');
echo "<pre>";
print_r($result);
echo "</pre>";

if ($result['success']) {
    echo "✓ Login successful!<br>";
    echo "Session variables set:<br>";
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";
} else {
    echo "✗ Login failed: " . $result['message'] . "<br>";
}

echo "<hr>";
echo "<h3>Next Steps:</h3>";
echo "1. Go to <a href='admin/index.php'>Login Page</a><br>";
echo "2. Try username: admin, password: admin123<br>";
echo "3. If still failing, check error logs<br>";
echo "<br><strong>Delete this file after setup!</strong>";
?>