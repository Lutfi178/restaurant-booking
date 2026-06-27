<?php
session_start();
include('../INCLUDES/db.php');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'])) {
    $booking_id = intval($_POST['booking_id']);
    
    // Verify reservation exists first
    $check = $conn->prepare("SELECT id, table_id FROM reservations WHERE id = ?");
    $check->bind_param("i", $booking_id);
    $check->execute();
    $result = $check->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Reservasi ID tidak ditemukan'
        ]);
        exit;
    }
    
    $reservation = $result->fetch_assoc();
    $table_id = $reservation['table_id'];
    
    // Update reservation status
    $stmt = $conn->prepare("UPDATE reservations SET status = 'completed' WHERE id = ?");
    $stmt->bind_param("i", $booking_id);
    
    if ($stmt->execute()) {
        // Free up the table
        $stmtTable = $conn->prepare("UPDATE restaurant_tables SET status = 'available' WHERE id = ?");
        $stmtTable->bind_param("i", $table_id);
        $stmtTable->execute();
        $stmtTable->close();

        echo json_encode([
            'status' => 'success',
            'message' => 'Reservasi berhasil diselesaikan'
        ]);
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