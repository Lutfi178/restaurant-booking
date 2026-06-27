<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include '../INCLUDES/db.php';

function getImagePath($imageName) {
    if (empty($imageName)) {
        return "../ASSETS/outdoor.jpg";
    }
    return "../../ADMIN/uploads/" . $imageName;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Meja - Restaurant Dapur Rasa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../ASSETS/pagelogo.png">
    <style>
:root {
    --primary: #0F172A;
    --secondary: #1E293B;
    --accent: #F8FAFC;
    --text: #334155;
    --background: #ffffff;
    --gold: #D4AF37;
}

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background-color: #F8FAFC;
    padding: 15px 0;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
}

.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    overflow: hidden;
    margin-bottom: 2rem;
}

.card-header {
    background: var(--primary);
    color: var(--gold);
    border-radius: 15px 15px 0 0 !important;
    padding: 25px 30px;
    border-bottom: 2px solid var(--gold);
}

.card-header h4 {
    font-size: 1.5rem;
    font-weight: 600;
    margin: 0;
}

.card-header i {
    font-size: 1.4rem;
    margin-right: 12px;
}

.room-card {
    height: 100%;
    transition: transform 0.3s ease;
    margin-bottom: 20px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
}

.room-card:hover {
    transform: translateY(-5px);
}

.room-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-bottom: 2px solid var(--gold);
    border-radius: 15px 15px 0 0;
}

.room-details {
    padding: 20px;
}

.price-tag {
    color: var(--gold);
    font-size: 1.3rem;
    font-weight: 700;
    padding: 15px 0;
    border-top: 1px solid rgba(200, 169, 81, 0.2);
    border-bottom: 1px solid rgba(200, 169, 81, 0.2);
    margin: 15px 0;
}

.action-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin: 20px 0;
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
    text-decoration: none;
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
}

.back-btn:hover {
    background: linear-gradient(135deg, #3a4549, var(--primary));
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(44,54,57,0.3);
    color: white;
}

@media (max-width: 768px) {
    .action-buttons {
        flex-direction: column;
        gap: 10px;
    }
    .btn-primary, .back-btn {
        width: 100%;
    }
}
</style>
</head>
<body>
    <div class="container my-5">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-chair me-2"></i>Pilih Meja Restoran
                </h4>
            </div>
            
            <div class="card-body p-4">
                <div class="row g-4">
                    <?php
                    if ($conn) {
                        $query = "
                            SELECT t.*, ty.name as type_name, ty.description, ty.min_spend 
                            FROM restaurant_tables t 
                            JOIN table_types ty ON t.type_id = ty.id
                        ";
                        $result = mysqli_query($conn, $query);
                    
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($room = mysqli_fetch_assoc($result)) {
                                $room_id = $room['id'];
                                $res_date = $_SESSION['reservation_date'];
                                $s_time = $_SESSION['start_time'] . ":00";
                                $e_time = $_SESSION['end_time'] . ":00";

                                $booking_query = "
                                    SELECT COUNT(*) AS booked 
                                    FROM reservations 
                                    WHERE table_id = '$room_id' 
                                    AND reservation_date = '$res_date'
                                    AND status != 'cancelled'
                                    AND ((start_time <= '$e_time' AND end_time >= '$s_time') 
                                    OR (start_time <= '$s_time' AND end_time >= '$s_time') 
                                    OR (start_time >= '$s_time' AND end_time <= '$e_time'))
                                ";
                                
                                $booking_result = mysqli_query($conn, $booking_query);
                                $booking_data = mysqli_fetch_assoc($booking_result);
                                $active_bookings = $booking_data['booked'] ?? 0;
                                
                                $isAvailable = $active_bookings == 0;
                    ?>
                    <div class="col-md-4">
                        <div class="card room-card">
                            <img src="<?php echo getImagePath($room['image']); ?>" 
                                class="room-image" 
                                alt="<?php echo htmlspecialchars($room['table_number']); ?>"
                                onerror="this.src='../ASSETS/outdoor.jpg'">
                            <div class="room-details">
                                <h5 class="card-title fw-bold">
                                    <i class="fas fa-chair me-2"></i>
                                    <?php echo htmlspecialchars($room['table_number']); ?> (<?php echo htmlspecialchars($room['type_name']); ?>)
                                </h5>
                                
                                <p class="text-muted mt-2 mb-3"><?php echo htmlspecialchars($room['description']); ?></p>

                                <div class="mt-3">
                                    <div class="mb-2">
                                        <i class="fas fa-users me-2 text-primary"></i>
                                        <span>Kapasitas: <?php echo htmlspecialchars($room['capacity']); ?> Orang</span>
                                    </div>
                                    
                                    <div class="price-tag">
                                        Min. Spend: Rp <?php echo number_format($room['min_spend'], 0, ',', '.'); ?>
                                    </div>
                                </div>

                                <?php if ($isAvailable): ?>
                                    <form method="POST" action="proses_booking.php?step=2">
                                        <input type="hidden" name="room_id" value="<?php echo htmlspecialchars($room['id']); ?>">
                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="fas fa-check-circle me-2"></i>Pilih Meja
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <div class="alert alert-danger text-center mb-0">
                                        <i class="fas fa-times-circle me-2"></i>Meja Sudah Dipesan
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php
                            }
                        } else {
                    ?>
                        <div class="col-12">
                            <div class="alert alert-warning text-center">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                Tidak ada meja yang terdaftar.
                            </div>
                        </div>
                    <?php
                        }
                    } else {
                    ?>
                        <div class="col-12">
                            <div class="alert alert-danger text-center">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Gagal terhubung ke database.
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
        <div class="action-buttons">
            <a href="booking.php?step=1" class="back-btn">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
            <a href="../PAGES/dashboard.php" class="back-btn">
                <i class="fas fa-home me-2"></i>Beranda
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>