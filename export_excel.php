<?php
require 'koneksi.php';

// Mengatur header agar browser mengenali file ini sebagai file unduhan CSV (Excel)
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Data_Tamu_Pernikahan.csv');

// Membuka output aliran (stream) untuk menulis file
$output = fopen('php://output', 'w');

// Menulis baris pertama (Header Kolom) di Excel
fputcsv($output, ['No', 'Waktu Hadir', 'Nama Lengkap', 'Alamat / Asal', 'Jumlah Orang (Pax)', 'Nominal Amplop (Rp)']);

// Mengambil seluruh data tamu dari database dengan nomor urut absolut
$sql = "SELECT g1.*, 
        (SELECT COUNT(*) FROM guests g2 WHERE g2.id <= g1.id) AS nomor_urut 
        FROM guests g1 
        ORDER BY g1.waktu_hadir ASC";
$stmt = $pdo->query($sql);

// Menulis data tamu baris demi baris ke dalam file Excel
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, [
        $row['nomor_urut'],
        $row['waktu_hadir'],
        $row['nama'],
        $row['alamat'],
        $row['jumlah_orang'],
        $row['nominal_uang']
    ]);
}

fclose($output);
exit();
?>