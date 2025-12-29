<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'plumbind_db');

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Function to sanitize input data
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Function to validate phone number
function validate_phone($phone) {
    // Remove all non-digit characters
    $phone = preg_replace('/[^0-9]/', '', $phone);
    
    // Basic validation - adjust based on your country's format
    if (strlen($phone) >= 10 && strlen($phone) <= 15) {
        return $phone;
    }
    return false;
}

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Initialize variables
    $errors = [];
    
    // Sanitize and validate inputs
    $name = sanitize_input($_POST['name'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $emergency_type = sanitize_input($_POST['emergency_type'] ?? '');
    $emergency_dsc = sanitize_input($_POST['emergency_dsc'] ?? '');
    $service_address = sanitize_input($_POST['service_address'] ?? '');
    $access_instruction = sanitize_input($_POST['access_instruction'] ?? '');
    
    // Validation
    if (empty($name)) {
        $errors[] = "Name is required.";
    } elseif (strlen($name) > 100) {
        $errors[] = "Name is too long (max 100 characters).";
    }
    
    if (empty($phone)) {
        $errors[] = "Phone number is required.";
    } elseif (!validate_phone($phone)) {
        $errors[] = "Please enter a valid phone number.";
    }
    
    if (empty($emergency_type)) {
        $errors[] = "Emergency type is required.";
    }
    
    if (empty($emergency_dsc)) {
        $errors[] = "Emergency description is required.";
    }
    
    if (empty($service_address)) {
        $errors[] = "Service address is required.";
    } elseif (strlen($service_address) > 255) {
        $errors[] = "Address is too long (max 255 characters).";
    }
    
    // If no errors, proceed with database insertion
    if (empty($errors)) {
        try {
            // Create database connection
            $conn = new mysqli(localhost, root, '', plumbing_db);
            
            // Check connection
            if ($conn->connect_error) {
                throw new Exception("Connection failed: " . $conn->connect_error);
            }
            
            // Prepare SQL statement
            $stmt = $conn->prepare("INSERT INTO emergencies 
                                   (name, phone, emergency_type, emergency_dsc, service_address, access_instruction) 
                                   VALUES (?, ?, ?, ?, ?, ?)");
            
            if (!$stmt) {
                throw new Exception("Prepare failed: " . $conn->error);
            }
            
            // Bind parameters (using validated phone)
            $validated_phone = validate_phone($phone);
            $stmt->bind_param("??", 
                $name, 
                $validated_phone, 
                $emergency_type, 
                $emergency_dsc, 
                $service_address, 
                $access_instruction
            );
            
            // Execute statement
            if ($stmt->execute()) {
                // Get the last inserted ID (optional)
                $last_id = $conn->insert_id;
                
                // Close connections
                $stmt->close();
                $conn->close();
                
                // Redirect to success page
                header("Location: emergency_form.html?success=true&id=" . $last_id);
                exit();
            } else {
                throw new Exception("Execute failed: " . $stmt->error);
            }
            
        } catch (Exception $e) {
            // Log error (in production, log to file instead of displaying)
            error_log("Database error: " . $e->getMessage());
            
            // Redirect with error
            header("Location: emergency_form.html?error=true");
            exit();
        }
    } else {
        // Store errors in session to display on form page
        session_start();
        $_SESSION['errors'] = $errors;
        $_SESSION['form_data'] = $_POST;
        
        // Redirect back to form
        header("Location: emergency_form.html?error=validation");
        exit();
    }
} else {
    // If not a POST request, redirect to form
    header("Location: emergency_form.php");
    exit();
}
?>