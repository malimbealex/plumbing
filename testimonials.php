<?php
$page_title = "Customer Testimonials & Reviews";
$meta_description = "Read customer testimonials and reviews for ProFlow Plumbing. See what our satisfied clients say about our plumbing services in Uganda.";
include 'includes/header.php';

$testimonials = getTestimonials();

// Handle testimonial submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_testimonial'])) {
    $name = sanitize($_POST['name'] ?? '');
    $location = sanitize($_POST['location'] ?? '');
    $rating = intval($_POST['rating'] ?? 5);
    $service = sanitize($_POST['service'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    
    $errors = [];
    
    if (empty($name)) $errors[] = 'Name is required';
    if (empty($message)) $errors[] = 'Testimonial message is required';
    if ($rating < 1 || $rating > 5) $errors[] = 'Please select a valid rating';
    
    if (empty($errors)) {
        try {
            $db = new Database();
            $db->insert('testimonials', [
                'client_name' => $name,
                'client_location' => $location,
                'rating' => $rating,
                'content' => $message,
                'service_received' => $service,
                'is_approved' => 0, // Requires admin approval
                'is_featured' => 0
            ]);
            
            $success_message = 'Thank you for your testimonial! It will be published after review.';
            
        } catch (Exception $e) {
            error_log('Testimonial submission error: ' . $e->getMessage());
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
                    <h1 class="display-4 fw-bold text-primary mb-3">Customer Testimonials</h1>
                    <p class="lead mb-4">See what our satisfied clients say about our plumbing services</p>
                    <div class="rating-overview">
                        <div class="display-1 fw-bold text-warning">4.9</div>
                        <div class="stars mb-2">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star-half-alt text-warning"></i>
                        </div>
                        <p class="text-muted">Based on 100+ customer reviews</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Grid -->
    <section class="testimonials-grid py-5">
        <div class="container">
            <div class="row g-4" id="testimonialsContainer">
                <?php if (!empty($testimonials)): ?>
                    <?php foreach ($testimonials as $testimonial): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="testimonial-card p-4 bg-white rounded shadow-sm h-100">
                            <div class="rating mb-3">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star <?php echo $i <= $testimonial['rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <p class="testimonial-text mb-4">"<?php echo $testimonial['content']; ?>"</p>
                            <div class="d-flex align-items-center">
                                <?php if($testimonial['image_url']): ?>
                                <img src="uploads/testimonials/<?php echo $testimonial['image_url']; ?>" 
                                     alt="<?php echo $testimonial['client_name']; ?>" 
                                     class="rounded-circle me-3" 
                                     width="50" 
                                     height="50">
                                <?php else: ?>
                                <div class="client-avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                     style="width: 50px; height: 50px;">
                                    <?php echo strtoupper(substr($testimonial['client_name'], 0, 1)); ?>
                                </div>
                                <?php endif; ?>
                                <div class="client-info">
                                    <h6 class="mb-1 fw-bold"><?php echo $testimonial['client_name']; ?></h6>
                                    <small class="text-muted"><?php echo $testimonial['client_location']; ?></small>
                                    <br>
                                    <small class="text-primary">Service: <?php echo $testimonial['service_received']; ?></small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Sample testimonials if database is empty -->
                    <div class="col-lg-4 col-md-6">
                        <div class="testimonial-card p-4 bg-white rounded shadow-sm h-100">
                            <div class="rating mb-3">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                            </div>
                            <p class="testimonial-text mb-4">"Excellent service! Fixed my burst pipe within 30 minutes. The plumber was professional and explained everything clearly. Highly recommended!"</p>
                            <div class="d-flex align-items-center">
                                <div class="client-avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                     style="width: 50px; height: 50px;">
                                    J
                                </div>
                                <div class="client-info">
                                    <h6 class="mb-1 fw-bold">John Mugisha</h6>
                                    <small class="text-muted">Kampala</small>
                                    <br>
                                    <small class="text-primary">Service: Emergency Pipe Repair</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-md-6">
                        <div class="testimonial-card p-4 bg-white rounded shadow-sm h-100">
                            <div class="rating mb-3">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                            </div>
                            <p class="testimonial-text mb-4">"Professional and reliable. Installed my new water heater perfectly and cleaned up after the job. The team was punctual and courteous."</p>
                            <div class="d-flex align-items-center">
                                <div class="client-avatar bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                     style="width: 50px; height: 50px;">
                                    S
                                </div>
                                <div class="client-info">
                                    <h6 class="mb-1 fw-bold">Sarah Namutebi</h6>
                                    <small class="text-muted">Entebbe</small>
                                    <br>
                                    <small class="text-primary">Service: Water Heater Installation</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-md-6">
                        <div class="testimonial-card p-4 bg-white rounded shadow-sm h-100">
                            <div class="rating mb-3">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                            </div>
                            <p class="testimonial-text mb-4">"Quick response for my blocked drain. Fair pricing and quality work. The technician used modern equipment and solved the problem efficiently."</p>
                            <div class="d-flex align-items-center">
                                <div class="client-avatar bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                     style="width: 50px; height: 50px;">
                                    D
                                </div>
                                <div class="client-info">
                                    <h6 class="mb-1 fw-bold">David Ochieng</h6>
                                    <small class="text-muted">Wakiso</small>
                                    <br>
                                    <small class="text-primary">Service: Drain Cleaning</small>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Submit Testimonial -->
    <section id="submit-review" class="submit-testimonial py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4 p-md-5">
                            <h2 class="fw-bold mb-4">Share Your Experience</h2>
                            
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
                                        <label class="form-label">Location</label>
                                        <input type="text" class="form-control" name="location" placeholder="City/Town">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Service Received *</label>
                                        <select class="form-select" name="service" required>
                                            <option value="">Select service</option>
                                            <option value="Emergency Plumbing">Emergency Plumbing</option>
                                            <option value="Leak Repair">Leak Repair</option>
                                            <option value="Water Heater Installation">Water Heater Installation</option>
                                            <option value="Drain Cleaning">Drain Cleaning</option>
                                            <option value="Toilet Repair">Toilet Repair</option>
                                            <option value="Bathroom Plumbing">Bathroom Plumbing</option>
                                            <option value="Kitchen Plumbing">Kitchen Plumbing</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Rating *</label>
                                        <div class="rating-input">
                                            <div class="d-flex">
                                                <?php for($i = 5; $i >= 1; $i--): ?>
                                                <div class="form-check me-2">
                                                    <input class="form-check-input" type="radio" name="rating" 
                                                           id="rating<?php echo $i; ?>" 
                                                           value="<?php echo $i; ?>" 
                                                           <?php echo $i == 5 ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="rating<?php echo $i; ?>">
                                                        <?php echo $i; ?> <i class="fas fa-star text-warning"></i>
                                                    </label>
                                                </div>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Your Testimonial *</label>
                                        <textarea class="form-control" name="message" rows="4" 
                                                  placeholder="Please share your experience with our plumbing service..." 
                                                  required></textarea>
                                        <small class="text-muted">Your testimonial will be published after review.</small>
                                    </div>
                                    <div class="col-12">
                                        <div class="d-grid">
                                            <button type="submit" name="submit_testimonial" class="btn btn-primary btn-lg">
                                                <i class="fas fa-star me-2"></i> Submit Testimonial
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Trust Indicators -->
    <section class="trust-indicators py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-5 fw-bold mb-5">Why Customers Trust Us</h2>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="trust-card text-center p-4">
                        <div class="trust-icon mb-3">
                            <i class="fas fa-clock fa-3x text-primary"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Quick Response</h4>
                        <p class="text-muted">Average response time of 30 minutes for emergencies</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="trust-card text-center p-4">
                        <div class="trust-icon mb-3">
                            <i class="fas fa-award fa-3x text-primary"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Quality Work</h4>
                        <p class="text-muted">Professional workmanship with guaranteed results</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="trust-card text-center p-4">
                        <div class="trust-icon mb-3">
                            <i class="fas fa-shield-alt fa-3x text-primary"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Fully Insured</h4>
                        <p class="text-muted">Protected for your peace of mind</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>