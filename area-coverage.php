<?php
$page_title = "Service Areas - Plumbing Services Coverage";
$meta_description = "ProFlow Plumbing service areas in Uganda. We cover Kampala, Entebbe, Wakiso, Mukono, Jinja and surrounding areas. Check if we service your location.";
include 'includes/header.php';

$service_areas = getServiceAreas();
?>

    <!-- Page Header -->
    <section class="page-header py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold text-primary mb-3">Service Areas</h1>
                    <p class="lead mb-4">Check if we service your location in Uganda</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Area Checker -->
    <section class="area-checker py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4 p-md-5">
                            <h2 class="fw-bold mb-4">Check Service Availability</h2>
                            <p class="mb-4">Enter your location to check if we service your area</p>
                            
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <input type="text" class="form-control form-control-lg" 
                                           id="areaInput" 
                                           placeholder="Enter your city, town, or area...">
                                </div>
                                <div class="col-md-4">
                                    <button class="btn btn-primary btn-lg w-100" onclick="checkArea()">
                                        <i class="fas fa-search me-2"></i> Check Area
                                    </button>
                                </div>
                            </div>
                            
                            <div id="areaResult" class="mt-4"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Coverage Map -->
    <section class="coverage-map py-5 bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-5 fw-bold mb-3">Our Coverage Area</h2>
                    <p class="lead">We service Kampala and surrounding areas within 50km radius</p>
                </div>
            </div>
            
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <!-- Map Placeholder -->
                            <div class="map-container rounded" style="height: 400px; background: #f8f9fa;">
                                <div class="h-100 d-flex flex-column align-items-center justify-content-center">
                                    <i class="fas fa-map-marked-alt fa-4x text-muted mb-3"></i>
                                    <h4 class="text-muted mb-3">Service Coverage Map</h4>
                                    <p class="text-muted text-center mb-0">Kampala Central & Surrounding Areas<br>
                                    <small>(Interactive map available with API integration)</small></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Areas List -->
    <section class="areas-list py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-5 fw-bold mb-3">Areas We Service</h2>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <?php if (!empty($service_areas)): ?>
                    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
                        <?php foreach ($service_areas as $area): ?>
                        <div class="col">
                            <div class="area-card p-3 text-center bg-white rounded shadow-sm">
                                <i class="fas fa-map-marker-alt fa-2x text-primary mb-3"></i>
                                <h5 class="fw-bold mb-2"><?php echo $area['area_name']; ?></h5>
                                <?php if($area['postcode']): ?>
                                <small class="text-muted">Postcode: <?php echo $area['postcode']; ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <!-- Default areas if database is empty -->
                    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
                        <div class="col">
                            <div class="area-card p-3 text-center bg-white rounded shadow-sm">
                                <i class="fas fa-map-marker-alt fa-2x text-primary mb-3"></i>
                                <h5 class="fw-bold mb-2">Kampala Central</h5>
                                <small class="text-muted">CBD & Surrounding</small>
                            </div>
                        </div>
                        <div class="col">
                            <div class="area-card p-3 text-center bg-white rounded shadow-sm">
                                <i class="fas fa-map-marker-alt fa-2x text-primary mb-3"></i>
                                <h5 class="fw-bold mb-2">Entebbe</h5>
                                <small class="text-muted">All Areas</small>
                            </div>
                        </div>
                        <div class="col">
                            <div class="area-card p-3 text-center bg-white rounded shadow-sm">
                                <i class="fas fa-map-marker-alt fa-2x text-primary mb-3"></i>
                                <h5 class="fw-bold mb-2">Wakiso</h5>
                                <small class="text-muted">District Coverage</small>
                            </div>
                        </div>
                        <div class="col">
                            <div class="area-card p-3 text-center bg-white rounded shadow-sm">
                                <i class="fas fa-map-marker-alt fa-2x text-primary mb-3"></i>
                                <h5 class="fw-bold mb-2">Mukono</h5>
                                <small class="text-muted">District Coverage</small>
                            </div>
                        </div>
                        <div class="col">
                            <div class="area-card p-3 text-center bg-white rounded shadow-sm">
                                <i class="fas fa-map-marker-alt fa-2x text-primary mb-3"></i>
                                <h5 class="fw-bold mb-2">Jinja</h5>
                                <small class="text-muted">City & Suburbs</small>
                            </div>
                        </div>
                        <div class="col">
                            <div class="area-card p-3 text-center bg-white rounded shadow-sm">
                                <i class="fas fa-map-marker-alt fa-2x text-primary mb-3"></i>
                                <h5 class="fw-bold mb-2">Nansana</h5>
                                <small class="text-muted">All Zones</small>
                            </div>
                        </div>
                        <div class="col">
                            <div class="area-card p-3 text-center bg-white rounded shadow-sm">
                                <i class="fas fa-map-marker-alt fa-2x text-primary mb-3"></i>
                                <h5 class="fw-bold mb-2">Kira</h5>
                                <small class="text-muted">Municipality</small>
                            </div>
                        </div>
                        <div class="col">
                            <div class="area-card p-3 text-center bg-white rounded shadow-sm">
                                <i class="fas fa-map-marker-alt fa-2x text-primary mb-3"></i>
                                <h5 class="fw-bold mb-2">Makindye</h5>
                                <small class="text-muted">Division Areas</small>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Service Areas FAQ -->
    <section class="area-faq py-5 bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-5 fw-bold mb-3">Service Area FAQs</h2>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="accordion" id="areaFaqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    What areas do you service?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#areaFaqAccordion">
                                <div class="accordion-body">
                                    We service Kampala and surrounding areas within a 50km radius. This includes Entebbe, Wakiso, Mukono, Jinja, and nearby towns. If you're unsure if we service your area, please use the area checker above or call us directly.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    Is there an extra charge for locations outside Kampala?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#areaFaqAccordion">
                                <div class="accordion-body">
                                    Yes, locations outside our primary service area may incur a travel surcharge. The amount depends on the distance from our base. We will inform you of any additional charges before confirming your booking.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    Do you service rural areas?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#areaFaqAccordion">
                                <div class="accordion-body">
                                    We primarily service urban and suburban areas. For rural locations, please contact us directly to discuss availability and any additional charges that may apply.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                    How quickly can you reach my location?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#areaFaqAccordion">
                                <div class="accordion-body">
                                    Response times vary by location. Within Kampala Central, we aim for 30 minutes for emergencies and 2-4 hours for regular service. For surrounding areas, add 30-60 minutes depending on traffic and distance.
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
                    <h2 class="display-5 fw-bold mb-3">Need Plumbing Service in Your Area?</h2>
                    <p class="lead mb-4">Contact us to check availability and schedule service</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="tel:<?php echo $settings['phone_number']; ?>" class="btn btn-light btn-lg px-4 me-3">
                        <i class="fas fa-phone-alt me-2"></i> Call Now
                    </a>
                    <a href="contact.php" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-envelope me-2"></i> Contact Us
                    </a>
                </div>
            </div>
        </div>
    </section>

    <script>
        function checkArea() {
            const input = document.getElementById('areaInput');
            const resultDiv = document.getElementById('areaResult');
            
            if (!input.value.trim()) {
                showAlert('warning', 'Please enter your location');
                return;
            }
            
            // Show loading
            resultDiv.innerHTML = `
                <div class="alert alert-info">
                    <div class="spinner-border spinner-border-sm me-2"></div>
                    Checking service availability for: <strong>${input.value}</strong>
                </div>
            `;
            
            // Simulate API call
            setTimeout(() => {
                const location = input.value.toLowerCase();
                
                // Sample service areas (in production, this would be a database query)
                const serviceAreas = [
                    'kampala', 'entebbe', 'wakiso', 'mukono', 'jinja', 
                    'nansana', 'kira', 'makindye', 'gayaza', 'bweyogerere',
                    'kawempe', 'rubaga', 'nakawa', 'kyengera', 'bulenga'
                ];
                
                let isServiceable = false;
                for (let area of serviceAreas) {
                    if (location.includes(area)) {
                        isServiceable = true;
                        break;
                    }
                }
                
                if (isServiceable) {
                    resultDiv.innerHTML = `
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>Great news!</strong> We service <strong>${input.value}</strong>.
                            <div class="mt-2">
                                <a href="contact.php" class="btn btn-success btn-sm me-2">
                                    <i class="fas fa-calendar-check me-1"></i> Schedule Service
                                </a>
                                <a href="tel:<?php echo $settings['phone_number']; ?>" class="btn btn-outline-success btn-sm">
                                    <i class="fas fa-phone-alt me-1"></i> Call Now
                                </a>
                            </div>
                        </div>
                    `;
                } else {
                    resultDiv.innerHTML = `
                        <div class="alert alert-warning">
                            <i class="fas fa-info-circle me-2"></i>
                            We may not service <strong>${input.value}</strong> directly.
                            <div class="mt-2">
                                <p class="mb-2">Please contact us to check availability:</p>
                                <a href="tel:<?php echo $settings['phone_number']; ?>" class="btn btn-warning btn-sm me-2">
                                    <i class="fas fa-phone-alt me-1"></i> Call to Confirm
                                </a>
                                <a href="contact.php" class="btn btn-outline-warning btn-sm">
                                    <i class="fas fa-envelope me-1"></i> Send Inquiry
                                </a>
                            </div>
                        </div>
                    `;
                }
            }, 1500);
        }
        
        function showAlert(type, message) {
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
            alertDiv.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            const areaChecker = document.querySelector('.area-checker .container');
            areaChecker.insertBefore(alertDiv, areaChecker.firstChild);
            
            setTimeout(() => {
                if (alertDiv.parentElement) {
                    alertDiv.remove();
                }
            }, 5000);
        }
    </script>

<?php include 'includes/footer.php'; ?>