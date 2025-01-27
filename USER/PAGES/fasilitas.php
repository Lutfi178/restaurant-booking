<?php
session_start();
include('../INCLUDES/db.php');
include('../INCLUDES/header.php');

// Get user data
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';
$email = isset($_SESSION['email']) ? $_SESSION['email'] : '';
?>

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
            <h4 class="mb-0"><i class="fas fa-star me-2"></i>Fasilitas Unggulan</h4>
        </div>
        <div class="card-body">
            <div class="row g-4">
                <!-- Kolam Renang -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <img src="../ASSETS/kolam renang.jpg" 
                             class="card-img-top" 
                             alt="Swimming Pool">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-swimming-pool fa-2x text-primary me-3"></i>
                                <h5 class="card-title mb-0 fw-bold">Kolam Renang</h5>
                            </div>
                            <p class="card-text text-muted">
                                Kolam renang dengan pemandangan kota yang menakjubkan. 
                                Dilengkapi dengan area berjemur dan pool bar.
                            </p>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2"><i class="fas fa-check me-2"></i>Buka 24 Jam</li>
                                <li class="mb-2"><i class="fas fa-check me-2"></i>Air Hangat</li>
                                <li><i class="fas fa-check me-2"></i>Pool Bar</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Fitness Center -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <img src="../ASSETS/gym.jpg" 
                             class="card-img-top" 
                             alt="Fitness Center">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-dumbbell fa-2x text-primary me-3"></i>
                                <h5 class="card-title mb-0 fw-bold">Fitness Center</h5>
                            </div>
                            <p class="card-text text-muted">
                                Pusat kebugaran modern dengan peralatan lengkap dan 
                                instruktur profesional.
                            </p>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2"><i class="fas fa-check me-2"></i>Peralatan Modern</li>
                                <li class="mb-2"><i class="fas fa-check me-2"></i>Personal Trainer</li>
                                <li><i class="fas fa-check me-2"></i>Kelas Yoga</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Spa & Wellness -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <img src="../ASSETS/spa.jpg" 
                             class="card-img-top" 
                             alt="Spa">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-spa fa-2x text-primary me-3"></i>
                                <h5 class="card-title mb-0 fw-bold">Spa & Wellness</h5>
                            </div>
                            <p class="card-text text-muted">
                                Nikmati perawatan spa premium untuk relaksasi maksimal.
                            </p>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2"><i class="fas fa-check me-2"></i>Terapis Profesional</li>
                                <li class="mb-2"><i class="fas fa-check me-2"></i>Produk Premium</li>
                                <li><i class="fas fa-check me-2"></i>Private Room</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Restoran -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <img src="../ASSETS/restoran.jpg" 
                             class="card-img-top" 
                             alt="Restaurant">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-utensils fa-2x text-primary me-3"></i>
                                <h5 class="card-title mb-0 fw-bold">Restoran</h5>
                            </div>
                            <p class="card-text text-muted">
                                Restoran dengan menu internasional dan lokal pilihan.
                            </p>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2"><i class="fas fa-check me-2"></i>Chef Berpengalaman</li>
                                <li class="mb-2"><i class="fas fa-check me-2"></i>Menu Premium</li>
                                <li><i class="fas fa-check me-2"></i>Wine Collection</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Ruang Meeting -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <img src="../ASSETS/meeting.jpg" 
                             class="card-img-top" 
                             alt="Meeting Room">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-handshake fa-2x text-primary me-3"></i>
                                <h5 class="card-title mb-0 fw-bold">Ruang Meeting</h5>
                            </div>
                            <p class="card-text text-muted">
                                Ruang pertemuan modern dengan fasilitas lengkap.
                            </p>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2"><i class="fas fa-check me-2"></i>Proyektor HD</li>
                                <li class="mb-2"><i class="fas fa-check me-2"></i>Sound System</li>
                                <li><i class="fas fa-check me-2"></i>Catering Service</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Bar & Lounge -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <img src="../ASSETS/bar.jpg" 
                            class="card-img-top" 
                            alt="Bar">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-glass-martini-alt fa-2x text-primary me-3"></i>
                                <h5 class="card-title mb-0 fw-bold">Bar & Lounge</h5>
                            </div>
                            <p class="card-text text-muted">
                                Bar eksklusif dengan koleksi minuman premium.
                            </p>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2"><i class="fas fa-check me-2"></i>Bartender Profesional</li>
                                <li class="mb-2"><i class="fas fa-check me-2"></i>Live Music</li>
                                <li><i class="fas fa-check me-2"></i>Premium Drinks</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('../INCLUDES/footer.php'); ?>