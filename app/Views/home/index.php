<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Learn Without Limits</h1>
                <p class="lead mb-4">Start, switch, or advance your career with thousands of courses from world-class universities and companies.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= base_url('courses') ?>" class="btn btn-light btn-lg px-4">
                        <i class="fas fa-play me-2"></i>Explore Courses
                    </a>
                    <a href="<?= base_url('auth/register') ?>" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-user-plus me-2"></i>Join for Free
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="https://via.placeholder.com/600x400/a435f0/ffffff?text=Learning+Platform" alt="Learning Platform" class="img-fluid rounded-3 shadow">
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stats-card">
                    <div class="stats-number">10K+</div>
                    <div class="text-white-50">Online Courses</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stats-card">
                    <div class="stats-number">500+</div>
                    <div class="text-white-50">Expert Instructors</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stats-card">
                    <div class="stats-number">50K+</div>
                    <div class="text-white-50">Active Students</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stats-card">
                    <div class="stats-number">95%</div>
                    <div class="text-white-50">Success Rate</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Courses Section -->
<section class="py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-lg-8">
                <h2 class="fw-bold">Featured Courses</h2>
                <p class="text-muted">Discover the most popular courses chosen by our community</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="<?= base_url('courses') ?>" class="btn btn-outline-primary">View All Courses</a>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card course-card h-100">
                    <img src="https://via.placeholder.com/300x200/667eea/ffffff?text=Web+Development" class="card-img-top" alt="Web Development">
                    <div class="card-body d-flex flex-column">
                        <span class="category-badge mb-2">Development</span>
                        <h5 class="card-title">Complete Web Development Bootcamp</h5>
                        <p class="card-text text-muted">Learn HTML, CSS, JavaScript, React, Node.js and more!</p>
                        <div class="d-flex align-items-center mb-2">
                            <div class="course-rating me-2">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <small class="text-muted">(2,847 reviews)</small>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-auto">
                            <div class="course-price">$89.99</div>
                            <a href="<?= base_url('courses/web-development') ?>" class="btn btn-primary btn-sm">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card course-card h-100">
                    <img src="https://via.placeholder.com/300x200/764ba2/ffffff?text=Data+Science" class="card-img-top" alt="Data Science">
                    <div class="card-body d-flex flex-column">
                        <span class="category-badge mb-2">Data Science</span>
                        <h5 class="card-title">Python for Data Science & ML</h5>
                        <p class="card-text text-muted">Master Python programming and machine learning algorithms</p>
                        <div class="d-flex align-items-center mb-2">
                            <div class="course-rating me-2">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <small class="text-muted">(1,923 reviews)</small>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-auto">
                            <div class="course-price">$94.99</div>
                            <a href="<?= base_url('courses/data-science') ?>" class="btn btn-primary btn-sm">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card course-card h-100">
                    <img src="https://via.placeholder.com/300x200/f093fb/ffffff?text=Digital+Marketing" class="card-img-top" alt="Digital Marketing">
                    <div class="card-body d-flex flex-column">
                        <span class="category-badge mb-2">Marketing</span>
                        <h5 class="card-title">Digital Marketing Masterclass</h5>
                        <p class="card-text text-muted">Learn SEO, Social Media, PPC, and Content Marketing</p>
                        <div class="d-flex align-items-center mb-2">
                            <div class="course-rating me-2">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                            <small class="text-muted">(3,156 reviews)</small>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-auto">
                            <div class="course-price">$79.99</div>
                            <a href="<?= base_url('courses/digital-marketing') ?>" class="btn btn-primary btn-sm">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card course-card h-100">
                    <img src="https://via.placeholder.com/300x200/f5576c/ffffff?text=UI+UX+Design" class="card-img-top" alt="UI/UX Design">
                    <div class="card-body d-flex flex-column">
                        <span class="category-badge mb-2">Design</span>
                        <h5 class="card-title">UI/UX Design Fundamentals</h5>
                        <p class="card-text text-muted">Create beautiful and functional user interfaces</p>
                        <div class="d-flex align-items-center mb-2">
                            <div class="course-rating me-2">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <small class="text-muted">(1,647 reviews)</small>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-auto">
                            <div class="course-price">$84.99</div>
                            <a href="<?= base_url('courses/ui-ux-design') ?>" class="btn btn-primary btn-sm">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Explore by Category</h2>
            <p class="text-muted">Find the perfect course in your field of interest</p>
        </div>
        
        <div class="row">
            <div class="col-lg-2 col-md-4 col-6 mb-4">
                <a href="<?= base_url('courses/development') ?>" class="text-decoration-none">
                    <div class="card text-center h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <i class="fas fa-code fa-2x text-primary mb-3"></i>
                            <h6 class="card-title">Development</h6>
                            <small class="text-muted">1,200+ courses</small>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-lg-2 col-md-4 col-6 mb-4">
                <a href="<?= base_url('courses/business') ?>" class="text-decoration-none">
                    <div class="card text-center h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <i class="fas fa-briefcase fa-2x text-success mb-3"></i>
                            <h6 class="card-title">Business</h6>
                            <small class="text-muted">800+ courses</small>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-lg-2 col-md-4 col-6 mb-4">
                <a href="<?= base_url('courses/design') ?>" class="text-decoration-none">
                    <div class="card text-center h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <i class="fas fa-palette fa-2x text-warning mb-3"></i>
                            <h6 class="card-title">Design</h6>
                            <small class="text-muted">600+ courses</small>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-lg-2 col-md-4 col-6 mb-4">
                <a href="<?= base_url('courses/marketing') ?>" class="text-decoration-none">
                    <div class="card text-center h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <i class="fas fa-bullhorn fa-2x text-info mb-3"></i>
                            <h6 class="card-title">Marketing</h6>
                            <small class="text-muted">500+ courses</small>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-lg-2 col-md-4 col-6 mb-4">
                <a href="<?= base_url('courses/music') ?>" class="text-decoration-none">
                    <div class="card text-center h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <i class="fas fa-music fa-2x text-danger mb-3"></i>
                            <h6 class="card-title">Music</h6>
                            <small class="text-muted">300+ courses</small>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-lg-2 col-md-4 col-6 mb-4">
                <a href="<?= base_url('courses/photography') ?>" class="text-decoration-none">
                    <div class="card text-center h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <i class="fas fa-camera fa-2x text-secondary mb-3"></i>
                            <h6 class="card-title">Photography</h6>
                            <small class="text-muted">400+ courses</small>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Instructors Section -->
<section class="py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-lg-8">
                <h2 class="fw-bold">Learn from the Best</h2>
                <p class="text-muted">Meet our top-rated instructors who are experts in their fields</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="<?= base_url('instructors') ?>" class="btn btn-outline-primary">View All Instructors</a>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <img src="https://via.placeholder.com/100x100/667eea/ffffff?text=JD" alt="John Doe" class="instructor-avatar mb-3">
                        <h5 class="card-title">John Doe</h5>
                        <p class="text-muted">Web Development Expert</p>
                        <div class="course-rating mb-2">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <span class="ms-1 text-muted">4.9</span>
                        </div>
                        <small class="text-muted">50+ courses • 100K+ students</small>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <img src="https://via.placeholder.com/100x100/764ba2/ffffff?text=JS" alt="Jane Smith" class="instructor-avatar mb-3">
                        <h5 class="card-title">Jane Smith</h5>
                        <p class="text-muted">Data Science Specialist</p>
                        <div class="course-rating mb-2">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <span class="ms-1 text-muted">4.8</span>
                        </div>
                        <small class="text-muted">35+ courses • 75K+ students</small>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <img src="https://via.placeholder.com/100x100/f093fb/ffffff?text=MB" alt="Mike Brown" class="instructor-avatar mb-3">
                        <h5 class="card-title">Mike Brown</h5>
                        <p class="text-muted">Digital Marketing Guru</p>
                        <div class="course-rating mb-2">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <span class="ms-1 text-muted">4.9</span>
                        </div>
                        <small class="text-muted">40+ courses • 90K+ students</small>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <img src="https://via.placeholder.com/100x100/f5576c/ffffff?text=SW" alt="Sarah Wilson" class="instructor-avatar mb-3">
                        <h5 class="card-title">Sarah Wilson</h5>
                        <p class="text-muted">UI/UX Design Expert</p>
                        <div class="course-rating mb-2">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <span class="ms-1 text-muted">4.7</span>
                        </div>
                        <small class="text-muted">25+ courses • 60K+ students</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-5 bg-primary text-white">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Ready to Start Learning?</h2>
        <p class="lead mb-4">Join thousands of students who are already learning on Yekolaa</p>
        <a href="<?= base_url('auth/register') ?>" class="btn btn-light btn-lg px-5">
            <i class="fas fa-rocket me-2"></i>Get Started Today
        </a>
    </div>
</section>

<?= $this->endSection() ?> 