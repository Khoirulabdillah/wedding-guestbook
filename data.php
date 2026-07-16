<?php
require 'koneksi.php';

// Menangkap kata kunci pencarian jika ada
$search = isset($_GET['cari']) ? trim($_GET['cari']) : '';

// --- KONFIGURASI PAGINASI ---
$limit = 10; // Jumlah data yang ditampilkan per halaman
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
if ($halaman < 1) $halaman = 1; // Memastikan halaman minimal adalah 1
$offset = ($halaman - 1) * $limit; // Menghitung data dimulai dari baris ke berapa

if ($search !== '') {
    // 1. Hitung total data untuk pencarian
    $sql_total = "SELECT COUNT(*) FROM guests WHERE nama LIKE :search OR alamat LIKE :search";
    $stmt_total = $pdo->prepare($sql_total);
    $stmt_total->execute([':search' => '%' . $search . '%']);
    $total_data = $stmt_total->fetchColumn();

    // 2. Ambil data beserta nomor urut absolutnya dari database
    $sql = "SELECT g1.*, 
            (SELECT COUNT(*) FROM guests g2 WHERE g2.id <= g1.id) AS nomor_urut 
            FROM guests g1 
            WHERE g1.nama LIKE :search OR g1.alamat LIKE :search 
            ORDER BY g1.waktu_hadir ASC 
            LIMIT :limit OFFSET :offset";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
} else {
    // 1. Hitung total seluruh data
    $sql_total = "SELECT COUNT(*) FROM guests";
    $stmt_total = $pdo->query($sql_total);
    $total_data = $stmt_total->fetchColumn();

    // 2. Ambil data beserta nomor urut absolutnya dari database
    $sql = "SELECT g1.*, 
            (SELECT COUNT(*) FROM guests g2 WHERE g2.id <= g1.id) AS nomor_urut 
            FROM guests g1 
            ORDER BY g1.waktu_hadir ASC 
            LIMIT :limit OFFSET :offset";
    $stmt = $pdo->prepare($sql);
}

// Bind parameter LIMIT dan OFFSET secara eksplisit sebagai Integer agar PDO tidak error
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$guests = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Hitung total halaman (dibulatkan ke atas)
$total_halaman = ceil($total_data / $limit);

// --- KODE MINI DASHBOARD ANALITIK ---
// 1. Ambil Ringkasan Total Keseluruhan
$sql_summary = "SELECT COUNT(id) as total_undangan, SUM(jumlah_orang) as total_pax, SUM(nominal_uang) as total_uang FROM guests";
$summary = $pdo->query($sql_summary)->fetch(PDO::FETCH_ASSOC);

// 2. Ambil Data Tren Jam Kedatangan (Untuk Grafik Chart.js)
$sql_chart = "SELECT DATE_FORMAT(waktu_hadir, '%H:00') as jam, SUM(jumlah_orang) as jumlah_tamu 
              FROM guests GROUP BY jam ORDER BY jam ASC";
$stmt_chart = $pdo->query($sql_chart);
$chart_data = $stmt_chart->fetchAll(PDO::FETCH_ASSOC);

// Siapkan array untuk JavaScript
$label_jam = [];
$data_tamu = [];
foreach ($chart_data as $row) {
    $label_jam[] = $row['jam'];
    $data_tamu[] = (int) $row['jumlah_tamu'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tamu Pernikahan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-amber-50 min-h-screen p-4 sm:p-8">

    <div class="max-w-6xl mx-auto bg-white rounded-xl shadow-lg p-6 sm:p-8">
        
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
            <div>
                <h1 class="text-2xl font-serif text-amber-800">Rekap Data Tamu</h1>
                <p class="text-gray-500 text-sm">Daftar tamu yang telah mengisi kehadiran.</p>
            </div>
            
            <div class="flex flex-wrap gap-2">
                <a href="export_excel.php" target="_blank" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium transition flex items-center">
                    Export Excel
                </a>
                
                <a href="cetak.php" target="_blank" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium transition flex items-center">
                    Cetak PDF
                </a>

                <a href="form.php" class="bg-amber-100 text-amber-700 hover:bg-amber-200 px-4 py-2 rounded-md text-sm font-medium transition flex items-center border border-amber-300">
                    + Isi Buku Tamu
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-amber-50 border border-amber-100 p-4 rounded-lg shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Total Rombongan</p>
                    <p class="text-2xl font-bold text-amber-800"><?= number_format($summary['total_undangan']) ?> <span class="text-sm font-normal">Keluarga</span></p>
                </div>
                <div class="text-3xl text-amber-300">📝</div>
            </div>
            <div class="bg-blue-50 border border-blue-100 p-4 rounded-lg shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Estimasi Pax Hadir</p>
                    <p class="text-2xl font-bold text-blue-800"><?= number_format($summary['total_pax']) ?> <span class="text-sm font-normal">Orang</span></p>
                </div>
                <div class="text-3xl text-blue-300">👥</div>
            </div>
            <div class="bg-green-50 border border-green-100 p-4 rounded-lg shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Total Penerimaan (Rp)</p>
                    <p class="text-2xl font-bold text-green-800"><?= number_format($summary['total_uang'], 0, ',', '.') ?></p>
                </div>
                <div class="text-3xl text-green-300">💰</div>
            </div>
        </div>

        <div class="mb-8 bg-white border border-gray-200 p-4 rounded-lg shadow-sm">
            <h2 class="text-sm font-medium text-gray-600 mb-2">Tren Jam Kedatangan Tamu</h2>
            <div class="h-48">
                <canvas id="kehadiranChart"></canvas>
            </div>
        </div>

        <form action="data.php" method="GET" class="mb-6 flex gap-2">
            <input type="text" name="cari" value="<?= htmlspecialchars($search) ?>" placeholder="Cari nama atau alamat..." class="w-full sm:w-1/3 rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm p-2 border">
            <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-md text-sm font-medium transition">
                Cari
            </button>
            <?php if ($search !== ''): ?>
                <a href="data.php" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-md text-sm font-medium transition">
                    Reset
                </a>
            <?php endif; ?>
        </form>

        <div class="overflow-x-auto border border-gray-200 rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu Hadir</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Lengkap</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat / Asal</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah (Pax)</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Nominal (Rp)</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (count($guests) > 0): ?>
                        <?php foreach ($guests as $guest): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?= $guest['nomor_urut'] ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?= date('d/m/Y H:i', strtotime($guest['waktu_hadir'])) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <?= htmlspecialchars($guest['nama']) ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    <?= htmlspecialchars($guest['alamat']) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500">
                                    <?= $guest['jumlah_orang'] ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium text-green-600">
                                    <?= $guest['nominal_uang'] > 0 ? number_format($guest['nominal_uang'], 0, ',', '.') : '-' ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-center font-medium flex justify-center gap-2">
                                    <a href="edit.php?id=<?= $guest['id'] ?>" class="text-blue-600 hover:text-blue-900 bg-blue-100 px-3 py-1 rounded">Edit</a>
                                    <a href="hapus.php?id=<?= $guest['id'] ?>" onclick="return confirm('Yakin ingin menghapus data <?= htmlspecialchars($guest['nama']) ?>?');" class="text-red-600 hover:text-red-900 bg-red-100 px-3 py-1 rounded">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-sm text-gray-500">
                                Tidak ada data tamu yang ditemukan.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($total_data > 0): ?>
        <div class="mt-4 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="text-sm text-gray-600">
                Menampilkan <span class="font-medium"><?= $offset + 1 ?></span> sampai <span class="font-medium"><?= min($offset + $limit, $total_data) ?></span> dari <span class="font-medium"><?= $total_data ?></span> data
            </div>

            <div class="flex gap-2">
                <?php if ($halaman > 1): ?>
                    <a href="?halaman=<?= $halaman - 1 ?><?= $search != '' ? '&cari=' . urlencode($search) : '' ?>" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        &laquo; Sebelumnya
                    </a>
                <?php else: ?>
                    <span class="px-4 py-2 border border-gray-200 rounded-md text-sm font-medium text-gray-400 bg-gray-50 cursor-not-allowed">
                        &laquo; Sebelumnya
                    </span>
                <?php endif; ?>

                <?php if ($halaman < $total_halaman): ?>
                    <a href="?halaman=<?= $halaman + 1 ?><?= $search != '' ? '&cari=' . urlencode($search) : '' ?>" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        Selanjutnya &raquo;
                    </a>
                <?php else: ?>
                    <span class="px-4 py-2 border border-gray-200 rounded-md text-sm font-medium text-gray-400 bg-gray-50 cursor-not-allowed">
                        Selanjutnya &raquo;
                    </span>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

    </div>

    <script>
        const ctx = document.getElementById('kehadiranChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($label_jam) ?>,
                datasets: [{
                    label: 'Jumlah Orang Hadir',
                    data: <?= json_encode($data_tamu) ?>,
                    borderColor: '#d97706',
                    backgroundColor: 'rgba(217, 119, 6, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { 
                    y: { beginAtZero: true, ticks: { precision: 0 } },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
</body>
</html>