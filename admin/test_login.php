<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

echo "<h2>Direct Login Test</h2>";
$result = adminLogin('admin', 'admin123');
echo "<pre>";
print_r($result);
echo "</pre>";

echo "<h3>Session:</h3>";
print_r($_SESSION);
?>