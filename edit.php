<?php
require 'koneksi.php';

// 1. PROSES JIKA TOMBOL SIMPAN (POST) DITEKAN
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nama = htmlspecialchars($_POST['nama']);
    $alamat = htmlspecialchars($_POST['alamat']);
    $jumlah_orang = (int) $_POST['jumlah_orang'];
    $nominal_uang = !empty($_POST['nominal_uang']) ? (int) $_POST['nominal_uang'] : 0;

    $sql = "UPDATE guests 
            SET nama = :nama, alamat = :alamat, jumlah_orang = :jumlah_orang, nominal_uang = :nominal_uang 
            WHERE id = :id";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nama' => $nama,
        ':alamat' => $alamat,
        ':jumlah_orang' => $jumlah_orang,
        ':nominal_uang' => $nominal_uang,
        ':id' => $id
    ]);

    // Kembali ke halaman data setelah berhasil diupdate
    header("Location: data.php");
    exit();
}

// 2. MENGAMBIL DATA LAMA UNTUK DITAMPILKAN DI FORM
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM guests WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $guest = $stmt->fetch(PDO::FETCH_ASSOC);

    // Jika ID tamu tidak ada di database
    if (!$guest) {
        die("Data tamu tidak ditemukan.");
    }
} else {
    // Jika tidak ada parameter ID di URL, kembalikan ke halaman data
    header("Location: data.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Tamu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-amber-50 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-white rounded-xl shadow-lg p-8">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-2xl font-serif text-amber-800">Edit Data Tamu</h1>
            <a href="data.php" class="text-sm text-gray-500 hover:text-gray-800 underline">Batal</a>
        </div>

        <form action="edit.php" method="POST" class="space-y-4">
            
            <input type="hidden" name="id" value="<?= $guest['id'] ?>">
            
            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" value="<?= htmlspecialchars($guest['nama']) ?>" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm p-2 border">
            </div>

            <div>
                <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat / Asal</label>
                <textarea name="alamat" id="alamat" rows="3" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm p-2 border"><?= htmlspecialchars($guest['alamat']) ?></textarea>
            </div>

            <div>
                <label for="jumlah_orang" class="block text-sm font-medium text-gray-700">Jumlah Orang</label>
                <input type="number" name="jumlah_orang" id="jumlah_orang" value="<?= $guest['jumlah_orang'] ?>" required min="1" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm p-2 border">
            </div>

            <div>
                <label for="nominal_uang" class="block text-sm font-medium text-gray-700">Nominal Amplop (Opsional - Rp)</label>
                <input type="number" name="nominal_uang" id="nominal_uang" value="<?= $guest['nominal_uang'] > 0 ? $guest['nominal_uang'] : '' ?>" min="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm p-2 border">
            </div>

            <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 mt-6">
                Update Data
            </button>
        </form>
    </div>

</body>
</html>