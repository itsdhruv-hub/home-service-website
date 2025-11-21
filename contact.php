<?php
session_start();
include 'config.php';

$message = '';
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message_text = trim($_POST['message']);

    // Basic validation
    if(empty($name) || empty($email) || empty($subject) || empty($message_text)) {
        $message = "All fields are required.";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } else {
        // In a real application, you would send an email or save to database
        // For now, we'll just show a success message
        $message = "Thank you for your message! We'll get back to you soon.";

        // You could add email sending logic here using mail() or a library like PHPMailer
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Household Service Booking</title>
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
                    <li class="nav-item"><a class="nav-link text-white-50" href="about.php"><i class="fas fa-info-circle me-1"></i>About</a></li>
                    <li class="nav-item"><a class="nav-link active text-white fw-semibold" href="contact.php"><i class="fas fa-envelope me-1"></i>Contact</a></li>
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

    <!-- Contact Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="display-5 fw-bold text-dark">Get in Touch</h2>
                    <p class="lead text-muted">Have questions? We're here to help 24/7.</p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-lg">
                        <div class="card-body p-5">
                            <?php if($message): ?>
                                <div class="alert alert-info"><?php echo $message; ?></div>
                            <?php endif; ?>
                            <form method="POST">
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label fw-semibold">Your Name *</label>
                                        <input type="text" class="form-control form-control-lg" name="name" required>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label fw-semibold">Your Email *</label>
                                        <input type="email" class="form-control form-control-lg" name="email" required>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Subject *</label>
                                    <input type="text" class="form-control form-control-lg" name="subject" required>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Your Message *</label>
                                    <textarea class="form-control form-control-lg" name="message" rows="5" placeholder="Tell us how we can help you..." required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary btn-lg px-5 py-3 fw-semibold">
                                    <i class="fas fa-paper-plane me-2"></i>Send Message
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Info Section -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="display-5 fw-bold text-dark">Contact Information</h2>
                    <p class="lead text-muted">Multiple ways to reach us</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="text-center">
                        <i class="fas fa-phone text-primary fa-3x mb-3"></i>
                        <h5 class="fw-bold">Phone Support</h5>
                        <p class="text-muted">Call us anytime</p>
                        <p class="fw-semibold">+1 (555) 123-4567</p>
                        <small class="text-muted">Mon-Fri: 8AM-8PM<br>Sat-Sun: 9AM-6PM</small>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="text-center">
                        <i class="fas fa-envelope text-success fa-3x mb-3"></i>
                        <h5 class="fw-bold">Email Support</h5>
                        <p class="text-muted">Write to us</p>
                        <p class="fw-semibold">info@servicepro.com</p>
                        <small class="text-muted">We respond within 24 hours</small>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="text-center">
                        <i class="fas fa-map-marker-alt text-warning fa-3x mb-3"></i>
                        <h5 class="fw-bold">Visit Us</h5>
                        <p class="text-muted">Our office</p>
                        <p class="fw-semibold">123 Service Street<br>City, State 12345</p>
                        <small class="text-muted">Business hours only</small>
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
