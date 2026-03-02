<?php ?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pembahasan - Tema 3 Kartu D</title>
    <link rel="stylesheet" href="../../style.css?v=1.3" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        /* Scoped Next button for this pembahasan page (sama seperti tema1) */
        #next-button{
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1100;
            background: linear-gradient(135deg, #EA78B0, #df5598);
            color: #fff;
            padding: 10px 14px;
            border-radius: 24px;
            text-decoration: none;
            font-weight: 800;
            box-shadow: 0 6px 16px rgba(0,0,0,0.18);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: 'Fredoka One', cursive;
        }
        #next-button i{font-size:0.95rem}
        #next-button:hover{transform:translateY(-3px);box-shadow:0 10px 22px rgba(0,0,0,0.22)}
        @media (max-width:520px){#next-button{top:14px;right:12px;padding:8px 12px;font-size:0.95rem}}
    </style>
</head>
<body class="themes-page">
    <?php include '../../includes/music.php'; ?>
        <audio id="voiceAudio" src="/perempuan/voice/pembahasan/Tema%203/3D.mp3" preload="auto" autoplay></audio>
        <a id="next-button" href="/gender-perempuan.php">Next <i class="fa fa-arrow-right"></i></a>
    <div class="container narasi-wrap">
        <div class="narasi-flex">
            <div class="narasi-figure"><img src="/images/wanita.png" alt="Karakter Perempuan"></div>
            <div class="narasi-cloud">
                <h1 class="narasi-title">Pembahasan</h1>
                <div class="narasi-text" style="text-align: justify;">
                    <p>Saat menstruasi, penting untuk beristirahat karena tubuh kita mengalami beberapa perubahan. Istirahat bisa membantu mengurangi rasa tidak nyaman, seperti kram perut dan kelelahan. Jika kamu merasa nyeri yang berlebihan sampai mengganggu aktivitas, jangan ragu untuk menemui dokter ya! Makan makanan sehat juga sangat penting selama menstruasi. Cobalah mengonsumsi sayuran, buah-buahan, dan makanan yang kaya akan zat besi, seperti daging dan kacang. Ini akan membantu kita menjaga energi dan kesehatan! Jangan lupa untuk berolahraga secara teratur, tapi tidak berlebihan ya. Dan yang tak kalah penting, pastikan untuk minum air putih yang cukup sepanjang hari agar kita tidak dehidrasi!</p>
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
