<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Kamar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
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

body {
    font-family: 'Roboto', sans-serif;
    background-color: #F5F5F5;
    padding: 15px 0;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
}

.container.my-5 {
    margin-top: 1.5rem !important;
    margin-bottom: 1.5rem !important;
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
    
    .form-control {
        height: 44px;
        font-size: 0.95rem;
    }
    
    .guest-counter {
        height: 44px;
    }
    
    .counter-btn {
        width: 30px;
        height: 30px;
    }
}
</style>

</head>
<body>

    <div class="container my-5">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Pemesanan Kamar</h4>
            </div>
            
            <div class="card-body p-4">
                <form method="POST" action="proses_booking.php?step=1" onsubmit="return validateBookingForm()">
                    <!-- Periode Menginap Section -->
                    <div class="info-section">
                        <h5 class="section-title">
                            <i class="fas fa-clock"></i>
                            Periode Menginap
                        </h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="check_in">
                                        <i class="fas fa-calendar-check me-2"></i>Check-in
                                    </label>
                                    <input type="text" id="check_in" name="check_in" 
                                        class="form-control" 
                                        placeholder="Pilih Tanggal Check-in" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="check_out">
                                        <i class="fas fa-calendar-times me-2"></i>Check-out
                                    </label>
                                    <input type="text" id="check_out" name="check_out" 
                                        class="form-control" 
                                        placeholder="Pilih Tanggal Check-out" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Jumlah Tamu Section -->
                    <div class="info-section">
                        <h5 class="section-title">
                            <i class="fas fa-users"></i>
                            Jumlah Tamu
                        </h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-user me-2"></i>Dewasa
                                </label>
                                <div class="guest-counter">
                                    <button type="button" class="counter-btn" id="decrease-adults">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" id="adults" name="adults" 
                                        class="counter-value" value="1" min="1" max="3" 
                                        required readonly>
                                    <button type="button" class="counter-btn" id="increase-adults">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-child me-2"></i>Anak-anak
                                </label>
                                <div class="guest-counter">
                                    <button type="button" class="counter-btn" id="decrease-children">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" id="children" name="children" 
                                        class="counter-value" value="0" min="0" max="2" 
                                        readonly>
                                    <button type="button" class="counter-btn" id="increase-children">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="action-buttons">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-2"></i>Cari Kamar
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
        // Inisialisasi flatpickr untuk check-in
        const checkInPicker = flatpickr("#check_in", {
            dateFormat: "Y-m-d",
            minDate: "today",
            onChange: function(selectedDates) {
                // Set tanggal minimal check-out ke hari setelah check-in
                if (selectedDates[0]) {
                    let nextDay = new Date(selectedDates[0]);
                    nextDay.setDate(nextDay.getDate() + 1);
                    checkOutPicker.set('minDate', nextDay);
                }
            }
        });

        // Inisialisasi flatpickr untuk check-out
        const checkOutPicker = flatpickr("#check_out", {
            dateFormat: "Y-m-d",
            minDate: "today"
        });

        // Fungsi untuk mengatur jumlah tamu dewasa
        function handleAdultCount(action) {
            const adultsInput = document.getElementById('adults');
            let currentValue = parseInt(adultsInput.value);

            if (action === 'decrease' && currentValue > 1) {
                adultsInput.value = currentValue - 1;
            } else if (action === 'increase' && currentValue < 3) {
                adultsInput.value = currentValue + 1;
            }

            // Update status tombol
            updateAdultButtonStates();
            updateTotalGuests();
        }

        // Fungsi untuk mengatur jumlah anak
        function handleChildCount(action) {
            const childrenInput = document.getElementById('children');
            let currentValue = parseInt(childrenInput.value);

            if (action === 'decrease' && currentValue > 0) {
                childrenInput.value = currentValue - 1;
            } else if (action === 'increase' && currentValue < 2) {
                childrenInput.value = currentValue + 1;
            }

            // Update status tombol
            updateChildButtonStates();
            updateTotalGuests();
        }

        // Fungsi untuk mengupdate status tombol dewasa
        function updateAdultButtonStates() {
            const currentValue = parseInt(document.getElementById('adults').value);
            document.getElementById('decrease-adults').disabled = currentValue <= 1;
            document.getElementById('increase-adults').disabled = currentValue >= 3;
        }

        // Fungsi untuk mengupdate status tombol anak
        function updateChildButtonStates() {
            const currentValue = parseInt(document.getElementById('children').value);
            document.getElementById('decrease-children').disabled = currentValue <= 0;
            document.getElementById('increase-children').disabled = currentValue >= 2;
        }

        // Fungsi untuk mengupdate total tamu
        function updateTotalGuests() {
            const adults = parseInt(document.getElementById('adults').value) || 0;
            const children = parseInt(document.getElementById('children').value) || 0;
            document.getElementById('guests').value = adults + children;
        }

        // Event listeners untuk tombol-tombol
        document.getElementById('decrease-adults').addEventListener('click', () => handleAdultCount('decrease'));
        document.getElementById('increase-adults').addEventListener('click', () => handleAdultCount('increase'));
        document.getElementById('decrease-children').addEventListener('click', () => handleChildCount('decrease'));
        document.getElementById('increase-children').addEventListener('click', () => handleChildCount('increase'));

        // Set nilai awal
        document.getElementById('adults').value = "1";
        document.getElementById('children').value = "0";
        updateAdultButtonStates();
        updateChildButtonStates();
        updateTotalGuests();
    });

    // Fungsi validasi form
    function validateBookingForm() {
        const checkIn = document.getElementById('check_in').value;
        const checkOut = document.getElementById('check_out').value;
        const adults = parseInt(document.getElementById('adults').value);

        if (!checkIn || !checkOut) {
            alert('Silakan pilih tanggal Check-in dan Check-out');
            return false;
        }

        const checkInDate = new Date(checkIn);
        const checkOutDate = new Date(checkOut);
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        if (checkInDate < today) {
            alert('Tanggal Check-in tidak boleh kurang dari hari ini');
            return false;
        }

        if (checkOutDate <= checkInDate) {
            alert('Tanggal Check-out harus lebih besar dari tanggal Check-in');
            return false;
        }

        if (!adults || adults < 1) {
            alert('Minimal harus ada 1 tamu dewasa');
            return false;
        }

        return true;
    }
</script>
</body>
</html>