<?php
session_start();
include('../INCLUDES/db.php');

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Silakan login terlebih dahulu.";
    header('Location: ../AUTH/login.php');
    exit;
}

// Utility functions
function validateSession($requiredFields, $redirectStep) {
    foreach ($requiredFields as $field) {
        if (empty($_SESSION[$field])) {
            $_SESSION['error'] = "Silakan lengkapi data yang diperlukan.";
            header("Location: booking.php?step={$redirectStep}");
            exit;
        }
    }
    return true;
}

function validateDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

// Get tables function
function getTables($conn) {
    try {
        $query = "
            SELECT t.*, ty.name as type_name, ty.description, ty.min_spend 
            FROM restaurant_tables t 
            JOIN table_types ty ON t.type_id = ty.id 
            ORDER BY ty.min_spend ASC
        ";
        $stmt = mysqli_prepare($conn, $query);
        if (!$stmt) {
            throw new Exception("Error preparing statement: " . mysqli_error($conn));
        }
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
        return [];
    }
}

// Check table availability
function checkTableAvailability($conn, $tableId, $date, $startTime, $endTime) {
    try {
        $query = "SELECT COUNT(*) as booked FROM reservations 
                WHERE table_id = ? 
                AND reservation_date = ? 
                AND status != 'cancelled'
                AND ((start_time <= ? AND end_time >= ?) 
                OR (start_time <= ? AND end_time >= ?) 
                OR (start_time >= ? AND end_time <= ?))";
        
        $stmt = mysqli_prepare($conn, $query);
        if (!$stmt) {
            throw new Exception("Error preparing statement: " . mysqli_error($conn));
        }
        mysqli_stmt_bind_param($stmt, "issssss", 
            $tableId, 
            $date, 
            $endTime, $startTime, 
            $startTime, $startTime, 
            $startTime, $endTime
        );
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        return $row['booked'] == 0;
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
        return false;
    }
}

// Calculate booking details
function calculateBookingDetails($date, $startTime, $endTime, $table) {
    return [
        'duration' => 1,
        'total_price' => $table['min_spend'],
        'reservation_date_formatted' => date('d M Y', strtotime($date)),
        'start_time' => $startTime,
        'end_time' => $endTime
    ];
}

// Validate and set step
$step = isset($_GET['step']) ? filter_var($_GET['step'], FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 7, 'default' => 1] 
]) : 1;

// Get tables data
$rooms = getTables($conn);

// Process each step with validation
switch ($step) {
    case 1:
        include('step1.php');
        break;

    case 2:
        validateSession(['reservation_date', 'start_time', 'end_time', 'num_guests'], 1);
        if (!validateDate($_SESSION['reservation_date'])) {
            $_SESSION['error'] = "Format tanggal tidak valid.";
            header("Location: booking.php?step=1");
            exit;
        }
        include('step2.php');
        break;

    case 3:
        validateSession(['room_id', 'reservation_date', 'start_time', 'end_time'], 2);
        include('step3.php');
        break;

    case 4:
        validateSession(['full_name', 'email', 'phone'], 3);

        // Find selected table
        $roomIndex = array_search($_SESSION['room_id'], array_column($rooms, 'id'));
        $room = $rooms[$roomIndex] ?? null;

        if (!$room) {
            $_SESSION['error'] = "Meja tidak ditemukan.";
            header('Location: booking.php?step=2');
            exit;
        }

        // Calculate booking details
        try {
            $bookingDetails = calculateBookingDetails($_SESSION['reservation_date'], $_SESSION['start_time'], $_SESSION['end_time'], $room);
            $_SESSION['total_price'] = $bookingDetails['total_price'];
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: booking.php?step=3');
            exit;
        }

        include('step4.php');
        break;

    case 5:
        validateSession(['total_price'], 4);
        include('step5.php');
        break;

    case 6:
        validateSession(['payment_method'], 5);

        // Generate unique virtual account for bank transfer
        if ($_SESSION['payment_method'] == 'bank_transfer' && !isset($_SESSION['virtual_account'])) {
            $attempts = 0;
            do {
                $attempts++;
                $virtualAccount = date('Ymd') . sprintf("%04d", mt_rand(1, 9999));
                $query = "SELECT COUNT(*) as count FROM payments WHERE virtual_account = ?";
                $stmt = mysqli_prepare($conn, $query);
                mysqli_stmt_bind_param($stmt, "s", $virtualAccount);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                $row = mysqli_fetch_assoc($result);
            } while ($row['count'] > 0 && $attempts < 10);

            if ($attempts >= 10) {
                $_SESSION['error'] = "Gagal menghasilkan Virtual Account. Silakan coba lagi.";
                header('Location: booking.php?step=5');
                exit;
            }

            $_SESSION['virtual_account'] = $virtualAccount;
        }

        // Setelah pembayaran dikonfirmasi, langsung ke step 7 (cetak nota)
        include('step6.php');
        break;

    case 7: 
        validateSession(['booking_id', 'virtual_account'], 6);
        include('step7.php');
        break;

    default:
        header("Location: booking.php?step=1");
        exit;
}
?>
