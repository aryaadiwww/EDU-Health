<?php ?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pembahasan - Tema 6 Kartu A</title>
    <link rel="stylesheet" href="../../style.css?v=1.3" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        /* Scoped Next button for pembahasan pages */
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
    <a class="next-floating" href="tema6.php">Next <i class="fas fa-arrow-right"></i></a>
    <div class="container narasi-wrap">
        <div class="narasi-flex">
                <audio id="voiceAudio" src="/perempuan/voice/pembahasan/Tema%206/6A.mp3" preload="auto" autoplay></audio>
            <div class="narasi-figure"><img src="/images/wanita.png" alt="Karakter Perempuan"></div>
            <div class="narasi-cloud">
                <h1 class="narasi-title">Pembahasan</h1>
                <div class="narasi-text" style="text-align: justify;">
                    <p>Merasa bangga pada diri sendiri adalah kunci untuk membangun kepercayaan diri! Setiap orang itu unik dan memiliki bakat masing-masing yang perlu dirayakan. Cobalah kenali apa yang membuatmu istimewa, seperti hobi yang kamu suka atau sifat baik yang kamu miliki. Ini bisa meningkatkan rasa percaya dirimu dan membuatmu lebih bahagia.</p>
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
