<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include '../INCLUDES/db.php';

// Validasi data session
if (!isset($_SESSION['check_in'], $_SESSION['check_out'], $_SESSION['room_id'], $_SESSION['full_name'], $_SESSION['email'], $_SESSION['phone'])) {
    $_SESSION['error'] = "Data tidak lengkap";
    header('Location: booking.php?step=3');
    exit;
}

// Hitung durasi menginap
$checkIn = new DateTime($_SESSION['check_in']);
$checkOut = new DateTime($_SESSION['check_out']);
$duration = $checkOut->diff($checkIn)->days;

// Ambil detail kamar
$stmt = $conn->prepare("SELECT * FROM rooms WHERE id = ?");
$stmt->bind_param("i", $_SESSION['room_id']);
$stmt->execute();
$result = $stmt->get_result();
$room = $result->fetch_assoc();

if (!$room) {
    $_SESSION['error'] = "Kamar tidak ditemukan";
    header('Location: booking.php?step=3');
    exit;
}

// Hitung total harga
$totalPrice = $room['price'] * $duration;
$_SESSION['total_price'] = $totalPrice;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../ASSETS/pagelogo.png">
    <style>
        :root {
            --primary: #2C3639;
            --secondary: #A27B5C;
            --accent: #DCD7C9;
            --text: #2C3639;
            --background: #ffffff;
            --gold: #C8A951;
        }

        body {
            padding-top: 30px;
            font-family: 'Roboto', sans-serif;
            background-color: #F5F5F5;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .container.my-5 {
            margin-top: 1rem !important;
            margin-bottom: 1rem !important;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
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

        .card-body {
            padding: 1.25rem !important;
        }

        .row.g-4 {
            --bs-gutter-y: 1rem;
            --bs-gutter-x: 1rem;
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
            width: 100%;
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
            text-decoration: none;
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #3a4549, var(--primary)) !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(44,54,57,0.3);
        }

        .alert {
            border: none;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .card-header {
                padding: 20px;
            }
            
            .info-section {
                padding: 15px;
            }
            
            .btn-container {
                flex-direction: column;
            }
            
            .btn-primary, .btn-secondary {
                width: 100%;
                min-width: unset;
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
                    Konfirmasi Booking
                </h4>
            </div>
            
            <div class="card-body p-4">
                <div class="row g-4">
                    <!-- Informasi Tamu -->
                    <div class="col-md-6">
                        <div class="info-section">
                            <h5 class="section-title">
                                <i class="fas fa-user-circle"></i>
                                Informasi Tamu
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
                    
                    <!-- Detail Kamar -->
                    <div class="col-md-6">
                        <div class="info-section">
                            <h5 class="section-title">
                                <i class="fas fa-bed"></i>
                                Detail Kamar
                            </h5>
                            <div class="info-item">
                                <i class="fas fa-door-open"></i>
                                <span><strong>Tipe Kamar:</strong> <?php echo htmlspecialchars($room['type']); ?></span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-vector-square"></i>
                                <span><strong>Ukuran:</strong> <?php echo htmlspecialchars($room['size']); ?> m²</span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-bed"></i>
                                <span><strong>Tipe Tempat Tidur:</strong> <?php echo htmlspecialchars($room['bed_type']); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Menginap -->
                    <div class="col-md-6">
                        <div class="info-section">
                            <h5 class="section-title">
                                <i class="fas fa-calendar-alt"></i>
                                Informasi Menginap
                            </h5>
                            <div class="info-item">
                                <i class="fas fa-calendar-check"></i>
                                <span><strong>Check-in:</strong> <?php echo date('d F Y', strtotime($_SESSION['check_in'])); ?></span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-calendar-times"></i>
                                <span><strong>Check-out:</strong> <?php echo date('d F Y', strtotime($_SESSION['check_out'])); ?></span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-moon"></i>
                                <span><strong>Durasi:</strong> <?php echo $duration; ?> malam</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Rincian Biaya -->
                    <div class="col-md-6">
                        <div class="info-section">
                            <h5 class="section-title">
                                <i class="fas fa-receipt"></i>
                                Rincian Biaya
                            </h5>
                            <div class="info-item">
                                <i class="fas fa-tag"></i>
                                <span><strong>Harga per Malam:</strong> Rp <?php echo number_format($room['price'], 0, ',', '.'); ?></span>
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