<?php
session_start();
include('../INCLUDES/db.php');

// Fungsi untuk menyimpan data pemesanan ke database
function saveBooking($conn) {
    try {
        mysqli_begin_transaction($conn);

        // Menghitung durasi dan total harga
        $check_in = new DateTime($_SESSION['check_in']);
        $check_out = new DateTime($_SESSION['check_out']);
        $duration = $check_out->diff($check_in)->days;

        // Mengambil harga kamar
        $stmt = mysqli_prepare($conn, "SELECT price FROM rooms WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $_SESSION['room_id']);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $room = mysqli_fetch_assoc($result);
        
        if (!$room) {
            throw new Exception("Kamar tidak ditemukan");
        }

        $total_price = $room['price'] * $duration;

        // Menambahkan data pelanggan ke tabel `customers`
        $stmt = mysqli_prepare($conn, "INSERT INTO customers (name, email, phone, created_at) VALUES (?, ?, ?, NOW())
            ON DUPLICATE KEY UPDATE name = VALUES(name), phone = VALUES(phone)");
        mysqli_stmt_bind_param($stmt, "sss", $_SESSION['full_name'], $_SESSION['email'], $_SESSION['phone']);
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Error saat menyimpan pelanggan: " . mysqli_stmt_error($stmt));
        }

        // Mengambil ID pelanggan (customer_id)
        $customer_id = mysqli_insert_id($conn);
        if (!$customer_id) {
            // Jika email sudah ada di tabel customers, ambil ID pelanggan dari database
            $stmt = mysqli_prepare($conn, "SELECT id FROM customers WHERE email = ?");
            mysqli_stmt_bind_param($stmt, "s", $_SESSION['email']);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $customer = mysqli_fetch_assoc($result);
            if (!$customer) {
                throw new Exception("Gagal mengambil data pelanggan.");
            }
            $customer_id = $customer['id'];
        }

        // Menyimpan ke tabel `bookings`
        $stmt = mysqli_prepare($conn, "INSERT INTO bookings (
            customer_id,
            room_id, 
            guest_name, 
            guest_email, 
            guest_phone, 
            check_in, 
            check_out, 
            special_requests,
            total_price,
            payment_method,
            virtual_account,
            payment_status,
            booking_status,
            created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', 'pending', NOW())");

        mysqli_stmt_bind_param($stmt, "iissssssdss",
            $customer_id,                      // Relasi ke tabel customers
            $_SESSION['room_id'],             // ID kamar
            $_SESSION['full_name'],           // Nama tamu (opsional jika pelanggan tidak terdaftar)
            $_SESSION['email'],               // Email tamu
            $_SESSION['phone'],               // Nomor telepon tamu
            $_SESSION['check_in'],            // Tanggal check-in
            $_SESSION['check_out'],           // Tanggal check-out
            $_SESSION['special_requests'],    // Permintaan khusus
            $total_price,                     // Total harga
            $_SESSION['payment_method'],      // Metode pembayaran
            $_SESSION['virtual_account']      // Virtual account
        );

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Error saat menyimpan pemesanan: " . mysqli_stmt_error($stmt));
        }

        $_SESSION['booking_id'] = mysqli_insert_id($conn);
        $_SESSION['total_price'] = $total_price;

        mysqli_commit($conn);
        return true;

    } catch (Exception $e) {
        mysqli_rollback($conn);
        throw $e;
    }
}


// Proses form berdasarkan step
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $step = isset($_GET['step']) ? (int)$_GET['step'] : 1;

    switch ($step) {
        case 1:
            // Validate dates and guests
            if (empty($_POST['check_in']) || empty($_POST['check_out'])) {
                $_SESSION['error'] = "Silakan pilih tanggal check-in dan check-out";
                header('Location: booking.php?step=1');
                exit;
            }
            $_SESSION['check_in'] = $_POST['check_in'];
            $_SESSION['check_out'] = $_POST['check_out'];
            $_SESSION['adults'] = (int)$_POST['adults'];
            $_SESSION['children'] = isset($_POST['children']) ? (int)$_POST['children'] : 0;
            header('Location: booking.php?step=2');
            exit;
    
        case 2:
            // Validate room selection
            if (empty($_POST['room_id'])) {
                $_SESSION['error'] = "Silakan pilih kamar";
                header('Location: booking.php?step=2');
                exit;
            }
            $_SESSION['room_id'] = $_POST['room_id'];
            header('Location: booking.php?step=3');
            exit;
    
        case 3:
            // Validate personal info
            if (empty($_POST['full_name']) || empty($_POST['email']) || empty($_POST['phone'])) {
                $_SESSION['error'] = "Silakan lengkapi data pribadi";
                header('Location: booking.php?step=3');
                exit;
            }
            $_SESSION['full_name'] = $_POST['full_name'];
            $_SESSION['email'] = $_POST['email'];
            $_SESSION['phone'] = $_POST['phone'];
            $_SESSION['special_requests'] = $_POST['special_requests'] ?? '';
            header('Location: booking.php?step=4');
            exit;
    
        case 4:
            // Booking confirmation
            if (!isset($_POST['confirm']) || $_POST['confirm'] != 'yes') {
                $_SESSION['error'] = "Silakan konfirmasi pemesanan Anda";
                header('Location: booking.php?step=4');
                exit;
            }
            header('Location: booking.php?step=5');
            exit;
    
        case 5:
            // Payment method selection
            if (empty($_POST['payment_method'])) {
                $_SESSION['error'] = "Silakan pilih metode pembayaran";
                header('Location: booking.php?step=5');
                exit;
            }
            $_SESSION['payment_method'] = $_POST['payment_method'];
            
            // Generate VA based on bank
            $prefix = '';
            switch($_POST['payment_method']) {
                case 'bri': $prefix = '002'; break;
                case 'bni': $prefix = '009'; break;
                case 'mandiri': $prefix = '008'; break;
            }
            $_SESSION['virtual_account'] = $prefix . date('ymd') . sprintf("%06d", mt_rand(1, 999999));
            
            try {
                if (saveBooking($conn)) {
                    header('Location: booking.php?step=6');
                    exit;
                }
            } catch (Exception $e) {
                $_SESSION['error'] = $e->getMessage();
                header('Location: booking.php?step=5');
                exit;
            }
            break;
    
        case 6:
            // Show VA number
            if (!isset($_SESSION['virtual_account'])) {
                header('Location: booking.php?step=5');
                exit;
            }
            header('Location: booking.php?step=7');
            exit;
    
        case 7:
            // Print invoice
            if (!isset($_SESSION['booking_id'])) {
                header('Location: booking.php?step=1');
                exit;
            }
            header('Location: print_nota.php');
            exit;
    
        default:
            header('Location: booking.php?step=1');
            exit;
    }
}
?>