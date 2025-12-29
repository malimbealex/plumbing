<?php
$settings = getSettings();
?>

    <!-- Footer -->
    <footer class="main-footer bg-dark text-white pt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="footer-widget">
                        <div class="logo mb-3">
                            <h3 class="text-white"><?php echo $settings['company_name']; ?></h3>
                            <p class="text-muted">Professional Plumbing Solutions</p>
                        </div>
                        <p class="mb-4">Providing reliable plumbing services in Uganda with 24/7 emergency response. Licensed, insured, and guaranteed work.</p>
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
                            
                            <a href="https://wa.me/<?php echo $settings['whatsapp_number']; ?>" target="_blank" class="social-link">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6">
                    <div class="footer-widget">
                        <h5 class="mb-4">Quick Links</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="index.php" class="text-decoration-none text-muted">Home</a></li>
                            <li class="mb-2"><a href="about.php" class="text-decoration-none text-muted">About Us</a></li>
                            <li class="mb-2"><a href="services.php" class="text-decoration-none text-muted">Services</a></li>
                            <li class="mb-2"><a href="gallery.php" class="text-decoration-none text-muted">Gallery</a></li>
                            <li class="mb-2"><a href="testimonials.php" class="text-decoration-none text-muted">Testimonials</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget">
                        <h5 class="mb-4">Our Services</h5>
                        <ul class="list-unstyled">
                            <?php 
                            $footerServices = getFeaturedServices();
                            if (!empty($footerServices)):
                                foreach(array_slice($footerServices, 0, 4) as $service): 
                            ?>
                            <li class="mb-2">
                                <a href="service-details.php?slug=<?php echo $service['slug']; ?>" class="text-decoration-none text-muted">
                                    <i class="<?php echo $service['icon']; ?> me-2"></i>
                                    <?php echo $service['title']; ?>
                                </a>
                            </li>
                            <?php 
                                endforeach;
                            endif;
                            ?>
                            <li class="mb-2">
                                <a href="services.php" class="text-decoration-none text-primary">
                                    <i class="fas fa-arrow-right me-2"></i>
                                    View All Services
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget">
                        <h5 class="mb-4">Contact Info</h5>
                        <ul class="list-unstyled">
                            <li class="mb-3">
                                <i class="fas fa-phone-alt me-2 text-primary"></i>
                                <a href="tel:<?php echo $settings['phone_number']; ?>" class="text-decoration-none text-muted">
                                    <?php echo formatPhoneNumber($settings['phone_number']); ?>
                                </a>
                            </li>
                            <li class="mb-3">
                                <i class="fab fa-whatsapp me-2 text-success"></i>
                                <a href="https://wa.me/<?php echo $settings['whatsapp_number']; ?>" target="_blank" class="text-decoration-none text-muted">
                                    WhatsApp Chat
                                </a>
                            </li>
                            <li class="mb-3">
                                <i class="fas fa-envelope me-2 text-primary"></i>
                                <a href="mailto:<?php echo $settings['email']; ?>" class="text-decoration-none text-muted">
                                    <?php echo $settings['email']; ?>
                                </a>
                            </li>
                            <li class="mb-3">
                                <i class="fas fa-map-marker-alt me-2 text-primary"></i>
                                <span class="text-muted"><?php echo $settings['address']; ?></span>
                            </li>
                            <li class="mb-3">
                                <i class="fas fa-clock me-2 text-primary"></i>
                                <span class="text-muted"><?php echo $settings['working_hours']; ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <hr class="my-4 bg-secondary">
            
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-0 text-muted">
                        &copy; <?php echo date('Y'); ?> <?php echo $settings['company_name']; ?>. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0 text-muted">
                        <a href="privacy-policy.php" class="text-decoration-none text-muted me-3">Privacy Policy</a>
                        <a href="terms.php" class="text-decoration-none text-muted me-3">Terms of Service</a>
                        <a href="sitemap.php" class="text-decoration-none text-muted">Sitemap</a>
                    </p>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="<?php echo SITE_URL; ?>/js/main.js"></script>
    
    <?php if (basename($_SERVER['PHP_SELF']) == 'gallery.php'): ?>
    <script src="<?php echo SITE_URL; ?>/js/gallery.js"></script>
    <?php endif; ?>
    
    <?php if (basename($_SERVER['PHP_SELF']) == 'contact.php' || basename($_SERVER['PHP_SELF']) == 'emergency.php'): ?>
    <script>
        // Form validation
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const requiredFields = this.querySelectorAll('[required]');
                    let isValid = true;
                    
                    requiredFields.forEach(field => {
                        if (!field.value.trim()) {
                            field.classList.add('is-invalid');
                            isValid = false;
                        } else {
                            field.classList.remove('is-invalid');
                        }
                    });
                    
                    if (!isValid) {
                        e.preventDefault();
                        alert('Please fill in all required fields.');
                    }
                });
            });
        });
    </script>
    <?php endif; ?>
    
    <!-- Cookie Consent -->
    <div id="cookieConsent" class="cookie-consent" style="display: none;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <p class="mb-0">We use cookies to improve your experience on our website. By browsing this website, you agree to our use of cookies.</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <button class="btn btn-primary btn-sm me-2" onclick="acceptCookies()">Accept</button>
                    <a href="privacy-policy.php" class="btn btn-outline-light btn-sm">Learn More</a>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Cookie consent
        function checkCookieConsent() {
            if (!localStorage.getItem('cookiesAccepted')) {
                document.getElementById('cookieConsent').style.display = 'block';
            }
        }
        
        function acceptCookies() {
            localStorage.setItem('cookiesAccepted', 'true');
            document.getElementById('cookieConsent').style.display = 'none';
        }
        
        // Check on page load
        document.addEventListener('DOMContentLoaded', checkCookieConsent);
        
        // WhatsApp tracking
        document.querySelectorAll('.whatsapp-link').forEach(link => {
            link.addEventListener('click', function() {
                if (typeof gtag !== 'undefined') {
                    gtag('event', 'whatsapp_click', {
                        'event_category': 'engagement',
                        'event_label': 'WhatsApp'
                    });
                }
            });
        });
        
        // Call tracking
        document.querySelectorAll('a[href^="tel:"]').forEach(link => {
            link.addEventListener('click', function() {
                if (typeof gtag !== 'undefined') {
                    gtag('event', 'phone_call', {
                        'event_category': 'engagement',
                        'event_label': 'Phone Call'
                    });
                }
            });
        });
    </script>
    
    <!-- Live Chat (Tawk.to) -->
    <!-- Uncomment and add your Tawk.to ID
    <script type="text/javascript">
        var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
        (function(){
            var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
            s1.async=true;
            s1.src='https://embed.tawk.to/YOUR_TAWK_ID/default';
            s1.charset='UTF-8';
            s1.setAttribute('crossorigin','*');
            s0.parentNode.insertBefore(s1,s0);
        })();
    </script>
    -->
</body>
</html>