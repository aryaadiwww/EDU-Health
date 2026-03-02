<?php ?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pembahasan - Tema 6 Kartu C (Laki-laki)</title>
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
    <audio id="voiceAudio" src="/laki-laki/voice/pembahasan/Tema%206/6C.mp3" preload="auto" autoplay></audio>
    <a class="next-floating" href="tema6.php">Next <i class="fas fa-arrow-right"></i></a>
    <div class="container narasi-wrap">
        <div class="narasi-figure"><img src="/images/pria.png" alt="Karakter Laki-laki"></div>
        <div class="narasi-cloud">
            <h1 class="narasi-title">Pembahasan</h1>
            <div class="narasi-text" style="text-align: justify;">
                <p>Setiap orang memiliki latar belakang dan pandangan yang berbeda-beda. Kita harus menghargai perbedaan ini karena bisa membantu kita belajar banyak hal baru! Keberagaman membuat dunia kita jadi lebih menarik. Cobalah untuk terbuka dan menghormati orang lain, meskipun mereka berbeda dari kamu. Dengan cara ini, kita bisa menjadi lebih toleran dan menerima orang lain. Ajak temanmu untuk menghormati budaya dan tradisi teman-teman yang berbeda. Dan ingat, kita tidak boleh menghakimi orang hanya berdasarkan apa yang kita dengar atau lihat.</p>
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
