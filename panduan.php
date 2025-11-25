<!-- panduan.php: Halaman Panduan Penggunaan EDU-Health QR Kuartet -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Panduan - EDU-Health</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700;900&family=Fredoka+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Styles moved to style.css under body.panduan namespace to avoid duplication/tumpang tindih -->
</head>
<body class="panduan">
    <!-- Audio Element untuk Musik Latar -->
    <audio id="bgMusic" loop preload="auto">
        <source src="guruku.mp3" type="audio/mpeg">
        Your browser does not support the audio element.
    </audio>

    <!-- Floating Music Controls -->
    <div class="music-controls">
        <button class="music-btn" id="playMusicBtn" title="Play Musik">
            <i class="fas fa-play"></i>
        </button>
        <button class="music-btn" id="pauseMusicBtn" title="Pause Musik" style="display: none;">
            <i class="fas fa-pause"></i>
        </button>
    </div>

    <a class="back-floating" href="index.html" aria-label="Kembali ke halaman utama"><i class="fas fa-arrow-left"></i> Kembali</a>
    <a class="next-floating" href="pilih-gender.php">Next <i class="fas fa-arrow-right"></i></a>

    <main class="guide-container">
        <section class="guide-card quartet-card theme-pink">
            <div class="quartet-card-header">
                <span class="quartet-card-title">Panduan :</span>
            </div>
            <div class="quartet-card-body">
            <ol class="guide-list">
                <li class="guide-item"><p>Ambil satu kartu dari permainan Edu-Health QR Kuartet. Lihat bagian belakang kartu, di sana ada gambar kotak hitam putih yang disebut kode QR.</p></li>
                <li class="guide-item"><p>Gunakan kamera HP atau tablet. Arahkan kamera ke kode QR di belakang kartu, lalu tunggu sebentar sampai muncul halaman website.</p></li>
                <li class="guide-item"><p>Setelah website terbuka, pilih tema yang ingin kamu pelajari. Di sana akan muncul beberapa pertanyaan menarik.</p></li>
                <li class="guide-item"><p>Pikirkan jawabanmu! Kamu bisa menjawab di kolom yang sudah disediakan. Ingat, tidak ada jawaban yang salah! Yang penting kamu jujur, berani bercerita, dan mau belajar.</p></li>
                <li class="guide-item"><p>Setelah selesai dengan satu tema, kamu bisa lanjut ke tema lainnya. Setiap tema punya pelajaran baru dan seru yang bisa kamu temukan!</p></li>
            </ol>
            </div>
        </section>
    </main>
    <script src="script.js"></script>
</body>
</html>