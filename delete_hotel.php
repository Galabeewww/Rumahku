<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Pastikan ID kamar dikirimkan
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $id_kamar = $_POST['id'];

        // Query untuk menghapus data kamar
        $sql = "DELETE FROM hotel WHERE id_hotel = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_kamar);

        if ($stmt->execute()) {
            // Jika berhasil menghapus data, kirimkan response sukses
            echo "Data hotel berhasil dihapus";
        } else {
            // Jika gagal menghapus data, kirimkan pesan error
            echo "Gagal menghapus data hotel";
        }

        // Tutup prepared statement
        $stmt->close();
    } else {
        echo "ID hotel tidak ditemukan";
    }

    // Tutup koneksi database
    $conn->close();
}