<?php
require_once '../includes/config.php';
require_once '../includes/db.php';

class WhatsAppAPI {
    private $apiKey;
    private $apiUrl = 'https://api.whatsapp.com/send';
    
    public function __construct() {
        $this->apiKey = WHATSAPP_API_KEY;
    }
    
    /**
     * Send direct WhatsApp message via click-to-chat
     */
    public function sendMessage($phone, $message) {
        $phone = $this->formatPhoneNumber($phone);
        $encodedMessage = urlencode($message);
        $whatsappUrl = "{$this->apiUrl}?phone={$phone}&text={$encodedMessage}";
        
        // Queue message for tracking
        $this->queueMessage($phone, $message);
        
        return [
            'success' => true,
            'url' => $whatsappUrl,
            'phone' => $phone
        ];
    }
    
    /**
     * Send automated WhatsApp message using API
     */
    public function sendAutomatedMessage($phone, $templateName, $parameters = []) {
        $phone = $this->formatPhoneNumber($phone);
        
        // Using WhatsApp Business API
        $data = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $phone,
            'type' => 'template',
            'template' => [
                'name' => $templateName,
                'language' => ['code' => 'en'],
                'components' => []
            ]
        ];
        
        // Add parameters if provided
        if (!empty($parameters)) {
            $data['template']['components'][] = [
                'type' => 'body',
                'parameters' => array_map(function($param) {
                    return ['type' => 'text', 'text' => $param];
                }, $parameters)
            ];
        }
        
        $response = $this->makeAPIRequest($data);
        $this->logMessage($phone, $templateName, $response);
        
        return $response;
    }
    
    /**
     * Send lead notification to admin
     */
    public function sendLeadNotification($leadData) {
        $adminPhone = WHATSAPP_NUMBER;
        $message = $this->createLeadMessage($leadData);
        
        return $this->sendMessage($adminPhone, $message);
    }
    
    /**
     * Send appointment reminder
     */
    public function sendAppointmentReminder($appointmentData) {
        $phone = $appointmentData['phone'];
        $message = $this->createReminderMessage($appointmentData);
        
        return $this->sendMessage($phone, $message);
    }
    
    /**
     * Format phone number for WhatsApp
     */
    private function formatPhoneNumber($phone) {
        // Remove all non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Add country code if missing
        if (strlen($phone) == 9 && substr($phone, 0, 1) != '0') {
            $phone = '256' . $phone;
        } elseif (strlen($phone) == 10 && substr($phone, 0, 1) == '0') {
            $phone = '256' . substr($phone, 1);
        }
        
        return $phone;
    }
    
    /**
     * Create lead notification message
     */
    private function createLeadMessage($lead) {
        $message = "🆕 *NEW LEAD RECEIVED* 🆕\n\n";
        $message .= "📋 *Service:* " . ($lead['service'] ?? 'Not specified') . "\n";
        $message .= "👤 *Name:* " . $lead['name'] . "\n";
        $message .= "📞 *Phone:* " . $lead['phone'] . "\n";
        
        if (!empty($lead['email'])) {
            $message .= "📧 *Email:* " . $lead['email'] . "\n";
        }
        
        if (!empty($lead['urgency']) && $lead['urgency'] == 'emergency') {
            $message .= "🚨 *URGENCY:* EMERGENCY - NEEDS IMMEDIATE ATTENTION\n";
        }
        
        $message .= "\n📝 *Message:*\n" . ($lead['message'] ?? 'No message provided') . "\n";
        $message .= "\n⏰ *Received:* " . date('Y-m-d H:i:s') . "\n";
        $message .= "\n📍 *Action Required:* Please contact the client immediately!";
        
        return $message;
    }
    
    /**
     * Create appointment reminder message
     */
    private function createReminderMessage($appointment) {
        $message = "🔔 *APPOINTMENT REMINDER*\n\n";
        $message .= "Hello " . $appointment['name'] . ",\n\n";
        $message .= "This is a reminder for your plumbing service scheduled for:\n";
        $message .= "📅 *Date:* " . date('F j, Y', strtotime($appointment['date'])) . "\n";
        $message .= "⏰ *Time:* " . date('g:i A', strtotime($appointment['time'])) . "\n";
        $message .= "🔧 *Service:* " . $appointment['service'] . "\n\n";
        $message .= "Please ensure someone will be available at the service address.\n\n";
        $message .= "If you need to reschedule or have any questions, please reply to this message.\n\n";
        $message .= "Thank you,\n";
        $message .= "*" . SITE_NAME . "* Team";
        
        return $message;
    }
    
    /**
     * Queue message in database
     */
    private function queueMessage($phone, $message, $type = 'notification') {
        $db = new Database();
        
        $data = [
            'phone_number' => $phone,
            'message' => $message,
            'message_type' => $type,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        return $db->insert('whatsapp_queue', $data);
    }
    
    /**
     * Log message response
     */
    private function logMessage($phone, $message, $response) {
        $db = new Database();
        
        $data = [
            'phone_number' => $phone,
            'message' => substr($message, 0, 500),
            'status' => $response['success'] ? 'sent' : 'failed',
            'response_data' => json_encode($response),
            'sent_at' => date('Y-m-d H:i:s'),
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        return $db->insert('whatsapp_queue', $data);
    }
    
    /**
     * Make API request to WhatsApp Business API
     */
    private function makeAPIRequest($data) {
        $ch = curl_init();
        
        curl_setopt($ch, CURLOPT_URL, 'https://graph.facebook.com/v17.0/' . WHATSAPP_NUMBER . '/messages');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $this->apiKey,
            'Content-Type: application/json'
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        curl_close($ch);
        
        return [
            'success' => $httpCode == 200,
            'http_code' => $httpCode,
            'response' => json_decode($response, true)
        ];
    }
    
    /**
     * Process pending messages in queue
     */
    public function processQueue() {
        $db = new Database();
        $pendingMessages = $db->fetchAll(
            "SELECT * FROM whatsapp_queue WHERE status = 'pending' AND attempts < 3 ORDER BY created_at LIMIT 10"
        );
        
        foreach ($pendingMessages as $message) {
            try {
                $response = $this->sendAutomatedMessage(
                    $message['phone_number'],
                    'lead_notification',
                    []
                );
                
                $updateData = [
                    'status' => $response['success'] ? 'sent' : 'failed',
                    'response_data' => json_encode($response),
                    'sent_at' => date('Y-m-d H:i:s'),
                    'attempts' => $message['attempts'] + 1
                ];
                
                $db->update('whatsapp_queue', $updateData, 'id = ?', [$message['id']]);
                
            } catch (Exception $e) {
                // Log error and increment attempts
                $db->update('whatsapp_queue', 
                    ['attempts' => $message['attempts'] + 1], 
                    'id = ?', 
                    [$message['id']]
                );
            }
        }
    }
    
    /**
     * Get message statistics
     */
    public function getStats($period = '30days') {
        $db = new Database();
        
        switch ($period) {
            case 'today':
                $dateCondition = "DATE(created_at) = CURDATE()";
                break;
            case 'week':
                $dateCondition = "created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
                break;
            default:
                $dateCondition = "created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
        }
        
        $stats = $db->fetch("
            SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'sent' THEN 1 ELSE 0 END) as sent,
                SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) as delivered,
                SUM(CASE WHEN status = 'read' THEN 1 ELSE 0 END) as read_count,
                SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as failed
            FROM whatsapp_queue 
            WHERE {$dateCondition}
        ");
        
        return $stats;
    }
}

// Usage Example
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $whatsapp = new WhatsAppAPI();
    $response = [];
    
    switch ($_POST['action']) {
        case 'send_message':
            $response = $whatsapp->sendMessage($_POST['phone'], $_POST['message']);
            break;
            
        case 'send_lead_notification':
            $response = $whatsapp->sendLeadNotification($_POST['lead_data']);
            break;
            
        case 'get_stats':
            $response = $whatsapp->getStats($_POST['period'] ?? '30days');
            break;
            
        case 'process_queue':
            $whatsapp->processQueue();
            $response = ['success' => true, 'message' => 'Queue processed'];
            break;
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>