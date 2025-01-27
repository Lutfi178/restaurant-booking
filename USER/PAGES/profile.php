<?php
session_start();
include('../INCLUDES/db.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: ../AUTH/login.php');
    exit();
}

// Get user data
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
:root {
    --primary: #2C3639;
    --secondary: #A27B5C;
    --gold: #C8A951;
    --dark-gold: #B8860B;
    --background: #f5f5f5;
}

body {
    background: var(--background);
    min-height: 100vh;
    padding: 2rem 0;
    font-family: 'Roboto', sans-serif;
}

.profile-card {
    max-width: 600px;
    margin: 0 auto;
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    overflow: hidden;
    transition: transform 0.3s ease;
}

.profile-header {
    background: linear-gradient(135deg, var(--primary), #3a4549);
    padding: 2rem;
    text-align: center;
    color: white;
    border-bottom: 2px solid var(--gold);
    position: relative;
}

.profile-avatar {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--gold), var(--dark-gold));
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    border: 3px solid white;
    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
}

.profile-avatar i {
    font-size: 2.5rem;
    color: white;
}

.profile-name {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
    color: var(--gold);
    font-weight: 600;
}

.profile-email {
    opacity: 0.8;
    margin-bottom: 0;
    font-size: 0.9rem;
}

.profile-content {
    padding: 2rem;
}

.form-control {
    border: 1px solid rgba(200, 169, 81, 0.2);
    border-radius: 10px;
    padding: 12px 15px;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
    font-size: 0.95rem;
}

.form-control:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 0.2rem rgba(200, 169, 81, 0.25);
}

.form-control::placeholder {
    color: #999;
}

textarea.form-control {
    min-height: 100px;
    resize: vertical;
}

.action-buttons {
    display: flex;
    gap: 15px;
    margin-top: 2rem;
    justify-content: center;
}

.btn {
    padding: 12px 30px;
    border-radius: 50px;
    font-weight: 500;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 160px;
    border: none;
    text-decoration: none;
}

.btn i {
    margin-right: 8px;
    font-size: 0.9rem;
}

.btn-save {
    background: linear-gradient(135deg, #B8860B, #DAA520);
    color: white;
    flex: 1;
}

.btn-save:hover {
    background: linear-gradient(135deg, #DAA520, #B8860B);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(218,165,32,0.3);
    color: white;
}

.btn-back {
    background: linear-gradient(135deg, var(--primary), #3a4549);
    color: white;
    flex: 1;
}

.btn-back:hover {
    background: linear-gradient(135deg, #3a4549, var(--primary));
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(44,54,57,0.3);
    color: white;
}

.btn-logout {
    background: linear-gradient(135deg, #dc3545, #c82333);
    color: white;
    flex: 1;
}

.btn-logout:hover {
    background: linear-gradient(135deg, #c82333, #dc3545);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(220,53,69,0.3);
    color: white;
}

@media (max-width: 768px) {
    .container {
        padding: 0 15px;
    }

    .profile-card {
        margin: 1rem;
    }

    .profile-header {
        padding: 1.5rem;
    }

    .profile-avatar {
        width: 80px;
        height: 80px;
    }

    .profile-name {
        font-size: 1.3rem;
    }

    .action-buttons {
        flex-direction: column;
    }

    .btn {
        width: 100%;
        min-width: unset;
        padding: 10px 20px;
    }
}

@media (max-width: 480px) {
    .profile-content {
        padding: 1.5rem;
    }

    .form-control {
        font-size: 0.9rem;
        padding: 10px;
    }
}
</style>
</head>
<body>
    <div class="container">
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <h2 class="profile-name"><?php echo htmlspecialchars($user['username']); ?></h2>
                <p class="profile-email"><?php echo htmlspecialchars($user['email']); ?></p>
            </div>

            <div class="profile-content">
                <form method="POST" action="update_profile.php" id="profileForm">
                    <div class="mb-3">
                        <input type="text" class="form-control" name="username" 
                               value="<?php echo htmlspecialchars($user['username']); ?>" 
                               placeholder="Username">
                    </div>
                    <div class="mb-3">
                        <input type="email" class="form-control" name="email" 
                               value="<?php echo htmlspecialchars($user['email']); ?>" 
                               placeholder="Email">
                    </div>
                    <div class="mb-3">
                        <input type="tel" class="form-control" name="phone" 
                               value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" 
                               placeholder="Nomor Telepon">
                    </div>
                    <div class="mb-3">
                        <textarea class="form-control" name="address" rows="2" 
                                  placeholder="Alamat"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                    </div>

                    <div class="action-buttons">
                        <a href="dashboard.php" class="btn btn-back">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-save">
                            <i class="fas fa-save me-2"></i>Simpan
                        </button>
                        <a href="../AUTH/logout.php" class="btn btn-logout" onclick="return confirm('Yakin ingin keluar?')">
                            <i class="fas fa-sign-out-alt me-2"></i>Keluar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>