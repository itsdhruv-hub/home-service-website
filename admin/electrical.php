<?php
session_start();
include '../config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Handle service operations
$message = '';
if($_SERVER["REQUEST_METHOD"] == "POST") {
    if(isset($_POST['add_service'])) {
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = (float)$_POST['price'];
        $duration = (int)$_POST['duration'];

        $stmt = $conn->prepare("INSERT INTO services (category_id, name, description, price, duration) VALUES (2, ?, ?, ?, ?)");
        $stmt->bind_param("ssdi", $name, $description, $price, $duration);

        if($stmt->execute()) {
            $message = "Electrical service added successfully!";
        } else {
            $message = "Error adding service.";
        }
    } elseif(isset($_POST['update_service'])) {
        $id = (int)$_POST['service_id'];
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = (float)$_POST['price'];
        $duration = (int)$_POST['duration'];

        $stmt = $conn->prepare("UPDATE services SET name = ?, description = ?, price = ?, duration = ? WHERE id = ? AND category_id = 2");
        $stmt->bind_param("ssdii", $name, $description, $price, $duration, $id);

        if($stmt->execute()) {
            $message = "Service updated successfully!";
        } else {
            $message = "Error updating service.";
        }
    } elseif(isset($_POST['delete_service'])) {
        $id = (int)$_POST['service_id'];

        $stmt = $conn->prepare("DELETE FROM services WHERE id = ? AND category_id = 2");
        $stmt->bind_param("i", $id);

        if($stmt->execute()) {
            $message = "Service deleted successfully!";
        } else {
            $message = "Error deleting service.";
        }
    }
}

// Fetch electrical services
$sql = "SELECT * FROM services WHERE category_id = 2 ORDER BY name";
$result = $conn->query($sql);
$services = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $services[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Electrical Services Management - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css?v=1">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-tools"></i> Admin Panel
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="carpentry.php">Carpentry</a></li>
                    <li class="nav-item"><a class="nav-link active" href="electrical.php">Electrical</a></li>
                    <li class="nav-item"><a class="nav-link" href="plumbing.php">Plumbing</a></li>
                    <li class="nav-item"><a class="nav-link" href="orders.php">Orders</a></li>
                    <li class="nav-item"><a class="nav-link" href="workers.php">Workers</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row">
            <div class="col-12">
                <h2 class="mb-4">
                    <i class="fas fa-bolt text-warning me-2"></i>Electrical Services Management
                </h2>

                <?php if($message): ?>
                    <div class="alert alert-info"><?php echo $message; ?></div>
                <?php endif; ?>

                <!-- Add New Service -->
                <div class="card mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0"><i class="fas fa-plus me-2"></i>Add New Electrical Service</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Service Name</label>
                                    <input type="text" class="form-control" name="name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Price ($)</label>
                                    <input type="number" step="0.01" class="form-control" name="price" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Duration (minutes)</label>
                                    <input type="number" class="form-control" name="duration" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Description</label>
                                    <input type="text" class="form-control" name="description" required>
                                </div>
                            </div>
                            <button type="submit" name="add_service" class="btn btn-warning text-dark">
                                <i class="fas fa-plus me-2"></i>Add Service
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Services List -->
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Existing Electrical Services</h5>
                    </div>
                    <div class="card-body">
                        <?php if(empty($services)): ?>
                            <p class="text-muted">No electrical services found.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Description</th>
                                            <th>Price</th>
                                            <th>Duration</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($services as $service): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($service['name']); ?></td>
                                                <td><?php echo htmlspecialchars($service['description']); ?></td>
                                                <td>$<?php echo number_format($service['price'], 2); ?></td>
                                                <td><?php echo $service['duration']; ?> min</td>
                                                <td>
                                                    <button class="btn btn-sm btn-warning me-2" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $service['id']; ?>">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>
                                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $service['id']; ?>">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </td>
                                            </tr>

                                            <!-- Edit Modal -->
                                            <div class="modal fade" id="editModal<?php echo $service['id']; ?>" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Edit Service</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <form method="POST">
                                                            <div class="modal-body">
                                                                <input type="hidden" name="service_id" value="<?php echo $service['id']; ?>">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Service Name</label>
                                                                    <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($service['name']); ?>" required>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label">Description</label>
                                                                    <input type="text" class="form-control" name="description" value="<?php echo htmlspecialchars($service['description']); ?>" required>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label">Price ($)</label>
                                                                    <input type="number" step="0.01" class="form-control" name="price" value="<?php echo $service['price']; ?>" required>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label">Duration (minutes)</label>
                                                                    <input type="number" class="form-control" name="duration" value="<?php echo $service['duration']; ?>" required>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" name="update_service" class="btn btn-warning text-dark">Update Service</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Delete Modal -->
                                            <div class="modal fade" id="deleteModal<?php echo $service['id']; ?>" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Delete Service</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p>Are you sure you want to delete "<?php echo htmlspecialchars($service['name']); ?>"?</p>
                                                            <p class="text-danger"><strong>This action cannot be undone!</strong></p>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <form method="POST" style="display: inline;">
                                                                <input type="hidden" name="service_id" value="<?php echo $service['id']; ?>">
                                                                <button type="submit" name="delete_service" class="btn btn-danger">Delete Service</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
