<?php
// pilih-gender.php: Halaman pilihan jenis kelamin
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pilih Jenis Kelamin - EDU Health</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <!-- Styles moved to style.css under body.pilih-gender namespace to avoid duplicate backgrounds -->
</head>
<body class="pilih-gender">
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

    <a class="back-floating" href="panduan.php"><i class="fas fa-arrow-left"></i> Kembali</a>
    
    <div class="container">
        <div class="header">
            <h1>Pilih Jenis Kelamin</h1>
            <p>Silakan pilih untuk melanjutkan ke materi yang sesuai!</p>
        </div>
        
        <div class="gender-choices">
            <!-- Kartu Laki-laki bergaya quartet -->
            <div class="gender-card quartet-card theme-blue">
                <div class="quartet-card-header">
                    <span class="quartet-card-title">Laki-laki</span>
                </div>
                <div class="quartet-card-body">
                    <div class="gender-icon">
                        <img src="images/pria.png" alt="Laki-laki" loading="lazy" />
                    </div>
                    <a class="btn" href="user_info.php?gender=laki-laki">Masuk</a>
                </div>
            </div>

            <!-- Kartu Perempuan bergaya quartet -->
            <div class="gender-card quartet-card theme-pink">
                <div class="quartet-card-header">
                    <span class="quartet-card-title">Perempuan</span>
                </div>
                <div class="quartet-card-body">
                    <div class="gender-icon">
                        <img src="images/wanita.png" alt="Perempuan" loading="lazy" />
                    </div>
                    <a class="btn" href="user_info.php?gender=perempuan">Masuk</a>
                </div>
            </div>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>