<?php
// laki-laki.php: Halaman daftar tema untuk laki-laki
$themes = [
    ['title' => 'Tema 1 : Ciri Pubertas secara umum', 'file' => 'laki-laki/tema1/narasi1.php'],
    ['title' => 'Tema 2 : Ciri Pubertas pada Laki-laki', 'file' => 'laki-laki/tema2/narasi2.php'],
    ['title' => 'Tema 3 : Merawat Diri Saat Mimpi Basah', 'file' => 'laki-laki/tema3/narasi3.php'],
    ['title' => 'Tema 4 : Bagian tubuh yang tidak boleh disentuh orang lain', 'file' => 'laki-laki/tema4/narasi4.php'],
    ['title' => 'Tema 5 : Hubungan yang Sehat', 'file' => 'laki-laki/tema5/narasi5.php'],
    ['title' => 'Tema 6 : Menghargai Diri Sendiri', 'file' => 'laki-laki/tema6/narasi6.php'],
    ['title' => 'Tema 7 : Keamanan secara online', 'file' => 'laki-laki/tema7/narasi7.php'],
    ['title' => 'Tema 8 : Kapan memerlukan bantuan?', 'file' => 'laki-laki/tema8/narasi8.php'],
];
$images = [
    'images/tema1cowo.png',
    'images/tema2cowo.png',
    'images/tema3cowo.png',
    'images/tema4cowo.png',
    'images/tema5cowo.png',
    'images/tema6cowo.png',
    'images/tema7cowo.png',
    'images/tema8cowo.png',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tema Laki-laki - EDU Health</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body class="themes-page">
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

    <a class="back-floating" href="pilih-gender.php"><i class="fas fa-arrow-left"></i> Kembali</a>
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