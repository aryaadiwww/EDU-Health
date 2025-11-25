<?php ?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Narasi Tema 8</title>
    <link rel="stylesheet" href="/style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    
</head>
<body class="themes-page">
    <?php include '../../includes/music.php'; ?>
    <a class="back-floating" href="../../gender-perempuan.php"><i class="fas fa-arrow-left"></i> Kembali</a>
    <audio id="narasiVoice" src="../voice/Tema 8.mp3" autoplay preload="auto"></audio>
    <div class="container narasi-wrap">
        <div class="narasi-flex">
            <div class="narasi-figure"><img src="/images/wanita.png" alt="Karakter Perempuan"></div>
            <div class="narasi-cloud">
                <h1 class="narasi-title">Kapan memerlukan bantuan?</h1>
                <div class="narasi-text"><p>Di masa pubertas, kita sering mengalami banyak perubahan yang bisa membingungkan atau mengalami situasi yang tidak nyaman. Kalian mungkin bertanya-tanya, kapan sebaiknya kita mencari bantuan dan siapa orang yang perlu kita cari saat mengalami gangguan? Mari kita cari tahu bersama!</p></div>
                <div class="narasi-actions">
                    <a class="btn btn-primary" href="tema8.php">Mulai</a>
                </div>
            </div>
        </div>
    </div>
    <script>document.addEventListener('DOMContentLoaded',function(){var a=document.getElementById('narasiVoice');if(a){var p=a.play();if(p&&typeof p.then==='function'){p.catch(function(){/* */});}}});</script>
</body>
</html>