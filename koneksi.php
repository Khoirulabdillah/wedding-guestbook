<?php
$host = '127.0.0.1';
$dbname = 'wedding_guestbook';
$user = 'root'; // Sesuaikan dengan user database Anda
$pass = '';     // Sesuaikan dengan password database Anda

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    // Mengatur mode error PDO menjadi exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
?>