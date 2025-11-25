<?php
// perempuan.php: Halaman daftar tema untuk perempuan
$themes = [
    ['title' => 'Tema 1 : Ciri Pubertas secara umum', 'file' => 'perempuan/tema1/narasi1.php'],
    ['title' => 'Tema 2 : Ciri Pubertas pada perempuan', 'file' => 'perempuan/tema2/narasi2.php'],
    ['title' => 'Tema 3 : Merawat Diri Saat mentruasi', 'file' => 'perempuan/tema3/narasi3.php'],
    ['title' => 'Tema 4 : Bagian tubuh yang tidak boleh disentuh orang lain', 'file' => 'perempuan/tema4/narasi4.php'],
    ['title' => 'Tema 5 : Hubungan yang Sehat', 'file' => 'perempuan/tema5/narasi5.php'],
    ['title' => 'Tema 6 : Menghargai Diri Sendiri', 'file' => 'perempuan/tema6/narasi6.php'],
    ['title' => 'Tema 7 : Kemanan secara online', 'file' => 'perempuan/tema7/narasi7.php'],
    ['title' => 'Tema 8 : Kapan memerlukan bantuan?', 'file' => 'perempuan/tema8/narasi8.php'],
];
// Watermark icons per theme (aligned by index); use emoji for lightweight icons.
$images = [
    'images/tema1cewe.png',
    'images/tema2cewe.png',
    'images/tema3cewe.png',
    'images/tema4cewe.png',
    'images/tema5cewe.png',
    'images/tema6cewe.png',
    'images/tema7cewe.png',
    'images/tema8cewe.png',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tema Perempuan - EDU Health</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body class="themes-page themes-page-perempuan">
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

    <a class="back-floating" href="pilih-gender.php" title="Kembali ke pemilihan gender"><i class="fas fa-arrow-left"></i> Kembali</a>
    <div class="container" id="laki-themes">
        <div class="header">
            <h1>Pilih Tema</h1>
        </div>
        <div class="grid">
            <?php foreach ($themes as $i => $t): ?>
                <?php $rawTitle = $t['title']; $parts = explode(':', $rawTitle, 2); $desc = isset($parts[1]) ? trim($parts[1]) : $rawTitle; ?>
                <div class="card">
                    <a class="card-link" href="<?= htmlspecialchars($t['file']) ?>">
                        <h3>Tema <?= $i+1 ?></h3>
                        <div class="card-media">
                            <img src="<?= htmlspecialchars($images[$i] ?? '') ?>" alt="Tema <?= $i+1 ?>" loading="lazy" />
                        </div>
                        <div class="card-desc"><?= htmlspecialchars($desc) ?></div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="bottom-actions">
            <a class="btn cerita-btn" href="cerita-belajarku.php"><i class="fas fa-book-open"></i> Cerita Belajarku</a>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>