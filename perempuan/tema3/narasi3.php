<?php ?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Narasi Tema 3</title>
    <link rel="stylesheet" href="../../style.css?v=1.3" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:opsz,wght@6..12,300;6..12,400;6..12,600;6..12,700;6..12,800;6..12,900&family=Fredoka:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        body.themes-page { font-family: 'Nunito', sans-serif; }
        .narasi-title, .btn { font-family: 'Fredoka', sans-serif; font-weight: 700; }
        .narasi-text, .narasi-text p { font-family: 'Nunito', sans-serif; }
    </style>
    
</head>
<body class="themes-page">
    <?php include '../../includes/music.php'; ?>
    <a class="back-floating" href="../../gender-perempuan.php"><i class="fas fa-arrow-left"></i> Kembali</a>
    <audio id="narasiVoice" src="../voice/Tema 3.mp3" autoplay preload="auto"></audio>
    <div class="container narasi-wrap">
        <div class="narasi-flex">
            <div class="narasi-figure"><img src="/images/wanita.png" alt="Karakter Perempuan"></div>
            <div class="narasi-cloud">
                <h1 class="narasi-title">Merawat Diri saat Mentruasi</h1>
                <div class="narasi-text" style="text-align: justify;"><p>Sebelum kita membahas merawat diri saat menstruasi, penting untuk memahami personal hygiene atau kebersihan pribadi terlebih dahulu. Kebersihan pribadi sangat penting untuk menjaga dan mencegah penyakit. Kebersihan pribadi mencakup Mandi secara teratur, Menggosok gigi setidaknya dua kali sehari, Mencuci tangan sebelum makan, Mencuci tangan setelah menggunakan toilet, Menjaga kebersihan kuku dan masih banyak lagi. Ketika menstruasi datang, menjaga kebersihan menjadi lebih penting lagi. Selama menstruasi tubuh kita mengalami banyak perubahan, dan kita perlu merawat diri dengan baik. Nah maka dari itu mari kita belajar bersama tentang cara-cara merawat diri saat menstruasi agar tetap nyaman dan sehat!</p></div>
                <div class="narasi-actions">
                    <a class="btn btn-primary" href="tema3.php">Mulai</a>
                </div>
            </div>
        </div>
    </div>
    <script>document.addEventListener('DOMContentLoaded',function(){var a=document.getElementById('narasiVoice');if(a){var p=a.play();if(p&&typeof p.then==='function'){p.catch(function(){/* */});}}});</script>
</body>
</html>