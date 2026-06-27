<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include '../INCLUDES/db.php';

// Get user data from database
$userData = [];
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT username, email, full_name, phone, address FROM users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $userData = $result->fetch_assoc();
    }
}

// Get email from session or user data
$userEmail = isset($userData['email']) ? $userData['email'] : (isset($_SESSION['email']) ? $_SESSION['email'] : '');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Pribadi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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

        body {
            padding-top: 30px;
            font-family: 'Roboto', sans-serif;
            background-color: #F5F5F5;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
            overflow: hidden;
        }

        .card-header {
            background: var(--primary);
            color: var(--gold);
            border-radius: 15px 15px 0 0 !important;
            padding: 25px 30px;
            border-bottom: 2px solid var(--gold);
        }

        .card-header h4 {
            font-size: 1.75rem;
            font-weight: 700;
            margin: 0;
        }

        .info-section {
            background: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 15px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            border: 1px solid rgba(200, 169, 81, 0.1);
        }

        .section-title {
            color: var(--primary);
            font-size: 1.25rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .form-control {
            border: 1px solid rgba(200, 169, 81, 0.2);
            border-radius: 8px;
            padding: 12px 15px;
            height: auto;
            font-size: 1rem;
            color: var(--primary);
        }

        .form-control:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 0.2rem rgba(200, 169, 81, 0.25);
        }

        .form-control[readonly] {
        background-color: #f8f9fa;
        cursor: not-allowed;
        border-color: rgba(200, 169, 81, 0.1);
    }

        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 20px;
        }

        .btn-primary, .back-btn {
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 160px;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #B8860B, #DAA520) !important;
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #DAA520, #B8860B) !important;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(218,165,32,0.3);
        }

        .back-btn {
            background: linear-gradient(135deg, var(--primary), #3a4549);
            color: white;
            text-decoration: none;
        }

        .back-btn:hover {
            background: linear-gradient(135deg, #3a4549, var(--primary));
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(44,54,57,0.3);
            color: white;
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .card-header {
                padding: 20px;
            }
            
            .info-section {
                padding: 15px;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 10px;
            }
            
            .btn-primary, .back-btn {
                width: 100%;
                min-width: unset;
            }
        }
    </style>
</head>
<body>
    <div class="container my-5">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-user-edit me-2"></i>Informasi Pribadi
                </h4>
            </div>
            
            <div class="card-body p-4">
                <form method="POST" action="proses_booking.php?step=3" id="personalInfoForm">
                    <div class="info-section">
                        <h5 class="section-title">
                            <i class="fas fa-id-card me-2"></i>Data Diri
                        </h5>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">
                                    <i class="fas fa-user me-2"></i>Nama Lengkap
                                </label>
                                <input type="text" 
                                    id="full_name" 
                                    name="full_name" 
                                    class="form-control" 
                                    value="<?php echo htmlspecialchars($_SESSION['username']); ?>" 
                                    required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-envelope me-2"></i>Email
                                </label>
                                <input type="email" 
                                    id="email" 
                                    name="email" 
                                    class="form-control" 
                                    value="<?php echo htmlspecialchars($userEmail); ?>" 
                                    readonly >

                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-phone me-2"></i>No. HP
                                </label>
                                <input type="tel" 
                                    id="phone" 
                                    name="phone" 
                                    class="form-control" 
                                    value="<?php echo htmlspecialchars($userData['phone'] ?? ''); ?>" 
                                    pattern="[0-9]{10,13}" 
                                    required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">
                                    <i class="fas fa-home me-2"></i>Alamat
                                </label>
                                <textarea id="address" 
                                        name="address" 
                                        class="form-control" 
                                        required><?php echo htmlspecialchars($userData['address'] ?? ''); ?></textarea>
                            </div>

                            <div class="col-12">
                                <label class="form-label">
                                    <i class="fas fa-concierge-bell me-2"></i>Permintaan Khusus
                                </label>
                                <textarea id="special_requests" name="special_requests" class="form-control" 
                                    placeholder="Contoh: Meja dekat jendela, alergi makanan, area bebas asap rokok, dll"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="action-buttons">
                        <a href="booking.php?step=2" class="back-btn">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-arrow-right me-2"></i>Lanjutkan
                        </button>
                        <a href="../PAGES/dashboard.php" class="back-btn">
                            <i class="fas fa-home me-2"></i>Beranda
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('personalInfoForm').addEventListener('submit', function(e) {
            const phone = document.getElementById('phone').value;
            if (!/^[0-9]{10,13}$/.test(phone)) {
                e.preventDefault();
                alert('Nomor telepon harus berisi 10-13 digit angka');
            }
        });
    </script>
</body>
</html>
