<?php
require '../INCLUDES/db.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $email = trim($_POST['email']);

    if (empty($username) || empty($password) || empty($email)) {
        $error = "Username, email, dan password harus diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } elseif ($password !== $confirm_password) {
        $error = "Password dan konfirmasi password tidak cocok!";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Check existing username/email in admins table
        $stmt = $conn->prepare("SELECT id FROM admins WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            // Check if username exists
            $stmt = $conn->prepare("SELECT id FROM admins WHERE username = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();
            
            if ($stmt->num_rows > 0) {
                $error = "Username sudah terdaftar!";
            } else {
                $error = "Email sudah terdaftar!";
            }
        } else {
            // Insert into admins table
            $stmt = $conn->prepare("INSERT INTO admins (username, password, email, is_active, created_at) 
                                  VALUES (?, ?, ?, 1, CURRENT_TIMESTAMP)");
            $stmt->bind_param("sss", $username, $hashed_password, $email);
            
            if ($stmt->execute()) {
                $success = "Registrasi berhasil! Silakan login.";
            } else {
                $error = "Terjadi kesalahan saat registrasi: " . $conn->error;
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../ASSETS/pagelogo.png">
    <style>
:root {
    --primary: #2C3639;
    --secondary: #A27B5C;
    --accent: #DCD7C9;
    --text: #2C3639;
    --background: #ffffff;
    --gold: #C8A951;
}

.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    overflow: hidden;
}

.card-header {
    background: linear-gradient(135deg, var(--primary), #3a4549);
    color: var(--gold);
    border-bottom: 2px solid var(--gold);
    padding: 1.5rem;
    text-align: center;
}

.card-header i {
    color: var(--gold);
    font-size: 1.2rem;
    margin-right: 8px;
}

.form-control {
    border-radius: 8px;
    padding: 0.75rem 1rem;
    border: 1px solid rgba(200, 169, 81, 0.2);
}

.form-control:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 0.2rem rgba(200, 169, 81, 0.25);
}

.form-label {
    color: var(--primary);
    font-weight: 500;
    display: flex;
    align-items: center;
}

.form-label i {
    color: var(--gold);
    margin-right: 8px;
    font-size: 1rem;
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
}

.btn-primary:hover {
    background: linear-gradient(135deg, #DAA520, #B8860B) !important;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(218,165,32,0.3);
    color: white;
}

.btn-primary i {
    color: white;
    margin-right: 8px;
}

.form-check-input {
    width: 1.2rem;
    height: 1.2rem;
    margin-top: 0.2rem;
    border: 2px solid rgba(200, 169, 81, 0.3);
    cursor: pointer;
}

.form-check-input:checked {
    background-color: var(--gold);
    border-color: var(--gold);
}

.form-check-input:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 0.2rem rgba(200, 169, 81, 0.25);
}

.form-check-label {
    color: var(--primary);
    font-size: 0.9rem;
    cursor: pointer;
}

.text-center a {
    color: var(--gold);
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
}

.text-center a:hover {
    color: #B8860B;
    text-decoration: none;
}

.alert {
    border: none;
    border-radius: 10px;
    padding: 15px;
}

.alert-danger {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.alert-success {
    background: rgba(40, 167, 69, 0.1);
    color: #155724;
}

@media (max-width: 768px) {
    .btn-primary {
        width: 100%;
        min-width: unset;
    }
    
    .card {
        margin: 0 15px;
    }
}
</style>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                    <h3 class="mb-0"><i></i>Registrasi</h3>
                    </div>
                    <div class="card-body p-4">
                        <?php if ($error): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo $error; ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($success): ?>
                            <div class="alert alert-success" role="alert">
                                <?php echo $success; ?>
                            </div>
                        <?php endif; ?>
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="username" class="form-label"><i class="fas fa-user mr-2"></i>Username</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label"><i class="fas fa-envelope mr-2"></i>Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label"><i class="fas fa-lock mr-2"></i>Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label"><i class="fas fa-lock mr-2"></i>Konfirmasi Password</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>
                            <!-- Checkbox Show Password -->
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="showPassword" onclick="togglePasswordVisibility()">
                                <label class="form-check-label" for="showPassword">
                                    Tampilkan Password
                                </label>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-user-check mr-2"></i>Daftar
                            </button>
                        </form>
                        <p class="text-center mt-3">Sudah punya akun? <a href="login.php">Login di sini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // JavaScript untuk toggle password visibility
        function togglePasswordVisibility() {
            const password = document.getElementById("password");
            const confirmPassword = document.getElementById("confirm_password");
            const showPassword = document.getElementById("showPassword");
            
            // Ubah tipe input menjadi "text" atau "password"
            if (showPassword.checked) {
                password.type = "text";
                confirmPassword.type = "text";
            } else {
                password.type = "password";
                confirmPassword.type = "password";
            }
        }
    </script>
</body>
</html>


