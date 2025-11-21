<?php
session_start();
include 'config.php';

// Handle booking submission
$message = '';
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book_service'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $category_id = (int)$_POST['category_id'];
    $problem_description = trim($_POST['problem_description']);
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];

    // Get first service from category
    $service_sql = "SELECT id, name FROM services WHERE category_id = ? LIMIT 1";
    $service_stmt = $conn->prepare($service_sql);
    $service_stmt->bind_param("i", $category_id);
    $service_stmt->execute();
    $service_result = $service_stmt->get_result();
    $service = $service_result->fetch_assoc();

    if($service) {
        $service_id = $service['id'];
        $service_name = $service['name'];

        // Check availability
        $check_sql = "SELECT COUNT(*) as count FROM bookings WHERE service_id = ? AND booking_date = ? AND booking_time = ? AND status != 'cancelled'";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("iss", $service_id, $booking_date, $booking_time);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        $count = $check_result->fetch_assoc()['count'];

        if($count > 0) {
            $message = "This time slot is already booked. Please choose another time.";
        } else {
            // Insert booking
            $notes = "Customer Details:\nName: $name\nEmail: $email\nPhone: $phone\n\nProblem: $problem_description";
            $insert_sql = "INSERT INTO bookings (user_id, service_id, booking_date, booking_time, address, notes, customer_name, customer_email, customer_phone) VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->bind_param("isssssss", $service_id, $booking_date, $booking_time, $address, $notes, $name, $email, $phone);

            if($insert_stmt->execute()) {
                $booking_id = $conn->insert_id;
                $message = "Booking successful! Your booking ID is: " . $booking_id . ". We'll contact you soon.";
            } else {
                $message = "Booking failed. Please try again.";
            }
        }
    } else {
        $message = "No services available for this category.";
    }
}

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
    <title>Household Service Booking</title>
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
                    <li class="nav-item"><a class="nav-link active text-white fw-semibold" href="index.php"><i class="fas fa-home me-1"></i>Home</a></li>
                    <li class="nav-item"><a class="nav-link text-white-50" href="services.php"><i class="fas fa-concierge-bell me-1"></i>Services</a></li>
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

    <!-- Hero Section with Video Slideshow -->
    <section id="home" class="hero-section bg-gradient-primary text-white position-relative">
        <div class="container">
            <div class="row align-items-center min-vh-75">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">Professional Home Services<br><span class="text-warning">at Your Doorstep</span></h1>
                    <p class="lead mb-4 text-white-75">Get instant quotes and book trusted professionals for all your home service needs. No login required!</p>
                    <div class="offer-banner bg-warning text-dark p-3 rounded-3 mb-4">
                        <h4 class="mb-0"><i class="fas fa-percent me-2"></i>Special Offer: 20% OFF on All Services!</h4>
                        <small>Limited time offer - Book now and save big!</small>
                    </div>
                    <a href="services.php" class="btn btn-warning btn-lg px-4 py-3 fw-semibold">
                        <i class="fas fa-arrow-down me-2"></i>Explore Services
                    </a>
                </div>
                <div class="col-lg-6">
                    <!-- Video Carousel -->
                    <div id="videoCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#videoCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                            <button type="button" data-bs-target="#videoCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                            <button type="button" data-bs-target="#videoCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                        </div>
                        <div class="carousel-inner rounded-3 shadow-lg carousel-attractive">
                            <div class="carousel-item active">
                                <video class="d-block w-100 carousel-video" autoplay muted playsinline>
                                    <source src="VV1.mp4" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                                <div class="carousel-caption d-none d-md-block carousel-caption-attractive">
                                    <h5 class="fw-bold text-shadow">Premium Plumbing Services</h5>
                                    <p class="lead text-shadow">Expert solutions for all your plumbing needs - 20% OFF!</p>
                                    <span class="badge bg-warning text-dark fs-6">Special Offer</span>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <video class="d-block w-100 carousel-video" autoplay muted playsinline>
                                    <source src="VV2.mp4" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                                <div class="carousel-caption d-none d-md-block carousel-caption-attractive">
                                    <h5 class="fw-bold text-shadow">Electrical Excellence</h5>
                                    <p class="lead text-shadow">Professional electrical work with guaranteed satisfaction</p>
                                    <span class="badge bg-warning text-dark fs-6">20% Discount</span>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <video class="d-block w-100 carousel-video" autoplay muted playsinline>
                                    <source src="VV3.mp4" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                                <div class="carousel-caption d-none d-md-block carousel-caption-attractive">
                                    <h5 class="fw-bold text-shadow">Master Carpentry</h5>
                                    <p class="lead text-shadow">Quality craftsmanship for your home improvements</p>
                                    <span class="badge bg-warning text-dark fs-6">Best Rates</span>
                                </div>
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#videoCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#videoCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const carousel = document.getElementById('videoCarousel');
            const videos = carousel.querySelectorAll('video');

            videos.forEach((video, index) => {
                video.addEventListener('ended', function() {
                    // Move to the next slide when video ends
                    const nextIndex = (index + 1) % videos.length;
                    const bsCarousel = new bootstrap.Carousel(carousel);
                    bsCarousel.to(nextIndex);
                });
            });
        });
    </script>
</body>
</html>
