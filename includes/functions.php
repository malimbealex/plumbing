<?php
require_once 'db.php';

/**
 * Get all settings from database
 */
function getSettings() {
    global $db;
    
    try {
        $settings = [];
        $rows = $db->fetchAll("SELECT setting_key, setting_value FROM settings");
        
        foreach ($rows as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        
        // Set default values if not in database
        $defaults = [
            'company_name' => 'ProFlow Plumbing',
            'phone_number' => '+256704496025',
            'whatsapp_number' => '+256704496025',
            'email' => 'info@proflowplumbing.com',
            'address' => 'Kampala, Uganda',
            'working_hours' => '24/7 Emergency Service',
            'facebook_url' => '#',
            'instagram_url' => '#',
            'twitter_url' => '#',
            'whatsapp_message' => 'Hello! I need plumbing assistance. Can you help?',
            'currency' => 'UGX',
            'emergency_contact_title' => '24/7 Emergency Plumbing'
        ];
        
        foreach ($defaults as $key => $value) {
            if (!isset($settings[$key])) {
                $settings[$key] = $value;
            }
        }
        
        return $settings;
        
    } catch (Exception $e) {
        // Return defaults if database error
        error_log("Settings error: " . $e->getMessage());
        return $defaults;
    }
}

/**
 * Get all services
 */
function getServices() {
    global $db;
    
    try {
        return $db->fetchAll("SELECT * FROM services WHERE is_featured = 1 ORDER BY display_order, title");
    } catch (Exception $e) {
        error_log("Services error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get all services for services page
 */
function getAllServices() {
    global $db;
    
    try {
        return $db->fetchAll("SELECT * FROM services ORDER BY is_featured DESC, display_order, title");
    } catch (Exception $e) {
        error_log("All services error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get featured services
 */
function getFeaturedServices() {
    global $db;
    
    try {
        return $db->fetchAll("SELECT * FROM services WHERE is_featured = 1 ORDER BY display_order LIMIT 8");
    } catch (Exception $e) {
        error_log("Featured services error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get testimonials
 */
function getTestimonials() {
    global $db;
    
    try {
        return $db->fetchAll("SELECT * FROM testimonials WHERE is_approved = 1 AND is_featured = 1 ORDER BY created_at DESC LIMIT 6");
    } catch (Exception $e) {
        error_log("Testimonials error: " . $e->getMessage());
        
        // Return sample testimonials if database error
        return [
            [
                'client_name' => 'John Mugisha',
                'client_location' => 'Kampala',
                'rating' => 5,
                'content' => 'Excellent service! Fixed my burst pipe within 30 minutes. Highly recommended.',
                'service_received' => 'Emergency Pipe Repair'
            ],
            [
                'client_name' => 'Sarah Namutebi',
                'client_location' => 'Entebbe',
                'rating' => 5,
                'content' => 'Professional and reliable. Installed my new water heater perfectly.',
                'service_received' => 'Water Heater Installation'
            ],
            [
                'client_name' => 'David Ochieng',
                'client_location' => 'Wakiso',
                'rating' => 5,
                'content' => 'Quick response for my blocked drain. Fair pricing and quality work.',
                'service_received' => 'Drain Cleaning'
            ]
        ];
    }
}

/**
 * Format phone number for display
 */
function formatPhoneNumber($phone) {
    // Remove all non-numeric characters
    $phone = preg_replace('/[^0-9]/', '', $phone);
    
    // Format Uganda numbers
    if (strlen($phone) == 12 && substr($phone, 0, 3) == '256') {
        return '+256 ' . substr($phone, 3, 3) . ' ' . substr($phone, 6, 3) . ' ' . substr($phone, 9, 3);
    } elseif (strlen($phone) == 10 && substr($phone, 0, 1) == '0') {
        return '+256 ' . substr($phone, 1, 3) . ' ' . substr($phone, 4, 3) . ' ' . substr($phone, 7, 3);
    } elseif (strlen($phone) == 9) {
        return '+256 ' . substr($phone, 0, 3) . ' ' . substr($phone, 3, 3) . ' ' . substr($phone, 6, 3);
    }
    
    // Return original if can't format
    return $phone;
}

/**
 * Create URL slug from string
 */
function createSlug($string) {
    $slug = strtolower(trim($string));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    $slug = trim($slug, '-');
    
    return $slug;
}

/**
 * Upload image file
 */
function uploadImage($file, $folder = 'general') {
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Upload error: ' . $file['error']);
    }
    
    if ($file['size'] > $maxSize) {
        throw new Exception('File too large. Maximum size is 5MB.');
    }
    
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, $allowedTypes)) {
        throw new Exception('Invalid file type. Allowed: JPG, PNG, GIF, WebP');
    }
    
    // Create directory if doesn't exist
    $uploadDir = dirname(__DIR__) . "/uploads/$folder/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $filepath = $uploadDir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return $filename;
    } else {
        throw new Exception('Failed to move uploaded file.');
    }
}

/**
 * Send email
 */
function sendEmail($to, $subject, $body, $from = null) {
    if ($from === null) {
        $from = SITE_EMAIL;
    }
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: " . SITE_NAME . " <$from>" . "\r\n";
    $headers .= "Reply-To: $from" . "\r\n";
    
    return mail($to, $subject, $body, $headers);
}

/**
 * Get current page URL
 */
function currentUrl() {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
    return $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}

/**
 * Sanitize input
 */
function sanitize($input) {
    if (is_array($input)) {
        foreach ($input as $key => $value) {
            $input[$key] = sanitize($value);
        }
        return $input;
    }
    
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Validate phone number (Uganda format)
 */
function isValidUgandaPhone($phone) {
    $phone = preg_replace('/[^0-9]/', '', $phone);
    
    // Check if it's a valid Uganda mobile number
    if (strlen($phone) == 12 && substr($phone, 0, 3) == '256') {
        $prefix = substr($phone, 3, 2);
        return in_array($prefix, ['70', '71', '72', '73', '74', '75', '76', '77', '78', '79', '39']);
    } elseif (strlen($phone) == 10 && substr($phone, 0, 1) == '0') {
        $prefix = substr($phone, 1, 2);
        return in_array($prefix, ['70', '71', '72', '73', '74', '75', '76', '77', '78', '79', '39']);
    } elseif (strlen($phone) == 9) {
        $prefix = substr($phone, 0, 2);
        return in_array($prefix, ['70', '71', '72', '73', '74', '75', '76', '77', '78', '79', '39']);
    }
    
    return false;
}

/**
 * Generate random string
 */
function generateRandomString($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomString = '';
    
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, strlen($characters) - 1)];
    }
    
    return $randomString;
}

/**
 * Get service by slug
 */
function getServiceBySlug($slug) {
    global $db;
    
    try {
        return $db->fetch("SELECT * FROM services WHERE slug = ?", [$slug]);
    } catch (Exception $e) {
        error_log("Get service error: " . $e->getMessage());
        return null;
    }
}

/**
 * Add lead to database
 */
function addLead($data) {
    global $db;
    
    try {
        $leadData = [
            'name' => sanitize($data['name']),
            'phone' => sanitize($data['phone']),
            'email' => isset($data['email']) ? sanitize($data['email']) : '',
            'service_id' => isset($data['service_id']) ? intval($data['service_id']) : null,
            'service_type' => isset($data['service_type']) ? sanitize($data['service_type']) : '',
            'message' => isset($data['message']) ? sanitize($data['message']) : '',
            'address' => isset($data['address']) ? sanitize($data['address']) : '',
            'urgency' => isset($data['urgency']) ? sanitize($data['urgency']) : 'normal',
            'preferred_date' => isset($data['preferred_date']) ? $data['preferred_date'] : null,
            'preferred_time' => isset($data['preferred_time']) ? $data['preferred_time'] : null,
            'source' => isset($data['source']) ? $data['source'] : 'website',
            'status' => 'new',
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? ''
        ];
        
        return $db->insert('leads', $leadData);
        
    } catch (Exception $e) {
        error_log("Add lead error: " . $e->getMessage());
        return false;
    }
}

/**
 * Get gallery images
 */
function getGalleryImages($category = null, $limit = null) {
    global $db;
    
    try {
        $sql = "SELECT * FROM gallery WHERE is_active = 1";
        $params = [];
        
        if ($category) {
            $sql .= " AND category = ?";
            $params[] = $category;
        }
        
        $sql .= " ORDER BY display_order, created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT ?";
            $params[] = $limit;
        }
        
        return $db->fetchAll($sql, $params);
        
    } catch (Exception $e) {
        error_log("Gallery error: " . $e->getMessage());
        return [];
    }
}

/**
 * Log activity
 */
function logActivity($action, $details = '') {
    global $db;
    
    try {
        $data = [
            'user_id' => $_SESSION['admin_id'] ?? null,
            'action' => $action,
            'details' => $details,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $db->insert('activity_log', $data);
        
    } catch (Exception $e) {
        error_log("Activity log error: " . $e->getMessage());
    }
}

/**
 * Get service areas
 */
function getServiceAreas() {
    global $db;
    
    try {
        return $db->fetchAll("SELECT * FROM service_areas WHERE is_active = 1 ORDER BY area_name");
    } catch (Exception $e) {
        error_log("Service areas error: " . $e->getMessage());
        return [];
    }
}

/**
 * Check if location is in service area
 */
function checkServiceArea($latitude, $longitude) {
    $areas = getServiceAreas();
    
    foreach ($areas as $area) {
        if (isset($area['latitude']) && isset($area['longitude']) && isset($area['radius_km'])) {
            $distance = calculateDistance(
                $latitude, 
                $longitude, 
                floatval($area['latitude']), 
                floatval($area['longitude'])
            );
            
            if ($distance <= $area['radius_km']) {
                return [
                    'in_area' => true,
                    'area_name' => $area['area_name'],
                    'distance' => round($distance, 2)
                ];
            }
        }
    }
    
    return ['in_area' => false];
}

/**
 * Calculate distance between two coordinates in kilometers
 */
function calculateDistance($lat1, $lon1, $lat2, $lon2) {
    $earthRadius = 6371; // Earth's radius in kilometers
    
    $lat1 = deg2rad($lat1);
    $lon1 = deg2rad($lon1);
    $lat2 = deg2rad($lat2);
    $lon2 = deg2rad($lon2);
    
    $latDelta = $lat2 - $lat1;
    $lonDelta = $lon2 - $lon1;
    
    $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) + 
        cos($lat1) * cos($lat2) * pow(sin($lonDelta / 2), 2)));
    
    return $angle * $earthRadius;
}

/**
 * Get statistics for dashboard
 */
function getDashboardStats() {
    global $db;
    
    try {
        $today = date('Y-m-d');
        $weekStart = date('Y-m-d', strtotime('-7 days'));
        $monthStart = date('Y-m-d', strtotime('-30 days'));
        
        return [
            'total_leads' => $db->fetch("SELECT COUNT(*) as count FROM leads")['count'],
            'new_leads' => $db->fetch("SELECT COUNT(*) as count FROM leads WHERE status = 'new' AND DATE(created_at) = ?", [$today])['count'],
            'week_leads' => $db->fetch("SELECT COUNT(*) as count FROM leads WHERE created_at >= ?", [$weekStart])['count'],
            'converted_leads' => $db->fetch("SELECT COUNT(*) as count FROM leads WHERE status = 'completed'")['count'],
            'total_services' => $db->fetch("SELECT COUNT(*) as count FROM services")['count'],
            'active_services' => $db->fetch("SELECT COUNT(*) as count FROM services WHERE is_featured = 1")['count']
        ];
        
    } catch (Exception $e) {
        error_log("Dashboard stats error: " . $e->getMessage());
        return [];
    }
}

/**
 * Send WhatsApp notification
 */
function sendWhatsAppNotification($phone, $message) {
    $phone = preg_replace('/[^0-9]/', '', $phone);
    
    // Format for Uganda
    if (strlen($phone) == 9) {
        $phone = '256' . $phone;
    } elseif (strlen($phone) == 10 && substr($phone, 0, 1) == '0') {
        $phone = '256' . substr($phone, 1);
    }
    
    $encodedMessage = urlencode($message);
    $whatsappUrl = "https://api.whatsapp.com/send?phone=$phone&text=$encodedMessage";
    
    return $whatsappUrl;
}

/**
 * Get recent leads
 */
function getRecentLeads($limit = 10) {
    global $db;
    
    try {
        return $db->fetchAll("
            SELECT l.*, s.title as service_name 
            FROM leads l 
            LEFT JOIN services s ON l.service_id = s.id 
            ORDER BY l.created_at DESC 
            LIMIT ?
        ", [$limit]);
    } catch (Exception $e) {
        error_log("Recent leads error: " . $e->getMessage());
        return [];
    }
}

/**
 * Generate sitemap XML
 */
function generateSitemap() {
    global $db;
    
    $baseUrl = SITE_URL;
    $sitemap = '<?xml version="1.0" encoding="UTF-8"?>';
    $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    
    // Static pages
    $pages = ['index.php', 'about.php', 'services.php', 'contact.php', 'emergency.php', 'gallery.php', 'testimonials.php', 'area-coverage.php'];
    
    foreach ($pages as $page) {
        $url = $baseUrl . '/' . str_replace('.php', '', $page);
        $sitemap .= '<url>';
        $sitemap .= '<loc>' . htmlspecialchars($url) . '</loc>';
        $sitemap .= '<changefreq>weekly</changefreq>';
        $sitemap .= '<priority>' . ($page == 'index.php' ? '1.0' : '0.8') . '</priority>';
        $sitemap .= '</url>';
    }
    
    // Service pages
    try {
        $services = $db->fetchAll("SELECT slug FROM services WHERE is_featured = 1");
        foreach ($services as $service) {
            $url = $baseUrl . '/service-details.php?slug=' . $service['slug'];
            $sitemap .= '<url>';
            $sitemap .= '<loc>' . htmlspecialchars($url) . '</loc>';
            $sitemap .= '<changefreq>monthly</changefreq>';
            $sitemap .= '<priority>0.7</priority>';
            $sitemap .= '</url>';
        }
    } catch (Exception $e) {
        error_log("Sitemap services error: " . $e->getMessage());
    }
    
    $sitemap .= '</urlset>';
    
    return $sitemap;
}

/**
 * Get meta tags for a page
 */
function getMetaTags($page, $additional = []) {
    $defaults = [
        'index.php' => [
            'title' => 'Professional Plumbing Services in Uganda | 24/7 Emergency',
            'description' => 'Professional plumbing services in Uganda. 24/7 emergency plumbing, leak repair, water heater installation. Call +256704496025 now!',
            'keywords' => 'plumbing Uganda, emergency plumber Kampala, water heater installation, leak repair, drain cleaning'
        ],
        'services.php' => [
            'title' => 'Our Plumbing Services | Complete Plumbing Solutions',
            'description' => 'Complete plumbing services including emergency repairs, leak detection, water heater installation, drain cleaning, and more.',
            'keywords' => 'plumbing services, pipe repair, toilet installation, bathroom plumbing, kitchen plumbing'
        ],
        'emergency.php' => [
            'title' => 'Emergency Plumbing Service | 24/7 Immediate Response',
            'description' => '24/7 emergency plumbing service in Uganda. Immediate response for burst pipes, major leaks, sewage backups.',
            'keywords' => 'emergency plumber, burst pipe repair, sewage backup, 24/7 plumbing, urgent plumbing'
        ],
        'contact.php' => [
            'title' => 'Contact Us | Professional Plumbers in Uganda',
            'description' => 'Contact ProFlow Plumbing for all your plumbing needs. Free estimates, 24/7 emergency service.',
            'keywords' => 'contact plumber, plumbing estimate, plumber near me, plumbing consultation'
        ]
    ];
    
    $meta = isset($defaults[$page]) ? $defaults[$page] : $defaults['index.php'];
    
    // Merge with additional meta tags
    if (!empty($additional)) {
        $meta = array_merge($meta, $additional);
    }
    
    return $meta;
}
?>