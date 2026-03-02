<?php ?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pembahasan - Tema 1 Kartu C (Laki-laki)</title>
    <link rel="stylesheet" href="../../style.css?v=1.3" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        /* Keep only next-floating here; layout rules moved to global style.css */
        .next-floating { position: fixed; top: 20px; right: 20px; z-index: 1100; background: linear-gradient(135deg,#4AA3FF,#6EC8FF); color: #fff; padding: 10px 14px; border-radius: 50px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 8px 20px rgba(0,0,0,0.18); font-weight: 700; }
        .next-floating:hover { transform: translateY(-2px); }
        @media (max-width:520px){ .next-floating{top:14px;right:12px;padding:8px 12px;font-size:0.95rem} }
    </style>
</head>
<body class="themes-page">
    <?php include '../../includes/music.php'; ?>
    <audio id="voiceAudio" src="/laki-laki/voice/pembahasan/Tema%201/1C.mp3" preload="auto" autoplay></audio>
    <a class="next-floating" href="tema1.php">Next <i class="fas fa-arrow-right"></i></a>
    <div class="container narasi-wrap">
        <div class="narasi-figure"><img src="/images/pria.png" alt="Karakter Laki-laki"></div>
        <div class="narasi-cloud">
            <h1 class="narasi-title">Pembahasan</h1>
            <div class="narasi-text" style="text-align: justify;">
                <p>Saat kamu mulai memasuki pubertas, tubuhmu mulai memproduksi hormon yang menyebabkan munculnya rambut di beberapa bagian, seperti ketiak dan sekitar kemaluan. Ini adalah hal yang normal dan terjadi pada semua orang! Rambut-rambut ini membantu melindungi kulit di area tersebut. Jika kamu merasa tidak nyaman, cobalah untuk menjaga kebersihan dengan mandi secara teratur dan menggunakan sabun yang lembut. Jika kamu ingin tahu lebih banyak tentang cara merawat rambut ini, jangan ragu untuk berbicara dengan orang tuamu atau orang dewasa yang kamu percayai. Ingat ya, semua perubahan saat pubertas itu wajar, jadi tidak perlu merasa malu!</p>
            </div>
        </div>
    </div>
    <script>
        (function(){
            var a = document.getElementById('voiceAudio');
            if(!a) return;
            document.addEventListener('DOMContentLoaded', function(){
                a.play().catch(function(){ /* autoplay blocked; no fallback */ });
            });
        })();
    </script>
</body>
</html>