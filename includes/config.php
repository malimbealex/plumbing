<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'plumbing_db');

// Site Configuration
define('SITE_URL', 'http://localhost/plumbing');
define('SITE_NAME', 'ProFlow Plumbing');
define('SITE_EMAIL', 'info@proflowplumbing.com');
define('ADMIN_EMAIL', 'admin@proflowplumbing.com');

// WhatsApp Configuration
define('WHATSAPP_NUMBER', '+256704496025');
define('WHATSAPP_API_KEY', ''); // Leave empty for now
define('WHATSAPP_API_URL', 'https://api.whatsapp.com/send');

// SMS Configuration (optional)
define('SMS_USERNAME', '');
define('SMS_API_KEY', '');
define('SMS_SENDER_ID', 'PROFLOW');
define('SMS_ENABLED', false);

// File Upload Configuration
define('UPLOAD_PATH', $_SERVER['DOCUMENT_ROOT'] . '/plumbing/uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif']);

// Timezone
date_default_timezone_set('Africa/Kampala');

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>sssssss