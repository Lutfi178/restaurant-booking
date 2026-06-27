<?php
session_start();
include('../INCLUDES/db.php');

// Initialize variables
$total_bookings = 0;
$total_customers = 0;
$available_rooms = 0;
$pending_issues = 0;
$total_rooms = 0;
$pending_payments = 0;
$pending_bookings = 0;

try {
    // Total bookings
    $result = $conn->query("SELECT COUNT(*) AS total FROM reservations");
    if ($result) {
        $row = $result->fetch_assoc();
        $total_bookings = $row['total'];
    }

    // Total customers
    $result = $conn->query("SELECT COUNT(*) AS total FROM users");
    if ($result) {
        $row = $result->fetch_assoc();
        $total_customers = $row['total'];
    }

    // Available rooms (tables)
    $result = $conn->query("SELECT COUNT(*) AS total FROM restaurant_tables WHERE status = 'available'");
    if ($result) {
        $row = $result->fetch_assoc();
        $available_rooms = $row['total'];
    }

    // Total rooms (tables)
    $result = $conn->query("SELECT COUNT(*) AS total FROM restaurant_tables");
    if ($result) {
        $row = $result->fetch_assoc();
        $total_rooms = $row['total'];
    }

    // Pending payments
    $result = $conn->query("SELECT COUNT(*) AS total FROM payments WHERE status = 'pending'");
    if ($result) {
        $row = $result->fetch_assoc();
        $pending_payments = $row['total'];
    }

    // Pending bookings
    $result = $conn->query("SELECT COUNT(*) AS total FROM reservations WHERE status = 'pending'");
    if ($result) {
        $row = $result->fetch_assoc();
        $pending_bookings = $row['total'];
    }

    $pending_issues = $pending_payments + $pending_bookings;

} catch (Exception $e) {
    error_log("Database Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="icon" type="image/png" href="../ASSETS/pagelogo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
<style>
    :root {
        --primary-color: #424242;
        --primary-hover: #616161;
        --primary-light: #f8f9fa;
        --primary-border: #e0e0e0;
    }

    body {
        font-family: 'Roboto', sans-serif;
        background-color: var(--primary-light);
    }

    .sidebar {
        min-height: 100vh;
        background: linear-gradient(45deg, #424242, #616161);
        box-shadow: 2px 0 15px rgba(0,0,0,0.2);
    }

    .nav-link {
        padding: 12px 20px;
        margin: 8px 0;
        border-radius: 50px;
        transition: all 0.3s;
        color: rgba(255,255,255,0.8) !important;
    }

    .nav-link:hover, .nav-link.active {
        background: rgba(255,255,255,0.1);
        color: #fff !important;
        transform: translateX(5px);
    }

    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .card-header {
        background: linear-gradient(45deg, #424242, #616161);
        color: white;
        border-radius: 15px 15px 0 0 !important;
        padding: 20px;
    }

    .table th {
        background: linear-gradient(45deg, #424242, #616161);
        color: white;
        font-weight: 500;
    }

    .btn-action {
        padding: 5px 10px;
        border-radius: 50px;
        transition: all 0.3s;
    }

    .btn-action:hover {
        transform: translateY(-2px);
    }

    .btn-light {
        background: #fff;
        border: 1px solid #e0e0e0;
        color: #424242;
    }

    .btn-light:hover {
        background: #f8f9fa;
        border-color: #424242;
    }

    .form-select {
        border-radius: 10px;
        padding: 8px 12px;
        border-color: #e0e0e0;
    }

    .form-select:focus {
        border-color: #424242;
        box-shadow: 0 0 0 0.2rem rgba(66, 66, 66, 0.25);
    }

    .table-hover tbody tr:hover {
        background-color: rgba(66, 66, 66, 0.05);
    }

    .badge {
        padding: 8px 12px;
        border-radius: 50px;
        font-weight: 500;
    }

    .btn-info {
        background: #424242;
        border: none;
        color: white;
    }

    .btn-info:hover {
        background: #616161;
    }

    .btn-danger {
        background: #d32f2f;
        border: none;
    }

    .btn-danger:hover {
        background: #b71c1c;
    }
</style>
</head>
<body>
    <div class="d-flex">
        <!-- Include Sidebar -->
        <?php include '../INCLUDES/sidebar.php'; ?>
        
        <!-- Main Content -->
        <div class="flex-grow-1 p-4">
            <div class="container">
                <h1 class="mb-4">Selamat datang, <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Admin'; ?></h1>
                <div class="row g-4">

                    <!-- Total Bookings -->
                    <div class="col-md-3">
                        <div class="card bg-primary text-white h-100">
                            <div class="card-body">
                                <h5 class="card-title">Total Pemesanan</h5>
                                <p class="card-text fs-3 mb-0"><?php echo $total_bookings; ?></p>
                                <small>Reservasi aktif</small>
                            </div>
                        </div>
                    </div>
                    <!-- Total Customers -->
                    <div class="col-md-3">
                        <div class="card bg-success text-white h-100">
                            <div class="card-body">
                                <h5 class="card-title">Total Pelanggan</h5>
                                <p class="card-text fs-3 mb-0"><?php echo $total_customers; ?></p>
                                <small>Pelanggan terdaftar</small>
                            </div>
                        </div>
                    </div>
                    <!-- Available Rooms -->
                    <div class="col-md-3">
                        <div class="card bg-warning text-white h-100">
                            <div class="card-body">
                                <h5 class="card-title">Meja Tersedia</h5>
                                <p class="card-text fs-3 mb-0"><?php echo $available_rooms; ?></p>
                                <small>Dari <?php echo $total_rooms; ?> total meja</small>
                            </div>
                        </div>
                    </div>
                    <!-- Pending Issues -->
                    <div class="col-md-3">
                        <div class="card bg-danger text-white h-100">
                            <div class="card-body">
                                <h5 class="card-title">Pending</h5>
                                <p class="card-text fs-3 mb-0"><?php echo $pending_issues; ?></p>
                                <small>
                                    Pembayaran: <?php echo $pending_payments; ?>  
                                </small>
                            </div>
                            <?php if ($pending_issues > 0): ?>
                            <div class="card-footer bg-danger border-top border-white border-opacity-25">
                                <a href="pembayaran.php" class="text-white text-decoration-none">
                                    <i class="fas fa-arrow-right"></i> Lihat Detail
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>