<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Yekolaa - Learn Anything, Anywhere' ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #1c1d1f;
            --secondary-color: #6f6f6f;
            --accent-color: #a435f0;
            --success-color: #1fbd50;
            --warning-color: #f69c08;
            --danger-color: #d41b2c;
            --light-bg: #f7f9fa;
            --border-color: #d1d7dc;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            color: var(--primary-color);
            line-height: 1.6;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--accent-color) !important;
        }
        
        .navbar-nav .nav-link {
            font-weight: 500;
            color: var(--primary-color) !important;
            margin: 0 0.5rem;
        }
        
        .navbar-nav .nav-link:hover {
            color: var(--accent-color) !important;
        }
        
        .btn-primary {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
            font-weight: 600;
            padding: 0.75rem 1.5rem;
        }
        
        .btn-primary:hover {
            background-color: #8b2bd9;
            border-color: #8b2bd9;
        }
        
        .btn-outline-primary {
            color: var(--accent-color);
            border-color: var(--accent-color);
            font-weight: 600;
        }
        
        .btn-outline-primary:hover {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
        }
        
        .card {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        
        .course-card {
            height: 100%;
        }
        
        .course-card img {
            height: 200px;
            object-fit: cover;
        }
        
        .course-price {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary-color);
        }
        
        .course-rating {
            color: var(--warning-color);
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--accent-color) 0%, #8b2bd9 100%);
            color: white;
            padding: 4rem 0;
        }
        
        .category-badge {
            background-color: var(--light-bg);
            color: var(--secondary-color);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
        }
        
        .footer {
            background-color: var(--primary-color);
            color: white;
            padding: 3rem 0 1rem;
        }
        
        .footer h5 {
            color: var(--accent-color);
            font-weight: 600;
        }
        
        .footer a {
            color: #b0b0b0;
            text-decoration: none;
        }
        
        .footer a:hover {
            color: white;
        }
        
        .search-box {
            background: white;
            border-radius: 25px;
            padding: 0.75rem 1.5rem;
            border: 1px solid var(--border-color);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .search-box:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(164, 53, 240, 0.1);
        }
        
        .stats-card {
            background: linear-gradient(135deg, var(--accent-color) 0%, #8b2bd9 100%);
            color: white;
            border-radius: 12px;
            padding: 2rem;
        }
        
        .stats-number {
            font-size: 2.5rem;
            font-weight: 700;
        }
        
        .instructor-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .progress-bar {
            background-color: var(--accent-color);
        }
        
        .badge-custom {
            background-color: var(--accent-color);
            color: white;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url() ?>">
                <i class="fas fa-graduation-cap me-2"></i>Yekolaa
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url() ?>">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Categories
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= base_url('courses/development') ?>">Development</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('courses/business') ?>">Business</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('courses/design') ?>">Design</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('courses/marketing') ?>">Marketing</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('courses') ?>">Courses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('instructors') ?>">Instructors</a>
                    </li>
                </ul>
                
                <!-- Search Bar -->
                <form class="d-flex me-3" style="width: 300px;">
                    <input class="form-control search-box" type="search" placeholder="Search for courses..." aria-label="Search">
                </form>
                
                <ul class="navbar-nav">
                    <?php if ($isLoggedIn): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-1"></i><?= $currentUser->name ?? 'User' ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                                <?php if (isset($currentUser->role)): ?>
                                    <?php if ($currentUser->role === 'instructor'): ?>
                                        <li><a class="dropdown-item" href="<?= base_url('instructor/profile') ?>">Profile</a></li>
                                        <li><a class="dropdown-item" href="<?= base_url('instructor/courses') ?>">My Courses</a></li>
                                        <li><a class="dropdown-item" href="<?= base_url('instructor/analytics') ?>">Analytics</a></li>
                                        <li><a class="dropdown-item" href="<?= base_url('instructor/earnings') ?>">Earnings</a></li>
                                    <?php elseif ($currentUser->role === 'student'): ?>
                                        <li><a class="dropdown-item" href="<?= base_url('student/profile') ?>">Profile</a></li>
                                        <li><a class="dropdown-item" href="<?= base_url('student/my-courses') ?>">My Courses</a></li>
                                        <li><a class="dropdown-item" href="<?= base_url('student/certificates') ?>">Certificates</a></li>
                                    <?php elseif ($currentUser->role === 'admin'): ?>
                                        <?php if (isset($currentUser->name) && $currentUser->name === 'QA Administrator'): ?>
                                            <li><a class="dropdown-item" href="<?= base_url('admin/quality-assurance') ?>">QA Dashboard</a></li>
                                            <li><a class="dropdown-item" href="<?= base_url('admin/quality-assurance/course-reviews') ?>">Course Reviews</a></li>
                                            <li><a class="dropdown-item" href="<?= base_url('admin/quality-assurance/testing-reports') ?>">Testing Reports</a></li>
                                            <li><a class="dropdown-item" href="<?= base_url('admin/quality-assurance/user-feedback') ?>">User Feedback</a></li>
                                            <li><a class="dropdown-item" href="<?= base_url('admin/quality-assurance/quality-metrics') ?>">Quality Metrics</a></li>
                                            <li><a class="dropdown-item" href="<?= base_url('admin/quality-assurance/quality-standards') ?>">Quality Standards</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><span class="dropdown-item-text text-muted"><small>QA Administrator - Limited Access</small></span></li>
                                        <?php else: ?>
                                            <li><a class="dropdown-item" href="<?= base_url('admin/dashboard') ?>">Admin Dashboard</a></li>
                                            <li><a class="dropdown-item" href="<?= base_url('admin/users') ?>">Manage Users</a></li>
                                            <li><a class="dropdown-item" href="<?= base_url('admin/courses') ?>">Manage Courses</a></li>
                                            <li><a class="dropdown-item" href="<?= base_url('admin/analytics') ?>">Analytics</a></li>
                                            <li><a class="dropdown-item" href="<?= base_url('admin/staff') ?>">Staff Management</a></li>
                                            <li><a class="dropdown-item" href="<?= base_url('admin/purchases') ?>">Purchase Management</a></li>
                                            <li><a class="dropdown-item" href="<?= base_url('admin/storage') ?>">Storage Management</a></li>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <li><a class="dropdown-item" href="<?= base_url('profile') ?>">Profile</a></li>
                                        <li><a class="dropdown-item" href="<?= base_url('my-courses') ?>">My Courses</a></li>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <li><a class="dropdown-item" href="<?= base_url('profile') ?>">Profile</a></li>
                                    <li><a class="dropdown-item" href="<?= base_url('my-courses') ?>">My Courses</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?= base_url('auth/logout') ?>">Logout</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('cart') ?>">
                                <i class="fas fa-shopping-cart"></i>
                                <?php if ($cartCount > 0): ?>
                                    <span class="badge bg-danger ms-1"><?= $cartCount ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('auth/login') ?>">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary ms-2" href="<?= base_url('auth/register') ?>">Sign Up</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="footer mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Yekolaa</h5>
                    <p class="text-muted">Transform your life through education. Learn from the best instructors around the world.</p>
                    <div class="social-links">
                        <a href="#" class="me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="me-3"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="me-3"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Categories</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Development</a></li>
                        <li><a href="#">Business</a></li>
                        <li><a href="#">Design</a></li>
                        <li><a href="#">Marketing</a></li>
                        <li><a href="#">Music</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Support</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="<?= base_url('legal/privacy') ?>">Privacy Policy</a></li>
                        <li><a href="<?= base_url('legal/terms') ?>">Terms of Service</a></li>
                        <li><a href="<?= base_url('legal/refund') ?>">Refund Policy</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>For Instructors</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Become an Instructor</a></li>
                        <li><a href="#">Instructor Resources</a></li>
                        <li><a href="#">Teaching Guidelines</a></li>
                        <li><a href="#">Revenue Sharing</a></li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; 2024 Yekolaa. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <img src="https://via.placeholder.com/200x30/ffffff/666666?text=Payment+Methods" alt="Payment Methods" class="img-fluid">
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        // Add smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Add loading states to buttons
        document.querySelectorAll('.btn').forEach(button => {
            button.addEventListener('click', function() {
                if (!this.classList.contains('disabled')) {
                    this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Loading...';
                    this.classList.add('disabled');
                }
            });
        });
    </script>
</body>
</html> 