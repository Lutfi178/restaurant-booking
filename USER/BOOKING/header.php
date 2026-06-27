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
        --primary: #2C3639;
        --secondary: #A27B5C;
        --accent: #DCD7C9;
        --text: #2C3639;
        --background: #ffffff;
        --gold: #C8A951;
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
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'tentang.php' ? 'active' : ''; ?>" href="tentang.php">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'kontak.php' ? 'active' : ''; ?>" href="kontak.php">Kontak</a>
                </ul>
            </div>
        </div>
    </nav>

</body>
</html>