<?php ?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Narasi Tema 7</title>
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
    <audio id="narasiVoice" src="../voice/Tema 7.mp3" autoplay preload="auto"></audio>
    <div class="container narasi-wrap">
        <div class="narasi-flex">
            <div class="narasi-figure"><img src="/images/wanita.png" alt="Karakter Perempuan"></div>
            <div class="narasi-cloud">
                <h1 class="narasi-title">Keamanan secara online</h1>
                <div class="narasi-text" style="text-align: justify;"><p>Keamanan online sangat penting di dunia digital saat ini! Kalian mungkin pernah mendengar berita tentang orang-orang yang mengalami masalah di internet. Lalu, bagaimana kita bisa melindungi diri sendiri dan bagaimana kita melindungi informasi pribadi kita saat berselancar di internet? Mari kita cari tahu bersama!</p></div>
                <div class="narasi-actions">
                    <a class="btn btn-primary" href="tema7.php">Mulai</a>
                </div>
            </div>
        </div>
    </div>
    <script>document.addEventListener('DOMContentLoaded',function(){var a=document.getElementById('narasiVoice');if(a){var p=a.play();if(p&&typeof p.then==='function'){p.catch(function(){/* */});}}});</script>
</body>
</html>