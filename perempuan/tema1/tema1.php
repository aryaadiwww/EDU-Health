<?php
// Tema 1: placeholder (salinan dari Tema 1, disesuaikan)
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tema 1</title>
    <link rel="stylesheet" href="/style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
    /* Page background */
    body { background: linear-gradient(120deg, #0f172a 0%, #1f2937 50%, #111827 100%); min-height: 100vh; margin:0; font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; }

    /* Layout (image removed) */
    .quiz-flex { display: flex; flex-direction: column; align-items: center; gap: 32px; justify-content: flex-start; padding: 48px 18px; box-sizing: border-box; }
    .quiz-img-wrap { display: none; }
    .quiz-main { width: 100%; max-width: 960px; margin: 0 auto; min-width: 0; text-align: center; }

    /* Kartu grid (responsive & precise) */
    /* Kartu grid (responsive & precise) - gunakan ukuran tetap agar membungkus seperti halaman gender */
    .card-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(var(--theme-card-size), var(--theme-card-size))); gap: 20px; width: 100%; max-width: 960px; margin: 18px auto 48px; box-sizing: border-box; align-items: stretch; justify-items: center; justify-content: center; }

        .card-link { text-decoration: none; color: inherit; }
        .quiz-card { background: #fff; border: 2px solid #e6e8ee; border-radius: 14px; padding: 24px 12px; box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06); transition: transform .18s ease, box-shadow .18s ease; display:flex; flex-direction:column; align-items:center; justify-content:center; min-height:160px; cursor:pointer; width:var(--theme-card-size); height:var(--theme-card-size); color: #222; position:relative; overflow:hidden; }
        .quiz-card:hover { transform: translateY(-6px); box-shadow: 0 18px 40px rgba(15,23,42,0.12); }

        /* Quartet header band absolute */
.quartet-card-header { position: absolute; top: 0; left: 0; right: 0; height: 56px; display: flex; align-items: center; justify-content: center; border-top-left-radius: 14px; border-top-right-radius: 14px; }
.quartet-card-header::after { content: ""; position: absolute; inset: 0; background: rgba(0,0,0,0.28); }
.quartet-card-title { font-weight: 800; font-size: 1.6rem; margin: 0; color: #fff; text-align:center; line-height:1.05; text-shadow: 0 2px 8px rgba(0,0,0,0.35); position: relative; z-index: 1; }
    .card-grid a:nth-child(1) .quartet-card-header { background: linear-gradient(135deg,#ff758c 0%,#ff7eb3 100%); }
    .card-grid a:nth-child(2) .quartet-card-header { background: linear-gradient(135deg,#7de2d1 0%,#4cc9f0 100%); }
    .card-grid a:nth-child(3) .quartet-card-header { background: linear-gradient(135deg,#9b8cff 0%,#7b61ff 100%); }
    .card-grid a:nth-child(4) .quartet-card-header { background: linear-gradient(135deg,#ffd56b 0%,#ff8a5b 100%); }

    .card-link { text-decoration: none; color: inherit; display:block; width:100%; }

    .card-img { display:block; width: 60%; max-width: 160px; height: auto; margin: 12px auto 0; opacity: 1; transform: none; filter: none; object-fit: contain; }

        /* Small helper elements */
        .header h1 { margin:0 0 8px; font-size:1.6rem; color:#fff; text-shadow: 0 1px 6px rgba(0,0,0,0.6); }

        .fixed-back { position: fixed; top: 24px; left: 18px; z-index: 1001; background: var(--purple, #9376a3); color: #fff; border-radius: 50px; padding: 10px 22px 10px 16px; font-size: 1.1rem; font-family: 'Fredoka One', cursive; box-shadow: 0 4px 12px rgba(0,0,0,0.13); text-decoration: none; display: flex; align-items: center; gap: 8px; transition: background 0.2s; }
        .fixed-back:hover { background: var(--pink, #EA78B0); }

        @media (max-width: 900px) {
            .quiz-flex { flex-direction: column; align-items: center; gap: 18px; padding: 28px 12px; }
            .quiz-img-wrap { max-width: 160px; }
            .quiz-img-besar { max-width: 160px; }
        }

        @media (max-width: 420px) {
            .card-grid { gap: 12px; }
        }
    </style>
</head>
<body>
    <?php include '../../includes/music.php'; ?>
    <a class="back-floating fixed-back" href="../../gender-perempuan.php" title="Kembali ke daftar tema"><i class="fas fa-arrow-left"></i> Kembali</a>
    <div class="container quiz-flex">
        <!-- hero image removed to center content -->
        <div class="quiz-main">
            <div class="header">
                <h1>Tema 1</h1>
            </div>

            <div class="content">
                <div class="card-grid">
                    <a href="1A.php" class="card-link" aria-label="Mulai Soal 1A">
                        <div class="quiz-card">
                            <div class="quartet-card-header"><div class="quartet-card-title">Kartu 1A</div></div>
                            <!-- description removed to keep only title -->
                            <img class="card-img" src="../../images/tema1/1a.png" alt="" loading="lazy">
                        </div>
                    </a>
                    <a href="1B.php" class="card-link" aria-label="Mulai Soal 1B">
                        <div class="quiz-card">
                            <div class="quartet-card-header"><div class="quartet-card-title">Kartu 1B</div></div>
                            <!-- description removed to keep only title -->
                            <img class="card-img" src="../../images/tema1/1b.png" alt="" loading="lazy">
                        </div>
                    </a>
                    <a href="1C.php" class="card-link" aria-label="Mulai Soal 1C">
                        <div class="quiz-card">
                            <div class="quartet-card-header"><div class="quartet-card-title">Kartu 1C</div></div>
                            <!-- description removed to keep only title -->
                            <img class="card-img" src="../../images/tema1/1c.png" alt="" loading="lazy">
                        </div>
                    </a>
                    <a href="1D.php" class="card-link" aria-label="Mulai Soal 1D">
                        <div class="quiz-card">
                            <div class="quartet-card-header"><div class="quartet-card-title">Kartu 1D</div></div>
                            <!-- description removed to keep only title -->
                            <img class="card-img" src="../../images/tema1/1d.png" alt="" loading="lazy">
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Submit handling migrated to /includes/save_answers.js which is included via includes/music.php -->
</body>
</html>