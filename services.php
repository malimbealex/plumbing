<?php
$page_title = "Our Plumbing Services";
$meta_description = "Complete plumbing services including emergency repairs, leak detection, water heater installation, drain cleaning, and more. Professional service in Uganda.";
include 'includes/header.php';

$allServices = getAllServices();
?>
    
    <!-- Page Header -->
    <section class="page-header py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold text-primary mb-3">Our Plumbing Services</h1>
                    <p class="lead mb-4">Comprehensive plumbing solutions for residential and commercial properties. From emergency repairs to complete installations.</p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="tel:<?php echo $settings['phone_number']; ?>" class="btn btn-primary px-4">
                            <i class="fas fa-phone-alt me-2"></i> Get Free Quote
                        </a>
                        <a href="emergency.php" class="btn btn-danger px-4">
                            <i class="fas fa-exclamation-triangle me-2"></i> Emergency Service
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Grid -->
    <section class="services-grid py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="fw-bold">All Services</h2>
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-outline-primary active" data-filter="all">All</button>
                            <button type="button" class="btn btn-outline-primary" data-filter="emergency">Emergency</button>
                            <button type="button" class="btn btn-outline-primary" data-filter="repair">Repair</button>
                            <button type="button" class="btn btn-outline-primary" data-filter="installation">Installation</button>
                            <button type="button" class="btn btn-outline-primary" data-filter="maintenance">Maintenance</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row g-4" id="servicesContainer">
                <?php foreach($allServices as $service): ?>
                <div class="col-xl-4 col-lg-6" data-category="<?php echo $service['is_emergency'] ? 'emergency' : ($service['category'] ?? 'repair'); ?>">
                    <div class="card service-detail-card h-100 border-0 shadow-sm">
                        <?php if($service['image_url']): ?>
                        <img src="uploads/services/<?php echo $service['image_url']; ?>" class="card-img-top" alt="<?php echo $service['title']; ?>">
                        <?php endif; ?>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="service-icon">
                                    <i class="<?php echo $service['icon']; ?> fa-2x text-primary"></i>
                                </div>
                                <?php if($service['is_emergency']): ?>
                                <span class="badge bg-danger">Emergency</span>
                                <?php endif; ?>
                            </div>
                            <h4 class="card-title fw-bold"><?php echo $service['title']; ?></h4>
                            <p class="card-text text-muted mb-4"><?php echo $service['description']; ?></p>
                            
                            <div class="service-details mb-4">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="detail-item">
                                            <small class="text-muted d-block">Price Range</small>
                                            <strong class="text-primary"><?php echo $service['price_range']; ?></strong>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="detail-item">
                                            <small class="text-muted d-block">Duration</small>
                                            <strong><?php echo $service['duration']; ?></strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <?php if(!empty($service['detailed_description'])): ?>
                            <div class="service-features mb-4">
                                <h6 class="fw-bold mb-2">What's Included:</h6>
                                <ul class="list-unstyled">
                                    <?php 
                                    $features = explode(';', $service['detailed_description']);
                                    foreach(array_slice($features, 0, 3) as $feature): 
                                    ?>
                                    <li class="mb-1">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        <?php echo trim($feature); ?>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <?php endif; ?>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="service-details.php?slug=<?php echo $service['slug']; ?>" class="btn btn-link text-primary p-0">
                                    View Details <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                                <a href="#booking-form" class="btn btn-primary btn-sm book-service" data-service="<?php echo $service['title']; ?>">
                                    <i class="fas fa-calendar-check me-1"></i> Book Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Service Process -->
    <section class="service-process py-5 bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-5 fw-bold mb-3">Our Service Process</h2>
                    <p class="lead">Simple, transparent process from booking to completion</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="process-step text-center">
                        <div class="step-number bg-primary text-white rounded-circle mx-auto mb-3">1</div>
                        <h5 class="fw-bold mb-2">Contact Us</h5>
                        <p class="text-muted">Call, WhatsApp, or book online. We respond within 30 minutes.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="process-step text-center">
                        <div class="step-number bg-primary text-white rounded-circle mx-auto mb-3">2</div>
                        <h5 class="fw-bold mb-2">Free Estimate</h5>
                        <p class="text-muted">We assess your needs and provide transparent pricing.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="process-step text-center">
                        <div class="step-number bg-primary text-white rounded-circle mx-auto mb-3">3</div>
                        <h5 class="fw-bold mb-2">Schedule Service</h5>
                        <p class="text-muted">Choose a convenient time. We work 24/7 for emergencies.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="process-step text-center">
                        <div class="step-number bg-primary text-white rounded-circle mx-auto mb-3">4</div>
                        <h5 class="fw-bold mb-2">Quality Service</h5>
                        <p class="text-muted">Professional service with guaranteed results and cleanup.</p>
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
                                <h2 class="fw-bold text-primary">Book Your Service Now</h2>
                                <p class="text-muted">Get professional plumbing service at your convenience</p>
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
                                        <label for="service" class="form-label">Select Service *</label>
                                        <select class="form-select" id="service" name="service" required>
                                            <option value="">Choose a service...</option>
                                            <?php foreach($allServices as $service): ?>
                                            <option value="<?php echo $service['id']; ?>"><?php echo $service['title']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="urgency" class="form-label">Service Urgency *</label>
                                        <select class="form-select" id="urgency" name="urgency" required>
                                            <option value="normal">Normal (Schedule within 48hrs)</option>
                                            <option value="urgent">Urgent (Same Day)</option>
                                            <option value="emergency">Emergency (Immediate)</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label for="message" class="form-label">Describe Your Issue *</label>
                                        <textarea class="form-control" id="message" name="message" rows="3" required></textarea>
                                    </div>
                                    <div class="col-12">
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary btn-lg">
                                                <i class="fas fa-paper-plane me-2"></i> Request Service
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                            <div class="mt-4 text-center">
                                <p class="text-muted mb-0">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Need immediate help? Call us: 
                                    <a href="tel:<?php echo $settings['phone_number']; ?>" class="fw-bold text-decoration-none">
                                        <?php echo formatPhoneNumber($settings['phone_number']); ?>
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>