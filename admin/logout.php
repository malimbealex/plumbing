<?php
// logout.php
session_start();

// Check if we're in the admin directory and adjust path
if (file_exists('../includes/auth.php')) {
    require_once '../includes/auth.php';
} elseif (file_exists('includes/auth.php')) {
    require_once 'includes/auth.php';
} else {
    // If auth.php is not found, handle logout manually
    $_SESSION = array();
    
    // Destroy the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    session_destroy();
    
    // Redirect to login page
    header('Location: index.php');
    exit;
}

// Check if adminLogout function exists
if (function_exists('adminLogout')) {
    adminLogout();
} else {
    // Fallback logout if function doesn't exist
    session_destroy();
}

// Redirect to login page
header('Location: index.php');
exit;
?>