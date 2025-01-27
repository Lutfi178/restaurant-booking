<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    $resi = $data['resi'];
    $bank = $data['bank'];
    $account = $data['account'];
    $status = $data['status'];

    $query = "INSERT INTO payments (resi, bank, account, status) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssss", $resi, $bank, $account, $status);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Pembayaran berhasil disimpan.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan pembayaran.']);
    }
}
?>
