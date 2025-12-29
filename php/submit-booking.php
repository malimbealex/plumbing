<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get form data
$name = sanitize($_POST['name'] ?? '');
$phone = sanitize($_POST['phone'] ?? '');
$email = sanitize($_POST['email'] ?? '');
$service_id = isset($_POST['service']) ? intval($_POST['service']) : 0;
$urgency = sanitize($_POST['urgency'] ?? 'normal');
$message = sanitize($_POST['message'] ?? '');
$address = sanitize($_POST['address'] ?? '');
$preferred_date = $_POST['preferred_date'] ?? null;
$preferred_time = $_POST['preferred_time'] ?? null;

// Validate required fields
if (empty($name) || empty($phone) || empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
    exit;
}

// Validate phone number
if (!isValidUgandaPhone($phone)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid Uganda phone number']);
    exit;
}

// Get service name if service_id provided
$service_name = 'General Inquiry';
if ($service_id > 0) {
    $db = new Database();
    $service = $db->fetch("SELECT title FROM services WHERE id = ?", [$service_id]);
    if ($service) {
        $service_name = $service['title'];
    }
}

// Prepare lead data
$lead_data = [
    'name' => $name,
    'phone' => $phone,
    'email' => $email,
    'service_id' => $service_id > 0 ? $service_id : null,
    'service_type' => $service_name,
    'message' => $message,
    'address' => $address,
    'urgency' => $urgency,
    'preferred_date' => $preferred_date,
    'preferred_time' => $preferred_time,
    'source' => 'website',
    'ip_address' => $_SERVER['REMOTE_ADDR'],
    'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? ''
];

try {
    // Save to database
    $lead_id = addLead($lead_data);
    
    if ($lead_id) {
        // Send email notification to admin
        $admin_email = ADMIN_EMAIL;
        $subject = "New Booking Request - " . SITE_NAME;
        
        $email_body = "
        <h2>New Booking Request Received</h2>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Phone:</strong> $phone</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Service:</strong> $service_name</p>
        <p><strong>Urgency:</strong> $urgency</p>
        <p><strong>Message:</strong> $message</p>
        <p><strong>Address:</strong> $address</p>
        <p><strong>Preferred Date:</strong> " . ($preferred_date ?: 'Not specified') . "</p>
        <p><strong>Preferred Time:</strong> " . ($preferred_time ?: 'Not specified') . "</p>
        <p><strong>Received:</strong> " . date('Y-m-d H:i:s') . "</p>
        ";
        
        sendEmail($admin_email, $subject, $email_body);
        
        // Send confirmation email to client if email provided
        if (!empty($email) && isValidEmail($email)) {
            $client_subject = "Thank you for your booking request - " . SITE_NAME;
            $client_body = "
            <h2>Thank you for contacting " . SITE_NAME . "</h2>
            <p>Dear $name,</p>
            <p>We have received your booking request for <strong>$service_name</strong>.</p>
            <p>Our team will contact you within 30 minutes to confirm your appointment.</p>
            <p><strong>Your Request Details:</strong></p>
            <ul>
                <li><strong>Service:</strong> $service_name</li>
                <li><strong>Urgency:</strong> $urgency</li>
                <li><strong>Message:</strong> $message</li>
            </ul>
            <p><strong>Need immediate assistance?</strong><br>
            Call us: " . WHATSAPP_NUMBER . "</p>
            <p>Thank you,<br>
            The " . SITE_NAME . " Team</p>
            ";
            
            sendEmail($email, $client_subject, $client_body);
        }
        
        // Create WhatsApp message
        $whatsapp_message = "🆕 *NEW BOOKING REQUEST* 🆕\n\n";
        $whatsapp_message .= "👤 *Name:* $name\n";
        $whatsapp_message .= "📞 *Phone:* $phone\n";
        $whatsapp_message .= "🔧 *Service:* $service_name\n";
        $whatsapp_message .= "🚨 *Urgency:* " . strtoupper($urgency) . "\n";
        $whatsapp_message .= "\n📝 *Message:*\n$message\n";
        
        if (!empty($address)) {
            $whatsapp_message .= "\n📍 *Address:* $address\n";
        }
        
        $whatsapp_message .= "\n⏰ *Received:* " . date('Y-m-d H:i:s') . "\n";
        $whatsapp_message .= "\n📍 *Action Required:* Please contact the client!";
        
        // Create WhatsApp URL
        $whatsapp_url = sendWhatsAppNotification($phone, $whatsapp_message);
        
        // Return success response
        echo json_encode([
            'success' => true,
            'message' => 'Thank you! We will contact you shortly.',
            'lead_id' => $lead_id,
            'whatsapp_url' => $whatsapp_url
        ]);
        
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to save your request. Please try again.']);
    }
    
} catch (Exception $e) {
    error_log('Booking submission error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again or call us directly.']);
}
?>