<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include('../INCLUDES/db.php'); 

// Validate session
if (!isset($_SESSION['booking_id'])) {
    header('Location: booking.php?step=1');
    exit;
}

// Get booking details
$stmt = $conn->prepare("
    SELECT b.*, r.type as room_type, r.price as room_price
    FROM bookings b
    JOIN rooms r ON b.room_id = r.id
    WHERE b.id = ?
");
$stmt->bind_param("i", $_SESSION['booking_id']);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();

// Generate QR Code content
$qrContent = "BOOKING#{$booking['id']}\n";
$qrContent .= "NAME:{$booking['guest_name']}\n";
$qrContent .= "CHECKIN:{$booking['check_in']}\n";
$qrContent .= "CHECKOUT:{$booking['check_out']}\n";
$qrContent .= "AMOUNT:Rp" . number_format($booking['total_price'], 0, ',', '.');

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Pemesanan</title>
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
    background-color: #F5F5F5;
    font-family: 'Roboto', sans-serif;
    padding: 15px 0;
}

.invoice-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    padding: 20px;
    margin: 10px auto;
    max-width: 750px;
    border: 1px solid rgba(200, 169, 81, 0.1);
    transition: all 0.3s ease;
}

.invoice-header {
    border-bottom: 2px solid var(--gold);
    padding-bottom: 15px;
    margin-bottom: 15px;
}

.hotel-logo {
    max-width: 50px;
    height: auto;
    margin-bottom: 8px;
}

.invoice-title {
    font-size: 20px;
    color: var(--primary);
    font-weight: 700;
    margin-bottom: 3px;
}

h2 {
    color: var(--gold);
    font-size: 18px;
    font-weight: 700;
}

.booking-details {
    margin: 15px 0;
}

.booking-details h5 {
    color: var(--primary);
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
}

.booking-details h5 i {
    color: var(--gold);
    margin-right: 8px;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 8px;
    padding: 6px 8px;
    border-bottom: 1px solid rgba(200, 169, 81, 0.1);
    transition: background-color 0.2s ease;
}

.detail-row:hover {
    background-color: rgba(200, 169, 81, 0.03);
}

.detail-label {
    color: var(--primary);
    font-weight: 500;
    font-size: 0.9rem;
}

.detail-value {
    font-weight: 600;
    color: var(--primary);
    font-size: 0.9rem;
}

.qr-code {
    text-align: center;
    margin: 20px 0;
    padding: 12px;
    background: rgba(200, 169, 81, 0.05);
    border-radius: 12px;
}

.qr-code img {
    max-width: 100px;
    padding: 6px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    transition: transform 0.3s ease;
}

.qr-code img:hover {
    transform: scale(1.05);
}

.total-section {
    background: linear-gradient(135deg, var(--primary), #3a4549);
    padding: 15px 20px;
    border-radius: 10px;
    margin: 15px 0;
    color: white;
}

.total-row {
    display: flex;
    justify-content: space-between;
    font-size: 16px;
    font-weight: 700;
    color: var(--gold);
}

.terms {
    background: rgba(200, 169, 81, 0.05);
    padding: 12px;
    border-radius: 8px;
    margin-top: 15px;
}

.terms p {
    color: var(--primary);
    margin: 0;
    font-size: 0.8rem;
    line-height: 1.4;
}

.badge {
    padding: 4px 8px;
    border-radius: 20px;
    font-weight: 500;
    font-size: 0.8rem;
}

.action-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
    align-items: center;
    margin-top: 20px;
}

.print-btn, .back-btn {
    padding: 12px 30px;
    border-radius: 50px;
    font-weight: 500;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
    text-decoration: none;
}

.print-btn {
    background: linear-gradient(135deg, #B8860B, #DAA520) !important;
    color: white;
    min-width: 250px;
}

.print-btn:hover {
    background: linear-gradient(135deg, #DAA520, #B8860B) !important;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(218,165,32,0.3);
    color: white;
}

.back-btn {
    background: linear-gradient(135deg, var(--primary), #3a4549);
    color: white;
    min-width: 180px;
}

.back-btn:hover {
    background: linear-gradient(135deg, #3a4549, var(--primary));
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(44,54,57,0.3);
    color: white;
}

.print-btn i, .back-btn i {
    color: white;
    margin-right: 8px;
    font-size: 0.9rem;
}

@media print {
    body { 
        padding: 0; 
    }
    .invoice-card {
        margin: 0;
        padding: 10px;
        border: none;
        box-shadow: none;
    }
    .no-print { 
        display: none; 
    }
    .hotel-logo {
        max-width: 50px;
    }
}

@media (max-width: 768px) {
    .invoice-card { 
        padding: 12px; 
    }
    .invoice-title { 
        font-size: 18px; 
    }
    .detail-label, .detail-value { 
        font-size: 0.85rem; 
    }
    .qr-code img { 
        max-width: 90px; 
    }
    .action-buttons {
        flex-direction: column;
        gap: 10px;
    }
    .print-btn, .back-btn {
        width: 100%;
        min-width: unset;
    }
    .hotel-logo {
        max-width: 50px;
    }
}
</style>

</head>
<body>
    <div class="container">
        <div class="invoice-card">
            <!-- Invoice Header -->
            <div class="invoice-header d-flex justify-content-between align-items-center">
                <div>
                    <img src="../ASSETS/pagelogo.png" alt="Hotel Logo" class="hotel-logo">
                    <h1 class="invoice-title">Aurora Hotel</h1>
                    <p class="mb-0">Jl. Dr. Rajiman No. 123, Laweyan, Surakarta </p>
                    <p class="mb-0">Surakarta, Indonesia</p>
                    <p>Tel: 087 817 067 933</p>
                </div>
                <div class="text-end">
                    <h2>NOTA PEMESANAN</h2>
                    <p class="mb-0">No: <?php echo sprintf('INV/%s/%06d', date('Ymd'), $booking['id']); ?></p>
                    <p>Tanggal: <?php echo date('d/m/Y H:i', strtotime($booking['created_at'])); ?></p>
                </div>
            </div>

            <!-- Customer Details -->
            <div class="booking-details">
                <h5 class="mb-4">Detail Tamu</h5>
                <div class="detail-row">
                    <span class="detail-label">Nama Tamu</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['guest_name']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Email</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['guest_email']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">No. Telepon</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['guest_phone']); ?></span>
                </div>
            </div>

            <!-- Booking Details -->
            <div class="booking-details">
                <h5 class="mb-4">Detail Pemesanan</h5>
                <div class="detail-row">
                    <span class="detail-label">Tipe Kamar</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['room_type']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Check-in</span>
                    <span class="detail-value"><?php echo date('d F Y', strtotime($booking['check_in'])); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Check-out</span>
                    <span class="detail-value"><?php echo date('d F Y', strtotime($booking['check_out'])); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Metode Pembayaran</span>
                    <span class="detail-value">Bank <?php echo strtoupper($booking['payment_method']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Status Pembayaran</span>
                    <span class="detail-value">
                        <span class="badge bg-<?php echo $booking['payment_status'] == 'paid' ? 'success' : 'warning'; ?>">
                            <?php echo strtoupper($booking['payment_status']); ?>
                        </span>
                    </span>
                </div>
            </div>

            <!-- Total Section -->
            <div class="total-section">
                <div class="total-row">
                    <span>Total Pembayaran</span>
                    <span>Rp <?php echo number_format($booking['total_price'], 0, ',', '.'); ?></span>
                </div>
            </div>

            <!-- QR Code -->
            <div class="qr-code">
                <img src="../ASSETS/barcode.png"alt="Booking QR Code" class="img-fluid">
                <p class="mt-2">Scan untuk detail pemesanan</p>
            </div>

            <!-- Terms -->
            <div class="terms mt-4">
                <p class="small text-muted mb-0">
                    * Nota ini adalah bukti pemesanan yang sah
                    <br>* Harap tunjukkan saat check-in
                    <br>* Pembatalan dapat dilakukan 24 jam sebelum check-in
                </p>
            </div>

            <div class="action-buttons no-print">
    <a href="booking.php?step=6" class="back-btn">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
    <button onclick="window.print()" class="print-btn">
        <i class="fas fa-print me-2"></i>Cetak Nota
    </button>
    <a href="../PAGES/dashboard.php" class="back-btn">
        <i class="fas fa-home me-2"></i>Beranda
    </a>
</div>
</body>
</html>