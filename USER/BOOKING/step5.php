<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Metode Pembayaran</title>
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
            padding-top: 30px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8FAFC;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .container.my-5 {
            margin-top: 1rem !important;
            margin-bottom: 1rem !important;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
            overflow: hidden;
        }

        .card-header {
            background: var(--primary);
            color: var(--gold);
            border-radius: 15px 15px 0 0 !important;
            padding: 25px 30px;
            border-bottom: 2px solid var(--gold);
        }

        .card-header h4 {
            font-size: 1.75rem;
            font-weight: 700;
            margin: 0;
        }

        .card-header i {
            font-size: 1.6rem;
            margin-right: 15px;
            color: var(--gold);
        }

        .info-section {
            background: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            border: 1px solid rgba(200, 169, 81, 0.1);
        }

        .total-price {
            font-size: 2rem;
            font-weight: 600;
            color: var(--gold);
            text-align: center;
            padding: 20px;
            background: rgba(200, 169, 81, 0.1);
            border-radius: 10px;
            margin: 20px 0;
        }

        .payment-option {
            background: white;
            border: 1px solid rgba(200, 169, 81, 0.2);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .payment-option:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(200, 169, 81, 0.1);
            border-color: var(--gold);
        }

        .payment-option.selected {
            border-color: var(--gold);
            background: rgba(200, 169, 81, 0.05);
        }

        .form-check-input {
            margin-right: 15px;
        }

        .form-check-input:checked {
            background-color: var(--gold);
            border-color: var(--gold);
        }

            .bank-logo {
            height: 25px;
            width: 40px;
            margin-right: 15px;
            object-fit: contain;
        }

        .payment-option {
            display: flex;
            align-items: center;
            padding: 20px;
        }

        .form-check-label {
            font-size: 1rem;
            font-weight: 500;
        }

        .info-list {
            padding: 0;
            list-style: none;
        }

        .info-list li {
            padding: 10px 0;
            display: flex;
            align-items: center;
            color: var(--primary);
        }

        .info-list li i {
            width: 25px;
            margin-right: 10px;
        }

        .btn-container {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 20px;
        }

        .btn-primary, .btn-secondary {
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

        .btn-secondary {
            background: linear-gradient(135deg, var(--primary), #3a4549) !important;
            color: white;
            text-decoration: none;
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #3a4549, var(--primary)) !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(44,54,57,0.3);
        }

        h5 {
            color: var(--primary);
            font-weight: 600;
            display: flex;
            align-items: center;
        }

        h5 i {
            color: var(--gold);
            margin-right: 10px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .card-header {
                padding: 20px;
            }
            
            .card-header h4 {
                font-size: 1.5rem;
            }
            
            .info-section {
                padding: 15px;
            }
            
            .total-price {
                font-size: 1.5rem;
                padding: 15px;
            }
            
            .payment-option {
                padding: 12px;
            }

            .btn-container {
                flex-direction: column;
            }
            
            .btn-primary, .btn-secondary {
                width: 100%;
                min-width: unset;
            }
        }
    </style>
</head>
<body>
    <div class="container my-5">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-credit-card me-2"></i>
                    Pilih Metode Pembayaran
                </h4>
            </div>

            <div class="card-body p-4">
                <?php if(isset($_SESSION['total_price'])): ?>
                    <div class="info-section">
                        <h5 class="text-center mb-3">Total Pembayaran</h5>
                        <div class="total-price">
                            <i class="fas fa-money-bill-wave me-2"></i>
                            Rp <?php echo number_format($_SESSION['total_price'], 0, ',', '.'); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="proses_booking.php?step=5" id="paymentForm">
                    <div class="info-section">
                        <h5 class="mb-4">
                            <i class="fas fa-university me-2"></i>
                            Pilih Bank Transfer
                        </h5>
                        

                        <div class="payment-options">
                            <div class="payment-option" onclick="selectPayment('bri')">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="bri" value="bri" required>
                                    <label class="form-check-label d-flex align-items-center" for="bri">
                                        <img src="../ASSETS/bri.png" alt="BRI" class="bank-logo">
                                        <span>Bank Rakyat Indonesia</span>
                                    </label>
                                </div>
                            </div>

                            <div class="payment-option" onclick="selectPayment('bca')">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="bca" value="bca" required>
                                    <label class="form-check-label d-flex align-items-center" for="bca">
                                        <img src="../ASSETS/bca.png" alt="BCA" class="bank-logo">
                                        <span>Bank Central Asia</span>
                                    </label>
                                </div>
                            </div>

                            <div class="payment-option" onclick="selectPayment('bni')">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="bni" value="bni" required>
                                    <label class="form-check-label d-flex align-items-center" for="bni">
                                        <img src="../ASSETS/bank bni.png" alt="BNI" class="bank-logo">
                                        <span>Bank Nasional Indonesia</span>
                                    </label>
                                </div>
                            </div>

                            <div class="payment-option" onclick="selectPayment('mandiri')">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="mandiri" value="mandiri" required>
                                    <label class="form-check-label d-flex align-items-center" for="mandiri">
                                        <img src="../ASSETS/mandirii.png" alt="Mandiri" class="bank-logo">
                                        <span>Bank Mandiri</span>
                                    </label>
                                </div>
                            </div>

                            <div class="payment-option" onclick="selectPayment('btn')">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="btn" value="btn" required>
                                    <label class="form-check-label d-flex align-items-center" for="btn">
                                        <img src="../ASSETS/btn.png" alt="BTN" class="bank-logo">
                                        <span>Bank Tabungan Negara</span>
                                    </label>
                                </div>
                            </div>

                            <div class="payment-option" onclick="selectPayment('cimb')">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="cimb" value="cimb" required>
                                    <label class="form-check-label d-flex align-items-center" for="cimb">
                                        <img src="../ASSETS/cimb.png" alt="CIMB" class="bank-logo">
                                        <span>Bank CIMB Niaga</span>
                                    </label>
                                </div>
                            </div>

                            <div class="payment-option" onclick="selectPayment('bsi')">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="bsi" value="bsi" required>
                                    <label class="form-check-label d-flex align-items-center" for="bsi">
                                        <img src="../ASSETS/bsi.png" alt="BSI" class="bank-logo">
                                        <span>Bank Syariah Indonesia</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="info-section">
                        <h5 class="mb-4">
                            <i class="fas fa-info-circle me-2"></i>
                            Informasi Pembayaran
                        </h5>
                        <ul class="info-list">
                            <li>
                                <i class="fas fa-check text-success"></i>
                                Transfer sesuai nominal yang tertera
                            </li>
                            <li>
                                <i class="fas fa-clock text-warning"></i>
                                Pembayaran harus dilakukan dalam waktu 24 jam
                            </li>
                            <li>
                                <i class="fas fa-receipt text-info"></i>
                                Virtual Account akan diberikan setelah memilih metode pembayaran
                            </li>
                            <li>
                                <i class="fas fa-exclamation-triangle text-danger"></i>
                                Booking otomatis dibatalkan jika pembayaran tidak dilakukan
                            </li>
                        </ul>
                    </div>

                    <div class="btn-container">
                        <a href="booking.php?step=4" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-arrow-right me-2"></i>
                            Lanjutkan ke Pembayaran
                        </button>
                        <a href="../PAGES/dashboard.php" class="btn btn-secondary">
                            <i class="fas fa-home me-2"></i>Beranda
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function selectPayment(id) {
            // Remove selected class from all options
            document.querySelectorAll('.payment-option').forEach(option => {
                option.classList.remove('selected');
            });
            
            // Add selected class to clicked option and check radio
            const selected = document.querySelector(`#${id}`).closest('.payment-option');
            selected.classList.add('selected');
            document.querySelector(`#${id}`).checked = true;
        }

        // Form validation
        document.getElementById('paymentForm').addEventListener('submit', function(e) {
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
            if (!paymentMethod) {
                e.preventDefault();
                alert('Silakan pilih metode pembayaran');
            }
        });
    </script>
</body>
</html>