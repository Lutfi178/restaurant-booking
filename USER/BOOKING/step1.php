<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Meja - Restaurant Dapur Rasa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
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
    background-color: #F8FAFC;
    padding: 15px 0;
}

.container {
    max-width: 800px;
    margin: 0 auto;
}

.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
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
    font-size: 1.5rem;
    font-weight: 600;
    margin: 0;
}

.card-header i {
    font-size: 1.4rem;
    margin-right: 12px;
}

.card-body {
    padding: 1.5rem !important;
}

.info-section {
    background: white;
    padding: 20px;
    border-radius: 15px;
    margin-bottom: 15px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    border: 1px solid rgba(200, 169, 81, 0.1);
}

.section-title {
    color: var(--primary);
    font-size: 1.25rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    margin-bottom: 1rem;
}

.section-title i {
    color: var(--gold);
    margin-right: 10px;
    font-size: 1.2rem;
}

.form-control {
    border: 1px solid rgba(200, 169, 81, 0.2);
    border-radius: 8px;
    padding: 12px 15px;
    height: 48px;
    font-size: 1rem;
    color: var(--primary);
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 0.2rem rgba(200, 169, 81, 0.25);
}

.action-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 20px;
}

.btn-primary, .back-btn {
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

.back-btn {
    background: linear-gradient(135deg, var(--primary), #3a4549);
    color: white;
    text-decoration: none;
}

.back-btn:hover {
    background: linear-gradient(135deg, #3a4549, var(--primary));
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(44,54,57,0.3);
    color: white;
}

.form-label {
    color: var(--primary);
    font-weight: 500;
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
}

.form-label i {
    color: var(--gold);
    margin-right: 8px;
}

.guest-counter {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: white;
    border-radius: 8px;
    padding: 6px 10px;
    width: 100%;
    border: 1px solid rgba(200, 169, 81, 0.2);
    height: 48px;
}

.counter-btn {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    border: none;
    background: rgba(200, 169, 81, 0.1);
    color: var(--gold);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    flex-shrink: 0;
}

.counter-btn:hover:not(:disabled) {
    background: var(--gold);
    color: white;
}

.counter-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.counter-value {
    flex: 1;
    border: none;
    background: transparent;
    text-align: center;
    font-size: 1.1rem;
    color: var(--primary);
    font-weight: 500;
    padding: 0 10px;
    margin: 0 10px;
    height: 100%;
}

.counter-value:focus {
    outline: none;
}

.text-muted {
    color: #6c757d !important;
    font-size: 0.875rem;
}

.flatpickr-day.selected {
    background: var(--gold) !important;
    border-color: var(--gold) !important;
}

.flatpickr-day.selected:hover {
    background: var(--gold) !important;
}

.btn-primary i, .back-btn i {
    margin-right: 8px;
    font-size: 0.9rem;
}

@media (max-width: 768px) {
    .card-header {
        padding: 20px;
    }
    
    .card-header h4 {
        font-size: 1.3rem;
    }
    
    .info-section {
        padding: 15px;
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 10px;
    }
    
    .btn-primary, .back-btn {
        width: 100%;
        min-width: unset;
        padding: 10px 20px;
    }
}
</style>
</head>
<body>

    <div class="container my-5">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Reservasi Meja Restoran</h4>
            </div>
            
            <div class="card-body p-4">
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger">
                        <?php 
                        echo $_SESSION['error']; 
                        unset($_SESSION['error']);
                        ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="proses_booking.php?step=1" onsubmit="return validateBookingForm()">
                    <!-- Tanggal dan Waktu Section -->
                    <div class="info-section">
                        <h5 class="section-title">
                            <i class="fas fa-clock"></i>
                            Waktu Reservasi
                        </h5>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label" for="reservation_date">
                                        <i class="fas fa-calendar-day me-2"></i>Tanggal
                                    </label>
                                    <input type="text" id="reservation_date" name="reservation_date" 
                                        class="form-control" 
                                        placeholder="Pilih Tanggal" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label" for="start_time">
                                        <i class="fas fa-hourglass-start me-2"></i>Jam Mulai
                                    </label>
                                    <input type="time" id="start_time" name="start_time" 
                                        class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label" for="end_time">
                                        <i class="fas fa-hourglass-end me-2"></i>Jam Selesai
                                    </label>
                                    <input type="time" id="end_time" name="end_time" 
                                        class="form-control" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Jumlah Tamu Section -->
                    <div class="info-section">
                        <h5 class="section-title">
                            <i class="fas fa-users"></i>
                            Jumlah Pengunjung
                        </h5>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">
                                    <i class="fas fa-user me-2"></i>Jumlah Orang
                                </label>
                                <div class="guest-counter" style="max-width: 300px;">
                                    <button type="button" class="counter-btn" id="decrease-guests">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" id="num_guests" name="num_guests" 
                                        class="counter-value" value="1" min="1" max="20" 
                                        required readonly>
                                    <button type="button" class="counter-btn" id="increase-guests">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="action-buttons">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>Cari Meja
                        </button>
                        <a href="../PAGES/dashboard.php" class="back-btn">
                            <i class="fas fa-home me-2"></i>Beranda
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr("#reservation_date", {
                dateFormat: "Y-m-d",
                minDate: "today"
            });

            function handleGuestCount(action) {
                const guestsInput = document.getElementById('num_guests');
                let currentValue = parseInt(guestsInput.value);

                if (action === 'decrease' && currentValue > 1) {
                    guestsInput.value = currentValue - 1;
                } else if (action === 'increase' && currentValue < 20) {
                    guestsInput.value = currentValue + 1;
                }

                updateGuestButtonStates();
            }

            function updateGuestButtonStates() {
                const currentValue = parseInt(document.getElementById('num_guests').value);
                document.getElementById('decrease-guests').disabled = currentValue <= 1;
                document.getElementById('increase-guests').disabled = currentValue >= 20;
            }

            document.getElementById('decrease-guests').addEventListener('click', () => handleGuestCount('decrease'));
            document.getElementById('increase-guests').addEventListener('click', () => handleGuestCount('increase'));

            updateGuestButtonStates();
        });

        function validateBookingForm() {
            const date = document.getElementById('reservation_date').value;
            const start = document.getElementById('start_time').value;
            const end = document.getElementById('end_time').value;
            const guests = parseInt(document.getElementById('num_guests').value);

            if (!date || !start || !end) {
                alert('Silakan lengkapi tanggal dan jam reservasi.');
                return false;
            }

            if (start >= end) {
                alert('Jam selesai harus lebih lambat dari jam mulai.');
                return false;
            }

            if (!guests || guests < 1) {
                alert('Minimal harus ada 1 pengunjung.');
                return false;
            }

            return true;
        }
    </script>
</body>
</html>