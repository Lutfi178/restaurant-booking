<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kamar Standar - Hotel XYZ</title>
    <link rel="icon" type="image/png" href="../../ADMIN/ASSETS/pagelogo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #2C3639;
            --secondary: #3F4E4F;
            --gold: #C8A951;
            --light: #f8f9fa;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--light);
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .card-header {
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            color: white;
            border-radius: 15px 15px 0 0 !important;
            padding: 20px;
        }

        .room-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 20px;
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

        .facility-list {
            list-style: none;
            padding: 0;
        }

        .facility-list li {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
        }

        .facility-list li:last-child {
            border-bottom: none;
        }

        .price-tag {
            color: var(--gold);
            font-size: 1.5rem;
            font-weight: 700;
            padding: 15px 0;
            border-top: 1px solid rgba(200, 169, 81, 0.2);
            border-bottom: 1px solid rgba(200, 169, 81, 0.2);
            margin: 15px 0;
            text-align: center;
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
        }

        .back-btn, .book-btn {
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .back-btn {
            background: linear-gradient(135deg, var(--secondary), var(--primary));
            color: white;
        }

        .back-btn:hover {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            transform: translateY(-2px);
            color: white;
        }

        .book-btn {
            background: linear-gradient(135deg, var(--gold), #b5963f);
            color: white;
        }

        .book-btn:hover {
            background: linear-gradient(135deg, #b5963f, var(--gold));
            transform: translateY(-2px);
            color: white;
        }

        .text-gold {
            color: var(--gold);
        }
    </style>
</head>
<body>
    <div class="container my-5">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-bed me-2"></i>Kamar Standar</h4>
                    </div>
                    <div class="card-body">
                        <img src="../../ADMIN/uploads/standar1.jpg" alt="Kamar Standar" class="room-image">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="feature-icon">
                                        <i class="fas fa-vector-square"></i>
                                    </div>
                                    <span>20 m²</span>
                                </div>
                                <div class="d-flex align-items-center mb-3">
                                    <div class="feature-icon">
                                        <i class="fas fa-bed"></i>
                                    </div>
                                    <span>1 Queen Bed</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="feature-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <span>2 Dewasa</span>
                                </div>
                                <div class="d-flex align-items-center mb-3">
                                    <div class="feature-icon">
                                        <i class="fas fa-city"></i>
                                    </div>
                                    <span>Pemandangan Kota</span>
                                </div>
                            </div>
                        </div>
                        <div class="price-tag">
                            <i class="fas fa-tag me-2"></i>Rp 500.000 / malam
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-concierge-bell me-2"></i>Fasilitas</h4>
                    </div>
                    <div class="card-body">
                        <ul class="facility-list">
                            <li><i class="fas fa-wifi me-2 text-gold"></i>Wi-Fi Gratis</li>
                            <li><i class="fas fa-snowflake me-2 text-gold"></i>AC</li>
                            <li><i class="fas fa-tv me-2 text-gold"></i>TV Kabel</li>
                            <li><i class="fas fa-glass-martini-alt me-2 text-gold"></i>Mini Bar</li>
                        </ul>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-info-circle me-2"></i>Kebijakan</h4>
                    </div>
                    <div class="card-body">
                        <ul class="facility-list">
                            <li><i class="fas fa-clock me-2 text-gold"></i>Check-in: 14:00</li>
                            <li><i class="fas fa-clock me-2 text-gold"></i>Check-out: 12:00</li>
                            <li><i class="fas fa-smoking-ban me-2 text-gold"></i>Dilarang Merokok</li>
                            <li><i class="fas fa-paw me-2 text-gold"></i>Tidak Boleh Membawa Hewan</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="action-buttons">
            <a href="../PAGES/kamar.php" class="back-btn">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
            <a href="../BOOKING/booking.php?type=standar" class="book-btn">
                <i class="fas fa-calendar-check me-2"></i>Pesan Sekarang
            </a>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>