<?php
session_start();
include 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Household Service Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=1">
</head>
<body>
    <!-- Premium Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-gradient-primary shadow-lg">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
                <i class="fas fa-tools text-warning me-2"></i>
                <span class="text-white">ServicePro</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link text-white-50" href="index.php"><i class="fas fa-home me-1"></i>Home</a></li>
                    <li class="nav-item"><a class="nav-link text-white-50" href="services.php"><i class="fas fa-concierge-bell me-1"></i>Services</a></li>
                    <li class="nav-item"><a class="nav-link active text-white fw-semibold" href="about.php"><i class="fas fa-info-circle me-1"></i>About</a></li>
                    <li class="nav-item"><a class="nav-link text-white-50" href="contact.php"><i class="fas fa-envelope me-1"></i>Contact</a></li>
                </ul>
                <ul class="navbar-nav">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav-item"><a class="nav-link text-white-50" href="history.php"><i class="fas fa-calendar-check me-1"></i>My Bookings</a></li>
                        <li class="nav-item"><a class="nav-link text-white-50" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link text-white-50" href="login.php"><i class="fas fa-sign-in-alt me-1"></i>Login</a></li>
                        <li class="nav-item"><a class="nav-link text-warning fw-semibold" href="signup.php"><i class="fas fa-user-plus me-1"></i>Signup</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- About Section -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold text-dark mb-4">Why Choose ServicePro?</h2>
                    <p class="lead text-muted mb-4">We connect you with verified professionals who deliver quality service every time.</p>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-shield-alt text-success fa-2x me-3"></i>
                                <div>
                                    <h6 class="fw-bold mb-0">Verified Professionals</h6>
                                    <small class="text-muted">Background checked experts</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-clock text-primary fa-2x me-3"></i>
                                <div>
                                    <h6 class="fw-bold mb-0">Instant Booking</h6>
                                    <small class="text-muted">Book in under 2 minutes</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-map-marker-alt text-warning fa-2x me-3"></i>
                                <div>
                                    <h6 class="fw-bold mb-0">Real-time Tracking</h6>
                                    <small class="text-muted">Track your service live</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-star text-warning fa-2x me-3"></i>
                                <div>
                                    <h6 class="fw-bold mb-0">Quality Guarantee</h6>
                                    <small class="text-muted">100% satisfaction or refund</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="About Us" class="img-fluid rounded-3 shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="display-5 fw-bold text-dark">Our Mission</h2>
                    <p class="lead text-muted">Making professional home services accessible to everyone</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="text-center">
                        <i class="fas fa-users text-primary fa-3x mb-3"></i>
                        <h5 class="fw-bold">Trusted Community</h5>
                        <p class="text-muted">Building trust through verified professionals and transparent service delivery.</p>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="text-center">
                        <i class="fas fa-handshake text-success fa-3x mb-3"></i>
                        <h5 class="fw-bold">Quality Assurance</h5>
                        <p class="text-muted">Every service comes with our quality guarantee and satisfaction promise.</p>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="text-center">
                        <i class="fas fa-rocket text-warning fa-3x mb-3"></i>
                        <h5 class="fw-bold">Innovation</h5>
                        <p class="text-muted">Using technology to make booking and tracking services simple and efficient.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-tools text-warning me-2"></i>ServicePro
                    </h5>
                    <p class="text-white-50">Your trusted partner for all home service needs. Professional, reliable, and affordable.</p>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5 class="fw-bold mb-3">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php" class="text-white-50 text-decoration-none">Home</a></li>
                        <li class="mb-2"><a href="services.php" class="text-white-50 text-decoration-none">Our Services</a></li>
                        <li class="mb-2"><a href="about.php" class="text-white-50 text-decoration-none">About Us</a></li>
                        <li class="mb-2"><a href="contact.php" class="text-white-50 text-decoration-none">Contact</a></li>
                        <li class="mb-2"><a href="admin/login.php" class="text-white-50 text-decoration-none">Admin Login</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5 class="fw-bold mb-3">Contact Info</h5>
                    <ul class="list-unstyled text-white-50">
                        <li class="mb-2"><i class="fas fa-phone me-2"></i>+1 (555) 123-4567</li>
                        <li class="mb-2"><i class="fas fa-envelope me-2"></i>info@servicepro.com</li>
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i>123 Service Street, City, State</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p class="mb-0">&copy; 2024 ServicePro. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
