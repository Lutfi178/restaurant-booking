<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include '../INCLUDES/db.php';
// Function to get image path
function getImagePath($imageName) {
    if (empty($imageName)) {
        return "../ASSETS/default-room.jpg";
    }
    return "../../ADMIN/uploads/" . $imageName;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Kamar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../ASSETS/pagelogo.png">
    <link rel="stylesheet" href="../ASSETS/styles.css">
    <style>
        .room-card {
            height: 100%;
            transition: transform 0.3s ease;
            margin-bottom: 20px;
        }

        .room-card:hover {
            transform: translateY(-5px);
        }

        .room-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-bottom: 2px solid var(--gold);
        }

        .room-details {
            padding: 20px;
        }

        .feature-icon {
            width: 35px;
            height: 35px;
            background: rgba(200, 169, 81, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            color: var(--gold);
        }

        .price-tag {
            color: var(--gold);
            font-size: 1.5rem;
            font-weight: 700;
            padding: 15px 0;
            border-top: 1px solid rgba(200, 169, 81, 0.2);
            border-bottom: 1px solid rgba(200, 169, 81, 0.2);
            margin: 15px 0;
            display: flex;
            align-items: center;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin: 20px 0;
        }

        .back-btn {
            background: linear-gradient(135deg, var(--primary), #3a4549);
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            background: linear-gradient(135deg, #3a4549, var(--primary));
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(44,54,57,0.3);
            color: white;
        }

        .back-btn i {
            margin-right: 8px;
        }

        @media (max-width: 768px) {
            .room-image {
                height: 180px;
            }
            
            .room-details {
                padding: 15px;
            }
            
            .price-tag {
                font-size: 1.3rem;
            }

            .action-buttons {
                flex-direction: column;
                gap: 10px;
            }

            .back-btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container my-5">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-bed me-2"></i>Pilih Kamar
                </h4>
            </div>
            
            <div class="card-body p-4">
                <div class="row g-4">
                    <?php
                    if ($conn) {
                        $query = "SELECT * FROM rooms";
                        $result = mysqli_query($conn, $query);
                    
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($room = mysqli_fetch_assoc($result)) {
                                $room_id = $room['id'];
                                // Update query to count only active bookings (not completed)
                                $booking_query = "SELECT COUNT(*) AS booked 
                                                FROM bookings 
                                                WHERE room_id = '$room_id' 
                                                AND booking_status != 'Completed'
                                                AND booking_status != 'Cancelled'";
                                
                                $booking_result = mysqli_query($conn, $booking_query);
                                $booking_data = mysqli_fetch_assoc($booking_result);
                                $active_bookings = $booking_data['booked'] ?? 0;
                                
                                // Room is available if active bookings < 3
                                $isAvailable = $active_bookings < 3;
                    ?>
                    <div class="col-md-4">
                        <div class="card room-card">
                            <img src="<?php echo getImagePath($room['image']); ?>" 
                                class="room-image" 
                                alt="<?php echo htmlspecialchars($room['type']); ?>"
                                onerror="this.src='../ASSETS/default-room.jpg'">
                            <div class="room-details">
                                <h5 class="card-title">
                                    <i class="fas fa-door-open me-2"></i>
                                    <?php echo htmlspecialchars($room['type']); ?>
                                </h5>
                                
                                <div class="info-section mt-3">
                                    <div class="room-feature">
                                        <div class="feature-icon">
                                            <i class="fas fa-vector-square"></i>
                                        </div>
                                        <span><?php echo htmlspecialchars($room['size']); ?> m²</span>
                                    </div>
                                    
                                    <div class="room-feature">
                                        <div class="feature-icon">
                                            <i class="fas fa-bed"></i>
                                        </div>
                                        <span><?php echo htmlspecialchars($room['bed_type']); ?></span>
                                    </div>
                                    
                                    <div class="price-tag">
                                        <i class="fas fa-tag me-2"></i>
                                        Rp <?php echo number_format($room['price'], 0, ',', '.'); ?> / malam
                                    </div>
                                </div>

                                <?php if ($isAvailable): ?>
                        <form method="POST" action="proses_booking.php?step=2">
                            <input type="hidden" name="room_id" value="<?php echo htmlspecialchars($room['id']); ?>">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-check-circle me-2"></i>Pilih Kamar
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-danger text-center">
                            <i class="fas fa-times-circle me-2"></i>Kamar Tidak Tersedia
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
                                Tidak ada kamar yang tersedia.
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