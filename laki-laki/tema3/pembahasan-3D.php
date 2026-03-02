<?php ?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pembahasan - Tema 3 Kartu D (Laki-laki)</title>
    <link rel="stylesheet" href="../../style.css?v=1.3" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        .next-floating { position: fixed; top: 20px; right: 20px; z-index: 1100; background: linear-gradient(135deg,#4AA3FF,#6EC8FF); color: #fff; padding: 10px 14px; border-radius: 50px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 8px 20px rgba(0,0,0,0.18); font-weight: 700; }
        .next-floating:hover { transform: translateY(-2px); }
        .narasi-wrap { display:flex; gap:18px; align-items:flex-start; max-width:1100px; margin: 28px auto; padding: 18px; }
        .narasi-figure { flex: 0 0 140px; display:flex; align-items:flex-start; }
        .narasi-figure img { width:120px; max-width:none; height:auto; border-radius:12px; }
        .narasi-cloud { background: var(--quartet-bg); border-radius:18px; padding:18px; box-shadow:0 8px 18px rgba(0,0,0,0.12); flex:1; }
        @media (max-width:560px){ .narasi-wrap{flex-direction:row; overflow-x:auto;} .narasi-figure{flex:0 0 96px;} .narasi-figure img{width:80px;} }
        .narasi-title { font-family: 'Fredoka One', cursive; font-size:1.6rem; margin-bottom:8px; }
        .narasi-text p { font-size:1rem; line-height:1.6; color:#222; }
    </style>
</head>
<body class="themes-page">
    <?php include '../../includes/music.php'; ?>
    <audio id="voiceAudio" src="/laki-laki/voice/pembahasan/Tema%203/3D.mp3" preload="auto" autoplay></audio>
    <a class="next-floating" href="/gender-laki-laki.php">Next <i class="fas fa-arrow-right"></i></a>
    <div class="container narasi-wrap">
        <div class="narasi-figure"><img src="/images/pria.png" alt="Karakter Laki-laki"></div>
        <div class="narasi-cloud">
            <h1 class="narasi-title">Pembahasan</h1>
            <div class="narasi-text" style="text-align: justify;">
                <p>Memakai pakaian dalam yang bersih sangat penting untuk menjaga kebersihan dan kenyamanan tubuh kita, terutama setelah mimpi basah. Selain itu, memakai pakaian dalam yang tepat bisa membuat kita merasa lebih percaya diri. Pilihlah pakaian dalam dari bahan yang nyaman dan bisa menyerap keringat, supaya kita tetap merasa segar. Hindari pakaian dalam yang terlalu ketat agar peredaran udara lancar.</p>
                </div>
            </div>
        </div>
        <!-- end narasi-wrap -->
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