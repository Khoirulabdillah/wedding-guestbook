<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Pernikahan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    
    <style>
        /* Animasi Masuk */
        body { animation: fadeIn 0.6s ease-out forwards; opacity: 0; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        /* Background Sama dengan index.php */
        .bg-wedding {
            background-image: url('https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=2000&auto=format&fit=crop');
            background-size: cover; background-position: center; background-attachment: fixed;
        }
    </style>
</head>
<body class="bg-wedding min-h-screen flex items-center justify-center p-4 relative">

    <div class="absolute inset-0 bg-black/40"></div>

    <button id="music-toggle" class="fixed top-4 right-4 z-50 bg-white/20 backdrop-blur-md border border-white/30 text-white p-3 rounded-full shadow-lg hover:bg-white/30 transition">
        🎵 Mainkan Musik
    </button>
    <audio id="bg-music" loop>
        <source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3" type="audio/mpeg">
    </audio>

    <div class="relative z-10 max-w-md w-full bg-white/20 backdrop-blur-lg border border-white/30 rounded-2xl shadow-2xl p-8 text-white">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-serif mb-2 drop-shadow-md">Buku Tamu</h1>
            <p class="text-gray-200 text-sm">Mohon isi daftar hadir untuk acara pernikahan kami.</p>
        </div>

        <form action="simpan.php" method="POST" class="space-y-4">
            
            <div>
                <label for="nama" class="block text-sm font-medium text-gray-100">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" required class="mt-1 block w-full rounded-md bg-white/70 border-0 text-gray-900 shadow-sm focus:ring-2 focus:ring-amber-500 p-2 placeholder-gray-500" placeholder="Nama Anda">
            </div>

            <div>
                <label for="alamat" class="block text-sm font-medium text-gray-100">Alamat / Asal</label>
                <textarea name="alamat" id="alamat" rows="2" required class="mt-1 block w-full rounded-md bg-white/70 border-0 text-gray-900 shadow-sm focus:ring-2 focus:ring-amber-500 p-2 placeholder-gray-500" placeholder="Kota atau Instansi"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="jumlah_orang" class="block text-sm font-medium text-gray-100">Jumlah Orang</label>
                    <input type="number" name="jumlah_orang" id="jumlah_orang" required min="1" value="1" class="mt-1 block w-full rounded-md bg-white/70 border-0 text-gray-900 shadow-sm focus:ring-2 focus:ring-amber-500 p-2">
                </div>
                <div>
                    <label for="nominal_uang" class="block text-sm font-medium text-gray-100">Amplop (Rp)</label>
                    <input type="number" name="nominal_uang" id="nominal_uang" min="0" class="mt-1 block w-full rounded-md bg-white/70 border-0 text-gray-900 shadow-sm focus:ring-2 focus:ring-amber-500 p-2" placeholder="Opsional">
                </div>
            </div>

            <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-lg text-sm font-medium text-white bg-amber-600 hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500 mt-6 transition transform hover:-translate-y-1">
                Simpan Kehadiran
            </button>

            <a href="data.php" class="w-full flex justify-center py-2 px-4 border border-white/40 rounded-md shadow-sm text-sm font-medium text-white bg-transparent hover:bg-white/10 focus:outline-none mt-3 transition text-center">
                Lihat Rekap Data Tamu
            </a>
        </form>
    </div>

    <script>
        // Logika Pemutar Musik
        const music = document.getElementById('bg-music');
        const btnMusic = document.getElementById('music-toggle');
        let isPlaying = false;

        btnMusic.addEventListener('click', () => {
            if (isPlaying) { music.pause(); btnMusic.innerHTML = '🎵 Mainkan Musik'; } 
            else { music.play(); btnMusic.innerHTML = '🔇 Matikan Musik'; }
            isPlaying = !isPlaying;
        });

        // Pemicu Confetti dan SweetAlert jika ada status=sukses dari simpan.php
        <?php if (isset($_GET['status']) && $_GET['status'] == 'sukses'): ?>
        document.addEventListener("DOMContentLoaded", function() {
            // Efek Confetti jatuh dari dua sisi layar
            var duration = 3 * 1000;
            var end = Date.now() + duration;
            (function frame() {
                confetti({ particleCount: 5, angle: 60, spread: 55, origin: { x: 0 }, colors: ['#fbbf24', '#f59e0b', '#ffffff'] });
                confetti({ particleCount: 5, angle: 120, spread: 55, origin: { x: 1 }, colors: ['#fbbf24', '#f59e0b', '#ffffff'] });
                if (Date.now() < end) requestAnimationFrame(frame);
            }());

            // Popup SweetAlert Elegan
            Swal.fire({
                title: 'Kehadiran Tersimpan!',
                text: 'Terima kasih atas kehadiran dan doa restu Anda.',
                icon: 'success',
                confirmButtonColor: '#d97706',
                background: 'rgba(255, 255, 255, 0.95)',
                backdrop: `rgba(0,0,0,0.5)`
            });
        });
        <?php endif; ?>
    </script>
</body>
</html>