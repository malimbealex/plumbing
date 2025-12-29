<?php
$page_title = "Emergency Plumbing Service - 24/7 Response";
$meta_description = "24/7 emergency plumbing service in Uganda. Immediate response for burst pipes, major leaks, sewage backups. Call +256704496025 now!";
include 'includes/header.php';








// Handle emergency form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $problem = $_POST['problem'] ?? '';
    $address = $_POST['address'] ?? '';
    
    // Validate
    if (empty($name) || empty($phone) || empty($problem)) {
        $error = "Please fill in all required fields";
    } else {
        // Save to database
        $db = new Database();
        $leadId = $db->insert('leads', [
            'name' => $name,
            'phone' => $phone,
            'service_type' => 'Emergency Plumbing',
            'message' => $problem,
            'address' => $address,
            'urgency' => 'emergency',
            'status' => 'new',
            'source' => 'website',
            'ip_address' => $_SERVER['REMOTE_ADDR'],
            'user_agent' => $_SERVER['HTTP_USER_AGENT']
        ]);
       
        // Send WhatsApp notification
        require_once 'php/whatsapp-api.php';
        $whatsapp = new WhatsAppAPI();
        $whatsapp->sendLeadNotification([
            'name' => $name,
            'phone' => $phone,
            'service' => 'Emergency Plumbing',
            'urgency' => 'emergency',
            'message' => $problem,
            'address' => $address
        ]);
        
        // Send SMS notification
        if (SMS_ENABLED) {
            require_once 'php/send-sms.php';
            $sms = new SMS();
            $sms->sendEmergencyNotification($phone, $name, $problem);
        }
        
        $success = true;
    }
}
?>
    
    <!-- Emergency Banner -->
    <section class="emergency-banner bg-danger text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-3">
                        <i class="fas fa-exclamation-triangle me-3"></i>
                        24/7 EMERGENCY PLUMBING SERVICE
                    </h1>
                    <p class="lead mb-4">Immediate response for burst pipes, major leaks, sewage backups, and urgent plumbing emergencies. Available round the clock.</p>
                    
                    <div class="emergency-hotline mb-4">
                        <div class="d-flex align-items-center">
                            <div class="hotline-icon bg-white text-danger rounded-circle p-3 me-3">
                                <i class="fas fa-phone-alt fa-2x"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold mb-1">Emergency Hotline</h3>
                                <div class="display-3 fw-bold">
                                    <a href="tel:<?php echo $settings['phone_number']; ?>" class="text-white text-decoration-none">
                                        <?php echo formatPhoneNumber($settings['phone_number']); ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="emergency-stat text-center p-3 bg-white bg-opacity-10 rounded">
                                <div class="stat-number display-6 fw-bold">15-30</div>
                                <div class="stat-label">Minutes Response Time</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="emergency-stat text-center p-3 bg-white bg-opacity-10 rounded">
                                <div class="stat-number display-6 fw-bold">24/7</div>
                                <div class="stat-label">Service Available</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="emergency-stat text-center p-3 bg-white bg-opacity-10 rounded">
                                <div class="stat-number display-6 fw-bold">0%</div>
                                <div class="stat-label">After Hours Surcharge</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mt-4 mt-lg-0">
                    <div class="emergency-card bg-white text-dark rounded shadow-lg p-4">
                        <h3 class="fw-bold mb-3">Need Immediate Help?</h3>
                        <div class="emergency-actions">
                            <a href="tel:<?php echo $settings['phone_number']; ?>" class="btn btn-danger btn-lg w-100 mb-3">
                                <i class="fas fa-phone-alt me-2"></i> Call Now
                            </a>
                            <a href="https://wa.me/<?php echo $settings['whatsapp_number']; ?>?text=EMERGENCY%20PLUMBING%20NEEDED%20-%20URGENT%20ASSISTANCE%20REQUIRED" 
                               class="btn btn-success btn-lg w-100 mb-3" target="_blank">
                                <i class="fab fa-whatsapp me-2"></i> WhatsApp Emergency
                            </a>
                            <button class="btn btn-warning btn-lg w-100" data-bs-toggle="collapse" data-bs-target="#emergencyForm">
                                <i class="fas fa-edit me-2"></i> Fill Emergency Form
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Emergency Form -->
    <section class="emergency-form py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="collapse <?php echo isset($error) || isset($success) ? 'show' : ''; ?>" id="emergencyForm">
                        <div class="card shadow-lg border-0">
                            <div class="card-body p-4 p-md-5">
                                <div class="text-center mb-4">
                                    <h2 class="fw-bold text-danger">Emergency Service Request</h2>
                                    <p class="text-muted">Fill this form for immediate emergency response. We'll contact you within 15 minutes.</p>
                                </div>
                                
                                <?php if(isset($error)): ?>
                                <div class="alert alert-danger"><?php echo $error; ?></div>
                                <?php endif; ?>
                                
                                <?php if(isset($success)): ?>
                                <div class="alert alert-success">
                                    <h4><i class="fas fa-check-circle me-2"></i> Emergency Request Received!</h4>
                                    <p>We have received your emergency request. Our team will contact you within 15 minutes.</p>
                                    <p class="mb-0">
                                        <strong>If this is a critical emergency, please call us directly:</strong>
                                        <a href="tel:<?php echo $settings['phone_number']; ?>" class="btn btn-danger btn-sm ms-2">
                                            <i class="fas fa-phone-alt me-1"></i> Call Now
                                        </a>
                                    </p>
                                </div>
                                <?php endif; ?>
                                
                                <form method="POST" action="emergency_form.php" id="emergencyRequestForm">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Your Name *</label>
                                            <input type="text" class="form-control" name="name" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Phone Number *</label>
                                            <input type="tel" class="form-control" name="phone" required>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Emergency Type *</label>
                                            <select class="form-select" name="emergency_type" required>
                                                <option value="">Select emergency type</option>
                                                <option value="burst_pipe">Burst Pipe / Major Leak</option>
                                                <option value="sewage_backup">Sewage Backup / Overflow</option>
                                                <option value="no_water">No Water Supply</option>
                                                <option value="gas_leak">Gas Leak (Suspected)</option>
                                                <option value="flooding">Severe Flooding</option>
                                                <option value="water_heater">Water Heater Emergency</option>
                                                <option value="other">Other Critical Emergency</option>
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Describe the Emergency *</label>
                                            <textarea class="form-control" name="emergency_dsc" rows="3" 
                                                      placeholder="Please describe the emergency in detail. Include location of the problem, when it started, and any immediate dangers..." 
                                                      required></textarea>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Service Address *</label>
                                            <input type="text" class="form-control" name="service_address" 
                                                   placeholder="Full address including nearest landmarks" required>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Access Instructions</label>
                                            <textarea class="form-control" name="access_instructions" rows="2" 
                                                      placeholder="Gate code, floor number, special instructions for access..."></textarea>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="consent_emergency" name="consent" required>
                                                <label class="form-check-label" for="consent_emergency">
                                                    I understand this is an emergency service request and authorize ProFlow Plumbing to contact me immediately using the provided phone number. Emergency service rates apply.
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="d-grid">
                                                <button type="submit" class="btn btn-danger btn-lg">
                                                    <i class="fas fa-exclamation-triangle me-2"></i> SUBMIT EMERGENCY REQUEST
                                                </button>
                                            </div>
                                            <div class="text-center mt-3">
                                                <p class="text-muted mb-0">
                                                    <i class="fas fa-info-circle me-2"></i>
                                                    For life-threatening situations involving gas leaks or electrical hazards, please also call emergency services.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                
                                <div class="mt-4 pt-4 border-top">
                                    <h5 class="fw-bold mb-3">What to Do While Waiting:</h5>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="alert alert-warning">
                                                <h6><i class="fas fa-water me-2"></i> Water Emergency</h6>
                                                <ul class="mb-0 small">
                                                    <li>Turn off main water supply</li>
                                                    <li>Move valuables away from water</li>
                                                    <li>Use buckets to contain water</li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="alert alert-danger">
                                                <h6><i class="fas fa-gas-pump me-2"></i> Gas Leak</h6>
                                                <ul class="mb-0 small">
                                                    <li>Evacuate the area immediately</li>
                                                    <li>Do not use electrical switches</li>
                                                    <li>Call emergency services first</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Common Emergencies -->
    <section class="common-emergencies py-5 bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-5 fw-bold mb-3">Common Plumbing Emergencies</h2>
                    <p class="lead">We handle all types of plumbing emergencies promptly and professionally</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="emergency-type-card p-4 bg-white rounded shadow-sm text-center h-100">
                        <div class="emergency-icon bg-danger bg-opacity-10 text-danger rounded-circle p-3 mx-auto mb-3">
                            <i class="fas fa-tint fa-2x"></i>
                        </div>
                        <h5 class="fw-bold">Burst Pipes</h5>
                        <p class="text-muted">Immediate repair for burst or leaking pipes to prevent water damage</p>
                        <div class="mt-3">
                            <span class="badge bg-danger">Emergency</span>
                            <small class="text-muted ms-2">Response: 15-30 min</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="emergency-type-card p-4 bg-white rounded shadow-sm text-center h-100">
                        <div class="emergency-icon bg-danger bg-opacity-10 text-danger rounded-circle p-3 mx-auto mb-3">
                            <i class="fas fa-toilet fa-2x"></i>
                        </div>
                        <h5 class="fw-bold">Sewage Backup</h5>
                        <p class="text-muted">Rapid response for toilet overflows and sewage system backups</p>
                        <div class="mt-3">
                            <span class="badge bg-danger">Emergency</span>
                            <small class="text-muted ms-2">Response: 30-45 min</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="emergency-type-card p-4 bg-white rounded shadow-sm text-center h-100">
                        <div class="emergency-icon bg-danger bg-opacity-10 text-danger rounded-circle p-3 mx-auto mb-3">
                            <i class="fas fa-shower fa-2x"></i>
                        </div>
                        <h5 class="fw-bold">No Water</h5>
                        <p class="text-muted">Emergency restoration of water supply to homes and businesses</p>
                        <div class="mt-3">
                            <span class="badge bg-warning">Urgent</span>
                            <small class="text-muted ms-2">Response: 1-2 hours</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="emergency-type-card p-4 bg-white rounded shadow-sm text-center h-100">
                        <div class="emergency-icon bg-danger bg-opacity-10 text-danger rounded-circle p-3 mx-auto mb-3">
                            <i class="fas fa-fire fa-2x"></i>
                        </div>
                        <h5 class="fw-bold">Water Heater</h5>
                        <p class="text-muted">Emergency repairs for leaking or malfunctioning water heaters</p>
                        <div class="mt-3">
                            <span class="badge bg-danger">Emergency</span>
                            <small class="text-muted ms-2">Response: 45-60 min</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Emergency Response Process -->
    <section class="response-process py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-5 fw-bold mb-3">Our Emergency Response Process</h2>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="process-step">
                        <div class="step-number">1</div>
                        <h4 class="fw-bold mb-3">Immediate Contact</h4>
                        <p>Call or submit emergency form. We answer 24/7 and dispatch team immediately.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="process-step">
                        <div class="step-number">2</div>
                        <h4 class="fw-bold mb-3">On-Site Assessment</h4>
                        <p>Technician arrives within 30 minutes, assesses situation, and provides solution.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="process-step">
                        <div class="step-number">3</div>
                        <h4 class="fw-bold mb-3">Rapid Resolution</h4>
                        <p>Immediate repair or temporary fix to stop damage, followed by permanent solution.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Emergency Contact Bar -->
    <div class="emergency-contact-bar bg-dark text-white py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4 class="mb-0">
                        <i class="fas fa-phone-alt me-2"></i>
                        Don't wait! Call our emergency hotline now:
                    </h4>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="tel:<?php echo $settings['phone_number']; ?>" class="btn btn-danger btn-lg">
                        <i class="fas fa-phone-alt me-2"></i>
                        <?php echo formatPhoneNumber($settings['phone_number']); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-expand form if there's an error
        <?php if(isset($error)): ?>
        document.addEventListener('DOMContentLoaded', function() {
            var collapse = new bootstrap.Collapse(document.getElementById('emergencyForm'));
            collapse.show();
        });
        <?php endif; ?>
        
        // Form submission tracking
        document.getElementById('emergencyRequestForm').addEventListener('submit', function() {
            // Track emergency submission in analytics
            if (typeof gtag !== 'undefined') {
                gtag('event', 'emergency_submission', {
                    'event_category': 'lead_generation',
                    'event_label': 'Emergency Form'
                });
            }
        });
    </script>

<?php include 'includes/footer.php'; ?>