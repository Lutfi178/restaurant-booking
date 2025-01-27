<?php
session_start();
include('../INCLUDES/db.php');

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

// Get rooms function
function getRooms($conn) {
    try {
        $query = "SELECT * FROM rooms ORDER BY price ASC";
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

// Check room availability
function checkRoomAvailability($conn, $roomId, $checkIn, $checkOut) {
    try {
        $query = "SELECT COUNT(*) as booked FROM bookings 
                WHERE room_id = ? 
                AND ((check_in <= ? AND check_out >= ?) 
                OR (check_in <= ? AND check_out >= ?) 
                OR (check_in >= ? AND check_out <= ?))
                AND booking_status != 'cancelled'";
        
        $stmt = mysqli_prepare($conn, $query);
        if (!$stmt) {
            throw new Exception("Error preparing statement: " . mysqli_error($conn));
        }
        mysqli_stmt_bind_param($stmt, "issssss", 
            $roomId, 
            $checkOut, $checkIn, 
            $checkIn, $checkIn, 
            $checkIn, $checkOut
        );
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        return $row['booked'] < 3;
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
        return false;
    }
}

// Calculate booking details
function calculateBookingDetails($checkIn, $checkOut, $room) {
    $checkInDate = DateTime::createFromFormat('Y-m-d', $checkIn);
    $checkOutDate = DateTime::createFromFormat('Y-m-d', $checkOut);
    if (!$checkInDate || !$checkOutDate) {
        throw new Exception("Format tanggal tidak valid.");
    }

    $duration = $checkOutDate->diff($checkInDate)->days;
    if ($duration <= 0) {
        throw new Exception("Tanggal check-out harus lebih besar dari check-in.");
    }

    return [
        'duration' => $duration,
        'total_price' => $room['price'] * $duration,
        'check_in_formatted' => $checkInDate->format('d M Y'),
        'check_out_formatted' => $checkOutDate->format('d M Y')
    ];
}

// Validate and set step
$step = isset($_GET['step']) ? filter_var($_GET['step'], FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 7, 'default' => 1] 
]) : 1;

// Get rooms data
$rooms = getRooms($conn);

// Process each step with validation
switch ($step) {
    case 1:
        include('step1.php');
        break;

    case 2:
        validateSession(['check_in', 'check_out', 'adults', 'children'], 1);
        if (!validateDate($_SESSION['check_in']) || !validateDate($_SESSION['check_out'])) {
            $_SESSION['error'] = "Format tanggal tidak valid.";
            header("Location: booking.php?step=1");
            exit;
        }
        include('step2.php');
        break;

    case 3:
        validateSession(['room_id', 'check_in', 'check_out'], 2);
        include('step3.php');
        break;

    case 4:
        validateSession(['full_name', 'email', 'phone'], 3);

        // Find selected room
        $roomIndex = array_search($_SESSION['room_id'], array_column($rooms, 'id'));
        $room = $rooms[$roomIndex] ?? null;

        if (!$room) {
            $_SESSION['error'] = "Kamar tidak ditemukan.";
            header('Location: booking.php?step=2');
            exit;
        }

        // Calculate booking details
        try {
            $bookingDetails = calculateBookingDetails($_SESSION['check_in'], $_SESSION['check_out'], $room);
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
                $query = "SELECT COUNT(*) as count FROM bookings WHERE virtual_account = ?";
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
        include('step7.php'); // File yang sebelumnya step8.php
        break;

    default:
        header("Location: booking.php?step=1");
        exit;
}
?>
