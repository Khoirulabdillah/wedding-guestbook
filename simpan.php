<?php
require 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Menangkap data dari form
    $nama = htmlspecialchars($_POST['nama']);
    $alamat = htmlspecialchars($_POST['alamat']);
    $jumlah_orang = (int) $_POST['jumlah_orang'];
    $nominal_uang = !empty($_POST['nominal_uang']) ? (int) $_POST['nominal_uang'] : 0;

    // Query untuk menyimpan data
    $sql = "INSERT INTO guests (nama, alamat, jumlah_orang, nominal_uang) 
            VALUES (:nama, :alamat, :jumlah_orang, :nominal_uang)";
    
    $stmt = $pdo->prepare($sql);
    
    // Eksekusi query
    $stmt->execute([
        ':nama' => $nama,
        ':alamat' => $alamat,
        ':jumlah_orang' => $jumlah_orang,
        ':nominal_uang' => $nominal_uang
    ]);

    // Redirect kembali ke halaman utama dengan pesan sukses
    header("Location: form.php?status=sukses");
    exit();
}
?>