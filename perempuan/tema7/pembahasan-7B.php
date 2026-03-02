<?php ?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pembahasan - Tema 7 Kartu B</title>
    <link rel="stylesheet" href="../../style.css?v=1.3" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        .next-floating { position: fixed; top: 20px; right: 20px; z-index: 1100; background: linear-gradient(135deg,#EA78B0,#df5598); color: #fff; padding: 10px 14px; border-radius: 50px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 8px 20px rgba(0,0,0,0.18); font-weight: 700; }
        .next-floating:hover { transform: translateY(-2px); }
    </style>
</head>
<body class="themes-page">
    <?php include '../../includes/music.php'; ?>
    <audio id="voiceAudio" src="/perempuan/voice/pembahasan/Tema%207/7B.mp3" preload="auto" autoplay></audio>
    <a class="next-floating" href="tema7.php">Next <i class="fas fa-arrow-right"></i></a>
    <div class="container narasi-wrap">
        <div class="narasi-flex">
            <div class="narasi-figure"><img src="/images/wanita.png" alt="Karakter Perempuan"></div>
            <div class="narasi-cloud">
                <h1 class="narasi-title">Pembahasan</h1>
                <div class="narasi-text" style="text-align: justify;">
                    <p>Orang yang tidak kamu kenal adalah orang yang belum tentu baik, baik di dunia nyata maupun di dunia online, termasuk yang menghubungimu melalui pesan atau media sosial. Penting untuk selalu berhati-hati! Beberapa orang mungkin berpura-pura baik, tetapi sebenarnya punya niat yang tidak baik. Jadi, jangan pernah berbagi informasi pribadimu dengan orang yang tidak kamu kenal. Jika kamu merasa tidak nyaman atau curiga terhadap seseorang, segera bicarakan dengan orang tua atau gurumu.</p>
                </div>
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
