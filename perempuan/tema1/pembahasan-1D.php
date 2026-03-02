<?php ?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pembahasan - Tema 1 Kartu D</title>
    <link rel="stylesheet" href="../../style.css?v=1.3" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        /* Scoped Next button for this pembahasan page (ke produksi) */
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
        <audio id="voiceAudio" src="/perempuan/voice/pembahasan/Tema%201/1D.mp3" preload="auto" autoplay></audio>
        <a id="next-button" href="/gender-perempuan.php">Next <i class="fa fa-arrow-right"></i></a>
    <div class="container narasi-wrap">
        <div class="narasi-flex">
            <div class="narasi-figure"><img src="/images/wanita.png" alt="Karakter Perempuan"></div>
            <div class="narasi-cloud">
                <h1 class="narasi-title">Pembahasan</h1>
                <div class="narasi-text" style="text-align: justify;">
                    <p>Selama pubertas, kelenjar minyak di kulit kita bisa jadi lebih aktif, yang membuat kulit terasa lebih berminyak. Ini adalah hal yang biasa, tapi kita perlu merawatnya agar tetap bersih dan segar! Mandi secara teratur, terutama setelah berolahraga, sangat penting untuk mencegah bau badan. Pastikan kamu menggunakan sabun yang sesuai dan bersihkan semua area tubuhmu. Jangan lupa juga untuk menggunakan deodorant di ketiak agar tetap segar sepanjang hari! Dengan cara ini, kamu bisa merasa nyaman dan percaya diri!</p>
                </div>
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
