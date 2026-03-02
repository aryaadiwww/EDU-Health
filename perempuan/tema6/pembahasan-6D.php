<?php ?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pembahasan - Tema 6 Kartu D</title>
    <link rel="stylesheet" href="../../style.css?v=1.3" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        .next-floating {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1100;
            background: linear-gradient(135deg,#EA78B0,#df5598);
            color: #fff;
            padding: 10px 14px;
            border-radius: 50px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.18);
            font-weight: 700;
        }
        .next-floating:hover { transform: translateY(-2px); }
    </style>
</head>
<body class="themes-page">
    <?php include '../../includes/music.php'; ?>
    <audio id="voiceAudio" src="/perempuan/voice/pembahasan/Tema%206/6D.mp3" preload="auto" autoplay></audio>
    <a class="next-floating" href="/gender-perempuan.php">Next <i class="fas fa-arrow-right"></i></a>
    <div class="container narasi-wrap">
        <div class="narasi-flex">
            <div class="narasi-figure"><img src="/images/wanita.png" alt="Karakter Perempuan"></div>
            <div class="narasi-cloud">
                <h1 class="narasi-title">Pembahasan</h1>
                <div class="narasi-text" style="text-align: justify;">
                    <p>Bersikap baik dan sopan kepada orang lain sangat penting! Ini membuat mereka merasa dihargai dan bisa membuat kita juga lebih bahagia. Tindakan kecil seperti memberikan pujian, senyuman, atau membantu teman bisa memberikan dampak yang besar. Cobalah tunjukkan kebaikan dengan memberi pujian, menawarkan bantuan, dan menghormati orang di sekitarmu. Jika kamu melihat seseorang diperlakukan tidak baik, cobalah untuk membantu mereka.</p>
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
