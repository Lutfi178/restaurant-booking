<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include '../INCLUDES/db.php';

// Validasi data session
if (!isset($_SESSION['reservation_date'], $_SESSION['start_time'], $_SESSION['end_time'], $_SESSION['room_id'], $_SESSION['full_name'], $_SESSION['email'], $_SESSION['phone'])) {
    $_SESSION['error'] = "Data tidak lengkap";
    header('Location: booking.php?step=3');
    exit;
}

// Ambil detail meja
$stmt = $conn->prepare("
    SELECT t.*, ty.name as type_name, ty.min_spend 
    FROM restaurant_tables t 
    JOIN table_types ty ON t.type_id = ty.id 
    WHERE t.id = ?
");
$stmt->bind_param("i", $_SESSION['room_id']);
$stmt->execute();
$result = $stmt->get_result();
$room = $result->fetch_assoc();

if (!$room) {
    $_SESSION['error'] = "Meja tidak ditemukan";
    header('Location: booking.php?step=3');
    exit;
}

$totalPrice = $room['min_spend'];
$_SESSION['total_price'] = $totalPrice;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Reservasi - Restaurant Dapur Rasa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../ASSETS/pagelogo.png">
    <style>
:root {
    --primary: #0F172A;
    --secondary: #1E293B;
    --accent: #F8FAFC;
    --text: #334155;
    --background: #ffffff;
    --gold: #D4AF37;
}

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background-color: #F8FAFC;
    padding: 15px 0;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
}

.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    overflow: hidden;
}

.card-header {
    background: var(--primary);
    color: var(--gold);
    border-radius: 15px 15px 0 0 !important;
    padding: 25px 30px;
    border-bottom: 2px solid var(--gold);
}

.card-header h4 {
    font-size: 1.75rem;
    font-weight: 700;
    margin: 0;
}

.card-header i {
    font-size: 1.6rem;
    margin-right: 15px;
    color: var(--gold);
}

.info-section {
    background: white;
    padding: 20px;
    border-radius: 15px;
    margin-bottom: 20px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    border: 1px solid rgba(200, 169, 81, 0.1);
    height: 100%;
}

.section-title {
    color: var(--primary);
    font-size: 1.25rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    margin-bottom: 1rem;
}

.section-title i {
    color: var(--gold);
    margin-right: 10px;
}

.info-item {
    display: flex;
    align-items: center;
    margin-bottom: 0.75rem;
    color: var(--primary);
}

.info-item:last-child {
    margin-bottom: 0;
}

.info-item i {
    width: 25px;
    color: var(--gold);
    margin-right: 10px;
}

.price-tag {
    color: var(--gold);
    font-size: 1.5rem;
    font-weight: 700;
    margin-top: 1rem;
    padding: 15px;
    border-radius: 10px;
    background: rgba(200, 169, 81, 0.1);
}

.btn-container {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 20px;
}

.btn-primary, .btn-secondary {
    padding: 12px 30px;
    border-radius: 50px;
    font-weight: 500;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 160px;
    border: none;
    text-decoration: none;
}

.btn-primary {
    background: linear-gradient(135deg, #B8860B, #DAA520) !important;
    color: white;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #DAA520, #B8860B) !important;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(218,165,32,0.3);
}

.btn-secondary {
    background: linear-gradient(135deg, var(--primary), #3a4549) !important;
    color: white;
}

.btn-secondary:hover {
    background: linear-gradient(135deg, #3a4549, var(--primary)) !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(44,54,57,0.3);
}

@media (max-width: 768px) {
    .btn-container {
        flex-direction: column;
    }
    .btn-primary, .btn-secondary {
        width: 100%;
    }
}
</style>
</head>
<body>
    <div class="container my-5">
        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php 
                    echo $_SESSION['error'];
                    unset($_SESSION['error']);
                ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-clipboard-check me-2"></i>
                    Konfirmasi Reservasi
                </h4>
            </div>
            
            <div class="card-body p-4">
                <div class="row g-4">
                    <!-- Informasi Pelanggan -->
                    <div class="col-md-6">
                        <div class="info-section">
                            <h5 class="section-title">
                                <i class="fas fa-user-circle"></i>
                                Informasi Kontak
                            </h5>
                            <div class="info-item">
                                <i class="fas fa-user"></i>
                                <span><strong>Nama:</strong> <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-envelope"></i>
                                <span><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['email']); ?></span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-phone"></i>
                                <span><strong>No. HP:</strong> <?php echo htmlspecialchars($_SESSION['phone']); ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Detail Meja -->
                    <div class="col-md-6">
                        <div class="info-section">
                            <h5 class="section-title">
                                <i class="fas fa-chair"></i>
                                Detail Meja
                            </h5>
                            <div class="info-item">
                                <i class="fas fa-hashtag"></i>
                                <span><strong>Nomor Meja:</strong> <?php echo htmlspecialchars($room['table_number']); ?></span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-filter"></i>
                                <span><strong>Kategori:</strong> <?php echo htmlspecialchars($room['type_name']); ?></span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-users"></i>
                                <span><strong>Kapasitas Maksimal:</strong> <?php echo htmlspecialchars($room['capacity']); ?> Orang</span>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Waktu -->
                    <div class="col-md-6">
                        <div class="info-section">
                            <h5 class="section-title">
                                <i class="fas fa-calendar-alt"></i>
                                Waktu Reservasi
                            </h5>
                            <div class="info-item">
                                <i class="fas fa-calendar-day"></i>
                                <span><strong>Tanggal:</strong> <?php echo date('d F Y', strtotime($_SESSION['reservation_date'])); ?></span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-hourglass-start"></i>
                                <span><strong>Jam Mulai:</strong> <?php echo htmlspecialchars($_SESSION['start_time']); ?></span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-hourglass-end"></i>
                                <span><strong>Jam Selesai:</strong> <?php echo htmlspecialchars($_SESSION['end_time']); ?></span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-user-friends"></i>
                                <span><strong>Jumlah Pengunjung:</strong> <?php echo htmlspecialchars($_SESSION['num_guests']); ?> Orang</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Rincian Biaya -->
                    <div class="col-md-6">
                        <div class="info-section">
                            <h5 class="section-title">
                                <i class="fas fa-receipt"></i>
                                Ketentuan Minimum Belanja
                            </h5>
                            <div class="info-item">
                                <i class="fas fa-tag"></i>
                                <span><strong>Minimum Spend:</strong> Rp <?php echo number_format($room['min_spend'], 0, ',', '.'); ?></span>
                            </div>
                            <div class="price-tag">
                                <i class="fas fa-money-bill-wave me-2"></i>
                                <strong>Total: Rp <?php echo number_format($totalPrice, 0, ',', '.'); ?></strong>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Tombol Aksi -->
                <div class="btn-container">
                    <a href="booking.php?step=3" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                    <form method="POST" action="booking.php?step=5" style="display: contents;">
                        <input type="hidden" name="total_price" value="<?php echo $totalPrice; ?>">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-credit-card me-2"></i>Lanjut ke Pembayaran
                        </button>
                    </form>
                    <a href="../PAGES/dashboard.php" class="btn btn-secondary">
                        <i class="fas fa-home me-2"></i>Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>