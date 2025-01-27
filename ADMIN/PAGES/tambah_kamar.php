<?php
include '../INCLUDES/db.php';
session_start();

// Set active menu
$active_menu = 'room';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST['type'];
    $price = $_POST['price'];
    $capacity = $_POST['capacity'];
    $size = $_POST['size'];
    $bed_type = $_POST['bed_type'];
    $features = isset($_POST['features']) ? explode("\n", $_POST['features']) : [];
    $features = array_map('trim', $features);
    $features = array_filter($features);
    $features_json = json_encode($features);
    $available = isset($_POST['available']) ? 1 : 0;

    // Handle image upload
    $image = '';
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
            $target_file = $target_dir . uniqid() . '.' . $imageFileType;
            if (move_uploaded_file($_FILES["room_image"]["tmp_name"], $target_file)) {
                $image = $target_file;
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Gagal mengunggah gambar.']);
                exit;
            }
        }
    }

    $sql = "INSERT INTO rooms (type, price, capacity, size, bed_type, features, available, image) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisssis", $type, $price, $capacity, $size, $bed_type, $features_json, $available, $image);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Kamar baru berhasil ditambahkan!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Terjadi kesalahan: ' . $stmt->error]);
    }
    $stmt->close();
    exit;
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kamar</title>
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
    --success-color: #28a745;
    --error-color: #dc3545;
    --warning-color: #ffc107;
    --info-color: #17a2b8;
}

body {
    font-family: 'Roboto', sans-serif;
    background-color: var(--primary-light);
    margin: 0;
    padding: 0;
    overflow-x: hidden;
}

.sidebar {
    min-height: 100vh;
    width: 250px;
    background: linear-gradient(45deg, var(--primary-color), var(--primary-hover));
    box-shadow: 2px 0 15px rgba(0, 0, 0, 0.2);
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1050;
}

.sidebar .nav-link {
    padding: 12px 20px;
    margin: 8px 0;
    border-radius: 50px;
    transition: all 0.3s;
    color: rgba(255, 255, 255, 0.8) !important;
    display: flex;
    align-items: center;
}

.sidebar .nav-link:hover,
.sidebar .nav-link.active {
    background: rgba(255, 255, 255, 0.1);
    color: #fff !important;
    transform: translateX(5px);
}

.sidebar .nav-link i {
    margin-right: 10px;
    font-size: 18px;
}

.flex-grow-1 {
    margin-left: 250px;
    padding: 20px;
}

.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.card-header {
    background: linear-gradient(45deg, var(--primary-color), var(--primary-hover));
    color: white;
    border-radius: 15px 15px 0 0 !important;
    padding: 20px;
    font-weight: bold;
    text-align: center;
}

.table {
    margin-top: 15px;
}

.table th {
    background: linear-gradient(45deg, var(--primary-color), var(--primary-hover));
    color: white;
    font-weight: 500;
    text-align: center;
}

.table th, 
.table td {
    vertical-align: middle;
    text-align: center;
}

.table td {
    padding: 15px 10px;
    white-space: nowrap;
}

.table-hover tbody tr:hover {
    background-color: rgba(66, 66, 66, 0.05);
}

.badge {
    padding: 8px 12px;
    border-radius: 50px;
    font-weight: 500;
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

.btn-light {
    background: #fff;
    border: 1px solid var(--primary-border);
    color: var(--primary-color);
}

.btn-light:hover {
    background: var(--primary-light);
    border-color: var(--primary-color);
}

.btn-info {
    background: var(--info-color);
    border: none;
    color: white;
}

.btn-info:hover {
    background: darken(var(--info-color), 10%);
}

.btn-danger {
    background: var(--error-color);
    border: none;
    color: white;
}

.btn-danger:hover {
    background: darken(var(--error-color), 10%);
}

.alert {
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    font-size: 16px;
    margin-bottom: 20px;
}

.alert-success {
    background-color: var(--success-color);
    color: white;
    border: none;
}

.alert-danger {
    background-color: var(--error-color);
    color: white;
    border: none;
}

.alert button.btn-close {
    color: white;
}

input.form-control, 
textarea.form-control, 
select.form-select {
    border-radius: 10px;
    border: 1px solid var(--primary-border);
    padding: 10px 15px;
    transition: border-color 0.3s, box-shadow 0.3s;
}

input.form-control:focus, 
textarea.form-control:focus, 
select.form-select:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.2rem rgba(66, 66, 66, 0.25);
}

input[type="file"].form-control {
    padding: 5px;
}

form .form-check-input:checked {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}

@media (max-width: 992px) {
    .flex-grow-1 {
        margin-left: 0;
    }

    .sidebar {
        position: relative;
        width: 100%;
        min-height: auto;
        margin-bottom: 20px;
    }

    .sidebar .nav-link {
        justify-content: center;
    }
}

@media (max-width: 768px) {
    .table td, 
    .table th {
        font-size: 14px;
        padding: 10px;
    }
}

</style>
</head>
<body>
    <div class="d-flex">
        <!-- Include Sidebar -->
        <?php include '../INCLUDES/sidebar.php'; ?>

        <!-- Main Content -->
        <div class="flex-grow-1 p-4">
            <div class="container">
                <?php if(isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php 
                        echo $_SESSION['success'];
                        unset($_SESSION['success']);
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if(isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php 
                        echo $_SESSION['error'];
                        unset($_SESSION['error']);
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Tambah Kamar Baru</h4>
                    </div>
                    <div class="card-body">
                        <form method="post" action="" enctype="multipart/form-data" class="needs-validation" novalidate>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tipe Kamar</label>
                                    <input type="text" class="form-control" name="type" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Harga per Malam</label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" class="form-control" name="price" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Kapasitas Tamu</label>
                                    <input type="number" class="form-control" name="capacity" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Ukuran Kamar</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="size" required>
                                        <span class="input-group-text">m²</span>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tipe Tempat Tidur</label>
                                    <select class="form-select" name="bed_type" required>
                                        <option value="">Pilih tipe tempat tidur</option>
                                        <option value="Single">Single</option>
                                        <option value="Double">Double</option>
                                        <option value="Twin">Twin</option>
                                        <option value="Queen">Queen</option>
                                        <option value="King">King</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Foto Kamar</label>
                                    <input type="file" class="form-control" name="room_image" accept="image/*">
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label">Fitur Kamar</label>
                                    <textarea class="form-control" name="features" rows="4" 
                                            placeholder="Masukkan fitur kamar (satu per baris)" required></textarea>
                                </div>
                                <div class="col-12 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="available" id="available" checked>
                                        <label class="form-check-label" for="available">
                                            Kamar tersedia untuk dipesan
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Simpan Kamar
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

        // Create FormData object
        let formData = new FormData(this);

        // Show loading notification
        Swal.fire({
            title: 'Mohon Tunggu',
            text: 'Sedang memproses data...',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Send AJAX request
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

    // Form validation
    $('.needs-validation').each(function() {
        $(this).on('submit', function(e) {
            if (!this.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            $(this).addClass('was-validated');
        });
    });

    // Image preview
    $('input[name="room_image"]').change(function() {
        if (this.files && this.files[0]) {
            if (this.files[0].size > 2000000) {
                Swal.fire({
                    icon: 'error',
                    title: 'File terlalu besar',
                    text: 'Ukuran file maksimal 2MB'
                });
                $(this).val('');
                return;
            }
            
            let reader = new FileReader();
            reader.onload = function(e) {
                Swal.fire({
                    title: 'Preview Gambar',
                    imageUrl: e.target.result,
                    imageAlt: 'Room preview',
                    confirmButtonText: 'OK'
                });
            }
            reader.readAsDataURL(this.files[0]);
        }
    });
});
</script>
</body>
</html>