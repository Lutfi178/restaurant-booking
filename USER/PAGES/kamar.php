<?php 
session_start();
include('../INCLUDES/db.php'); 
include('../INCLUDES/header.php');  

// Get user data from session
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';
$email = isset($_SESSION['email']) ? $_SESSION['email'] : '';

// Get all tables data
$rooms_query = "SELECT t.*, ty.name as type_name, ty.description, ty.min_spend 
               FROM restaurant_tables t 
               JOIN table_types ty ON t.type_id = ty.id"; 
$rooms_result = $conn->query($rooms_query);

// Function to get image path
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
    <title>Restaurant Dapur Rasa - Reservasi Meja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../ASSETS/pagelogo.png">

<!-- Add Topbar -->
<div class="topbar">
    <div class="container d-flex justify-content-end">
        <a href="profile.php" class="profile-link">
            <div class="user-profile">
                <i class="fas fa-user-circle"></i>
                <span><?php echo htmlspecialchars($username); ?></span>
            </div>
        </a>
    </div>
</div>

<style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #F5F5F5;
        }
        .topbar {
        background: linear-gradient(45deg, #424242, #616161);
        height: 40px;
        position: fixed;
        width: 100%;
        top: 0;
        z-index: 1060;
        display: flex;
        align-items: center;
        border-bottom: 2px solid var(--gold);
    }

    .profile-link {
        text-decoration: none;
        color: inherit;
        transition: all 0.3s ease;
    }

    .profile-link:hover .user-profile {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 8px;
    }

    .user-profile {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #fff;
        padding: 8px 15px;
    }

    .user-profile i {
        color: #C8A951;
    }

        .navbar {
        background: var(--primary);
        padding: 1.2rem 0;
        transition: all 0.3s ease;
        height: 80px;
        position: fixed;
        width: 100%;
        top: 40px;
        left: 0;
        z-index: 1050;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

        .hero {
            background: linear-gradient(45deg, #1A1A1A, #2C3639);
            color: white;
            padding: 80px 0;
            margin-bottom: 50px;
            position: relative;
            overflow: hidden;
            margin-top: 120px;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
            overflow: hidden;
            height: 100%;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .card-header {
            background: #2C3639;
            color: #DAA520;
            border-radius: 15px 15px 0 0 !important;
            padding: 20px;
            border-bottom: 2px solid #B8860B;
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        .btn-primary {
            background: linear-gradient(135deg, #B8860B, #DAA520);
            border: none;
            padding: 10px 25px;
            border-radius: 50px;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #DAA520, #B8860B);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(218,165,32,0.3);
        }

        .btn-outline-primary {
            color: #B8860B;
            border-color: #B8860B;
            background-color: transparent;
        }

        .btn-outline-primary:hover {
            color: #fff;
            background-color: #B8860B;
            border-color: #B8860B;
        }

        .btn-outline-primary:focus, 
        .btn-outline-primary:active,
        .btn-outline-primary:active:focus {
            color: #fff;
            background-color: #DAA520;
            border-color: #DAA520;
            box-shadow: 0 0 0 0.25rem rgba(218,165,32,0.25);
        }

        .btn-check:checked + .btn-outline-primary,
        .btn-check:active + .btn-outline-primary {
            color: #fff;
            background-color: #B8860B;
            border-color: #B8860B;
        }

        .text-primary {
            color: #B8860B !important;
        }

        .fas.fa-3x, .fas.fa-2x {
            color: #B8860B;
        }

        .text-warning {
            color: #DAA520 !important;
        }

        .gallery-item {
            border-radius: 15px;
            overflow: hidden;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .gallery-item img {
            transition: all 0.3s;
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .card-body i.fas {
            color: #B8860B;
        }

        .price-per-night {
    color: var(--gold) !important;
    font-size: 0.875rem;
}

        @media (max-width: 768px) {
            .hero {
                padding: 80px 0 !important;
            }
            .hero h1 {
                font-size: 2.5rem;
            }
            .hero p {
                font-size: 1rem !important;
            }
        }
        </style>

<div class="container my-5">
  <div class="card">
    <div class="card-header">
      <h4 class="mb-0"><i class="fas fa-chair me-2"></i>Daftar Meja Restoran</h4>
    </div>

    <div class="card-body">
    <div class="row g-4">
        <?php while ($room = $rooms_result->fetch_assoc()) { ?>
            <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="card h-100">
                    <img src="<?php echo getImagePath($room['image']); ?>" 
                         class="card-img-top" 
                          alt="<?php echo htmlspecialchars($room['table_number']); ?>"
                          onerror="this.src='../ASSETS/outdoor.jpg'">
              <div class="card-body">
                <h5 class="card-title fw-bold mb-3"><?php echo htmlspecialchars($room['table_number']); ?> (<?php echo htmlspecialchars($room['type_name']); ?>)</h5>
                <div class="mb-3">
                  <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-users room-info-icon me-2"></i>
                    <span>Kapasitas: <?php echo htmlspecialchars($room['capacity']); ?> Orang</span>
                    <i class="fas fa-info-circle room-info-icon ms-4 me-2"></i>
                    <span>Status: <?php echo htmlspecialchars(ucfirst($room['status'])); ?></span>
                  </div>
                </div>
                <p class="text-muted"><?php echo htmlspecialchars($room['description']); ?></p>
              </div>
              <div class="card-footer d-flex justify-content-between align-items-center">
    <h5 class="text-primary mb-0">
        Min. Spend: Rp <?php echo number_format($room['min_spend'], 0, ',', '.'); ?>
    </h5>
    <a href="../BOOKING/booking.php?table_id=<?php echo $room['id']; ?>" class="btn btn-primary">
    <i class="fas fa-calendar-check me-2"></i>Pesan Meja
</a>
</div>
            </div>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>
</div>

<?php include('../INCLUDES/footer.php'); ?>