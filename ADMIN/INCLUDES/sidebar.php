<?php
// Get counts for sidebar
$booking_count = 0;
$room_count = 0;
$customer_count = 0;
$pending_payments = 0; 

// Query untuk mendapatkan jumlah booking
$result = $conn->query("SELECT COUNT(*) as total FROM reservations");
if ($result) {
    $row = $result->fetch_assoc();
    $booking_count = $row['total'];
}

// Query untuk mendapatkan jumlah meja
$result = $conn->query("SELECT COUNT(*) as total FROM restaurant_tables");
if ($result) {
    $row = $result->fetch_assoc();
    $room_count = $row['total'];
}

// Query untuk mendapatkan jumlah customer (user)
$result = $conn->query("SELECT COUNT(*) as total FROM users");
if ($result) {
    $row = $result->fetch_assoc();
    $customer_count = $row['total'];
}

// Query untuk mendapatkan jumlah pembayaran pending
$result = $conn->query("SELECT COUNT(*) as total FROM payments WHERE status = 'pending'");
if ($result) {
    $row = $result->fetch_assoc();
    $pending_payments = $row['total'];
}
?>

<!-- Sidebar -->
<div class="bg-dark text-white sidebar" style="width: 200px;">
    <h2 class="text-center py-4 mb-4">Panel Admin</h2>
    <ul class="nav flex-column px-3">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link text-white <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php' || basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt me-2"></i> Beranda
            </a>
        </li>
        <li class="nav-item">
            <a href="booking.php" class="nav-link text-white <?php echo (basename($_SERVER['PHP_SELF']) == 'booking.php') ? 'active' : ''; ?>">
                <i class="fas fa-calendar-alt me-2"></i> Pemesanan
            </a>
        </li>
        <li class="nav-item">
            <a href="customer.php" class="nav-link text-white <?php echo (basename($_SERVER['PHP_SELF']) == 'customer.php') ? 'active' : ''; ?>">
                <i class="fas fa-users me-2"></i> Pelanggan
            </a>
        </li>
        <li class="nav-item">
            <a href="tambah_kamar.php" class="nav-link text-white <?php echo (basename($_SERVER['PHP_SELF']) == 'tambah_kamar.php') ? 'active' : ''; ?>">
                <i class="fas fa-chair me-2"></i> Tambah Meja
            </a>
        </li>
        <li class="nav-item">
            <a href="kelola_kamar.php" class="nav-link text-white <?php echo (basename($_SERVER['PHP_SELF']) == 'kelola_kamar.php') ? 'active' : ''; ?>">
                <i class="fas fa-chair me-2"></i> Kelola Meja
            </a>
        </li>
        <li class="nav-item">
            <a href="pembayaran.php" class="nav-link text-white <?php echo (basename($_SERVER['PHP_SELF']) == 'pembayaran.php') ? 'active' : ''; ?>">
                <i class="fas fa-money-check-alt me-2"></i> Pembayaran
            </a>
        </li>
        <li class="nav-item">
            <a href="setting.php" class="nav-link text-white <?php echo (basename($_SERVER['PHP_SELF']) == 'setting.php') ? 'active' : ''; ?>">
                <i class="fas fa-cogs me-2"></i> Pengaturan
            </a>
        </li>
        <li class="nav-item mt-4">
            <a href="../AUTH/login.php" class="nav-link text-danger">
                <i class="fas fa-sign-out-alt me-2"></i> Keluar
            </a>
        </li>
    </ul>
</div>