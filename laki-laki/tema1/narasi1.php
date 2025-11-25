<?php ?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Narasi Tema 1</title>
    <link rel="stylesheet" href="/EDU-Health/style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        .narasi-wrap { padding:60px 16px; }
        .narasi-flex { display:flex; align-items:center; justify-content:center; gap:28px; max-width:1100px; margin:0 auto; }
        .narasi-figure { flex:0 0 300px; display:flex; align-items:center; justify-content:center; }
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
    <audio id="narasiVoice" src="../voice/Tema 1.mp3" autoplay preload="auto"></audio>
    <div class="container narasi-wrap">
        <div class="narasi-flex">
            <div class="narasi-figure"><img src="/EDU-Health/images/pria.png" alt="Karakter Laki-laki"></div>
            <div class="narasi-cloud">
                <h1 class="narasi-title">Ciri Pubertas Secara Umum</h1>
                    <div class="narasi-text"><p>Pubertas adalah tahap perkembangan kita saat menjelang remaja. Di sini, tubuh kita mulai mengalami banyak perubahan. Ada perubahan fisik, perasaan, dan cara kita berperilaku. Usia saat pubertas berbeda antara laki-laki dan perempuan. Biasanya, perempuan mulai pubertas lebih cepat, yaitu antara usia 10 hingga 15 tahun. Sementara itu, laki-laki mulai pubertas antara usia 12 hingga 16 tahun. Dengan semua perubahan ini, mungkin kamu bertanya-tanya: Apa yang harus aku lakukan dengan perubahan fisikku? Mari kita cari tahu bersama-sama tentang ciri-ciri pubertas dan bagaimana cara kita dapat menghadapinya dengan baik.</p></div>                <div class="narasi-actions">
                    <a class="btn btn-primary" href="tema1.php">Mulai</a>
                </div>
            </div>
        </div>
    </div>
    <script>document.addEventListener('DOMContentLoaded',function(){var a=document.getElementById('narasiVoice');if(a){var p=a.play();if(p&&typeof p.then==='function'){p.catch(function(){/* */});}}});</script>
</body>
</html>