<?php
$page_title = "Contact Us - Professional Plumbers in Uganda";
$meta_description = "Contact ProFlow Plumbing for all your plumbing needs. Free estimates, 24/7 emergency service. Call +256704496025 now!";
include 'includes/header.php';

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    
    // Simple validation
    $errors = [];
    
    if (empty($name)) $errors[] = 'Name is required';
    if (empty($phone)) $errors[] = 'Phone number is required';
    if (empty($message)) $errors[] = 'Message is required';
    if (!empty($email) && !isValidEmail($email)) $errors[] = 'Invalid email address';
    
    if (empty($errors)) {
        // Save to database
        try {
            $db = new Database();
            $db->insert('leads', [
                'name' => $name,
                'phone' => $phone,
                'email' => $email,
                'service_type' => $subject,
                'message' => $message,
                'source' => 'contact_form',
                'ip_address' => $_SERVER['REMOTE_ADDR'],
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? ''
            ]);
            
            $success_message = 'Thank you for your message! We will contact you shortly.';
            
            // Send email notification
            $admin_subject = "New Contact Form Submission - " . SITE_NAME;
            $admin_body = "
            <h2>New Contact Form Submission</h2>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Subject:</strong> $subject</p>
            <p><strong>Message:</strong> $message</p>
            <p><strong>Received:</strong> " . date('Y-m-d H:i:s') . "</p>
            ";
            
            sendEmail(ADMIN_EMAIL, $admin_subject, $admin_body);
            
        } catch (Exception $e) {
            error_log('Contact form error: ' . $e->getMessage());
            $errors[] = 'An error occurred. Please try again.';
        }
    }
}
?>

    <!-- Page Header -->
    <section class="page-header py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold text-primary mb-3">Contact Us</h1>
                    <p class="lead mb-4">Get in touch with our professional plumbing team</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Info -->
    <section class="contact-info py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="contact-card text-center p-4 bg-white rounded shadow-sm h-100">
                        <div class="contact-icon bg-primary text-white rounded-circle p-3 mx-auto mb-4">
                            <i class="fas fa-phone-alt fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Call Us</h4>
                        <p class="mb-3">Available 24/7 for emergencies</p>
                        <a href="tel:<?php echo $settings['phone_number']; ?>" class="btn btn-outline-primary">
                            <i class="fas fa-phone-alt me-2"></i>
                            <?php echo formatPhoneNumber($settings['phone_number']); ?>
                        </a>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="contact-card text-center p-4 bg-white rounded shadow-sm h-100">
                        <div class="contact-icon bg-success text-white rounded-circle p-3 mx-auto mb-4">
                            <i class="fab fa-whatsapp fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">WhatsApp</h4>
                        <p class="mb-3">Chat with us for quick assistance</p>
                        <a href="https://wa.me/<?php echo $settings['whatsapp_number']; ?>" target="_blank" class="btn btn-outline-success">
                            <i class="fab fa-whatsapp me-2"></i>
                            Start Chat
                        </a>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="contact-card text-center p-4 bg-white rounded shadow-sm h-100">
                        <div class="contact-icon bg-info text-white rounded-circle p-3 mx-auto mb-4">
                            <i class="fas fa-envelope fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Email Us</h4>
                        <p class="mb-3">Send us an email for inquiries</p>
                        <a href="mailto:<?php echo $settings['email']; ?>" class="btn btn-outline-info">
                            <i class="fas fa-envelope me-2"></i>
                            <?php echo $settings['email']; ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form & Map -->
    <section class="contact-form-section py-5 bg-light">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4 p-md-5">
                            <h2 class="fw-bold mb-4">Send us a Message</h2>
                            
                            <?php if (isset($success_message)): ?>
                            <div class="alert alert-success">
                                <?php echo $success_message; ?>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                    <li><?php echo $error; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <?php endif; ?>
                            
                            <form method="POST" action="">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Your Name *</label>
                                        <input type="text" class="form-control" name="name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Phone Number *</label>
                                        <input type="tel" class="form-control" name="phone" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email Address</label>
                                        <input type="email" class="form-control" name="email">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Subject *</label>
                                        <select class="form-select" name="subject" required>
                                            <option value="">Select a subject</option>
                                            <option value="General Inquiry">General Inquiry</option>
                                            <option value="Service Quote">Service Quote</option>
                                            <option value="Emergency Service">Emergency Service</option>
                                            <option value="Complaint">Complaint</option>
                                            <option value="Feedback">Feedback</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Message *</label>
                                        <textarea class="form-control" name="message" rows="5" required></textarea>
                                    </div>
                                    <div class="col-12">
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary btn-lg">
                                                <i class="fas fa-paper-plane me-2"></i> Send Message
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body p-4">
                            <h2 class="fw-bold mb-4">Our Location</h2>
                            <div class="contact-details mb-4">
                                <div class="contact-item mb-3">
                                    <i class="fas fa-map-marker-alt text-primary me-3"></i>
                                    <span><?php echo $settings['address']; ?></span>
                                </div>
                                <div class="contact-item mb-3">
                                    <i class="fas fa-phone-alt text-primary me-3"></i>
                                    <span><?php echo formatPhoneNumber($settings['phone_number']); ?></span>
                                </div>
                                <div class="contact-item mb-3">
                                    <i class="fas fa-envelope text-primary me-3"></i>
                                    <span><?php echo $settings['email']; ?></span>
                                </div>
                                <div class="contact-item mb-3">
                                    <i class="fas fa-clock text-primary me-3"></i>
                                    <span><?php echo $settings['working_hours']; ?></span>
                                </div>
                            </div>
                            
                            <!-- Map Placeholder -->
                            <div class="map-placeholder bg-light rounded" style="height: 300px;">
                                <div class="h-100 d-flex flex-column align-items-center justify-content-center">
                                    <i class="fas fa-map-marker-alt fa-3x text-muted mb-3"></i>
                                    <p class="text-muted mb-0">Kampala, Uganda</p>
                                    <small class="text-muted">(Map integration available)</small>
                                </div>
                            </div>
                            
                            <!-- Social Media -->
                            <div class="mt-4">
                                <h5 class="fw-bold mb-3">Follow Us</h5>
                                <div class="social-links">
                                    <?php if($settings['facebook_url'] != '#'): ?>
                                    <a href="<?php echo $settings['facebook_url']; ?>" target="_blank" class="social-link">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                    <?php endif; ?>
                                    
                                    <?php if($settings['instagram_url'] != '#'): ?>
                                    <a href="<?php echo $settings['instagram_url']; ?>" target="_blank" class="social-link">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                    <?php endif; ?>
                                    
                                    <?php if($settings['twitter_url'] != '#'): ?>
                                    <a href="<?php echo $settings['twitter_url']; ?>" target="_blank" class="social-link">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Service Hours -->
    <section class="service-hours py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4 p-md-5">
                            <h2 class="fw-bold mb-4">Service Hours</h2>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="hours-card mb-4">
                                        <h5 class="fw-bold mb-3">Regular Hours</h5>
                                        <ul class="list-unstyled">
                                            <li class="mb-2 d-flex justify-content-between">
                                                <span>Monday - Friday</span>
                                                <span class="fw-bold">8:00 AM - 6:00 PM</span>
                                            </li>
                                            <li class="mb-2 d-flex justify-content-between">
                                                <span>Saturday</span>
                                                <span class="fw-bold">9:00 AM - 4:00 PM</span>
                                            </li>
                                            <li class="mb-2 d-flex justify-content-between">
                                                <span>Sunday</span>
                                                <span class="fw-bold">Emergency Only</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="hours-card mb-4">
                                        <h5 class="fw-bold mb-3">Emergency Service</h5>
                                        <p>Available 24 hours a day, 7 days a week, including holidays.</p>
                                        <div class="alert alert-danger">
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            <strong>Emergency Hotline:</strong>
                                            <a href="tel:<?php echo $settings['phone_number']; ?>" class="text-decoration-none">
                                                <?php echo formatPhoneNumber($settings['phone_number']); ?>
                                            </a>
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

<?php include 'includes/footer.php'; ?>