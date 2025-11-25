<?php ?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Narasi Tema 3</title>
    <link rel="stylesheet" href="/EDU-Health/style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        .narasi-wrap { padding:60px 16px; }
        .narasi-flex { display:flex; align-items:center; justify-content:center; gap:28px; max-width:1100px; margin:0 auto; }
        .narasi-figure { flex:0 0 240px; display:flex; align-items:center; justify-content:center; }
        .narasi-figure img { width:100%; max-width:240px; height:auto; filter: drop-shadow(0 10px 24px rgba(0,0,0,0.25)); }
        .narasi-cloud { flex:1; background:#fff; border:2px solid #e6e8ee; border-radius:20px; padding:28px; box-shadow:0 8px 20px rgba(15,23,42,0.06); min-height:220px; display:flex; flex-direction:column; gap:18px; }
        .narasi-title { margin:0; font-size:1.8rem; }
        .narasi-text { min-height:120px; font-size:1.1rem; text-align:left; }
        .narasi-actions { display:flex; gap:12px; align-items:center; }
        @media (max-width: 860px) { .narasi-flex { flex-direction:column; text-align:center; } .narasi-cloud { width:100%; } .narasi-figure { flex:0 0 auto; }
        }
    </style>
</head>
<body class="themes-page">
    <?php include '../../includes/music.php'; ?>
    <a class="back-floating" href="../../gender-laki-laki.php"><i class="fas fa-arrow-left"></i> Kembali</a>
    <audio id="narasiVoice" src="../voice/Tema 3new.mp3" autoplay preload="auto"></audio>
    <div class="container narasi-wrap">
        <div class="narasi-flex">
            <div class="narasi-figure"><img src="/EDU-Health/images/pria.png" alt="Karakter Laki-laki"></div>
            <div class="narasi-cloud">
                <h1 class="narasi-title">Merawat Diri Saat Mimpi Basah</h1>
                <div class="narasi-text"><p>Sebelum kita membahas merawat diri saat mimpi basah, penting untuk memahami personal hygiene atau kebersihan pribadi terlebih dahulu. Kebersihan pribadi sangat penting untuk menjaga dan mencegah penyakit. Kebersihan pribadi mencakup Mandi secara teratur, Menggosok gigi setidaknya dua kali sehari, Mencuci tangan sebelum makan, Mencuci tangan setelah menggunakan toilet, Menjaga kebersihan kuku dan masih banyak lagi. Ketika mimpi basah datang, menjaga kebersihan menjadi lebih penting lagi. Selama mimpi basah tubuh kita mengalami banyak perubahan, dan kita perlu merawat diri dengan baik. Nah maka dari itu mari kita belajar bersama tentang cara-cara merawat diri saat mimpi basah agar tetap nyaman dan sehat!</p></div>
                <div class="narasi-actions">
                    <a class="btn btn-primary" href="tema3.php">Mulai</a>
                </div>
            </div>
        </div>
    </div>
    <script>document.addEventListener('DOMContentLoaded',function(){var a=document.getElementById('narasiVoice');if(a){var p=a.play();if(p&&typeof p.then==='function'){p.catch(function(){/* */});}}});</script>
</body>
</html>