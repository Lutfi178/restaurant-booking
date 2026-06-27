<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include('../INCLUDES/db.php');

// Query untuk users
$stmtCustomers = $conn->prepare("
    SELECT 
        id, username as name, email, phone, address, created_at
    FROM users
    ORDER BY created_at DESC
");
$stmtCustomers->execute();
$resultCustomers = $stmtCustomers->get_result();
$customers = $resultCustomers->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan - Restaurant Dapur Rasa</title>
    <link rel="icon" type="image/png" href="../ASSETS/pagelogo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0F172A;
            --primary-hover: #1E293B;
            --primary-light: #f8f9fa;
            --primary-border: #e0e0e0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--primary-light);
        }

        .sidebar {
            min-height: 100vh;
            background: linear-gradient(45deg, #0F172A, #1E293B);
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
            background: linear-gradient(45deg, #0F172A, #1E293B);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            padding: 20px;
        }

        .table th {
            background: linear-gradient(45deg, #0F172A, #1E293B);
            color: white;
            font-weight: 500;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(15, 23, 42, 0.05);
        }

        .confirm-delete {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            background-color: #dc3545;
            border: none;
            color: white;
            transition: all 0.3s;
        }

        .confirm-delete:hover {
            background-color: #c82333;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <?php include('../INCLUDES/sidebar.php'); ?>

        <!-- Main Content -->
        <div class="flex-grow-1 p-4">
            <div class="container">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-users me-2"></i>Data Pelanggan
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
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Telepon</th>
                                        <th>Alamat</th>
                                        <th>Tanggal Registrasi</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($customers && count($customers) > 0): ?>
                                        <?php foreach ($customers as $customer): ?>
                                            <tr>
                                                <td><?php echo $customer['id']; ?></td>
                                                <td><?php echo htmlspecialchars($customer['name']); ?></td>
                                                <td><?php echo htmlspecialchars($customer['email']); ?></td>
                                                <td><?php echo htmlspecialchars($customer['phone'] ?? '-'); ?></td>
                                                <td><?php echo htmlspecialchars($customer['address'] ?? '-'); ?></td>
                                                <td><?php echo date('d/m/Y H:i', strtotime($customer['created_at'])); ?></td>
                                                <td>
                                                    <button class="btn btn-danger confirm-delete" 
                                                            data-id="<?php echo $customer['id']; ?>"
                                                            title="Hapus Data">
                                                        <i class="fas fa-times-circle"></i>
                                                        Hapus
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center py-4">
                                                <i class="fas fa-inbox me-2"></i>Tidak ada data pelanggan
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

    <!-- Tambahkan script untuk delete customer -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    $(document).ready(function() {
        $('.confirm-delete').click(function() {
            const customerId = $(this).data('id');
            
            Swal.fire({
                title: 'Hapus Data Pelanggan?',
                text: `Apakah Anda yakin ingin menghapus data pelanggan dengan ID ${customerId}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: 'delete_customer.php',
                        type: 'POST',
                        data: { id: customerId },
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                Swal.fire('Berhasil!', 'Data pelanggan berhasil dihapus.', 'success')
                                    .then(() => location.reload());
                            } else {
                                Swal.fire('Gagal!', 'Gagal menghapus pelanggan: ' + response.error, 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('Error!', 'Terjadi kesalahan saat menghapus data.', 'error');
                        }
                    });
                }
            });
        });
    });
</script>
</body>
</html>