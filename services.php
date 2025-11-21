<?php
session_start();
include 'config.php';

// Fetch categories
$sql = "SELECT * FROM categories";
$result = $conn->query($sql);
$categories = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services - Household Service Booking</title>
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
                    <li class="nav-item"><a class="nav-link active text-white fw-semibold" href="services.php"><i class="fas fa-concierge-bell me-1"></i>Services</a></li>
                    <li class="nav-item"><a class="nav-link text-white-50" href="about.php"><i class="fas fa-info-circle me-1"></i>About</a></li>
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

    <!-- Services Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="display-5 fw-bold text-dark">Our Premium Services</h2>
                    <p class="lead text-muted">Click any service below to book instantly - no registration required!</p>
                </div>
            </div>
            <div class="row">
                <?php foreach($categories as $category): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card service-card h-100 border-0 shadow-lg hover-lift">
                            <div class="card-body text-center p-4">
                                <div class="service-icon mb-3">
                                    <i class="fas fa-<?php echo htmlspecialchars($category['icon']); ?> fa-4x text-primary"></i>
                                </div>
                                <h5 class="card-title fw-bold text-dark mb-3"><?php echo htmlspecialchars($category['name']); ?></h5>
                                <p class="card-text text-muted mb-4" style="min-height: 60px;"><?php echo htmlspecialchars($category['description']); ?></p>
                                <?php if(isset($_SESSION['user_id'])): ?>
                                    <a href="book.php?category=<?php echo $category['id']; ?>" class="btn btn-primary btn-lg px-4 py-2 fw-semibold">
                                        <i class="fas fa-calendar-check me-2"></i>Book Now
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-primary btn-lg px-4 py-2 fw-semibold" onclick="window.location.href='login.php'">
                                        <i class="fas fa-sign-in-alt me-2"></i>Login to Book
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5 bg-primary text-white">
        <div class="container text-center">
            <h2 class="display-5 fw-bold mb-4">Ready to Book a Service?</h2>
            <p class="lead mb-4">Join thousands of satisfied customers who trust ServicePro for their home service needs.</p>
            <?php if(!isset($_SESSION['user_id'])): ?>
                <a href="signup.php" class="btn btn-warning btn-lg px-4 py-3 fw-semibold">
                    <i class="fas fa-user-plus me-2"></i>Create Account & Book
                </a>
            <?php else: ?>
                <a href="index.php" class="btn btn-warning btn-lg px-4 py-3 fw-semibold">
                    <i class="fas fa-arrow-left me-2"></i>Back to Home
                </a>
            <?php endif; ?>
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
