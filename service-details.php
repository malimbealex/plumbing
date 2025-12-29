<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Get service slug from URL
$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    header('Location: services.php');
    exit;
}

// Get service details
$db = new Database();
$service = $db->fetch("SELECT * FROM services WHERE slug = ?", [$slug]);

if (!$service) {
    header('Location: services.php');
    exit;
}

$page_title = $service['title'] . " - " . SITE_NAME;
$meta_description = $service['description'];
include 'includes/header.php';

// Get related services
$related_services = $db->fetchAll(
    "SELECT * FROM services WHERE id != ? AND is_featured = 1 ORDER BY RAND() LIMIT 3",
    [$service['id']]
);
?>

    <!-- Service Header -->
    <section class="service-header py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item"><a href="services.php">Services</a></li>
                            <li class="breadcrumb-item active"><?php echo $service['title']; ?></li>
                        </ol>
                    </nav>
                    <h1 class="display-4 fw-bold text-primary mb-3"><?php echo $service['title']; ?></h1>
                    <p class="lead mb-4"><?php echo $service['description']; ?></p>
                    
                    <div class="service-badges mb-4">
                        <?php if($service['is_emergency']): ?>
                        <span class="badge bg-danger me-2 mb-2">
                            <i class="fas fa-exclamation-triangle me-1"></i> Emergency Service
                        </span>
                        <?php endif; ?>
                        <span class="badge bg-primary me-2 mb-2">
                            <i class="fas fa-clock me-1"></i> <?php echo $service['duration']; ?>
                        </span>
                        <span class="badge bg-success me-2 mb-2">
                            <i class="fas fa-money-bill me-1"></i> <?php echo $service['price_range']; ?>
                        </span>
                    </div>
                    
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#booking-form" class="btn btn-primary btn-lg">
                            <i class="fas fa-calendar-check me-2"></i> Book This Service
                        </a>
                        <a href="tel:<?php echo $settings['phone_number']; ?>" class="btn btn-danger btn-lg">
                            <i class="fas fa-phone-alt me-2"></i> Call for Emergency
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 mt-4 mt-lg-0">
                    <div class="service-icon-large text-center">
                        <i class="<?php echo $service['icon']; ?> fa-5x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Service Details -->
    <section class="service-details py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="service-content">
                        <?php if($service['image_url']): ?>
                        <div class="service-image mb-4">
                            <img src="uploads/services/<?php echo $service['image_url']; ?>" 
                                 class="img-fluid rounded shadow" 
                                 alt="<?php echo $service['title']; ?>">
                        </div>
                        <?php endif; ?>
                        
                        <?php if($service['detailed_description']): ?>
                        <div class="detailed-description mb-5">
                            <h3 class="fw-bold mb-4">Service Details</h3>
                            <?php 
                            // Split by semicolons or new lines
                            $features = preg_split('/[;|\n]/', $service['detailed_description']);
                            if (!empty($features)):
                            ?>
                            <ul class="list-unstyled">
                                <?php foreach($features as $feature): 
                                    $feature = trim($feature);
                                    if (!empty($feature)):
                                ?>
                                <li class="mb-3">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <?php echo $feature; ?>
                                </li>
                                <?php endif; endforeach; ?>
                            </ul>
                            <?php else: ?>
                            <p><?php echo nl2br($service['detailed_description']); ?></p>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Common Problems This Service Solves -->
                        <div class="common-problems mb-5">
                            <h3 class="fw-bold mb-4">Common Problems We Solve</h3>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="problem-card p-3 bg-light rounded">
                                        <i class="fas fa-exclamation-triangle text-danger me-2"></i>
                                        <strong>Leaking pipes</strong>
                                        <p class="mb-0 small text-muted">Fix all types of pipe leaks quickly</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="problem-card p-3 bg-light rounded">
                                        <i class="fas fa-tint text-danger me-2"></i>
                                        <strong>Low water pressure</strong>
                                        <p class="mb-0 small text-muted">Restore optimal water flow</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="problem-card p-3 bg-light rounded">
                                        <i class="fas fa-shower text-danger me-2"></i>
                                        <strong>Clogged drains</strong>
                                        <p class="mb-0 small text-muted">Clear stubborn blockages</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="problem-card p-3 bg-light rounded">
                                        <i class="fas fa-toilet text-danger me-2"></i>
                                        <strong>Toilet issues</strong>
                                        <p class="mb-0 small text-muted">Repair all toilet problems</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <!-- Service Sidebar -->
                    <div class="service-sidebar">
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-body p-4">
                                <h4 class="fw-bold mb-3">Service Information</h4>
                                <ul class="list-unstyled">
                                    <li class="mb-3">
                                        <strong class="d-block text-muted">Price Range</strong>
                                        <span class="h5 text-primary"><?php echo $service['price_range']; ?></span>
                                    </li>
                                    <li class="mb-3">
                                        <strong class="d-block text-muted">Duration</strong>
                                        <span><?php echo $service['duration']; ?></span>
                                    </li>
                                    <li class="mb-3">
                                        <strong class="d-block text-muted">Availability</strong>
                                        <span><?php echo $service['is_emergency'] ? '24/7 Emergency' : 'Business Hours'; ?></span>
                                    </li>
                                    <li class="mb-3">
                                        <strong class="d-block text-muted">Guarantee</strong>
                                        <span>1 Year Workmanship Warranty</span>
                                    </li>
                                </ul>
                                <div class="d-grid">
                                    <a href="#booking-form" class="btn btn-primary">
                                        <i class="fas fa-calendar-check me-2"></i> Book Now
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Emergency Card -->
                        <?php if($service['is_emergency']): ?>
                        <div class="card shadow-sm border-0 border-danger mb-4">
                            <div class="card-body p-4">
                                <h5 class="fw-bold text-danger mb-3">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Emergency Service
                                </h5>
                                <p class="mb-3">Available 24/7 for urgent plumbing emergencies.</p>
                                <a href="tel:<?php echo $settings['phone_number']; ?>" class="btn btn-danger w-100">
                                    <i class="fas fa-phone-alt me-2"></i> Call Now
                                </a>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Related Services -->
                        <?php if(!empty($related_services)): ?>
                        <div class="card shadow-sm border-0">
                            <div class="card-body p-4">
                                <h4 class="fw-bold mb-3">Related Services</h4>
                                <ul class="list-unstyled">
                                    <?php foreach($related_services as $related): ?>
                                    <li class="mb-2">
                                        <a href="service-details.php?slug=<?php echo $related['slug']; ?>" 
                                           class="text-decoration-none">
                                            <i class="<?php echo $related['icon']; ?> me-2 text-primary"></i>
                                            <?php echo $related['title']; ?>
                                        </a>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                                <a href="services.php" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-list me-2"></i> View All Services
                                </a>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Booking Form -->
    <section id="booking-form" class="booking-section py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card shadow-lg border-0">
                        <div class="card-body p-5">
                            <div class="text-center mb-4">
                                <h2 class="fw-bold text-primary">Book This Service</h2>
                                <p class="text-muted">Fill out the form below to book <strong><?php echo $service['title']; ?></strong></p>
                            </div>
                            
                            <form id="serviceBookingForm" action="php/submit-booking.php" method="POST">
                                <input type="hidden" name="service" value="<?php echo $service['id']; ?>">
                                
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
                                        <label for="urgency" class="form-label">Urgency *</label>
                                        <select class="form-select" id="urgency" name="urgency" required>
                                            <option value="normal">Normal (Within 24 hours)</option>
                                            <option value="urgent">Urgent (Same Day)</option>
                                            <?php if($service['is_emergency']): ?>
                                            <option value="emergency">Emergency (Immediate)</option>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="preferred_date" class="form-label">Preferred Date</label>
                                        <input type="date" class="form-control" id="preferred_date" name="preferred_date" 
                                               min="<?php echo date('Y-m-d'); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="preferred_time" class="form-label">Preferred Time</label>
                                        <select class="form-select" id="preferred_time" name="preferred_time">
                                            <option value="">Any Time</option>
                                            <option value="08:00">8:00 AM</option>
                                            <option value="09:00">9:00 AM</option>
                                            <option value="10:00">10:00 AM</option>
                                            <option value="11:00">11:00 AM</option>
                                            <option value="12:00">12:00 PM</option>
                                            <option value="13:00">1:00 PM</option>
                                            <option value="14:00">2:00 PM</option>
                                            <option value="15:00">3:00 PM</option>
                                            <option value="16:00">4:00 PM</option>
                                            <option value="17:00">5:00 PM</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label for="address" class="form-label">Service Address *</label>
                                        <input type="text" class="form-control" id="address" name="address" 
                                               placeholder="Enter your complete address" required>
                                    </div>
                                    <div class="col-12">
                                        <label for="message" class="form-label">Describe Your Problem *</label>
                                        <textarea class="form-control" id="message" name="message" rows="3" 
                                                  placeholder="Please describe the plumbing issue you're experiencing..." 
                                                  required></textarea>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="consent" name="consent" required>
                                            <label class="form-check-label" for="consent">
                                                I consent to receiving calls and messages regarding my service request
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary btn-lg">
                                                <i class="fas fa-paper-plane me-2"></i> Book Now
                                            </button>
                                        </div>
                                        <div class="text-center mt-3">
                                            <small class="text-muted">
                                                <i class="fas fa-info-circle me-2"></i>
                                                Need immediate help? Call us: 
                                                <a href="tel:<?php echo $settings['phone_number']; ?>" class="fw-bold text-decoration-none">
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

    <!-- FAQ Section -->
    <section class="faq-section py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-5 fw-bold mb-3">Frequently Asked Questions</h2>
                    <p class="lead">Common questions about <?php echo $service['title']; ?></p>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    How quickly can you respond to <?php echo $service['is_emergency'] ? 'an emergency' : 'a service request'; ?>?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <?php if($service['is_emergency']): ?>
                                    We respond to emergency calls within 30 minutes. Our team is available 24/7 for urgent plumbing emergencies.
                                    <?php else: ?>
                                    For normal service requests, we typically respond within 2-4 hours and schedule appointments for the same day or next business day.
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    What is included in the price?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Our price includes labor, basic materials, equipment usage, and cleanup. Additional materials or parts may incur extra costs, which we will discuss with you before proceeding.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    Do you offer a warranty on your work?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, we offer a 1-year warranty on all our workmanship. Parts may have their own manufacturer warranties.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                    What payment methods do you accept?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    We accept cash, mobile money (MTN, Airtel), and bank transfers. Payment is due upon completion of the work.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section py-5 bg-primary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2 class="display-5 fw-bold mb-3">Ready to Book <?php echo $service['title']; ?>?</h2>
                    <p class="lead mb-4">Contact us now for professional service</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="tel:<?php echo $settings['phone_number']; ?>" class="btn btn-light btn-lg px-4 me-3">
                        <i class="fas fa-phone-alt me-2"></i> Call Now
                    </a>
                    <a href="#booking-form" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-calendar-check me-2"></i> Book Online
                    </a>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>