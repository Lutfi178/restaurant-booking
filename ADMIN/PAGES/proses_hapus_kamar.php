<?php
// Aktifkan error reporting untuk debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../INCLUDES/db.php'; // Pastikan file db.php terhubung ke database Anda
session_start();

// Periksa apakah ada parameter 'id' yang dikirim melalui POST
if (isset($_POST['id']) && !empty($_POST['id'])) {
    $id = intval($_POST['id']); // Sanitasi input untuk keamanan

    // Siapkan query untuk menghapus kamar
    $stmt = $conn->prepare("DELETE FROM rooms WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $id);

        // Eksekusi query
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Kamar berhasil dihapus.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan saat menghapus kamar.']);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Query gagal disiapkan.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'ID kamar tidak valid.']);
}

$conn->close();
?>
