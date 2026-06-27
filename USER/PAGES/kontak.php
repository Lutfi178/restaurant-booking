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
    height: 100%;
    margin-bottom: 2rem;
}

.card-header {
    background: var(--primary);
    color: var(--gold);
    border-radius: 15px 15px 0 0 !important;
    padding: 20px;
    border-bottom: 2px solid var(--gold);
}

.contact-info-item {
    display: flex;
    align-items: center;
    margin-bottom: 1.5rem;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 10px;
}

.contact-info-item:last-child {
    margin-bottom: 0;
}

.icon-box {
    width: 45px;
    height: 45px;
    background: var(--primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
    flex-shrink: 0;
}

.icon-box i {
    color: var(--gold);
    font-size: 1.2rem;
}

.contact-info-text h5 {
    color: var(--gold);
    margin-bottom: 0.25rem;
    font-size: 1.1rem;
}

.form-floating > .form-control:focus ~ label,
.form-floating > .form-control:not(:placeholder-shown) ~ label {
    color: var(--gold);
}

.form-control:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 0.25rem rgba(200, 169, 81, 0.25);
}

.map-container {
    border-radius: 0 0 15px 15px;
    overflow: hidden;
    width: 100%;
}

.map-container .ratio {
    height: 450px;
}

.map-container iframe {
    width: 100%;
    height: 100%;
    border: 0;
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

@media (max-width: 768px) {
    .contact-info-item {
        padding: 0.75rem;
    }
    
    .icon-box {
        width: 35px;
        height: 35px;
    }
    
    .map-container .ratio {
        height: 300px;
    }
}
</style>

<div class="container my-5">
    <!-- Form and Contact Info Row -->
    <div class="row g-4 mb-4">
        <!-- Contact Form -->
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-envelope me-2"></i>Kirim Pesan</h4>
                </div>
                <div class="card-body p-4">
                    <form action="process_contact.php" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Nama" required>
                                    <label for="name">Nama Lengkap</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                                    <label for="email">Alamat Email</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject" required>
                                    <label for="subject">Subjek</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" id="message" name="message" style="height: 150px" placeholder="Pesan" required></textarea>
                                    <label for="message">Pesan Anda</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Kontak</h4>
                </div>
                <div class="card-body p-4">
                    <div class="contact-info-item">
                        <div class="icon-box">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-info-text">
                            <h5>Alamat</h5>
                            <p class="text-muted mb-0">Jl. Dr. Rajiman No. 123, Laweyan, Surakarta</p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="icon-box">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-info-text">
                            <h5>Telepon</h5>
                            <p class="text-muted mb-0">+62 812-3456-7890</p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="icon-box">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-info-text">
                            <h5>Email</h5>
                            <p class="text-muted mb-0">info@dapurrasa.com</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Map Row -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-map-marked-alt me-2"></i>Lokasi Kami</h4>
                </div>
                <div class="card-body p-0">
                    <div class="map-container">
                        <div class="ratio ratio-21x9">
                            <iframe 
                                src="https://maps.google.com/maps?q=Laweyan,%20Surakarta&t=&z=15&ie=UTF8&iwloc=&output=embed"
                                allowfullscreen 
                                loading="lazy">
                            </iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('../INCLUDES/footer.php'); ?>