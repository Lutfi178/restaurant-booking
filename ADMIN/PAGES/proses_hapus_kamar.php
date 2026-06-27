<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../INCLUDES/db.php';
session_start();

header('Content-Type: application/json');

if (isset($_POST['id']) && !empty($_POST['id'])) {
    $id = intval($_POST['id']);

    $stmt = $conn->prepare("DELETE FROM restaurant_tables WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Meja berhasil dihapus.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan saat menghapus meja: ' . $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Query gagal disiapkan.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'ID meja tidak valid.']);
}

$conn->close();
?>
