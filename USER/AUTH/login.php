<?php
session_start();
require '../INCLUDES/db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = "Username dan password harus diisi!";
    } else {
        // Query user table
        $stmt = $conn->prepare("SELECT id, username, password, email, is_active FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            if ($user['is_active'] == 0) {
                $error = "Akun tidak aktif. Silakan hubungi admin.";
            } elseif (password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['is_admin'] = false;

                // Update last login
                $updateStmt = $conn->prepare("UPDATE users SET last_login = CURRENT_TIMESTAMP WHERE id = ?");
                $updateStmt->bind_param("i", $user['id']);
                $updateStmt->execute();
                
                header("Location: ../PAGES/dashboard.php");
                exit();
            } else {
                $error = "Password salah!";
            }
        } else {
            $error = "Username tidak ditemukan!";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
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

.login-card {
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
}

.card-header i {
    color: var(--gold);
    font-size: 1.2rem;
}

.btn-login {
    background: linear-gradient(135deg, #B8860B, #DAA520);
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

.btn-login:hover {
    background: linear-gradient(135deg, #DAA520, #B8860B);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(218,165,32,0.3);
    color: white;
}

.btn-login i {
    color: white;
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

.form-check-input {
    width: 1.2rem;
    height: 1.2rem;
    margin-top: 0.2rem;
    border: 2px solid var(--gold); 
    cursor: pointer;
}

.form-check-input:checked {
    background-color: var(--gold); /* Background kotak ceklis saat aktif */
    border-color: var(--gold); /* Border saat aktif */
}

.form-check-input:focus {
    border-color: var(--gold); /* Border saat fokus */
    box-shadow: 0 0 0 0.2rem rgba(200, 169, 81, 0.25); /* Shadow fokus */
}

.form-check-label {
    color: var(--primary);
    font-size: 0.9rem;
    cursor: pointer;
}

.form-label {
    color: var(--primary);
    font-weight: 500;
}

.form-label i {
    color: var(--gold);
    margin-right: 8px;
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

@media (max-width: 768px) {
    .btn-login {
        width: 100%;
        min-width: unset;
    }
    
    .login-card {
        margin: 0 15px;
    }
}

</style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="login-card card">
                    <div class="card-header text-center">
                        <h3 class="mb-0"><i></i>Login</h3>
                    </div>
                    <div class="card-body p-4">
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo $error; ?>
                            </div>
                        <?php endif; ?>
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="username" class="form-label"><i class="fas fa-user mr-2"></i>Username</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label"><i class="fas fa-lock mr-2"></i>Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="showPassword" onclick="togglePasswordVisibility()">
                                    <label class="form-check-label" for="showPassword">
                                        Tampilkan Password
                                    </label>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-login btn-block text-white">
                                <i class="fas fa-sign-in-alt mr-2"></i>Login
                            </button>
                        </form>
                        <p class="text-center mt-3">Belum punya akun? <a href="registrasi.php">Daftar di sini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
    // JavaScript untuk toggle password visibility
    function togglePasswordVisibility() {
        const password = document.getElementById("password");
        const showPassword = document.getElementById("showPassword");
        
        // Ubah tipe input menjadi "text" atau "password"
        if (showPassword.checked) {
            password.type = "text";
        } else {
            password.type = "password";
        }
    }
</script>
</body>
</html>
