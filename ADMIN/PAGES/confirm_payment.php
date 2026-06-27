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

        // Validate reservation and payment exists
        $checkStmt = $conn->prepare("
            SELECT r.id, p.status as payment_status 
            FROM reservations r
            LEFT JOIN payments p ON p.reservation_id = r.id
            WHERE r.id = ?
        ");
        $checkStmt->bind_param("i", $bookingId);
        $checkStmt->execute();
        $result = $checkStmt->get_result();
        
        if ($result->num_rows === 0) {
            throw new Exception("Reservasi tidak ditemukan.");
        }
        
        $booking = $result->fetch_assoc();
        if ($booking['payment_status'] === 'paid') {
            throw new Exception("Pembayaran sudah dikonfirmasi sebelumnya.");
        }

        // Start transaction
        $conn->begin_transaction();

        // Update payment status to paid
        $updatePaymentStmt = $conn->prepare("
            UPDATE payments 
            SET status = 'paid'
            WHERE reservation_id = ?
        ");
        $updatePaymentStmt->bind_param("i", $bookingId);
        if (!$updatePaymentStmt->execute()) {
            throw new Exception("Gagal mengkonfirmasi pembayaran");
        }
        $updatePaymentStmt->close();

        // Update reservation status to confirmed
        $updateReservationStmt = $conn->prepare("
            UPDATE reservations 
            SET status = 'confirmed'
            WHERE id = ?
        ");
        $updateReservationStmt->bind_param("i", $bookingId);
        if (!$updateReservationStmt->execute()) {
            throw new Exception("Gagal mengkonfirmasi status reservasi");
        }
        $updateReservationStmt->close();

        $conn->commit();
        echo json_encode(['status' => 'success', 'message' => 'Pembayaran berhasil dikonfirmasi']);
        
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
exit;
?>