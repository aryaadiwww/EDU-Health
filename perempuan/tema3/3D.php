<?php
// Tema 3 Kartu 3D
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tema 3 - Kartu 3D</title>
    <link rel="stylesheet" href="../../style.css?v=1.3" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body class="quiz-page">
    <?php include '../../includes/music.php'; ?>
    <a class="back-floating fixed-back" href="tema3.php" title="Kembali ke daftar tema"><i class="fas fa-arrow-left"></i> Kembali</a>
    <div class="container quiz-flex">
        <div class="quiz-img-wrap">
            <img src="../../images/cewek2.png" alt="Perempuan" class="quiz-img-besar" />
        </div>
        <div class="quiz-main">
            <div class="header">
                <h1>Tema 3 - Kartu 3D</h1>
            </div>
            <form id="quizForm" data-next="/perempuan/tema3/pembahasan-3D.php" class="content">
                <div class="quartet-card quiz-kartu theme-pink">
                    <div class="quartet-card-header"><div class="quartet-card-title">Soal 1</div></div>
                    <div class="quartet-card-body">
                        <label for="q1">Apa pendapatmu tentang pentingnya istirahat saat menstruasi? Apakah kamu merasa istirahat bisa membantu mengurangi rasa tidak nyaman?</label>
                        <textarea id="q1" name="q1" placeholder="Tulis jawaban..." required></textarea>
                        <div class="validation-msg" id="q1-msg"></div>
                    </div>
                </div>
                <div class="quartet-card quiz-card theme-pink">
                    <div class="quartet-card-header"><div class="quartet-card-title">Soal 2</div></div>
                    <div class="quartet-card-body">
                        <label for="q2">Makanan sehat apa yang biasanya kamu konsumsi saat menstruasi untuk mendukung kesehatan tubuhmu? Bagaimana kamu menjelaskan manfaat makanan sehat kepada teman-temanmu yang mungkin belum menyadarinya?</label>
                        <textarea id="q2" name="q2" placeholder="Tulis jawaban..." required></textarea>
                        <div class="validation-msg" id="q2-msg"></div>
                    </div>
                </div>
                <div class="quartet-card quiz-card theme-pink">
                    <div class="quartet-card-header"><div class="quartet-card-title">Soal 3</div></div>
                    <div class="quartet-card-body">
                        <label for="q3">Apa jenis olahraga yang kamu lakukan saat menstruasi, Bagaimana perasaanmu setelah berolahraga di masa menstruasi?</label>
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
    </script>
</body>
</html>