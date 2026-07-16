<?php
require 'koneksi.php';

// Memastikan ada ID yang dikirim melalui URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query untuk menghapus data secara aman dengan PDO
    $sql = "DELETE FROM guests WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
}

// Setelah selesai, langsung alihkan kembali ke halaman data
header("Location: data.php");
exit();
?>