<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undangan Pernikahan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Mengambil gambar background pernikahan dari internet */
        .bg-wedding {
            background-image: url('https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=2000&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
        }

        /* --- KODE ANIMASI TRANSISI --- */
        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(40px); /* Mulai dari posisi sedikit di bawah */
            }
            100% {
                opacity: 1;
                transform: translateY(0);    /* Bergerak ke posisi asli */
            }
        }

        /* Kelas utama untuk memicu animasi */
        .animate-fade-up {
            opacity: 0; /* Elemen disembunyikan sebelum animasi dimulai */
            animation: fadeInUp 1.2s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        /* Jeda waktu (delay) agar elemen muncul berurutan secara estetik */
        .delay-1 { animation-delay: 0.2s; }
        .delay-2 { animation-delay: 0.6s; }
        .delay-3 { animation-delay: 1.0s; }
        .delay-4 { animation-delay: 1.4s; }
    </style>
</head>
<body class="bg-wedding min-h-screen flex items-center justify-center relative overflow-hidden">
    
    <div class="absolute inset-0 bg-black/50"></div>

    <div class="relative z-10 text-center px-6 max-w-3xl mx-auto text-white">
        
        <p class="animate-fade-up delay-1 text-sm md:text-base font-light tracking-[0.3em] uppercase mb-4 text-amber-200">
            The Wedding Of
        </p>
        
        <h1 class="animate-fade-up delay-2 text-5xl md:text-7xl font-serif mb-6 drop-shadow-lg">
            Solikhin & wiwien
        </h1>
        
        <p class="animate-fade-up delay-3 text-base md:text-lg font-light mb-10 text-gray-200 leading-relaxed">
            Tanpa mengurangi rasa hormat, kami mengundang Bapak/Ibu/Saudara/i untuk turut hadir dan memberikan doa restu pada acara pernikahan kami.
        </p>
        
        <div class="animate-fade-up delay-4">
            <a href="form.php" id="btn-masuk" class="inline-block bg-amber-600 hover:bg-amber-700 text-white px-8 py-3 rounded-full text-lg font-medium transition-all duration-300 shadow-[0_0_15px_rgba(217,119,6,0.5)] hover:shadow-[0_0_25px_rgba(217,119,6,0.8)] transform hover:-translate-y-1">
                Buka Buku Tamu
            </a>
        </div>

    </div>
    <script>
        document.getElementById('btn-masuk').addEventListener('click', function(event) {
            // 1. Tahan browser agar tidak langsung pindah halaman
            event.preventDefault(); 
            
            // 2. Ambil tujuan link (form.php)
            const tujuan = this.getAttribute('href'); 
            
            // 3. Tambahkan efek fade-out pada seluruh halaman
            document.body.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            document.body.style.opacity = '0';
            document.body.style.transform = 'scale(0.95)'; // Sedikit mengecil saat keluar

            // 4. Pindah halaman setelah animasi selesai (600 milidetik)
            setTimeout(function() {
                window.location.href = tujuan;
            }, 600); 
        });
    </script>
</body>
</html>
</body>
</html>