<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['email'])) {
    echo json_encode(['loggedIn' => false]);
    exit;
}

$email = $_SESSION['email'];

// Check if user exists
$userCheck = $conn->prepare("SELECT id FROM admin_users WHERE email = ?");
$userCheck->bind_param("s", $email);
$userCheck->execute();
$userResult = $userCheck->get_result();

if ($userResult->num_rows === 0) {
    echo json_encode(['loggedIn' => false]);
    exit;
}

// Get orders
$sql = "SELECT b.*, k.nama_kamar, k.harga 
        FROM bookings b 
        JOIN kamar k ON b.id_kamar = k.id_kamar 
        WHERE b.email = ? AND b.status != 'cancelled'
        ORDER BY b.tanggal_booking DESC 
        LIMIT 5";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = [
        'id' => $row['id_booking'],
        'nama_kamar' => $row['nama_kamar'],
        'tanggal_checkin' => $row['tanggal_checkin'],
        'tanggal_checkout' => $row['tanggal_checkout'],
        'total_harga' => $row['total_harga'],
        'status' => $row['status']
    ];
}

echo json_encode([
    'loggedIn' => true,
    'hasOrders' => count($orders) > 0,
    'orders' => $orders
]);
?>