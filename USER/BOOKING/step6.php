<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include('../INCLUDES/db.php');  

// Validasi session dan redirect jika tidak valid
if (!isset($_SESSION['payment_method']) || !isset($_SESSION['booking_id']) || !isset($_SESSION['total_price'])) {
    header('Location: booking.php?step=5');
    exit;
}

// Function untuk generate Virtual Account Number
function generateVA() {
    return date('Ymd') . sprintf("%04d", mt_rand(1, 9999));
}

// Function untuk check payment status
function checkPaymentStatus($conn, $bookingId) {
    $stmt = $conn->prepare("SELECT status FROM payments WHERE reservation_id = ?");
    $stmt->bind_param("i", $bookingId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['status'] ?? 'pending';
}

// AJAX Payment Status Check
if (isset($_POST['check_payment'])) {
    $status = checkPaymentStatus($conn, $_SESSION['booking_id']);
    echo json_encode(['status' => $status]);
    exit;
}

// Generate atau dapatkan Virtual Account yang ada
if (!isset($_SESSION['virtual_account'])) {
    $virtualAccount = generateVA();
    $_SESSION['virtual_account'] = $virtualAccount;
    
    try {
        // Update payment with VA
        $stmt = $conn->prepare("UPDATE payments SET 
            virtual_account = ?,
            payment_method = ?
            WHERE reservation_id = ?");
        
        $stmt->bind_param("ssi", 
            $virtualAccount,
            $_SESSION['payment_method'],
            $_SESSION['booking_id']
        );
        
        $stmt->execute();

    } catch (Exception $e) {
        error_log($e->getMessage());
    }
} else {
    $virtualAccount = $_SESSION['virtual_account'];
}

// Check payment status
$paymentStatus = checkPaymentStatus($conn, $_SESSION['booking_id']);

// Calculate deadline
$deadline = date('Y-m-d H:i:s', strtotime('+24 hours'));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pembayaran</title>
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
    padding-top: 30px;
    font-family: 'Plus Jakarta Sans', sans-serif;
    background-color: #F8FAFC;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
}

.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: all 0.3s;
    overflow: hidden;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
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

.info-section {
    background: white;
    padding: 20px;
    border-radius: 15px;
    margin-bottom: 20px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    border: 1px solid rgba(200, 169, 81, 0.1);
}

.va-number {
    font-size: 2rem;
    font-weight: 600;
    color: var(--gold);
    letter-spacing: 2px;
    text-align: center;
    padding: 20px;
    background: rgba(200, 169, 81, 0.1);
    border-radius: 10px;
    margin: 10px 0;
}

.action-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
    align-items: center;
    margin-top: 20px;
}

.btn-primary, .back-btn {
    padding: 12px 30px;
    border-radius: 50px;
    font-weight: 500;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
}

.btn-primary {
    background: linear-gradient(135deg, #B8860B, #DAA520) !important;
    color: white;
    min-width: 250px;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #DAA520, #B8860B) !important;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(218,165,32,0.3);
}

.back-btn {
    background: linear-gradient(135deg, var(--primary), #3a4549);
    color: white;
    text-decoration: none;
    min-width: 180px;
}
.back-btn:hover {
    background: linear-gradient(135deg, #3a4549, var(--primary));
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(44,54,57,0.3);
    color: white;
}

.alert {
    border: none;
    border-radius: 10px;
    padding: 15px;
}

.alert-warning {
    background: rgba(255, 193, 7, 0.1);
    color: #856404;
}

.alert-success {
    background: rgba(40, 167, 69, 0.1);
    color: #155724;
}

.list-unstyled li {
    margin-bottom: 12px;
    display: flex;
    align-items: center;
}

.list-unstyled li i {
    color: var(--gold);
    margin-right: 10px;
    font-size: 0.5rem;
}

.card-header i {
    color: var(--gold);
    font-size: 1.6rem;
    margin-right: 15px;
}

.info-section h5 i {
    color: var(--gold);
    font-size: 1.2rem;
    margin-right: 10px;
}

.back-btn i {
    color: white;
    margin-right: 8px;
    font-size: 0.9rem;
}

.btn-primary i {
    color: white;
    margin-right: 8px;
    font-size: 0.9rem;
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
    
    .action-buttons {
        flex-direction: column;
        gap: 10px;
    }
    
    .btn-primary, .back-btn {
        width: 100%;
        min-width: unset;
    }
    
    .va-number {
        font-size: 1.5rem;
        padding: 15px;
    }
}
</style>

</head>
<body>
    <div class="container my-5">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-credit-card me-2"></i>
                    Detail Pembayaran
                </h4>
            </div>

            <div class="card-body p-4">
                <!-- Virtual Account Section -->
                <div class="info-section">
                    <h5 class="text-center mb-3">
                        <i class="fas fa-university me-2"></i>
                        Nomor Virtual Account <?php echo strtoupper($_SESSION['payment_method']); ?>
                    </h5>
                    <div class="va-number">
                        <?php echo chunk_split($virtualAccount, 4, ' '); ?>
                    </div>
                </div>

                <!-- Payment Status Section -->
                <div class="info-section">
    <h5 class="mb-4">
        <i class="fas fa-info-circle me-2"></i>
        Status Pembayaran
    </h5>
    <div class="alert <?php echo $paymentStatus == 'paid' ? 'alert-success' : 'alert-warning'; ?>">
        <i class="fas <?php echo $paymentStatus == 'paid' ? 'fa-check-circle' : 'fa-clock'; ?> me-2"></i>
        <?php echo $paymentStatus == 'paid' ? 'Pembayaran telah dikonfirmasi' : 'Menunggu konfirmasi pembayaran'; ?>
    </div>
</div>

                <!-- Transaction Details -->
                <div class="info-section">
                    <h5 class="mb-4">
                        <i class="fas fa-receipt me-2"></i>
                        Detail Transaksi
                    </h5>
                    <div class="row mb-3">
                        <div class="col-6">Total Pembayaran</div>
                        <div class="col-6 text-end">
                            <strong>Rp <?php echo number_format($_SESSION['total_price'], 0, ',', '.'); ?></strong>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">Metode Pembayaran</div>
                        <div class="col-6 text-end">
                            <strong><?php echo strtoupper($_SESSION['payment_method']); ?></strong>
                        </div>
                    </div>
                </div>

                <!-- Payment Instructions -->
                <div class="info-section">
                    <h5 class="mb-4">
                        <i class="fas fa-list-ol me-2"></i>
                        Langkah Pembayaran
                    </h5>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fas fa-circle me-2"></i>
                            Transfer tepat sebesar Rp <?php echo number_format($_SESSION['total_price'], 0, ',', '.'); ?>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-circle me-2"></i>
                            Gunakan ATM/Mobile Banking/Internet Banking
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-circle me-2"></i>
                            Masukkan nomor Virtual Account seperti tertera di atas
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-circle me-2"></i>
                            Pembayaran akan diverifikasi oleh admin
                        </li>
                        <li>
                            <i class="fas fa-circle me-2"></i>
                            Anda akan mendapat notifikasi setelah pembayaran dikonfirmasi
                        </li>
                    </ul>
                </div>

                <!-- Action Button -->
                <div class="action-buttons">
    <?php if ($paymentStatus == 'paid'): ?>
        <a href="booking.php?step=5" class="back-btn">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
        <form method="POST" action="step7.php">
            <input type="hidden" name="booking_id" value="<?php echo $_SESSION['booking_id']; ?>">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-check-circle me-2"></i>
                Lanjutkan ke Cetak Nota
            </button>
        </form>
        <a href="../PAGES/dashboard.php" class="back-btn">
            <i class="fas fa-home me-2"></i>Beranda
        </a>
    <?php else: ?>
        <a href="booking.php?step=5" class="back-btn">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
        <a href="../PAGES/dashboard.php" class="back-btn">
            <i class="fas fa-home me-2"></i>Beranda
        </a>
    <?php endif; ?>
</div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Function untuk format countdown timer
        function formatTime(distance) {
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);
            return `${hours}:${minutes}:${seconds}`;
        }

        // Countdown timer
        const deadline = new Date('<?php echo $deadline; ?>').getTime();
        
        const timer = setInterval(function() {
            const now = new Date().getTime();
            const distance = deadline - now;

            document.getElementById('countdown').innerHTML = formatTime(distance);

            if (distance < 0) {
                clearInterval(timer);
                window.location.href = 'booking.php?step=5&expired=true';
            }
        }, 1000);

        // Check payment status
        function checkPaymentStatus() {
        $.ajax({
            url: 'step6.php',
            type: 'POST',
            data: { check_payment: true },
            dataType: 'json',
        });
    }

    // Check once when page loads
    $(document).ready(function() {
        checkPaymentStatus();
    });
    </script>
</body>
</html>