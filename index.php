<?php
$page_title = "Professional Plumbing Services in Uganda";
$meta_description = "24/7 emergency plumbing services in Uganda. Professional leak repair, water heater installation, drain cleaning. Call +256704496025 now!";
include 'includes/header.php';

$featuredServices = getFeaturedServices();
$testimonials = getTestimonials();
?>
    
    <!-- Hero Section -->
    <section class="hero-section bg-gradient-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">Professional Plumbing Solutions in Uganda</h1>
                    <p class="lead mb-4">24/7 Emergency Plumbing Services • Licensed & Insured • Free Estimates • Same Day Service</p>
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle fa-lg text-success me-2"></i>
                            <span>15+ Years Experience</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle fa-lg text-success me-2"></i>
                            <span>Emergency Response</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle fa-lg text-success me-2"></i>
                            <span>Guaranteed Work</span>
                        </div>
                    </div>
                    <div class="hero-buttons d-flex flex-wrap gap-3">
                        <a href="tel:<?php echo $settings['phone_number']; ?>" class="btn btn-danger btn-lg px-4">
                            <i class="fas fa-phone-alt me-2"></i> Call Now
                        </a>
                        <a href="https://wa.me/<?php echo $settings['whatsapp_number']; ?>" class="btn btn-success btn-lg px-4" target="_blank">
                            <i class="fab fa-whatsapp me-2"></i> WhatsApp
                        </a>
                        <a href="#booking-form" class="btn btn-light btn-lg px-4">
                            <i class="fas fa-calendar-check me-2"></i> Book Online
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image text-center">
                        <img src="images/plumber-hero.png" alt="Professional Plumber" class="img-fluid rounded shadow-lg">
                        <div class="hero-badge bg-white text-dark p-3 rounded shadow mt-4">
                            <div class="row g-3">
                                <div class="col-4">
                                    <div class="text-center">
                                        <div class="display-6 fw-bold text-primary">24/7</div>
                                        <small>Emergency</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="text-center">
                                        <div class="display-6 fw-bold text-primary">1-3h</div>
                                        <small>Response Time</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="text-center">
                                        <div class="display-6 fw-bold text-primary">100%</div>
                                        <small>Satisfaction</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Contact Bar -->
    <section class="quick-contact py-4 bg-light">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="d-flex align-items-center">
                        <div class="contact-icon bg-primary text-white rounded-circle p-3 me-3">
                            <i class="fas fa-phone-alt fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold">Call Anytime</h6>
                            <a href="tel:<?php echo $settings['phone_number']; ?>" class="text-decoration-none">
                                <?php echo formatPhoneNumber($settings['phone_number']); ?>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="d-flex align-items-center">
                        <div class="contact-icon bg-success text-white rounded-circle p-3 me-3">
                            <i class="fab fa-whatsapp fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold">WhatsApp</h6>
                            <a href="https://wa.me/<?php echo $settings['whatsapp_number']; ?>" class="text-decoration-none" target="_blank">
                                Chat Now
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="d-flex align-items-center">
                        <div class="contact-icon bg-warning text-white rounded-circle p-3 me-3">
                            <i class="fas fa-clock fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold">Working Hours</h6>
                            <span class="text-muted">24/7 Emergency</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="d-flex align-items-center">
                        <div class="contact-icon bg-info text-white rounded-circle p-3 me-3">
                            <i class="fas fa-map-marker-alt fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold">Service Area</h6>
                            <a href="area-coverage.php" class="text-decoration-none">Kampala & Surrounding</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <span class="badge bg-primary mb-3">Our Services</span>
                    <h2 class="display-5 fw-bold mb-3">Professional Plumbing Services</h2>
                    <p class="lead">From emergency repairs to complete installations, we provide comprehensive plumbing solutions for residential and commercial properties.</p>
                </div>
            </div>
            
            <div class="row g-4">
                <?php foreach($featuredServices as $service): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="card service-card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="service-icon mb-4">
                                <i class="<?php echo $service['icon']; ?> fa-3x text-primary"></i>
                            </div>
                            <h5 class="card-title fw-bold"><?php echo $service['title']; ?></h5>
                            <p class="card-text text-muted"><?php echo $service['description']; ?></p>
                            <div class="service-meta mb-3">
                                <span class="badge bg-light text-dark">
                                    <i class="fas fa-clock me-1"></i> <?php echo $service['duration']; ?>
                                </span>
                                <span class="badge bg-light text-dark">
                                    <i class="fas fa-money-bill me-1"></i> <?php echo $service['price_range']; ?>
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="service-details.php?slug=<?php echo $service['slug']; ?>" class="btn btn-outline-primary btn-sm">
                                    Learn More
                                </a>
                                <a href="#booking-form" class="btn btn-primary btn-sm book-service" data-service="<?php echo $service['title']; ?>">
                                    Book Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="text-center mt-5">
                <a href="services.php" class="btn btn-outline-primary px-4">
                    <i class="fas fa-list me-2"></i> View All Services
                </a>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="why-choose-us py-5 bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <span class="badge bg-primary mb-3">Why Choose Us</span>
                    <h2 class="display-5 fw-bold mb-3">Quality Plumbing Services You Can Trust</h2>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card p-4 bg-white rounded shadow-sm h-100">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-award fa-2x text-primary"></i>
                        </div>
                        <h4 class="fw-bold">Licensed & Insured</h4>
                        <p class="text-muted">Fully licensed and insured plumbing professionals with 15+ years of experience.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card p-4 bg-white rounded shadow-sm h-100">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-clock fa-2x text-primary"></i>
                        </div>
                        <h4 class="fw-bold">24/7 Emergency Service</h4>
                        <p class="text-muted">Available round the clock for emergency plumbing situations. Quick response time.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card p-4 bg-white rounded shadow-sm h-100">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-shield-alt fa-2x text-primary"></i>
                        </div>
                        <h4 class="fw-bold">Guaranteed Work</h4>
                        <p class="text-muted">All our work comes with a satisfaction guarantee and warranty for your peace of mind.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card p-4 bg-white rounded shadow-sm h-100">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-tools fa-2x text-primary"></i>
                        </div>
                        <h4 class="fw-bold">Modern Equipment</h4>
                        <p class="text-muted">We use the latest tools and technology for efficient and effective plumbing solutions.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card p-4 bg-white rounded shadow-sm h-100">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-money-bill-wave fa-2x text-primary"></i>
                        </div>
                        <h4 class="fw-bold">Transparent Pricing</h4>
                        <p class="text-muted">No hidden fees. Upfront pricing with free estimates for all services.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card p-4 bg-white rounded shadow-sm h-100">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-star fa-2x text-primary"></i>
                        </div>
                        <h4 class="fw-bold">5-Star Reviews</h4>
                        <p class="text-muted">Rated excellent by hundreds of satisfied customers across Uganda.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Booking Form -->
    <section id="booking-form" class="booking-section py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card shadow-lg border-0">
                        <div class="card-body p-5">
                            <div class="text-center mb-4">
                                <h2 class="fw-bold text-primary">Book a Service</h2>
                                <p class="text-muted">Fill out the form below and we'll contact you within 30 minutes</p>
                            </div>
                            
                            <form id="serviceBookingForm" action="php/submit-booking.php" method="POST">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label">Full Name *</label>
                                        <input type="text" class="form-control" id="name" name="name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone" class="form-label">Phone Number *</label>
                                        <input type="tel" class="form-control" id="phone" name="phone" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email" class="form-label">Email Address</label>
                                        <input type="email" class="form-control" id="email" name="email">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="service" class="form-label">Service Needed *</label>
                                        <select class="form-select" id="service" name="service" required>
                                            <option value="">Select a service</option>
                                            <?php foreach($services as $service): ?>
                                            <option value="<?php echo $service['id']; ?>"><?php echo $service['title']; ?></option>
                                            <?php endforeach; ?>
                                            <option value="other">Other Service</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="urgency" class="form-label">Urgency *</label>
                                        <select class="form-select" id="urgency" name="urgency" required>
                                            <option value="normal">Normal (Within 24 hours)</option>
                                            <option value="urgent">Urgent (Same Day)</option>
                                            <option value="emergency">Emergency (Immediate)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="preferred_date" class="form-label">Preferred Date</label>
                                        <input type="date" class="form-control" id="preferred_date" name="preferred_date" min="<?php echo date('Y-m-d'); ?>">
                                    </div>
                                    <div class="col-12">
                                        <label for="message" class="form-label">Problem Description *</label>
                                        <textarea class="form-control" id="message" name="message" rows="3" placeholder="Please describe your plumbing issue..." required></textarea>
                                    </div>
                                    <div class="col-12">
                                        <label for="address" class="form-label">Address</label>
                                        <input type="text" class="form-control" id="address" name="address" placeholder="Enter your address for service">
                                    </div>
                                    <div class="col-12">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="consent" name="consent" required>
                                            <label class="form-check-label" for="consent">
                                                I consent to receiving calls and messages regarding my plumbing service request
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary btn-lg">
                                                <i class="fas fa-paper-plane me-2"></i> Submit Booking Request
                                            </button>
                                        </div>
                                        <div class="text-center mt-3">
                                            <small class="text-muted">Or call us directly: 
                                                <a href="tel:<?php echo $settings['phone_number']; ?>" class="text-decoration-none">
                                                    <?php echo formatPhoneNumber($settings['phone_number']); ?>
                                                </a>
                                            </small>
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

    <!-- Testimonials -->
    <section class="testimonials-section py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <span class="badge bg-primary mb-3">Testimonials</span>
                    <h2 class="display-5 fw-bold mb-3">What Our Clients Say</h2>
                </div>
            </div>
            
            <div class="row g-4">
                <?php foreach($testimonials as $testimonial): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="testimonial-card p-4 bg-white rounded shadow-sm h-100">
                        <div class="rating mb-3">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?php echo $i <= $testimonial['rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <p class="testimonial-text mb-4">"<?php echo $testimonial['content']; ?>"</p>
                        <div class="d-flex align-items-center">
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
            </div>
            
            <div class="text-center mt-5">
                <a href="testimonials.php" class="btn btn-outline-primary px-4">
                    <i class="fas fa-comments me-2"></i> View All Testimonials
                </a>
                <a href="testimonials.php#submit-review" class="btn btn-primary px-4 ms-2">
                    <i class="fas fa-star me-2"></i> Leave a Review
                </a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section py-5 bg-primary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2 class="display-5 fw-bold mb-3">Need a Reliable Plumber?</h2>
                    <p class="lead mb-4">Don't let plumbing problems disrupt your day. Contact us now for prompt, professional service.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="tel:<?php echo $settings['phone_number']; ?>" class="btn btn-light btn-lg px-4">
                            <i class="fas fa-phone-alt me-2"></i> Call Now
                        </a>
                        <a href="https://wa.me/<?php echo $settings['whatsapp_number']; ?>" class="btn btn-success btn-lg px-4" target="_blank">
                            <i class="fab fa-whatsapp me-2"></i> WhatsApp Chat
                        </a>
                        <a href="emergency.php" class="btn btn-danger btn-lg px-4">
                            <i class="fas fa-exclamation-triangle me-2"></i> Emergency Form
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <div class="cta-box bg-white text-dark p-4 rounded shadow">
                        <h4 class="fw-bold mb-3">24/7 Emergency Hotline</h4>
                        <div class="display-4 fw-bold text-primary mb-3">
                            <a href="tel:<?php echo $settings['phone_number']; ?>" class="text-decoration-none">
                                <?php echo formatPhoneNumber($settings['phone_number']); ?>
                            </a>
                        </div>
                        <p class="text-muted mb-0">Immediate response • No extra charge for after-hours</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>