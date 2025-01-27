<?php
include '../INCLUDES/db.php';
session_start();

// Set active menu
$active_menu = 'settings';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['update_password'])) {
        $old_password = $_POST['old_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Add password update logic here
        if ($new_password === $confirm_password) {
            // Update password in database
            $_SESSION['success'] = "Password berhasil diperbarui!";
        } else {
            $_SESSION['error'] = "Password baru tidak cocok!";
        }
    } 
    
    if (isset($_POST['update_profile'])) {
        $admin_name = $_POST['admin_name'];
        $admin_email = $_POST['admin_email'];
        
        // Add profile update logic here
        $_SESSION['success'] = "Profil berhasil diperbarui!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan</title>
    <link rel="icon" type="image/png" href="../ASSETS/pagelogo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <style>
    :root {
        --primary-color: #424242;
        --primary-hover: #616161;
        --primary-light: #f8f9fa;
        --primary-border: #e0e0e0;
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
</style>
</head>
<body>
    <div class="d-flex">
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

                <div class="row">
                    <!-- Password Settings -->
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-key me-2"></i>Ubah Password
                                </h5>
                            </div>
                            <div class="card-body">
                                <form method="post" action="" class="needs-validation" novalidate>
                                    <div class="mb-3">
                                        <label class="form-label">Password Lama</label>
                                        <input type="password" class="form-control" name="old_password" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Password Baru</label>
                                        <input type="password" class="form-control" name="new_password" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Konfirmasi Password</label>
                                        <input type="password" class="form-control" name="confirm_password" required>
                                    </div>
                                    <button type="submit" name="update_password" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Simpan Password
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Settings -->
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-user me-2"></i>Pengaturan Profil
                                </h5>
                            </div>
                            <div class="card-body">
                                <form method="post" action="" class="needs-validation" novalidate>
                                    <div class="mb-3">
                                        <label class="form-label">Nama Admin</label>
                                        <input type="text" class="form-control" name="admin_name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Email Admin</label>
                                        <input type="email" class="form-control" name="admin_email" required>
                                    </div>
                                    <button type="submit" name="update_profile" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Simpan Profil
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form validation
        (function() {
            'use strict';
            const forms = document.querySelectorAll('.needs-validation');
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();
    </script>
</body>
</html>