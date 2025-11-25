<?php
// Include ini menambahkan elemen audio + tombol kontrol musik floating
?>
<!-- Audio Element untuk Musik Latar -->
<audio id="bgMusic" loop preload="auto">
    <source src="/EDU-Health/guruku.mp3" type="audio/mpeg">
    Your browser does not support the audio element.
</audio>

<!-- Floating Music Controls -->
<div class="music-controls">
    <button class="music-btn" id="playMusicBtn" title="Play Musik">
        <i class="fas fa-play"></i>
    </button>
    <button class="music-btn" id="pauseMusicBtn" title="Pause Musik" style="display: none;">
        <i class="fas fa-pause"></i>
    </button>
</div>
<!-- Pastikan script.js ada di root; menggunakan path absolut agar bekerja dari subfolder manapun -->
<script src="/EDU-Health/script.js"></script>
<!-- Script untuk menyimpan jawaban (jika ada form quiz pada halaman) -->
<script src="/EDU-Health/includes/save_answers.js"></script>
