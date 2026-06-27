<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../INCLUDES/db.php';
session_start();

// Set active menu
$active_menu = 'room';

$stmtRooms = $conn->prepare("
    SELECT 
        t.id,
        t.table_number AS room_type,
        ty.min_spend AS room_price,
        t.capacity AS room_capacity,
        ty.name AS room_size,
        ty.description AS room_bed_type,
        (t.status = 'available') AS room_available,
        t.created_at AS room_created_at
    FROM restaurant_tables t
    JOIN table_types ty ON t.type_id = ty.id
    ORDER BY t.created_at DESC
");

if ($stmtRooms->execute()) {
    $resultRooms = $stmtRooms->get_result();
    $rooms = $resultRooms->fetch_all(MYSQLI_ASSOC);
} else {
    $rooms = [];
    $error = $stmtRooms->error;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Meja - Restaurant Dapur Rasa</title>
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

        .table th, .table td {
            text-align: center;
            vertical-align: middle;
        }

        .custom-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            border: none;
            font-weight: 500;
            min-width: 100px;
            text-align: center;
            display: inline-block;
        }

        .badge-success {
            background-color: #198754;
            color: white;
        }

        .badge-danger {
            background-color: #dc3545;
            color: white;
        }

        .btn-edit {
            background-color: #ffc107;
            border: none;
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            text-decoration: none;
            display: inline-block;
        }

        .btn-edit:hover {
            background-color: #e0a800;
            color: white;
            transform: translateY(-2px);
        }

        .btn-delete {
            background-color: #dc3545;
            border: none;
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            display: inline-block;
        }

        .btn-delete:hover {
            background-color: #c82333;
            color: white;
            transform: translateY(-2px);
        }

        .table-hover tbody tr:hover {
            background-color: rgba(15, 23, 42, 0.05);
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <?php include '../INCLUDES/sidebar.php'; ?>

        <div class="flex-grow-1 p-4">
            <div class="container">
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="fas fa-chair me-2"></i>Kelola Meja Restoran</h4>
                        <a href="tambah_kamar.php" class="btn btn-light">
                            <i class="fas fa-plus-circle me-2"></i>Tambah Meja
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nomor Meja</th>
                                        <th>Min. Spend</th>
                                        <th>Kategori</th>
                                        <th>Deskripsi</th>
                                        <th>Kapasitas</th>
                                        <th>Status</th>
                                        <th>Dibuat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php if (!empty($rooms)): ?>
                                    <?php foreach ($rooms as $room): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($room['room_type']); ?></strong></td>
                                            <td>Rp <?php echo number_format($room['room_price'], 0, ',', '.'); ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($room['room_size']); ?></span></td>
                                            <td><?php echo htmlspecialchars($room['room_bed_type']); ?></td>
                                            <td><?php echo htmlspecialchars($room['room_capacity']); ?> Orang</td>
                                            <td>
                                                <?php if ($room['room_available']): ?>
                                                    <span class="custom-badge badge-success">Tersedia</span>
                                                <?php else: ?>
                                                    <span class="custom-badge badge-danger">Dipesan</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo date('d/m/Y', strtotime($room['room_created_at'])); ?></td>
                                            <td>
                                                <a href="edit_kamar.php?id=<?php echo $room['id']; ?>" class="btn btn-edit" title="Edit Meja">
                                                    <i class="fas fa-edit me-1"></i>Edit
                                                </a>
                                                <button class="btn btn-delete delete-room" 
                                                        data-id="<?php echo $room['id']; ?>" 
                                                        data-type="<?php echo htmlspecialchars($room['room_type']); ?>" 
                                                        title="Hapus Meja">
                                                    <i class="fas fa-times-circle"></i>Hapus
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center">Tidak ada data meja ditemukan</td>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    // Delete confirmation
    $('.delete-room').click(function () {
        const id = $(this).data('id');
        const type = $(this).data('type');
        
        Swal.fire({
            title: 'Hapus Meja?',
            text: `Anda yakin ingin menghapus meja ${type}?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'proses_hapus_kamar.php',
                    method: 'POST',
                    data: { id: id },
                    success: function (response) {
                        try {
                            const res = JSON.parse(response);
                            if (res.success) {
                                Swal.fire(
                                    'Berhasil!',
                                    res.message,
                                    'success'
                                ).then(() => location.reload());
                            } else {
                                Swal.fire(
                                    'Gagal!',
                                    res.message,
                                    'error'
                                );
                            }
                        } catch (e) {
                            Swal.fire(
                                'Error!',
                                'Terjadi kesalahan saat memproses data.',
                                'error'
                            );
                            console.error('Parsing JSON error:', e);
                        }
                    },
                    error: function (xhr, status, error) {
                        Swal.fire(
                            'Error!',
                            'Terjadi kesalahan pada server.',
                            'error'
                        );
                        console.error('AJAX error:', status, error);
                    }
                });
            }
        });
    });
</script>
</body>
</html>
