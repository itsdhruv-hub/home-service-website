<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$message = '';

// Fetch category details
$category_sql = "SELECT * FROM categories WHERE id = ?";
$category_stmt = $conn->prepare($category_sql);
$category_stmt->bind_param("i", $category_id);
$category_stmt->execute();
$category_result = $category_stmt->get_result();
$category = $category_result->fetch_assoc();

if(!$category) {
    header("Location: index.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];
    $address = trim($_POST['address']);
    $problem_description = trim($_POST['problem_description']);
    $notes = trim($_POST['notes']);

    // Combine problem description and notes
    $full_notes = "Problem: " . $problem_description;
    if(!empty($notes)) {
        $full_notes .= "\n\nAdditional Notes: " . $notes;
    }

    // For now, we'll assign a default service based on category (in real app, this would be more sophisticated)
    // Let's get the first service from this category
    $service_sql = "SELECT id FROM services WHERE category_id = ? LIMIT 1";
    $service_stmt = $conn->prepare($service_sql);
    $service_stmt->bind_param("i", $category_id);
    $service_stmt->execute();
    $service_result = $service_stmt->get_result();
    $service = $service_result->fetch_assoc();

    if(!$service) {
        $message = "No services available for this category.";
    } else {
        $service_id = $service['id'];

        // Check if slot is available (basic check - in real app, more complex logic needed)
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
            $insert_sql = "INSERT INTO bookings (user_id, service_id, booking_date, booking_time, address, notes) VALUES (?, ?, ?, ?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->bind_param("iissss", $_SESSION['user_id'], $service_id, $booking_date, $booking_time, $address, $full_notes);

            if($insert_stmt->execute()) {
                $booking_id = $conn->insert_id;
                $message = "Booking successful! Booking ID: " . $booking_id;

                // Simulate WhatsApp confirmation (in real app, integrate with WhatsApp API)
                // For now, just log it
                error_log("WhatsApp confirmation sent for booking ID: " . $booking_id);
            } else {
                $message = "Booking failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Service - Household Service Booking</title>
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
                        <h3>Book <?php echo $category['name']; ?> Service</h3>
                        <p class="mb-0">Please provide details about the problem you need help with</p>
                    </div>
                    <div class="card-body">
                        <?php if($message): ?>
                            <div class="alert alert-info"><?php echo $message; ?></div>
                        <?php endif; ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label for="booking_date" class="form-label">Preferred Date</label>
                                <input type="date" class="form-control" id="booking_date" name="booking_date" min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="booking_time" class="form-label">Preferred Time</label>
                                <select class="form-control" id="booking_time" name="booking_time" required>
                                    <option value="">Select Time</option>
                                    <option value="09:00">9:00 AM</option>
                                    <option value="10:00">10:00 AM</option>
                                    <option value="11:00">11:00 AM</option>
                                    <option value="12:00">12:00 PM</option>
                                    <option value="13:00">1:00 PM</option>
                                    <option value="14:00">2:00 PM</option>
                                    <option value="15:00">3:00 PM</option>
                                    <option value="16:00">4:00 PM</option>
                                    <option value="17:00">5:00 PM</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label">Service Address</label>
                                <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="problem_description" class="form-label">Problem Description</label>
                                <textarea class="form-control" id="problem_description" name="problem_description" rows="4" placeholder="Please describe the problem you are facing in detail..." required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="notes" class="form-label">Additional Notes (Optional)</label>
                                <textarea class="form-control" id="notes" name="notes" rows="2" placeholder="Any additional information..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Confirm Booking</button>
                            <a href="index.php" class="btn btn-secondary">Back</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
