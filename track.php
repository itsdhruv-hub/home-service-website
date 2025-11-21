<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$booking_id = isset($_GET['booking']) ? (int)$_GET['booking'] : 0;

// Fetch booking details
$sql = "SELECT b.*, s.name as service_name, w.name as worker_name, w.phone as worker_phone
        FROM bookings b
        JOIN services s ON b.service_id = s.id
        LEFT JOIN workers w ON b.worker_id = w.id
        WHERE b.id = ? AND b.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $booking_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();

if(!$booking) {
    header("Location: history.php");
    exit();
}

$status_steps = [
    'assigned' => ['text' => 'Service Assigned', 'order' => 1],
    'on_the_way' => ['text' => 'Worker On the Way', 'order' => 2],
    'completed' => ['text' => 'Service Completed', 'order' => 3]
];

$current_step = array_key_exists($booking['status'], $status_steps) ? $status_steps[$booking['status']]['order'] : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Service - Household Service Booking</title>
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
        <h2 class="text-center mb-4">Track Your Service</h2>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4><?php echo $booking['service_name']; ?></h4>
                        <p class="mb-0">Booking ID: <?php echo $booking['id']; ?> | Date: <?php echo date('M d, Y', strtotime($booking['booking_date'])); ?> at <?php echo date('g:i A', strtotime($booking['booking_time'])); ?></p>
                    </div>
                    <div class="card-body">
                        <?php if($booking['worker_name']): ?>
                            <div class="mb-4">
                                <h5>Assigned Worker</h5>
                                <p><strong><?php echo $booking['worker_name']; ?></strong></p>
                                <p>Phone: <?php echo $booking['worker_phone']; ?></p>
                            </div>
                        <?php endif; ?>

                        <h5>Service Progress</h5>
                        <div class="tracking-container">
                            <?php foreach($status_steps as $status => $step): ?>
                                <div class="tracking-step <?php echo ($step['order'] <= $current_step) ? 'active' : ''; ?> <?php echo ($step['order'] < $current_step) ? 'completed' : ''; ?>">
                                    <div class="step-number"><?php echo $step['order']; ?></div>
                                    <div>
                                        <div class="step-title"><?php echo $step['text']; ?></div>
                                        <?php if($step['order'] == $current_step): ?>
                                            <small class="text-muted">In Progress</small>
                                        <?php elseif($step['order'] < $current_step): ?>
                                            <small class="text-success">Completed</small>
                                        <?php else: ?>
                                            <small class="text-muted">Pending</small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="mt-4">
                            <a href="history.php" class="btn btn-primary">Back to Bookings</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-refresh every 30 seconds to update tracking status
        setInterval(function() {
            location.reload();
        }, 30000);
    </script>
</body>
</html>
