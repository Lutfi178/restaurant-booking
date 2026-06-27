<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Dapur Rasa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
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
    }

    .navbar {
        background: var(--primary);
        padding: 1.2rem 0;
        transition: all 0.3s ease;
        height: 80px;
        position: fixed;
        width: 100%;
        top: 0;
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

    .navbar-brand:hover {
        color: var(--gold) !important;
    }

    .nav-link {
        color: var(--accent) !important;
        font-weight: 500;
        font-size: 16px !important;
        padding: 8px 20px !important;
        margin: 0 5px !important;
        transition: color 0.3s ease;
        letter-spacing: 0.5px;
    }

    .nav-link:hover,
    .nav-link.active {
        color: var(--gold) !important;
    }

    /* Button Styles */
    .btn-primary,
    .btn-book-now {
        background: linear-gradient(135deg, #B8860B, #DAA520) !important;
        border: none !important;
        color: white !important;
        font-weight: 500 !important;
        font-size: 16px !important;
        padding: 10px 25px !important;
        border-radius: 50px !important;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
    }

    .btn-primary:hover,
    .btn-book-now:hover {
        background: linear-gradient(135deg, #DAA520, #B8860B) !important;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(218,165,32,0.3);
    }

    /* Hero Section */
    .hero-section {
        margin-top: 0;
        position: relative;
    }

    .carousel-item {
        transition: transform 1.2s ease-in-out;
    }

    .carousel-item img {
        height: 600px;
        object-fit: cover;
        width: 100%;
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
        margin-bottom: 10px;
    }

    .carousel-caption p {
        color: white;
        font-size: 16px;
        margin-bottom: 0;
    }

    /* Page Title Styles */
    .page-title {
        color: var(--gold) !important;
        font-size: 32px !important;
        font-weight: 600 !important;
        letter-spacing: 1.2px;
        margin-bottom: 1.5rem;
    }

    .section-title {
        color: var(--gold) !important;
        font-size: 28px !important;
        font-weight: 600 !important;
        letter-spacing: 1px;
        margin-bottom: 1rem;
    }
    </style>
</head>
<body>
    
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">RESTAURANT DAPUR RASA</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'kamar.php' ? 'active' : ''; ?>" href="kamar.php">Meja</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'fasilitas.php' ? 'active' : ''; ?>" href="fasilitas.php">Fasilitas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'pesanan.php' ? 'active' : ''; ?>" href="pesanan.php">Pesanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'kontak.php' ? 'active' : ''; ?>" href="kontak.php">Kontak</a>
                    </li>
                    <li class="nav-item ms-3">
                        <a href="../BOOKING/booking.php" class="btn btn-primary">Pesan Sekarang</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="hero-section">
        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active" data-bs-interval="3000">
                    <img src="../ASSETS/view 1.jpg" 
                        class="d-block w-100" 
                        alt="Restaurant View 1">
                </div>
                <div class="carousel-item" data-bs-interval="3000">
                    <img src="../ASSETS/view 2.jpg" 
                        class="d-block w-100" 
                        alt="Restaurant View 2">
                </div>
                <div class="carousel-item" data-bs-interval="3000">
                    <img src="../ASSETS/view 3.jpg" 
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
</body>
</html>