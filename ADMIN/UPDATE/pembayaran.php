<?php
session_start();
require_once('../INCLUDES/db.php');

// Validasi login admin
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Get pending payments
$query = "SELECT b.*, r.type as room_type 
        FROM bookings b 
        JOIN rooms r ON b.room_id = r.id 
        WHERE b.payment_status = 'pending' 
        ORDER BY b.created_at DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pembayaran - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #424242;
            --primary-hover: #616161;
            --primary-light: #f8f9fa;
            --primary-border: #e0e0e0;
        }

        body {
            background-color: var(--primary-light);
            font-family: 'Roboto', sans-serif;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }

        .card-header {
            background: var(--primary-color);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            padding: 20px;
        }

        .table th {
            background: var(--primary-color);
            color: white;
            font-weight: 500;
        }

        .btn-confirm {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 50px;
            transition: all 0.3s;
        }

        .btn-confirm:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
        }

        .badge-pending {
            background: #fff3cd;
            color: #856404;
        }

        .payment-details {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-top: 10px;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            padding: 3px 6px;
            font-size: 0.7rem;
        }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-money-check-alt me-2"></i>
                            Konfirmasi Pembayaran
                        </h4>
                        <div class="position-relative">
                            <i class="fas fa-bell fa-lg text-white"></i>
                            <?php if($result->num_rows > 0): ?>
                                <span class="notification-badge"><?php echo $result->num_rows; ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if($result->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Booking ID</th>
                                            <th>Tamu</th>
                                            <th>Tipe Kamar</th>
                                            <th>Check-in</th>
                                            <th>Total</th>
                                            <th>Metode</th>
                                            <th>Virtual Account</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($row = $result->fetch_assoc()): ?>
                                            <tr>
                                                <td>#<?php echo str_pad($row['id'], 8, '0', STR_PAD_LEFT); ?></td>
                                                <td><?php echo htmlspecialchars($row['guest_name']); ?></td>
                                                <td><?php echo htmlspecialchars($row['room_type']); ?></td>
                                                <td><?php echo date('d M Y', strtotime($row['check_in'])); ?></td>
                                                <td>Rp <?php echo number_format($row['total_price'], 0, ',', '.'); ?></td>
                                                <td><?php echo strtoupper($row['payment_method']); ?></td>
                                                <td><?php echo chunk_split($row['virtual_account'], 4, ' '); ?></td>
                                                <td>
                                                    <span class="badge badge-pending">
                                                        PENDING
                                                    </span>
                                                </td>
                                                <td>
                                                    <button class="btn btn-confirm btn-sm" 
                                                            onclick="confirmPayment(<?php echo $row['id']; ?>)">
                                                        <i class="fas fa-check me-1"></i>
                                                        Konfirmasi
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                Tidak ada pembayaran yang menunggu konfirmasi.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detail -->
    <div class="modal fade" id="detailModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Content will be loaded dynamically -->
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmPayment(bookingId) {
            if(confirm('Konfirmasi pembayaran ini?')) {
                $.ajax({
                    url: 'confirm_payment.php',
                    type: 'POST',
                    data: { booking_id: bookingId },
                    dataType: 'json',
                    success: function(response) {
                        if(response.success) {
                            alert('Pembayaran berhasil dikonfirmasi');
                            location.reload();
                        } else {
                            alert('Gagal mengkonfirmasi pembayaran');
                        }
                    },
                    error: function() {
                        alert('Terjadi kesalahan');
                    }
                });
            }
        }
    </script>
</body>
</html>