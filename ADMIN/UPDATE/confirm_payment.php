<?php
session_start();
require_once('../INCLUDES/db.php');

// Validasi login admin
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if (!isset($_POST['booking_id'])) {
    echo json_encode(['success' => false, 'message' => 'Missing booking ID']);
    exit;
}

try {
    // Start transaction
    $conn->begin_transaction();

    // Update booking status
    $stmt = $conn->prepare("UPDATE bookings SET 
        payment_status = 'paid',
        updated_at = NOW()
        WHERE id = ? AND payment_status = 'pending'");
    
    $stmt->bind_param("i", $_POST['booking_id']);
    
    if (!$stmt->execute()) {
        throw new Exception("Error updating payment status");
    }

    if ($stmt->affected_rows === 0) {
        throw new Exception("Booking not found or already confirmed");
    }

    // Insert notification for user
    $notifStmt = $conn->prepare("INSERT INTO notifications 
        (booking_id, type, message, created_at) 
        VALUES (?, 'payment_confirmed', 'Pembayaran Anda telah dikonfirmasi', NOW())");
    
    $notifStmt->bind_param("i", $_POST['booking_id']);
    
    if (!$notifStmt->execute()) {
        throw new Exception("Error creating notification");
    }

    // Commit transaction
    $conn->commit();

    echo json_encode(['success' => true]);

} catch (Exception $e) {
    // Rollback on error
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

// Close statements
$stmt->close();
$notifStmt->close();
$conn->close();
?>