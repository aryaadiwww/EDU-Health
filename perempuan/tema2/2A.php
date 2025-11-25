<?php
// Tema 2 Kartu 2A
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tema 2 - Kartu 2A</title>
    <link rel="stylesheet" href="/EDU-Health/style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body class="quiz-page">
    <?php include '../../includes/music.php'; ?>
    <a class="back-floating fixed-back" href="tema2.php" title="Kembali ke daftar tema"><i class="fas fa-arrow-left"></i> Kembali</a>
    <div class="container quiz-flex">
        <div class="quiz-img-wrap">
            <img src="../../images/cewek2.png" alt="Perempuan" class="quiz-img-besar" />
        </div>
        <div class="quiz-main">
            <div class="header">
                <h1>Tema 2 - Kartu 2A</h1>
            </div>
            <form id="quizForm" data-next="tema2.php" class="content">
                <div class="quartet-card quiz-kartu theme-pink">
                    <div class="quartet-card-header"><div class="quartet-card-title">Soal 1</div></div>
                    <div class="quartet-card-body">
                        <label for="q1">Apa yang kamu tahu tentang menstruasi? Bagaimana perasaanmu saat mengalaminya?</label>
                        <textarea id="q1" name="q1" placeholder="Tulis jawaban..." required></textarea>
                    </div>
                </div>
                <div class="quartet-card quiz-card theme-pink">
                    <div class="quartet-card-header"><div class="quartet-card-title">Soal 2</div></div>
                    <div class="quartet-card-body">
                        <label for="q2">Apa yang bisa kamu lakukan supaya merasa lebih nyaman dan percaya diri saat menstruasi?</label>
                        <textarea id="q2" name="q2" placeholder="Tulis jawaban..." required></textarea>
                    </div>
                </div>
                <div class="quartet-card quiz-card theme-pink">
                    <div class="quartet-card-header"><div class="quartet-card-title">Soal 3</div></div>
                    <div class="quartet-card-body">
                        <label for="q3">Bagaimana kamu menjaga kebersihan diri saat menstruasi? Apakah itu membuatmu merasa lebih baik?</label>
                        <textarea id="q3" name="q3" placeholder="Tulis jawaban..." required></textarea>
                    </div>
                </div>
                <div class="kirim-wrap">
                    <button type="submit" class="btn btn-primary" id="submitBtn">Kirim Jawaban</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Submit handling migrated to /includes/save_answers.js which is included via includes/music.php -->
</body>
