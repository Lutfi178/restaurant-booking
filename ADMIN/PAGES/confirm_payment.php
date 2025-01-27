<?php
session_start();
include('../INCLUDES/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'])) {
    $response = array();
    $bookingId = intval($_POST['booking_id']);
    
    try {
        // Check admin session
        if (!isset($_SESSION['username'])) {
            throw new Exception("Session expired. Please login again.");
        }

        // Validate booking exists
        $checkStmt = $conn->prepare("SELECT id, payment_status FROM bookings WHERE id = ?");
        $checkStmt->bind_param("i", $bookingId);
        $checkStmt->execute();
        $result = $checkStmt->get_result();
        
        if ($result->num_rows === 0) {
            throw new Exception("Booking tidak ditemukan.");
        }
        
        $booking = $result->fetch_assoc();
        if ($booking['payment_status'] === 'paid') {
            throw new Exception("Pembayaran sudah dikonfirmasi sebelumnya.");
        }

        // Start transaction
        $conn->begin_transaction();

        // Update booking - removed updated_at field
        $updateStmt = $conn->prepare("
            UPDATE bookings 
            SET payment_status = 'paid',
                booking_status = 'confirmed'
            WHERE id = ?
        ");
        $updateStmt->bind_param("i", $bookingId);
        
        if (!$updateStmt->execute()) {
            throw new Exception("Gagal mengkonfirmasi pembayaran");
        }

        $conn->commit();
        echo json_encode(['status' => 'success', 'message' => 'Pembayaran berhasil dikonfirmasi']);
        
    } catch (Exception $e) {
        if ($conn->connect_error) {
            $conn->rollback();
        }
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
exit;
?>