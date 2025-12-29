<?php
$page_title = "Our Work Gallery - Plumbing Projects";
$meta_description = "View our plumbing projects gallery including before/after photos, completed work, and equipment. Professional plumbing solutions in Uganda.";
include 'includes/header.php';

$gallery_images = getGalleryImages();
?>

    <!-- Page Header -->
    <section class="page-header py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold text-primary mb-3">Our Work Gallery</h1>
                    <p class="lead mb-4">View our completed plumbing projects and see our quality workmanship</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Filter -->
    <section class="gallery-filter py-3 bg-white">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-center flex-wrap">
                        <button class="btn btn-outline-primary m-1 filter-btn active" data-filter="all">
                            All Projects
                        </button>
                        <button class="btn btn-outline-primary m-1 filter-btn" data-filter="completed_work">
                            Completed Work
                        </button>
                        <button class="btn btn-outline-primary m-1 filter-btn" data-filter="before_after">
                            Before & After
                        </button>
                        <button class="btn btn-outline-primary m-1 filter-btn" data-filter="equipment">
                            Our Equipment
                        </button>
                        <button class="btn btn-outline-primary m-1 filter-btn" data-filter="team">
                            Our Team
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Grid -->
    <section class="gallery-grid py-5">
        <div class="container">
            <?php if (!empty($gallery_images)): ?>
            <div class="row g-4" id="galleryContainer">
                <?php foreach ($gallery_images as $image): ?>
                <div class="col-lg-4 col-md-6 gallery-item" data-category="<?php echo $image['category']; ?>">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="gallery-image">
                            <img src="uploads/gallery/<?php echo $image['image_url']; ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo $image['title']; ?>"
                                 loading="lazy">
                            <div class="gallery-overlay">
                                <div class="overlay-content">
                                    <?php if ($image['title']): ?>
                                    <h5 class="text-white mb-2"><?php echo $image['title']; ?></h5>
                                    <?php endif; ?>
                                    <?php if ($image['description']): ?>
                                    <p class="text-white small mb-0"><?php echo substr($image['description'], 0, 100); ?>...</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <!-- Sample gallery if no images in database -->
            <div class="row g-4" id="galleryContainer">
                <div class="col-lg-4 col-md-6 gallery-item" data-category="completed_work">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="gallery-image">
                            <img src="https://images.unsplash.com/photo-1607472586893-edb57bdc0e39?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                                 class="card-img-top" 
                                 alt="Bathroom Renovation"
                                 loading="lazy">
                            <div class="gallery-overlay">
                                <div class="overlay-content">
                                    <h5 class="text-white mb-2">Bathroom Renovation</h5>
                                    <p class="text-white small mb-0">Complete bathroom plumbing installation</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 gallery-item" data-category="before_after">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="gallery-image">
                            <img src="https://images.unsplash.com/photo-1621967299229-c6a63c8bb4b1?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                                 class="card-img-top" 
                                 alt="Leak Repair"
                                 loading="lazy">
                            <div class="gallery-overlay">
                                <div class="overlay-content">
                                    <h5 class="text-white mb-2">Leak Detection & Repair</h5>
                                    <p class="text-white small mb-0">Before and after pipe leak repair</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 gallery-item" data-category="equipment">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="gallery-image">
                            <img src="https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                                 class="card-img-top" 
                                 alt="Modern Equipment"
                                 loading="lazy">
                            <div class="gallery-overlay">
                                <div class="overlay-content">
                                    <h5 class="text-white mb-2">Modern Plumbing Equipment</h5>
                                    <p class="text-white small mb-0">Latest tools for efficient service</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 gallery-item" data-category="completed_work">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="gallery-image">
                            <img src="https://images.unsplash.com/photo-1600566752355-35792bedcfea?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                                 class="card-img-top" 
                                 alt="Kitchen Plumbing"
                                 loading="lazy">
                            <div class="gallery-overlay">
                                <div class="overlay-content">
                                    <h5 class="text-white mb-2">Kitchen Plumbing</h5>
                                    <p class="text-white small mb-0">Sink and dishwasher installation</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 gallery-item" data-category="team">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="gallery-image">
                            <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                                 class="card-img-top" 
                                 alt="Our Team"
                                 loading="lazy">
                            <div class="gallery-overlay">
                                <div class="overlay-content">
                                    <h5 class="text-white mb-2">Professional Team</h5>
                                    <p class="text-white small mb-0">Our skilled plumbing technicians</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 gallery-item" data-category="before_after">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="gallery-image">
                            <img src="https://images.unsplash.com/photo-1607472586893-edb57bdc0e39?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                                 class="card-img-top" 
                                 alt="Water Heater Installation"
                                 loading="lazy">
                            <div class="gallery-overlay">
                                <div class="overlay-content">
                                    <h5 class="text-white mb-2">Water Heater Installation</h5>
                                    <p class="text-white small mb-0">Tankless water heater setup</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Gallery CTA -->
    <section class="gallery-cta py-5 bg-primary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2 class="display-5 fw-bold mb-3">Need Similar Plumbing Work?</h2>
                    <p class="lead mb-4">Contact us for professional plumbing solutions</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="contact.php" class="btn btn-light btn-lg px-4 me-3">
                        <i class="fas fa-envelope me-2"></i> Get Quote
                    </a>
                    <a href="tel:<?php echo $settings['phone_number']; ?>" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-phone-alt me-2"></i> Call Now
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Modal -->
    <div class="modal fade" id="galleryModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-transparent border-0">
                <div class="modal-body p-0">
                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
                    <img id="modalImage" class="img-fluid rounded" src="" alt="">
                    <div class="image-caption bg-dark bg-opacity-75 text-white p-3 rounded-bottom">
                        <h5 id="modalTitle" class="mb-0"></h5>
                        <p id="modalDescription" class="mb-0 small mt-1"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Gallery filtering
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.filter-btn');
            const galleryItems = document.querySelectorAll('.gallery-item');
            
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Update active button
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Filter items
                    const filter = this.getAttribute('data-filter');
                    
                    galleryItems.forEach(item => {
                        if (filter === 'all' || item.getAttribute('data-category') === filter) {
                            item.style.display = 'block';
                            setTimeout(() => {
                                item.style.opacity = '1';
                            }, 10);
                        } else {
                            item.style.opacity = '0';
                            setTimeout(() => {
                                item.style.display = 'none';
                            }, 300);
                        }
                    });
                });
            });
            
            // Gallery modal
            const galleryImages = document.querySelectorAll('.gallery-image img');
            const galleryModal = new bootstrap.Modal(document.getElementById('galleryModal'));
            
            galleryImages.forEach(image => {
                image.addEventListener('click', function() {
                    document.getElementById('modalImage').src = this.src;
                    document.getElementById('modalImage').alt = this.alt;
                    
                    // Get title and description from overlay
                    const overlay = this.parentElement.querySelector('.overlay-content');
                    if (overlay) {
                        const title = overlay.querySelector('h5');
                        const description = overlay.querySelector('p');
                        
                        if (title) {
                            document.getElementById('modalTitle').textContent = title.textContent;
                        }
                        if (description) {
                            document.getElementById('modalDescription').textContent = description.textContent;
                        }
                    }
                    
                    galleryModal.show();
                });
            });
        });
    </script>

<?php include 'includes/footer.php'; ?>