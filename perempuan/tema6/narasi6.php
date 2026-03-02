<?php ?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Narasi Tema 6</title>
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
    <audio id="narasiVoice" src="../voice/Tema 6.mp3" autoplay preload="auto"></audio>
    <div class="container narasi-wrap">
        <div class="narasi-flex">
            <div class="narasi-figure"><img src="/images/wanita.png" alt="Karakter Perempuan"></div>
            <div class="narasi-cloud">
                <h1 class="narasi-title">Menghargai Diri Sendiri</h1>
                <div class="narasi-text" style="text-align: justify;"><p>Setiap orang itu unik dan istimewa, termasuk kamu! Menghargai diri sendiri adalah tentang mengenali nilai dirimu dan memperlakukan diri sendiri dengan baik. Kalian mungkin bertanya-tanya, mengapa menghargai diri sendiri itu penting? dan bagaimana caranya? Mari kita bersama sama mencari tahu cara untuk menghargai diri sendiri!</p></div>
                <div class="narasi-actions">
                    <a class="btn btn-primary" href="tema6.php">Mulai</a>
                </div>
            </div>
        </div>
    </div>
    <script>document.addEventListener('DOMContentLoaded',function(){var a=document.getElementById('narasiVoice');if(a){var p=a.play();if(p&&typeof p.then==='function'){p.catch(function(){/* */});}}});</script>
</body>
</html>