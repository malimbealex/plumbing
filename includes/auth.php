<?php
//session_start();
require_once 'db.php';
require_once 'functions.php';

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * Require admin login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ../admin/index.php');
        exit;
    }
}

/**
 * Admin login function with better debugging
 */
function adminLogin($username, $password) {
    $db = new Database();
    
    error_log("Login attempt for username: " . $username);
    
    try {
        // First, try to find the user
        $admin = $db->fetch("SELECT * FROM admin_users WHERE username = ? OR email = ?", [$username, $username]);
        
        if (!$admin) {
            error_log("User not found: " . $username);
            return ['success' => false, 'message' => 'Invalid username or password'];
        }
        
        error_log("User found: " . $admin['username']);
        error_log("Password in DB: " . substr($admin['password'], 0, 20) . "...");
        error_log("Password length: " . strlen($admin['password']));
        
        // Check password - try bcrypt first, then MD5 for backward compatibility
        $passwordValid = false;
        
        // If password starts with $2y$ (bcrypt)
        if (strpos($admin['password'], '$2y$') === 0) {
            error_log("Using bcrypt verification");
            $passwordValid = password_verify($password, $admin['password']);
            error_log("Bcrypt verification result: " . ($passwordValid ? "TRUE" : "FALSE"));
        } 
        // If password is MD5 (32 chars hex)
        else if (strlen($admin['password']) === 32 && ctype_xdigit($admin['password'])) {
            error_log("Using MD5 verification");
            $md5Password = md5($password);
            error_log("MD5 of input: " . $md5Password);
            error_log("MD5 in DB: " . $admin['password']);
            $passwordValid = ($md5Password === $admin['password']);
            error_log("MD5 verification result: " . ($passwordValid ? "TRUE" : "FALSE"));
            
            // If MD5 password is valid, upgrade to bcrypt
            if ($passwordValid) {
                error_log("Upgrading MD5 to bcrypt");
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $db->update('admin_users', 
                    ['password' => $hashedPassword], 
                    'id = ?', 
                    [$admin['id']]
                );
            }
        } else {
            error_log("Unknown password format. Length: " . strlen($admin['password']));
            error_log("Password preview: " . substr($admin['password'], 0, 50));
        }
        
        if ($passwordValid) {
            // Update last login
            $db->update('admin_users', 
                ['last_login' => date('Y-m-d H:i:s')], 
                'id = ?', 
                [$admin['id']]
            );
            
            // Set session variables
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['admin_name'] = $admin['full_name'] ?? $admin['username'];
            $_SESSION['admin_role'] = $admin['role'] ?? 'manager';
            $_SESSION['last_login'] = $admin['last_login'] ?? date('Y-m-d H:i:s');
            
            error_log("Login successful for user: " . $admin['username']);
            
            return ['success' => true, 'message' => 'Login successful'];
        }
        
        error_log("Password invalid for user: " . $admin['username']);
        return ['success' => false, 'message' => 'Invalid username or password'];
        
    } catch (Exception $e) {
        error_log('Admin login error: ' . $e->getMessage());
        error_log('Stack trace: ' . $e->getTraceAsString());
        return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
    }
}

// ... rest of your auth.php functions remain the same ...
?>


<?php
session_start();
require_once 'db.php';
require_once 'functions.php';

/**
 * Admin logout function
 */
function adminLogout() {
    // Log activity before destroying session
    if (isset($_SESSION['admin_username'])) {
        logActivity('logout', "Admin logged out");
    }
    
    // Clear all session variables
    $_SESSION = array();
    
    // Destroy the session
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    session_destroy();
    return true;
}

// ... rest of your auth.php code ...
?>