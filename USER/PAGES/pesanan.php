<?php
session_start();
include('../INCLUDES/db.php');
include('../INCLUDES/header.php'); 

// Get email from session
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';
$email = isset($_SESSION['email']) ? $_SESSION['email'] : '';

// Updated query to match reservations and payments structure
$sql = "SELECT r.id, r.guest_name, r.guest_email, r.reservation_date, r.start_time, r.end_time, 
        p.amount as total_price, p.status as payment_status, r.status as booking_status, t.table_number as room_type
        FROM reservations r
        JOIN restaurant_tables t ON r.table_id = t.id
        LEFT JOIN payments p ON p.reservation_id = r.id
        WHERE r.guest_email = ?
        ORDER BY r.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$orders = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Saya - Restaurant Dapur Rasa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../ASSETS/pagelogo.png">
    
    <div class="topbar">
        <div class="container d-flex justify-content-end">
            <a href="profile.php" class="profile-link">
                <div class="user-profile">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($username); ?></span>
                </div>
            </a>
        </div>
    </div>

    <style>
        .topbar {
            background: linear-gradient(45deg, #0F172A, #1E293B);
            height: 40px;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1060;
            display: flex;
            align-items: center;
            border-bottom: 2px solid var(--gold);
        }

        .profile-link {
            text-decoration: none;
            color: inherit;
            transition: all 0.3s ease;
        }

        .profile-link:hover .user-profile {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
            padding: 8px 15px;
        }

        .user-profile i {
            color: #D4AF37;
        }

        .navbar {
            background: var(--primary);
            padding: 1.2rem 0;
            transition: all 0.3s ease;
            height: 80px;
            position: fixed;
            width: 100%;
            top: 40px;
            left: 0;
            z-index: 1050;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .hero {
            background: linear-gradient(45deg, #0F172A, #1E293B);
            color: white;
            padding: 80px 0;
            margin-bottom: 50px;
            position: relative;
            overflow: hidden;
            margin-top: 120px;
        }

        .user-info-card {
            background: linear-gradient(135deg, var(--primary), #3a4549);
            padding: 20px;
            border-radius: 15px;
            color: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .user-info-card h5 {
            color: var(--gold);
            margin: 0;
            font-weight: 600;
        }

        .user-info-card p {
            color: var(--accent);
            font-size: 0.9rem;
        }

        .order-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .card-title {
            color: var(--primary);
            font-weight: 600;
            border-bottom: 2px solid var(--gold);
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .card-text p {
            margin-bottom: 8px;
            display: flex;
            align-items: center;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 8px 15px;
            border-radius: 50px;
            font-weight: 500;
            font-size: 0.9rem;
            margin-right: 10px;
            margin-bottom: 10px;
        }

        .status-pending {
            background: rgba(255, 193, 7, 0.1);
            color: #856404;
        }

        .status-confirmed, .status-paid {
            background: rgba(40, 167, 69, 0.1);
            color: #155724;
        }

        .status-cancelled, .status-failed {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }

        .btn-primary {
            background: linear-gradient(135deg, #B8860B, #DAA520) !important;
            border: none;
            padding: 12px 30px;
            font-weight: 500;
            font-size: 0.9rem;
            border-radius: 50px;
            color: white;
            min-width: 200px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #DAA520, #B8860B) !important;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(218,165,32,0.3);
        }

        .btn-primary i {
            margin-right: 8px;
            color: white;
        }

        .alert {
            border: none;
            border-radius: 10px;
            padding: 15px;
        }

        .alert-info {
            background: rgba(23, 162, 184, 0.1);
            color: #17a2b8;
        }

        @media (max-width: 768px) {
            .order-card {
                margin: 0 10px;
            }
            
            .btn-primary {
                width: 100%;
            }
        }
    </style>
</head>
<body>
<div class="container mt-5 pt-5">
    <div class="user-info-card mb-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-user-circle fa-2x me-3" style="color: var(--gold);"></i>
            <div>
                <h5 class="mb-1" style="color: var(--gold);"><?php echo htmlspecialchars($username); ?></h5>
                <p class="mb-0" style="color: var(--gold);"><?php echo htmlspecialchars($email); ?></p>
            </div>
        </div>
    </div>

    <h2 class="mb-4">
        <i class="fas fa-list-alt me-2" style="color: var(--gold);"></i>
        Daftar Reservasi Saya
    </h2>
        
    <div class="row">
    <?php if ($orders && $orders->num_rows > 0): ?>
        <?php while($order = $orders->fetch_assoc()): ?>
            <div class="col-md-6 mb-4">
                <div class="card order-card">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-chair me-2" style="color: var(--gold);"></i>
                            <?php echo htmlspecialchars($order['room_type']); ?>
                        </h5>
                        <div class="card-text">
                            <p>
                                <i class="fas fa-calendar-day me-2" style="color: var(--gold);"></i>
                                Tanggal: <?php echo date('d F Y', strtotime($order['reservation_date'])); ?>
                            </p>
                            <p>
                                <i class="fas fa-clock me-2" style="color: var(--gold);"></i>
                                Waktu: <?php echo htmlspecialchars(substr($order['start_time'], 0, 5)) . ' - ' . htmlspecialchars(substr($order['end_time'], 0, 5)); ?>
                            </p>
                            <p>
                                <i class="fas fa-tag me-2" style="color: var(--gold);"></i>
                                Minimum Spend: Rp <?php echo number_format($order['total_price'], 0, ',', '.'); ?>
                            </p>
                            <div class="d-flex flex-wrap mt-3">
                                <span class="status-badge status-<?php echo strtolower($order['booking_status']); ?>">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Status: <?php echo ucfirst($order['booking_status']); ?>
                                </span>
                                <span class="status-badge status-<?php echo strtolower($order['payment_status'] ?? 'pending'); ?>">
                                    <i class="fas fa-money-bill me-2"></i>
                                    Pembayaran: <?php echo ucfirst($order['payment_status'] ?? 'pending'); ?>
                                </span>
                            </div>
                        </div>
                        <a href="detail_pesanan.php?id=<?php echo $order['id']; ?>" 
                        class="btn btn-primary mt-2">
                            <i class="fas fa-eye"></i>Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                Anda belum memiliki reservasi.
                <a href="../BOOKING/booking.php" class="alert-link">Pesan meja sekarang!</a>
            </div>
        </div>
    <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include('../INCLUDES/footer.php');  ?>
</body>
</html>