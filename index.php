<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Dapur Rasa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="USER/ASSETS/pagelogo.png">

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
}

/* Top Bar */
.top-bar {
    background: #1a1f21;
    height: 40px;
    display: flex;
    align-items: center;
    padding: 0 1rem;
    position: fixed;
    top: 0;
    width: 100%;
    z-index: 1031;
}

.top-bar .container {
    display: flex;
    justify-content: flex-end;
}

.top-bar-btn {
    background: transparent;
    border: 1px solid var(--gold);
    color: var(--gold);
    padding: 2px 15px;
    font-size: 14px;
    border-radius: 4px;
    margin-left: 10px;
    transition: all 0.3s ease;
    text-decoration: none;
}

.top-bar-btn:hover {
    background: var(--gold);
    color: #1a1f21;
}

/* Navbar */
.navbar {
    background: var(--primary);
    padding: 1.2rem 0;
    transition: all 0.3s ease;
    height: 80px;
    position: fixed;
    width: 100%;
    top: 40px;
    z-index: 1030;
}

.navbar-brand {
    font-family: 'Cormorant Garamond', serif;
    color: var(--gold) !important;
    font-weight: 800;
    font-size: 34px !important;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.nav-link {
    color: var(--accent) !important;
    font-weight: 500;
    font-size: 16px !important;
    padding: 8px 20px !important;
    margin: 0 5px !important;
    transition: all 0.3s ease;
}

/* Cards */
.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    overflow: hidden;
    margin-bottom: 30px;
    transition: transform 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
}

.card-header {
    background: linear-gradient(135deg, var(--primary), #3a4549);
    color: var(--gold);
    padding: 20px;
    border: none;
}

.card-header h4 {
    margin: 0;
    font-weight: 600;
}

.card-header i {
    color: var(--gold);
}

/* Gallery */
.gallery-item {
    position: relative;
    overflow: hidden;
    border-radius: 10px;
    height: 250px;
}

.gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.gallery-item:hover img {
    transform: scale(1.1);
}

/* Features */
.text-primary {
    color: var(--gold) !important;
}

.feature-icon {
    transition: transform 0.3s ease;
}

.feature-icon:hover {
    transform: translateY(-5px);
}

/* Testimonials */
.testimonial-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.testimonial-card:hover {
    transform: translateY(-5px);
}

/* Buttons */
.btn-primary,
.btn-book-now {
    background: linear-gradient(135deg, #B8860B, #DAA520) !important;
    border: none !important;
    color: white !important;
    font-weight: 500 !important;
    padding: 10px 25px !important;
    border-radius: 50px !important;
    transition: all 0.3s ease;
}

.btn-primary:hover,
.btn-book-now:hover {
    background: linear-gradient(135deg, #DAA520, #B8860B) !important;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(218,165,32,0.3);
}

.btn-outline-primary {
    color: var(--gold);
    border-color: var(--gold);
    border-radius: 50px;
    transition: all 0.3s ease;
}

.btn-outline-primary:hover {
    background: linear-gradient(135deg, #B8860B, #DAA520);
    border-color: transparent;
    color: white;
    transform: translateY(-2px);
}

/* Hero Section */
.hero-section {
    margin-top: 120px;
}

.carousel-item img {
    height: 600px;
    object-fit: cover;
}

.carousel-caption {
    background: rgba(0,0,0,0.5);
    padding: 20px;
    border-radius: 10px;
    bottom: 20%;
}

.carousel-caption h5 {
    color: var(--gold);
    font-size: 24px;
    font-weight: bold;
}

/* Responsive */
@media (max-width: 768px) {
    .navbar {
        padding: 1rem 0;
    }
    
    .hero-section {
        margin-top: 100px;
    }
    
    .carousel-item img {
        height: 400px;
    }
    
    .gallery-item {
        height: 200px;
    }
    
    .card-header {
        padding: 15px;
    }
    
    .btn-primary,
    .btn-book-now {
        padding: 8px 20px !important;
        font-size: 14px !important;
    }
}
</style>
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
    <div class="container">
        <a href="USER/AUTH/login.php" class="top-bar-btn">Log In</a>
        <a href="USER/AUTH/registrasi.php" class="top-bar-btn">Sign Up</a>
        </div>
    </div>

    <!-- Main Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">RESTAURANT DAPUR RASA</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item ms-3">
                        <a href="USER/AUTH/login.php" class="btn btn-primary">Pesan Sekarang</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    

    <!-- Hero Section -->
    <div class="hero-section">
        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active" data-bs-interval="3000">
                    <img src="USER/ASSETS/view 1.jpg" 
                        class="d-block w-100" 
                        alt="Restaurant View 1">
                </div>
                <div class="carousel-item" data-bs-interval="3000">
                    <img src="USER/ASSETS/view 2.jpg" 
                        class="d-block w-100" 
                        alt="Restaurant View 2">
                </div>
                <div class="carousel-item" data-bs-interval="3000">
                    <img src="USER/ASSETS/view 3.jpg" 
                        class="d-block w-100" 
                        alt="Restaurant View 3">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                document.querySelector('.navbar').classList.add('scrolled');
            } else {
                document.querySelector('.navbar').classList.remove('scrolled');
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            var myCarousel = new bootstrap.Carousel(document.getElementById('heroCarousel'), {
                interval: 3000,
                ride: 'carousel',
                pause: 'hover'
            });
        });
    </script>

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
                            <img src="USER/ASSETS/outdoor.jpg" alt="Gallery 1"> 
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="gallery-item">
                            <img src="USER/ASSETS/taman.jpg" alt="Gallery 2"> 
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="gallery-item">
                            <img src="USER/ASSETS/club.jpg"alt="Gallery 3">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="gallery-item">
                            <img src="USER/ASSETS/pantai.jpg" alt="Gallery 4">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="gallery-item">
                            <img src="USER/ASSETS/lobi.jpg" alt="Gallery 5">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="gallery-item">
                            <img src="USER/ASSETS/tempat bermain.jpg" alt="Gallery 6">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php include('USER/INCLUDES/footer.php');  ?>

</body>
</html>