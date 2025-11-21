<?php
session_start();
include '../config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$message = '';

// Handle status updates
if(isset($_POST['update_status'])) {
    $booking_id = (int)$_POST['booking_id'];
    $new_status = $_POST['status'];
    $worker_id = isset($_POST['worker_id']) ? (int)$_POST['worker_id'] : null;

    $update_sql = "UPDATE bookings SET status = ?";
    $params = [$new_status];
    $types = "s";

    if($worker_id) {
        $update_sql .= ", worker_id = ?";
        $params[] = $worker_id;
        $types .= "i";
    }

    $update_sql .= " WHERE id = ?";
    $params[] = $booking_id;
    $types .= "i";

    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param($types, ...$params);

    if($stmt->execute()) {
        $message = "Booking status updated successfully!";
    } else {
        $message = "Failed to update booking status.";
    }
}

// Fetch all bookings with details
$sql = "SELECT b.*, s.name as service_name, c.name as category_name, u.name as user_name, u.phone as user_phone, w.name as worker_name
        FROM bookings b
        JOIN services s ON b.service_id = s.id
        JOIN categories c ON s.category_id = c.id
        JOIN users u ON b.user_id = u.id
        LEFT JOIN workers w ON b.worker_id = w.id
        ORDER BY b.created_at DESC";
$result = $conn->query($sql);
$bookings = [];
while($row = $result->fetch_assoc()) {
    $bookings[] = $row;
}

// Fetch workers for assignment
$workers_sql = "SELECT w.*, c.name as category_name FROM workers w JOIN categories c ON w.category_id = c.id ORDER BY w.name";
$workers_result = $conn->query($workers_sql);
$workers = [];
while($row = $workers_result->fetch_assoc()) {
    $workers[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css?v=1">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Admin Panel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active" href="orders.php">Orders</a></li>
                    <li class="nav-item"><a class="nav-link" href="workers.php">Workers</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <h2 class="mb-4">Manage Orders</h2>

        <?php if($message): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Service</th>
                        <th>Date & Time</th>
                        <th>Worker</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($bookings as $booking): ?>
                        <tr>
                            <td><?php echo $booking['id']; ?></td>
                            <td><?php echo $booking['user_name']; ?><br><small><?php echo $booking['user_phone']; ?></small></td>
                            <td><?php echo $booking['service_name']; ?> (<?php echo $booking['category_name']; ?>)</td>
                            <td><?php echo date('M d, Y', strtotime($booking['booking_date'])); ?><br><?php echo date('g:i A', strtotime($booking['booking_time'])); ?></td>
                            <td><?php echo $booking['worker_name'] ?: 'Not assigned'; ?></td>
                            <td><span class="status-badge status-<?php echo $booking['status']; ?>"><?php echo ucfirst(str_replace('_', ' ', $booking['status'])); ?></span></td>
                            <td>
                                <button class="btn btn-sm btn-info me-1" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $booking['id']; ?>">View</button>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#updateModal<?php echo $booking['id']; ?>">Update</button>
                            </td>
                        </tr>

                        <!-- View Modal -->
                        <div class="modal fade" id="viewModal<?php echo $booking['id']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Booking Details #<?php echo $booking['id']; ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <h6>Customer Information</h6>
                                                <p><strong>Name:</strong> <?php echo htmlspecialchars($booking['user_name']); ?></p>
                                                <p><strong>Phone:</strong> <?php echo htmlspecialchars($booking['user_phone']); ?></p>
                                            </div>
                                            <div class="col-md-6">
                                                <h6>Service Information</h6>
                                                <p><strong>Service:</strong> <?php echo htmlspecialchars($booking['service_name']); ?></p>
                                                <p><strong>Category:</strong> <?php echo htmlspecialchars($booking['category_name']); ?></p>
                                                <p><strong>Date & Time:</strong> <?php echo date('M d, Y', strtotime($booking['booking_date'])); ?> at <?php echo date('g:i A', strtotime($booking['booking_time'])); ?></p>
                                                <p><strong>Status:</strong> <span class="status-badge status-<?php echo $booking['status']; ?>"><?php echo ucfirst(str_replace('_', ' ', $booking['status'])); ?></span></p>
                                                <p><strong>Worker:</strong> <?php echo htmlspecialchars($booking['worker_name'] ?: 'Not assigned'); ?></p>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-12">
                                                <h6>Additional Details</h6>
                                                <p><strong>Address:</strong> <?php echo htmlspecialchars($booking['address']); ?></p>
                                                <p><strong>Notes:</strong> <?php echo htmlspecialchars($booking['notes']); ?></p>
                                                <p><strong>Created:</strong> <?php echo date('M d, Y H:i', strtotime($booking['created_at'])); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Update Modal -->
                        <div class="modal fade" id="updateModal<?php echo $booking['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Update Booking #<?php echo $booking['id']; ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST">
                                        <div class="modal-body">
                                            <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                            <div class="mb-3">
                                                <label for="status<?php echo $booking['id']; ?>" class="form-label">Status</label>
                                                <select class="form-control" id="status<?php echo $booking['id']; ?>" name="status" required>
                                                    <option value="pending" <?php echo $booking['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                    <option value="confirmed" <?php echo $booking['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                                    <option value="assigned" <?php echo $booking['status'] == 'assigned' ? 'selected' : ''; ?>>Assigned</option>
                                                    <option value="on_the_way" <?php echo $booking['status'] == 'on_the_way' ? 'selected' : ''; ?>>On the Way</option>
                                                    <option value="completed" <?php echo $booking['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                    <option value="cancelled" <?php echo $booking['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="worker<?php echo $booking['id']; ?>" class="form-label">Assign Worker</label>
                                                <select class="form-control" id="worker<?php echo $booking['id']; ?>" name="worker_id">
                                                    <option value="">Select Worker</option>
                                                    <?php foreach($workers as $worker): ?>
                                                        <option value="<?php echo $worker['id']; ?>" <?php echo $booking['worker_id'] == $worker['id'] ? 'selected' : ''; ?>><?php echo $worker['name']; ?> (<?php echo $worker['category_name']; ?>)</option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" name="update_status" class="btn btn-primary">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
