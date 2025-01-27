<?php
session_start();
include('../INCLUDES/db.php');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'])) {
    $booking_id = intval($_POST['booking_id']);
    
    // Verify booking exists first
    $check = $conn->prepare("SELECT id FROM bookings WHERE id = ?");
    $check->bind_param("i", $booking_id);
    $check->execute();
    $result = $check->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Booking ID tidak ditemukan'
        ]);
        exit;
    }
    
    // Update booking status
    $stmt = $conn->prepare("UPDATE bookings SET booking_status = 'Completed' WHERE id = ?");
    $stmt->bind_param("i", $booking_id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Check-out berhasil dilakukan'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Tidak ada perubahan pada status booking'
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal mengupdate status: ' . $stmt->error
        ]);
    }
    
    $stmt->close();
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request'
    ]);
}

$conn->close();
?>