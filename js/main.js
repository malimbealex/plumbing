// Main JavaScript for Plumbing Website

document.addEventListener('DOMContentLoaded', function() {
    
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Initialize popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
    
    // Service Booking Form Handling
    const bookingForms = document.querySelectorAll('#serviceBookingForm, #emergencyRequestForm');
    bookingForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // Show loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
            
            // Collect form data
            const formData = new FormData(this);
            
            // Add tracking data
            formData.append('source', 'website');
            formData.append('page_url', window.location.href);
            
            // Send via fetch API
            fetch(this.action, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    showAlert('success', 'Thank you! We will contact you shortly.');
                    
                    // Reset form
                    this.reset();
                    
                    // Track conversion
                    trackConversion(data.lead_id);
                    
                    // Open WhatsApp if requested
                    if (data.whatsapp_url) {
                        setTimeout(() => {
                            window.open(data.whatsapp_url, '_blank');
                        }, 1500);
                    }
                } else {
                    showAlert('danger', data.message || 'Error submitting form. Please try again.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('danger', 'Network error. Please try again or call us directly.');
            })
            .finally(() => {
                // Restore button
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        });
    });
    
    // Service filter functionality
    const filterButtons = document.querySelectorAll('[data-filter]');
    const servicesContainer = document.getElementById('servicesContainer');
    
    if (filterButtons.length > 0 && servicesContainer) {
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                const filter = this.getAttribute('data-filter');
                
                // Update active button
                filterButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                
                // Filter services
                const serviceCards = servicesContainer.querySelectorAll('[data-category]');
                serviceCards.forEach(card => {
                    if (filter === 'all' || card.getAttribute('data-category') === filter) {
                        card.style.display = 'block';
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'translateY(0)';
                        }, 10);
                    } else {
                        card.style.opacity = '0';
                        card.style.transform = 'translateY(20px)';
                        setTimeout(() => {
                            card.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });
    }
    
    // Book Service buttons
    const bookServiceButtons = document.querySelectorAll('.book-service');
    bookServiceButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const service = this.getAttribute('data-service');
            const bookingForm = document.querySelector('#booking-form form');
            
            if (bookingForm) {
                // Scroll to booking form
                document.querySelector('#booking-form').scrollIntoView({
                    behavior: 'smooth'
                });
                
                // Set service in form
                const serviceSelect = bookingForm.querySelector('select[name="service"]');
                if (serviceSelect) {
                    for (let option of serviceSelect.options) {
                        if (option.text.includes(service)) {
                            serviceSelect.value = option.value;
                            break;
                        }
                    }
                }
                
                // Set service in hidden field if exists
                const serviceInput = bookingForm.querySelector('input[name="service_type"]');
                if (serviceInput) {
                    serviceInput.value = service;
                }
                
                // Focus on name field
                const nameInput = bookingForm.querySelector('input[name="name"]');
                if (nameInput) {
                    setTimeout(() => {
                        nameInput.focus();
                    }, 500);
                }
            }
        });
    });
    
    // Phone number formatting
    const phoneInputs = document.querySelectorAll('input[type="tel"]');
    phoneInputs.forEach(input => {
        input.addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');
            
            if (value.length > 0) {
                // Format for Uganda numbers
                if (value.startsWith('256')) {
                    value = '+' + value;
                } else if (value.startsWith('0')) {
                    value = '+256' + value.substring(1);
                } else if (value.length === 9) {
                    value = '+256' + value;
                }
                
                this.value = value;
            }
        });
    });
    
    // Service area checker
    const areaCheckBtn = document.getElementById('checkAreaBtn');
    if (areaCheckBtn) {
        areaCheckBtn.addEventListener('click', checkServiceArea);
    }
    
    // Gallery lightbox
    initGalleryLightbox();
    
    // Testimonial slider
    initTestimonialSlider();
    
    // Emergency timer
    initEmergencyTimer();
    
    // WhatsApp chat integration
    initWhatsAppChat();
});

// Show alert message
function showAlert(type, message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    // Insert at top of main content
    const mainContent = document.querySelector('main') || document.body;
    mainContent.insertBefore(alertDiv, mainContent.firstChild);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (alertDiv.parentElement) {
            alertDiv.remove();
        }
    }, 5000);
}

// Track conversion in analytics
function trackConversion(leadId) {
    // Google Analytics
    if (typeof gtag !== 'undefined') {
        gtag('event', 'conversion', {
            'send_to': 'AW-CONVERSION_ID/CONVERSION_LABEL',
            'value': 1.0,
            'currency': 'UGX',
            'transaction_id': leadId
        });
    }
    
    // Facebook Pixel
    if (typeof fbq !== 'undefined') {
        fbq('track', 'Lead', {
            content_name: 'Service Booking',
            content_category: 'Plumbing',
            lead_id: leadId
        });
    }
}

// Check service area
function checkServiceArea() {
    const addressInput = document.getElementById('serviceAddress');
    const resultDiv = document.getElementById('areaResult');
    
    if (!addressInput || !addressInput.value.trim()) {
        showAlert('warning', 'Please enter your address');
        return;
    }
    
    if (!resultDiv) return;
    
    resultDiv.innerHTML = '<div class="spinner-border spinner-border-sm text-primary me-2"></div> Checking service area...';
    resultDiv.className = 'alert alert-info mt-2';
    
    // Simulate API call (replace with actual geocoding service)
    setTimeout(() => {
        const address = addressInput.value.toLowerCase();
        const serviceAreas = ['kampala', 'entebbe', 'wakiso', 'mukono', 'jinja'];
        
        let isInArea = false;
        for (let area of serviceAreas) {
            if (address.includes(area)) {
                isInArea = true;
                break;
            }
        }
        
        if (isInArea) {
            resultDiv.innerHTML = `<i class="fas fa-check-circle me-2 text-success"></i> Great! We service your area.`;
            resultDiv.className = 'alert alert-success mt-2';
        } else {
            resultDiv.innerHTML = `
                <i class="fas fa-info-circle me-2 text-warning"></i>
                We may not service your exact location. 
                <a href="tel:+256704496025" class="alert-link">Call us</a> to confirm.
            `;
            resultDiv.className = 'alert alert-warning mt-2';
        }
    }, 1500);
}

// Gallery lightbox
function initGalleryLightbox() {
    const galleryImages = document.querySelectorAll('.gallery-item img');
    galleryImages.forEach(img => {
        img.addEventListener('click', function() {
            const src = this.src;
            const alt = this.alt;
            
            const lightboxHTML = `
                <div class="modal fade" id="galleryLightbox" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content bg-transparent border-0">
                            <div class="modal-body p-0 text-center">
                                <img src="${src}" alt="${alt}" class="img-fluid rounded">
                                <div class="text-white mt-2">${alt}</div>
                            </div>
                            <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
                        </div>
                    </div>
                </div>
            `;
            
            // Add to body and show
            document.body.insertAdjacentHTML('beforeend', lightboxHTML);
            const lightbox = new bootstrap.Modal(document.getElementById('galleryLightbox'));
            lightbox.show();
            
            // Remove from DOM after hiding
            document.getElementById('galleryLightbox').addEventListener('hidden.bs.modal', function() {
                this.remove();
            });
        });
    });
}

// Testimonial slider
function initTestimonialSlider() {
    const testimonialSlider = document.getElementById('testimonialSlider');
    if (!testimonialSlider) return;
    
    let currentIndex = 0;
    const testimonials = testimonialSlider.querySelectorAll('.testimonial-item');
    const total = testimonials.length;
    
    function showTestimonial(index) {
        testimonials.forEach((item, i) => {
            item.style.display = i === index ? 'block' : 'none';
        });
        
        // Update indicators
        const indicators = testimonialSlider.querySelectorAll('.testimonial-indicator');
        indicators.forEach((indicator, i) => {
            indicator.classList.toggle('active', i === index);
        });
    }
    
    // Create indicators if not exist
    if (!testimonialSlider.querySelector('.testimonial-indicators')) {
        const indicatorsHTML = `
            <div class="testimonial-indicators d-flex justify-content-center mt-4">
                ${Array.from({length: total}, (_, i) => 
                    `<button class="testimonial-indicator btn btn-sm btn-outline-primary mx-1 ${i === 0 ? 'active' : ''}" 
                            onclick="showTestimonial(${i})">${i + 1}</button>`
                ).join('')}
            </div>
        `;
        testimonialSlider.insertAdjacentHTML('beforeend', indicatorsHTML);
    }
    
    // Auto rotate testimonials
    setInterval(() => {
        currentIndex = (currentIndex + 1) % total;
        showTestimonial(currentIndex);
    }, 5000);
    
    // Make showTestimonial global for onclick
    window.showTestimonial = showTestimonial;
}

// Emergency timer
function initEmergencyTimer() {
    const timerElement = document.getElementById('emergencyTimer');
    if (!timerElement) return;
    
    let seconds = 0;
    const timer = setInterval(() => {
        seconds++;
        const minutes = Math.floor(seconds / 60);
        const secs = seconds % 60;
        timerElement.textContent = 
            `${minutes.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
    }, 1000);
}

// WhatsApp chat integration
function initWhatsAppChat() {
    const whatsappButtons = document.querySelectorAll('.whatsapp-chat-btn');
    whatsappButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const phone = this.getAttribute('data-phone') || '+256704496025';
            const message = this.getAttribute('data-message') || 
                           'Hello! I need plumbing assistance. Can you help?';
            
            const whatsappUrl = `https://wa.me/${phone}?text=${encodeURIComponent(message)}`;
            window.open(whatsappUrl, '_blank');
            
            // Track WhatsApp click
            if (typeof gtag !== 'undefined') {
                gtag('event', 'whatsapp_click', {
                    'event_category': 'engagement',
                    'event_label': 'WhatsApp Chat'
                });
            }
        });
    });
}

// Lazy load images
function initLazyLoading() {
    const lazyImages = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                observer.unobserve(img);
            }
        });
    });
    
    lazyImages.forEach(img => imageObserver.observe(img));
}

// Form validation
function validateForm(form) {
    let isValid = true;
    const requiredFields = form.querySelectorAll('[required]');
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('is-invalid');
            isValid = false;
            
            // Add error message if not exists
            if (!field.nextElementSibling || !field.nextElementSibling.classList.contains('invalid-feedback')) {
                const errorDiv = document.createElement('div');
                errorDiv.className = 'invalid-feedback';
                errorDiv.textContent = 'This field is required';
                field.parentNode.appendChild(errorDiv);
            }
        } else {
            field.classList.remove('is-invalid');
            field.classList.add('is-valid');
            
            // Remove error message
            const errorDiv = field.nextElementSibling;
            if (errorDiv && errorDiv.classList.contains('invalid-feedback')) {
                errorDiv.remove();
            }
        }
    });
    
    return isValid;
}

// Initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initLazyLoading);
} else {
    initLazyLoading();
}