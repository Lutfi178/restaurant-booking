<?php
include('../INCLUDES/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['booking_id'], $_POST['status'])) {
    $booking_id = $_POST['booking_id'];
    $status = $_POST['status'];

    // Update payment status in the database
    $update_query = "UPDATE bookings SET payment_status = '$status' WHERE id = '$booking_id'";
    if ($conn->query($update_query) === TRUE) {
        echo "Payment status updated successfully";
    } else {
        echo "Error updating record: " . $conn->error;
    }
    exit;
}
?>
