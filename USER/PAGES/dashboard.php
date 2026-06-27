<?php 
session_start();
include('../INCLUDES/db.php');
include('../INCLUDES/header.php'); 

// Get user data
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';
$email = isset($_SESSION['email']) ? $_SESSION['email'] : '';

$rooms_query = "SELECT * FROM restaurant_tables WHERE status = 'available' LIMIT 3";
$rooms_result = $conn->query($rooms_query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Restaurant Dapur Rasa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../ASSETS/pagelogo.png">
    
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
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8FAFC;
        }
        .topbar {
        background: linear-gradient(45deg, #0F172A, #1E293B);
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
        color: #D4AF37;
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
            background: linear-gradient(45deg, #0F172A, #1E293B);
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
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
            transition: all 0.3s;
            overflow: hidden;
            height: 100%;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }

        .card-header {
            background: #0F172A;
            color: #D4AF37;
            border-radius: 15px 15px 0 0 !important;
            padding: 20px;
            border-bottom: 2px solid #D4AF37;
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        .btn-primary {
            background: linear-gradient(135deg, #B8860B, #D4AF37);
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
        
</head>
<body>
    <!-- Vision & Mission -->
    <div class="container my-5">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-eye me-2"></i>Visi</h4>
                    </div>
                    <div class="card-body">
                        <p class="card-text">
                            Menjadi restoran terkemuka di wilayah ini dengan memberikan hidangan luar biasa 
                            dan pengalaman kuliner tak terlupakan bagi pelanggan kami.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-bullseye me-2"></i>Misi</h4>
                    </div>
                    <div class="card-body">
                        <p class="card-text">
                            Memberikan layanan kuliner terbaik dengan menciptakan lingkungan makan yang nyaman 
                            dan ramah bagi setiap pelanggan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="container my-5">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-star me-2"></i>Fasilitas Unggulan</h4>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-3">
                        <div class="text-center">
                            <i class="fas fa-chair fa-3x text-primary mb-3"></i>
                            <h5>VIP Room</h5>
                            <p class="text-muted">Ruangan privat eksklusif untuk berbagai acara khusus</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <i class="fas fa-utensils fa-3x text-primary mb-3"></i>
                            <h5>Menu Istimewa</h5>
                            <p class="text-muted">Hidangan lokal dan internasional pilihan chef terbaik</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <i class="fas fa-leaf fa-3x text-primary mb-3"></i>
                            <h5>Area Outdoor</h5>
                            <p class="text-muted">Suasana makan terbuka yang asri dan sejuk</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <i class="fas fa-wifi fa-3x text-primary mb-3"></i>
                            <h5>Wi-Fi Gratis</h5>
                            <p class="text-muted">Koneksi internet cepat untuk menemani bersantap</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Special Offers -->
    <div class="container my-5">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-gift me-2"></i>Penawaran Spesial</h4>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fas fa-percentage fa-2x text-primary me-3"></i>
                                    <div>
                                        <h5 class="mb-1">Diskon Makan</h5>
                                        <p class="text-muted mb-0">Hemat hingga 25% untuk reservasi meja VIP</p>
                                    </div>
                                </div>
                                <a href="#" class="btn btn-outline-primary btn-sm">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fas fa-utensils fa-2x text-primary me-3"></i>
                                    <div>
                                        <h5 class="mb-1">Paket Hidangan Penutup</h5>
                                        <p class="text-muted mb-0">Gratis hidangan penutup untuk reservasi keluarga</p>
                                    </div>
                                </div>
                                <a href="#" class="btn btn-outline-primary btn-sm">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Testimonials -->
    <div class="container my-5">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-comments me-2"></i>Testimoni Pelanggan</h4>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="mb-3">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                </div>
                                <p class="card-text">"Pelayanan sangat memuaskan, tempat bersih dan nyaman. Akan berkunjung kembali."</p>
                                <div class="d-flex align-items-center mt-3">
                                    <i class="fas fa-user-circle fa-2x text-primary me-3"></i>
                                    <div>
                                        <h6 class="mb-0">John Doe</h6>
                                        <small class="text-muted">Jakarta</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="mb-3">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                </div>
                                <p class="card-text">"Lokasi strategis, dekat dengan pusat kota. Staf ramah dan pelayanan cepat."</p>
                                <div class="d-flex align-items-center mt-3">
                                    <i class="fas fa-user-circle fa-2x text-primary me-3"></i>
                                    <div>
                                        <h6 class="mb-0">Jane Smith</h6>
                                        <small class="text-muted">Surabaya</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="mb-3">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                </div>
                                <p class="card-text">"Makanannya sangat lezat, suasana VIP room-nya sangat pas untuk makan malam keluarga."</p>
                                <div class="d-flex align-items-center mt-3">
                                    <i class="fas fa-user-circle fa-2x text-primary me-3"></i>
                                    <div>
                                        <h6 class="mb-0">David Lee</h6>
                                        <small class="text-muted">Bandung</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gallery Section -->
    <div class="container my-5">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-images me-2"></i>Galeri Restoran</h4>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="gallery-item">
                            <img src="../ASSETS/outdoor.jpg" alt="Gallery 1">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="gallery-item">
                            <img src="../ASSETS/taman.jpg" alt="Gallery 2">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="gallery-item">
                            <img src="../ASSETS/club.jpg" alt="Gallery 3">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="gallery-item">
                            <img src="../ASSETS/pantai.jpg" alt="Gallery 4">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="gallery-item">
                            <img src="../ASSETS/lobi.jpg" alt="Gallery 5">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="gallery-item">
                            <img src="../ASSETS/tempat bermain.jpg" alt="Gallery 6">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php include('../INCLUDES/footer.php');  ?>