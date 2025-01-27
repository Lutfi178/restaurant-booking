<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include('../INCLUDES/db.php');

$stmtBookings = $conn->prepare("
    SELECT 
        b.id,
        b.guest_name,
        r.type AS room_type,
        b.check_in,
        b.check_out,
        b.total_price,
        b.payment_status,
        b.booking_status
    FROM bookings b
    LEFT JOIN rooms r ON b.room_id = r.id
    ORDER BY b.created_at DESC
");

if ($stmtBookings->execute()) {
    $resultBookings = $stmtBookings->get_result();
    $bookings = $resultBookings->fetch_all(MYSQLI_ASSOC);
} else {
    $bookings = [];
    $error = $stmtBookings->error;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pemesanan</title>
    <link rel="icon" type="image/png" href="../ASSETS/pagelogo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary-color: #424242;
            --primary-hover: #616161;
            --primary-light: #f8f9fa;
            --primary-border: #e0e0e0;
            --status-pending: #ffc107;
            --status-paid: #198754;
            --status-confirmed: #198754;
            --status-completed: #9e9e9e;
            --status-cancelled: #dc3545;
            --status-checkout: #2196F3;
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

        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 500;
            display: inline-block;
            min-width: 120px;
            text-align: center;
        }

        .status-badge.status-pending {
            background-color: var(--status-pending);
            color: black;
        }

        .status-badge.status-paid {
            background-color: var(--status-paid);
            color: white;
        }

        .status-badge.status-confirmed {
            background-color: var(--status-confirmed);
            color: white;
        }

        .status-badge.status-completed {
            background-color: var(--status-completed);
            color: white;
        }

        .status-badge.status-cancelled {
            background-color: var(--status-cancelled);
            color: white;
        }

        .checkout-btn {
    background-color: var(--status-checkout);
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 0.85em;
    font-weight: 500;
    min-width: 120px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.checkout-btn:hover:not(:disabled) {
    background-color: #1976D2;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.checkout-btn:disabled {
    background-color: #9e9e9e;
    cursor: not-allowed;
    opacity: 0.7;
    transform: none;
}

        .table-hover tbody tr:hover {
            background-color: rgba(66, 66, 66, 0.05);
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <?php include('../INCLUDES/sidebar.php'); ?>

        <div class="flex-grow-1 p-4">
            <div class="container">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="page-title mb-0">
                            <i class="fas fa-list"></i>
                            <span>Data Pemesanan</span>
                        </h4>
                        <button class="btn btn-light" onclick="location.reload()">
                            <i class="fas fa-sync-alt me-2"></i>Refresh
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama Tamu</th>
                                        <th>Tipe Kamar</th>
                                        <th>Check-In</th>
                                        <th>Check-Out</th>
                                        <th>Total</th>
                                        <th>Pembayaran</th>
                                        <th>Booking</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($bookings)): ?>
                                        <?php foreach ($bookings as $row): ?>
                                            <tr>
                                                <td><?php echo $row['id']; ?></td>
                                                <td><?php echo htmlspecialchars($row['guest_name']); ?></td>
                                                <td><?php echo htmlspecialchars($row['room_type']); ?></td>
                                                <td><?php echo date('d/m/Y', strtotime($row['check_in'])); ?></td>
                                                <td><?php echo date('d/m/Y', strtotime($row['check_out'])); ?></td>
                                                <td>Rp <?php echo number_format($row['total_price'], 0, ',', '.'); ?></td>
                                                <td>
                                                    <span class="status-badge status-<?php echo strtolower($row['payment_status']); ?>">
                                                        <?php echo htmlspecialchars($row['payment_status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="status-badge status-<?php echo strtolower($row['booking_status']); ?>">
                                                        <i class="fas <?php 
                                                            switch($row['booking_status']) {
                                                                case 'Pending': echo 'fa-clock'; break;
                                                                case 'Confirmed': echo 'fa-check-circle'; break;
                                                                case 'Completed': echo 'fa-check-double'; break;
                                                                case 'Cancelled': echo 'fa-times-circle'; break;
                                                            }
                                                        ?> me-1"></i>
                                                        <?php echo htmlspecialchars($row['booking_status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if ($row['booking_status'] === 'Completed'): ?>
                                                        <button class="checkout-btn" disabled>
                                                            <i class="fas fa-check me-2"></i>Selesai
                                                        </button>
                                                    <?php elseif ($row['booking_status'] !== 'Cancelled'): ?>
                                                        <button class="checkout-btn check-out" 
                                                                data-id="<?php echo $row['id']; ?>"
                                                                title="Check-Out Tamu">
                                                            <i class="fas fa-door-open me-2"></i>Check Out
                                                        </button>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="9" class="text-center py-4">
                                                <i class="fas fa-inbox me-2"></i>Tidak ada data pemesanan
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.check-out').on('click', function() {
                const bookingId = $(this).data('id');
                
                Swal.fire({
                    title: 'Konfirmasi Check-Out',
                    text: 'Apakah Anda yakin ingin melakukan check-out untuk tamu ini?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Check-Out',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#2196F3',
                    cancelButtonColor: '#6c757d'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                        url: 'update_checkout.php', 
                        type: 'POST',
                        data: { booking_id: bookingId },
                        dataType: 'json',
                        success: function(response) {
                            if (response.status === 'success') {
                                Swal.fire({
                                    title: 'Berhasil!',
                                    text: response.message,
                                    icon: 'success'
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    title: 'Gagal!',
                                    text: response.message,
                                    icon: 'error'
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Error:', error);
                            Swal.fire({
                                title: 'Error!',
                                text: 'Terjadi kesalahan pada server',
                                icon: 'error'
                            });
                        }
                    });
                    }
                });
            });
        });
    </script>
</body>
</html>