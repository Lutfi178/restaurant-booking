<?php
include '../INCLUDES/db.php';
session_start();

// Set active menu
$active_menu = 'room';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $table_number = trim($_POST['type']); // e.g. Meja 07
    $min_spend = floatval($_POST['price']);
    $capacity = intval($_POST['capacity']);
    $type_name = trim($_POST['size']); // e.g. Indoor, Outdoor, VIP
    $description = trim($_POST['bed_type']);
    $available = isset($_POST['available']) ? 'available' : 'reserved';

    // Handle image upload
    $image = '';
    $image_filename = '';
    if (isset($_FILES['room_image']) && $_FILES['room_image']['error'] == 0) {
        $target_dir = "../uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $imageFileType = strtolower(pathinfo($_FILES["room_image"]["name"], PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($imageFileType, $allowed_types)) {
            echo json_encode(['status' => 'error', 'message' => 'Jenis file tidak valid.']);
            exit;
        } elseif ($_FILES['room_image']['size'] > 2000000) {
            echo json_encode(['status' => 'error', 'message' => 'Ukuran file terlalu besar. Maksimal 2MB.']);
            exit;
        } else {
            $image_filename = uniqid() . '.' . $imageFileType;
            $target_file = $target_dir . $image_filename;
            if (move_uploaded_file($_FILES["room_image"]["tmp_name"], $target_file)) {
                $image = $target_file;
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Gagal mengunggah gambar.']);
                exit;
            }
        }
    }

    try {
        $conn->begin_transaction();

        // 1. Get or create category / type
        $type_stmt = $conn->prepare("SELECT id FROM table_types WHERE name = ?");
        $type_stmt->bind_param("s", $type_name);
        $type_stmt->execute();
        $type_res = $type_stmt->get_result();
        if ($type_res->num_rows > 0) {
            $type_row = $type_res->fetch_assoc();
            $type_id = $type_row['id'];
            
            // Update details
            $up_stmt = $conn->prepare("UPDATE table_types SET min_spend = ?, description = ? WHERE id = ?");
            $up_stmt->bind_param("dsi", $min_spend, $description, $type_id);
            $up_stmt->execute();
            $up_stmt->close();
        } else {
            $ins_type_stmt = $conn->prepare("INSERT INTO table_types (name, description, min_spend) VALUES (?, ?, ?)");
            $ins_type_stmt->bind_param("ssd", $type_name, $description, $min_spend);
            $ins_type_stmt->execute();
            $type_id = $conn->insert_id;
            $ins_type_stmt->close();
        }
        $type_stmt->close();

        // 2. Insert table
        $sql = "INSERT INTO restaurant_tables (table_number, type_id, capacity, status, image) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("siiss", $table_number, $type_id, $capacity, $available, $image_filename);
        
        if ($stmt->execute()) {
            $conn->commit();
            echo json_encode(['status' => 'success', 'message' => 'Meja baru berhasil ditambahkan!']);
        } else {
            throw new Exception($stmt->error);
        }
        $stmt->close();

    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['status' => 'error', 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Meja - Restaurant Dapur Rasa</title>
    <link rel="icon" type="image/png" href="../ASSETS/pagelogo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
    :root {
        --primary-color: #0F172A;
        --primary-hover: #1E293B;
        --primary-light: #f8f9fa;
        --primary-border: #e0e0e0;
        --success-color: #28a745;
        --error-color: #dc3545;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: var(--primary-light);
    }

    .sidebar {
        min-height: 100vh;
        background: linear-gradient(45deg, #0F172A, #1E293B);
        box-shadow: 2px 0 15px rgba(0, 0, 0, 0.2);
    }

    .nav-link {
        padding: 12px 20px;
        margin: 8px 0;
        border-radius: 50px;
        transition: all 0.3s;
        color: rgba(255, 255, 255, 0.8) !important;
    }

    .nav-link:hover,
    .nav-link.active {
        background: rgba(255, 255, 255, 0.1);
        color: #fff !important;
        transform: translateX(5px);
    }

    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .card-header {
        background: linear-gradient(45deg, #0F172A, #1E293B);
        color: white;
        border-radius: 15px 15px 0 0 !important;
        padding: 20px;
        font-weight: bold;
        text-align: center;
    }

    .btn-primary {
        background: var(--primary-color);
        border: none;
        color: white;
        transition: all 0.3s;
    }

    .btn-primary:hover {
        background: var(--primary-hover);
    }

    .form-control, .form-select {
        border-radius: 10px;
        border: 1px solid var(--primary-border);
        padding: 10px 15px;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(15, 23, 42, 0.25);
    }
    </style>
</head>
<body>
    <div class="d-flex">
        <?php include '../INCLUDES/sidebar.php'; ?>

        <div class="flex-grow-1 p-4">
            <div class="container">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Tambah Meja Baru</h4>
                    </div>
                    <div class="card-body">
                        <form method="post" action="" enctype="multipart/form-data" class="needs-validation" novalidate>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nomor Meja</label>
                                    <input type="text" class="form-control" name="type" placeholder="Contoh: Meja 07" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Minimum Spend (Belanja)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" class="form-control" name="price" placeholder="0" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Kapasitas Orang</label>
                                    <input type="number" class="form-control" name="capacity" placeholder="Contoh: 4" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Kategori Meja</label>
                                    <input type="text" class="form-control" name="size" placeholder="Contoh: Indoor, Outdoor, VIP" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Deskripsi / Tipe Tempat Duduk</label>
                                    <input type="text" class="form-control" name="bed_type" placeholder="Contoh: Kursi sofa nyaman" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Foto Meja</label>
                                    <input type="file" class="form-control" name="room_image" accept="image/*">
                                </div>
                                <div class="col-12 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="available" id="available" checked>
                                        <label class="form-check-label" for="available">
                                            Meja aktif tersedia untuk dipesan
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Simpan Meja
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    $(document).ready(function() {
        $('form').on('submit', function(e) {
            e.preventDefault();

            let formData = new FormData(this);

            Swal.fire({
                title: 'Mohon Tunggu',
                text: 'Sedang memproses data...',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    try {
                        const res = JSON.parse(response);
                        if (res.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: res.message,
                                showConfirmButton: true,
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = 'kelola_kamar.php';
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: res.message
                            });
                        }
                    } catch (e) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Terjadi kesalahan saat memproses data'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Terjadi kesalahan pada server: ' + error
                    });
                }
            });
        });

        // Image preview / size check
        $('input[name="room_image"]').change(function() {
            if (this.files && this.files[0]) {
                if (this.files[0].size > 2000000) {
                    Swal.fire({
                        icon: 'error',
                        title: 'File terlalu besar',
                        text: 'Ukuran file maksimal 2MB'
                    });
                    $(this).val('');
                }
            }
        });
    });
    </script>
</body>
</html>