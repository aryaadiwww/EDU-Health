<?php
// Tema 2 Kartu 2B
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tema 2 - Kartu 2B</title>
    <link rel="stylesheet" href="../../style.css?v=1.3" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body class="quiz-page">
    <?php include '../../includes/music.php'; ?>
    <a class="back-floating fixed-back" href="tema2.php" title="Kembali ke daftar tema"><i class="fas fa-arrow-left"></i> Kembali</a>
    <div class="container quiz-flex">
        <div class="quiz-img-wrap">
            <img src="../../images/cowok1.png" alt="Cowok" class="quiz-img-besar" />
        </div>
        <div class="quiz-main">
            <div class="header">
                <h1>Tema 2 - Kartu 2B</h1>
            </div>
            <form id="quizForm" data-next="pembahasan-2B.php" class="content">
                <div class="quartet-card quiz-kartu theme-pink">
                    <div class="quartet-card-header"><div class="quartet-card-title">Soal 1</div></div>
                    <div class="quartet-card-body">
                        <label for="q1">Bagaimana perasaanmu saat bahumu mulai terlihat lebih lebar? Apakah kamu merasa lebih kuat atau lebih percaya diri?</label>
                        <textarea id="q1" name="q1" placeholder="Tulis jawaban..." required></textarea>
                        <div class="validation-msg" id="q1-msg"></div>
                    </div>
                </div>
                <div class="quartet-card quiz-card theme-pink">
                    <div class="quartet-card-header"><div class="quartet-card-title">Soal 2</div></div>
                    <div class="quartet-card-body">
                        <label for="q2">Bagaimana kamu menjelaskan kepada teman bahwa setiap orang tumbuh dengan cara yang berbeda dan tidak perlu merasa tertekan?</label>
                        <textarea id="q2" name="q2" placeholder="Tulis jawaban..." required></textarea>
                        <div class="validation-msg" id="q2-msg"></div>
                    </div>
                </div>
                <div class="quartet-card quiz-card theme-pink">
                    <div class="quartet-card-header"><div class="quartet-card-title">Soal 3</div></div>
                    <div class="quartet-card-body">
                        <label for="q3">Apa komentar dari teman-temanmu terhadap bahumu yang melebar? dan bagaimana kamu menanggapi komentar dari teman-temanmu?</label>
                        <textarea id="q3" name="q3" placeholder="Tulis jawaban..." required></textarea>
                        <div class="validation-msg" id="q3-msg"></div>
                    </div>
                </div>
                <div class="kirim-wrap">
                    <button type="submit" class="btn btn-primary" id="submitBtn">Kirim Jawaban</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Submit handling migrated to /includes/save_answers.js -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const textareas = document.querySelectorAll('#quizForm textarea');
            const submitBtn = document.getElementById('submitBtn');

            function validateTextarea(textarea) {
                const value = textarea.value.trim();
                const msgDiv = document.getElementById(textarea.id + '-msg');
                const words = value.split(/\s+/).filter(word => word.length > 0);
                const isValid = value.length >= 2 && words.length >= 1;
                if (!isValid) {
                    msgDiv.textContent = 'Jawaban harus minimal 1 kata dan 2 karakter.';
                    msgDiv.style.color = 'red';
                } else {
                    msgDiv.textContent = '';
                }
                return isValid;
            }

            textareas.forEach(textarea => {
                textarea.addEventListener('input', function() {
                    validateTextarea(this);
                    checkAllValid();
                });
            });

            function checkAllValid() {
                let allValid = true;
                textareas.forEach(textarea => {
                    if (!validateTextarea(textarea)) {
                        allValid = false;
                    }
                });
                submitBtn.disabled = !allValid;
            }

            // Initial check
            checkAllValid();
        });
    </script>
</body>
