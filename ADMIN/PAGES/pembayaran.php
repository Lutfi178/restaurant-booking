<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include('../INCLUDES/db.php');

// Updated SQL query with complete fields
$stmt = $conn->prepare("
    SELECT 
        b.id,
        b.room_id,
        b.guest_name,
        b.guest_email, 
        b.guest_phone,
        b.check_in,
        b.check_out,
        b.total_price,
        b.payment_method,
        b.virtual_account,
        b.payment_status,
        b.booking_status,
        b.created_at,
        r.type as room_type
    FROM bookings b
    LEFT JOIN rooms r ON b.room_id = r.id
    ORDER BY b.created_at DESC
");
$stmt->execute();
$result = $stmt->get_result();
$bookings = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pembayaran</title>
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
            --status-completed: #2196F3;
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
    .btn-success.btn-action {
        background-color: var(--status-confirmed);
        border: none;
        color: white;
    }

    .btn-secondary.btn-action {
        background-color: #6c757d;
        border: none;
        color: white;
    }

    .badge.bg-warning {
        background-color: var(--status-pending) !important;
        color: white;
    }

    .badge.bg-success {
        background-color: var(--status-paid) !important;
        color: white;
    }
    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85em;
        font-weight: 500;
        min-width: 100px;
        text-align: center;
        display: inline-block;
    }

    .status-pending {
        background-color: var(--status-pending);
        color: white;
    }

    .status-confirmed {
        background-color: var(--status-confirmed);
        color: white;
    }
    .confirm-btn {
    background-color: var(--status-confirmed);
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
    
</style>
</head>
<body>
    <!-- Sidebar -->
<div class="d-flex">
        <?php include('../INCLUDES/sidebar.php'); ?>

        <!-- Main Content -->
        <div class="flex-grow-1 p-4">
            <div class="container">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-money-check-alt me-2"></i>Data Pembayaran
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
                                        <th>Kamar</th>
                                        <th>Total</th>
                                        <th>Metode</th>
                                        <th>VA Number</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                    </thead>
                                <tbody>
                                    <?php foreach ($bookings as $booking): ?>
                                        <tr>
                                            <td><?php echo $booking['id']; ?></td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($booking['guest_name']); ?></strong><br>
                                            </td>
                                            <td><?php echo htmlspecialchars($booking['room_type']); ?></td>
                                            <td>Rp <?php echo number_format($booking['total_price'], 0, ',', '.'); ?></td>
                                            <td><?php echo strtoupper($booking['payment_method']); ?></td>
                                            <td><?php echo $booking['virtual_account']; ?></td>
                                            <td>
                                                <span class="status-badge <?php echo $booking['payment_status'] == 'pending' ? 'status-pending' : 'status-confirmed'; ?>">
                                                    <?php echo ucfirst($booking['payment_status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('d/m/Y H:i', strtotime($booking['created_at'])); ?></td>
                                            <td>
    <?php if($booking['payment_status'] == 'pending'): ?>
        <button class="confirm-btn confirm-payment" 
                data-id="<?php echo $booking['id']; ?>"
                title="Konfirmasi Pembayaran">
            <i class="fas fa-check-circle me-1"></i>
            Konfirmasi
        </button>
    <?php else: ?>
        <span class="status-badge status-confirmed">
            <i class="fas fa-check-double me-1"></i>
            Selesai
        </span>
    <?php endif; ?>
</td>
                                        </tr>
                                    <?php endforeach; ?>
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
    $(document).on('click', '.confirm-payment', function () {
        const bookingId = $(this).data('id');
        Swal.fire({
            title: 'Konfirmasi Pembayaran?',
            text: `Apakah Anda yakin ingin mengonfirmasi pembayaran untuk booking ID ${bookingId}?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Konfirmasi',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'confirm_payment.php',
                    type: 'POST',
                    data: { booking_id: bookingId },
                    dataType: 'json',
                    success: function (response) {
                        if (response.status === 'success') {
                            Swal.fire('Sukses!', response.message, 'success')
                                .then(() => location.reload());
                        } else {
                            Swal.fire('Error!', response.message, 'error');
                        }
                    },
                    error: function () {
                        Swal.fire('Error!', 'Terjadi kesalahan server.', 'error');
                    }
                });
            }
        });
    });
</script>
</body>
</html>
