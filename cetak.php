<?php
require 'koneksi.php';

$sql = "SELECT g1.*, 
        (SELECT COUNT(*) FROM guests g2 WHERE g2.id <= g1.id) AS nomor_urut 
        FROM guests g1 
        ORDER BY g1.waktu_hadir ASC";
$stmt = $pdo->query($sql);
$guests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak PDF Data Tamu</title>
    <style>
        /* Gaya khusus agar tabel rapi saat dicetak ke PDF */
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        .container { width: 100%; max-width: 800px; margin: 0 auto; }
        h2 { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        /* Menyembunyikan tombol saat dicetak */
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="no-print" style="margin-bottom: 20px;">
            <button onclick="window.print()" style="padding: 10px 15px; background: #2563eb; color: white; border: none; cursor: pointer;">Simpan ke PDF / Cetak</button>
            <a href="data.php" style="margin-left: 10px; color: #dc2626; text-decoration: none;">Kembali</a>
        </div>

        <h2>Rekapitulasi Daftar Tamu Pernikahan</h2>

        <table>
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th>Waktu Hadir</th>
                    <th>Nama Lengkap</th>
                    <th>Alamat / Asal</th>
                    <th class="text-center">Pax</th>
                    <th class="text-right">Nominal (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <?php $total_amplop = 0; $total_tamu = 0; ?>
                <?php foreach ($guests as $guest): ?>
                    <tr>
                        <td class="text-center"><?= $guest['nomor_urut'] ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($guest['waktu_hadir'])) ?></td>
                        <td><?= htmlspecialchars($guest['nama']) ?></td>
                        <td><?= htmlspecialchars($guest['alamat']) ?></td>
                        <td class="text-center"><?= $guest['jumlah_orang'] ?></td>
                        <td class="text-right"><?= $guest['nominal_uang'] > 0 ? number_format($guest['nominal_uang'], 0, ',', '.') : '-' ?></td>
                    </tr>
                    <?php 
                        // Menjumlahkan total untuk rekap di paling bawah
                        $total_tamu += $guest['jumlah_orang'];
                        $total_amplop += $guest['nominal_uang']; 
                    ?>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-right">TOTAL KESELURUHAN:</th>
                    <th class="text-center"><?= $total_tamu ?></th>
                    <th class="text-right">Rp <?= number_format($total_amplop, 0, ',', '.') ?></th>
                </tr>
            </tfoot>
        </table>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>