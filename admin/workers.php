<?php
session_start();
include '../config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$message = '';

// Handle worker addition
if(isset($_POST['add_worker'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $category_id = (int)$_POST['category_id'];

    if(empty($name) || empty($email) || empty($phone)) {
        $message = "All fields are required.";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } else {
        // Check if email already exists
        $check_stmt = $conn->prepare("SELECT id FROM workers WHERE email = ?");
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        if($check_stmt->get_result()->num_rows > 0) {
            $message = "Email already exists.";
        } else {
            $insert_stmt = $conn->prepare("INSERT INTO workers (name, email, phone, category_id) VALUES (?, ?, ?, ?)");
            $insert_stmt->bind_param("sssi", $name, $email, $phone, $category_id);
            if($insert_stmt->execute()) {
                $message = "Worker added successfully!";
            } else {
                $message = "Failed to add worker.";
            }
        }
    }
}

// Fetch workers
$workers_sql = "SELECT w.*, c.name as category_name FROM workers w JOIN categories c ON w.category_id = c.id ORDER BY w.name";
$workers_result = $conn->query($workers_sql);
$workers = [];
while($row = $workers_result->fetch_assoc()) {
    $workers[] = $row;
}

// Fetch categories for dropdown
$categories_sql = "SELECT * FROM categories ORDER BY name";
$categories_result = $conn->query($categories_sql);
$categories = [];
while($row = $categories_result->fetch_assoc()) {
    $categories[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Workers - Admin</title>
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
                    <li class="nav-item"><a class="nav-link" href="orders.php">Orders</a></li>
                    <li class="nav-item"><a class="nav-link active" href="workers.php">Workers</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <h2 class="mb-4">Manage Workers</h2>

        <?php if($message): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>

        <!-- Add Worker Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h4>Add New Worker</h4>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="tel" class="form-control" id="phone" name="phone" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="category_id" class="form-label">Category</label>
                                <select class="form-control" id="category_id" name="category_id" required>
                                    <option value="">Select Category</option>
                                    <?php foreach($categories as $category): ?>
                                        <option value="<?php echo $category['id']; ?>"><?php echo $category['name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <button type="submit" name="add_worker" class="btn btn-primary">Add Worker</button>
                </form>
            </div>
        </div>

        <!-- Workers List by Category -->
        <?php
        // Group workers by category
        $workers_by_category = [];
        foreach($workers as $worker) {
            $workers_by_category[$worker['category_name']][] = $worker;
        }
        ?>

        <?php foreach($workers_by_category as $category_name => $category_workers): ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h4><?php echo $category_name; ?> Workers</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($category_workers as $worker): ?>
                                    <tr>
                                        <td><?php echo $worker['id']; ?></td>
                                        <td><?php echo $worker['name']; ?></td>
                                        <td><?php echo $worker['email']; ?></td>
                                        <td><?php echo $worker['phone']; ?></td>
                                        <td><span class="status-badge status-<?php echo $worker['status'] == 'available' ? 'completed' : 'pending'; ?>"><?php echo ucfirst($worker['status']); ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
