<?php
session_start();
include('../INCLUDES/db.php');

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Silakan login terlebih dahulu.";
    header('Location: ../AUTH/login.php');
    exit;
}

// Fungsi untuk menyimpan data pemesanan ke database
function saveBooking($conn) {
    try {
        mysqli_begin_transaction($conn);

        // Mengambil minimum spend meja
        $stmt = mysqli_prepare($conn, "
            SELECT t.*, ty.min_spend 
            FROM restaurant_tables t 
            JOIN table_types ty ON t.type_id = ty.id 
            WHERE t.id = ?
        ");
        mysqli_stmt_bind_param($stmt, "i", $_SESSION['room_id']); // room_id is table_id
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $table = mysqli_fetch_assoc($result);
        
        if (!$table) {
            throw new Exception("Meja tidak ditemukan");
        }

        $total_price = $table['min_spend'];

        // Menyimpan ke tabel `reservations`
        $stmt = mysqli_prepare($conn, "INSERT INTO reservations (
            user_id,
            table_id, 
            guest_name, 
            guest_email, 
            guest_phone, 
            reservation_date, 
            start_time, 
            end_time, 
            num_guests,
            special_requests,
            status,
            created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())");

        $start_time = $_SESSION['start_time'] . ":00";
        $end_time = $_SESSION['end_time'] . ":00";

        mysqli_stmt_bind_param($stmt, "iissssssis",
            $_SESSION['user_id'],
            $_SESSION['room_id'],
            $_SESSION['full_name'],
            $_SESSION['email'],
            $_SESSION['phone'],
            $_SESSION['reservation_date'],
            $start_time,
            $end_time,
            $_SESSION['num_guests'],
            $_SESSION['special_requests']
        );

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Error saat menyimpan reservasi: " . mysqli_stmt_error($stmt));
        }

        $reservation_id = mysqli_insert_id($conn);
        $_SESSION['booking_id'] = $reservation_id;
        $_SESSION['total_price'] = $total_price;

        // Menyimpan ke tabel `payments`
        $stmt = mysqli_prepare($conn, "INSERT INTO payments (
            reservation_id,
            amount,
            payment_method,
            virtual_account,
            status,
            payment_date
        ) VALUES (?, ?, ?, ?, 'pending', NOW())");

        mysqli_stmt_bind_param($stmt, "idss",
            $reservation_id,
            $total_price,
            $_SESSION['payment_method'],
            $_SESSION['virtual_account']
        );

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Error saat menyimpan pembayaran: " . mysqli_stmt_error($stmt));
        }

        // Update status meja menjadi reserved
        $stmtUpdate = mysqli_prepare($conn, "UPDATE restaurant_tables SET status = 'reserved' WHERE id = ?");
        mysqli_stmt_bind_param($stmtUpdate, "i", $_SESSION['room_id']);
        mysqli_stmt_execute($stmtUpdate);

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
            if (empty($_POST['reservation_date']) || empty($_POST['start_time']) || empty($_POST['end_time'])) {
                $_SESSION['error'] = "Silakan pilih tanggal dan waktu reservasi";
                header('Location: booking.php?step=1');
                exit;
            }
            $_SESSION['reservation_date'] = $_POST['reservation_date'];
            $_SESSION['start_time'] = $_POST['start_time'];
            $_SESSION['end_time'] = $_POST['end_time'];
            $_SESSION['num_guests'] = (int)$_POST['num_guests'];
            header('Location: booking.php?step=2');
            exit;
    
        case 2:
            // Validate table selection
            if (empty($_POST['room_id'])) {
                $_SESSION['error'] = "Silakan pilih meja";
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