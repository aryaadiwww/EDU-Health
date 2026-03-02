<?php
// Tema 7 Kartu 7D
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tema 7 - Kartu 7D</title>
    <link rel="stylesheet" href="../../style.css?v=1.3" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

</head>
<body class="quiz-page">
    <?php include '../../includes/music.php'; ?>
    <a class="back-floating fixed-back" href="tema7.php" title="Kembali ke daftar tema"><i class="fas fa-arrow-left"></i> Kembali</a>
    <div class="container quiz-flex">
        <div class="quiz-img-wrap">
            <img src="../../images/cewek2.png" alt="Perempuan" class="quiz-img-besar" />
        </div>
        <div class="quiz-main">
            <div class="header">
                <h1>Tema 7 - Kartu 7D</h1>
            </div>
            <form id="quizForm" data-next="pembahasan-7D.php" class="content">
                <div class="quartet-card quiz-kartu theme-pink">
                    <div class="quartet-card-header"><div class="quartet-card-title">Soal 1</div></div>
                    <div class="quartet-card-body">
                        <label for="q1">Apa yang kamu lakukan untuk memastikan informasi di internet itu benar?</label>
                        <textarea id="q1" name="q1" placeholder="Tulis jawaban..." required></textarea>
                        <div class="validation-msg" id="q1-msg"></div>
                    </div>
                </div>
                <div class="quartet-card quiz-card theme-pink">
                    <div class="quartet-card-header"><div class="quartet-card-title">Soal 2</div></div>
                    <div class="quartet-card-body">
                        <label for="q2">Bagaimana perasaanmu ketika tahu bahwa ada informasi di internet yang tidak benar?</label>
                        <textarea id="q2" name="q2" placeholder="Tulis jawaban..." required></textarea>
                        <div class="validation-msg" id="q2-msg"></div>
                    </div>
                </div>
                <div class="quartet-card quiz-card theme-pink">
                    <div class="quartet-card-header"><div class="quartet-card-title">Soal 3</div></div>
                    <div class="quartet-card-body">
                        <label for="q3">Apa yang bisa kamu lakukan untuk mengingatkan teman agar lebih hati-hati dalam menerima informasi?</label>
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
            function validateTextarea(value) {
                const trimmed = value.trim();
                const words = trimmed.split(/\s+/).filter(word => word.length > 0);
                return trimmed.length >= 2 && words.length >= 1;
            }

            function updateValidationMessage(textareaId, isValid) {
                const msgDiv = document.getElementById(textareaId + '-msg');
                if (!isValid) {
                    msgDiv.textContent = 'Jawaban harus minimal 1 kata dan 2 karakter.';
                    msgDiv.style.color = 'red';
                } else {
                    msgDiv.textContent = '';
                }
            }

            function checkAllValid() {
                const q1Valid = validateTextarea(document.getElementById('q1').value);
                const q2Valid = validateTextarea(document.getElementById('q2').value);
                const q3Valid = validateTextarea(document.getElementById('q3').value);
                const submitBtn = document.getElementById('submitBtn');
                submitBtn.disabled = !(q1Valid && q2Valid && q3Valid);
            }

            document.getElementById('q1').addEventListener('input', function() {
                const isValid = validateTextarea(this.value);
                updateValidationMessage('q1', isValid);
                checkAllValid();
            });

            document.getElementById('q2').addEventListener('input', function() {
                const isValid = validateTextarea(this.value);
                updateValidationMessage('q2', isValid);
                checkAllValid();
            });

            document.getElementById('q3').addEventListener('input', function() {
                const isValid = validateTextarea(this.value);
                updateValidationMessage('q3', isValid);
                checkAllValid();
            });

            // Initial check
            checkAllValid();
        });
    </script>
</body>
</html>