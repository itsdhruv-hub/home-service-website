<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$booking_id = isset($_GET['booking']) ? (int)$_GET['booking'] : 0;
$message = '';

// Fetch booking details
$sql = "SELECT b.*, s.name as service_name FROM bookings b JOIN services s ON b.service_id = s.id WHERE b.id = ? AND b.user_id = ? AND b.status = 'completed'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $booking_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();

if(!$booking) {
    header("Location: history.php");
    exit();
}

// Check if review already exists
$review_check_sql = "SELECT id FROM reviews WHERE booking_id = ?";
$review_check_stmt = $conn->prepare($review_check_sql);
$review_check_stmt->bind_param("i", $booking_id);
$review_check_stmt->execute();
$review_exists = $review_check_stmt->get_result()->num_rows > 0;

if($_SERVER["REQUEST_METHOD"] == "POST" && !$review_exists) {
    $rating = (int)$_POST['rating'];
    $comment = trim($_POST['comment']);

    if($rating < 1 || $rating > 5) {
        $message = "Invalid rating.";
    } else {
        $insert_sql = "INSERT INTO reviews (booking_id, user_id, rating, comment) VALUES (?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("iiis", $booking_id, $_SESSION['user_id'], $rating, $comment);

        if($insert_stmt->execute()) {
            $message = "Review submitted successfully!";
            $review_exists = true;
        } else {
            $message = "Failed to submit review. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Service - Household Service Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=1">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">ServiceBooking</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="history.php">My Bookings</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Review Your Service</h3>
                        <p class="mb-0"><?php echo $booking['service_name']; ?> - Booking ID: <?php echo $booking['id']; ?></p>
                    </div>
                    <div class="card-body">
                        <?php if($message): ?>
                            <div class="alert alert-info"><?php echo $message; ?></div>
                        <?php endif; ?>

                        <?php if($review_exists): ?>
                            <div class="alert alert-success">You have already submitted a review for this booking.</div>
                        <?php else: ?>
                            <form method="POST">
                                <div class="mb-3">
                                    <label for="rating" class="form-label">Rating (1-5 stars)</label>
                                    <select class="form-control" id="rating" name="rating" required>
                                        <option value="">Select Rating</option>
                                        <option value="5">5 - Excellent</option>
                                        <option value="4">4 - Very Good</option>
                                        <option value="3">3 - Good</option>
                                        <option value="2">2 - Fair</option>
                                        <option value="1">1 - Poor</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="comment" class="form-label">Your Review</label>
                                    <textarea class="form-control" id="comment" name="comment" rows="4" placeholder="Share your experience..." required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Submit Review</button>
                            </form>
                        <?php endif; ?>

                        <div class="mt-3">
                            <a href="history.php" class="btn btn-secondary">Back to Bookings</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
