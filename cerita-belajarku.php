<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cerita Belajarku</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --light-green: #B7CB95;
            --green: #9cb07a;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, var(--light-green) 0%, var(--green) 100%);
            min-height: 100vh;
            color: #333;
        }
        .container {
            width: 100%;
            margin: 0;
            padding: 20px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 0;
            box-shadow: none;
            min-height: calc(100vh - 40px);
            box-sizing: border-box;
        }
        .back-btn {
            background: linear-gradient(45deg, var(--light-green), var(--green));
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 18px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(183, 203, 149, 0.3);
            margin-bottom: 10px;
        }
        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(183, 203, 149, 0.4);
        }
        .header-section {
            width: 100%;
            padding: 40px;
            background: rgba(255, 255, 255, 0.5);
            box-sizing: border-box;
        }
        h1 {
            color: #4a4a4a;
            text-align: center;
            margin-bottom: 30px;
            font-size: 2em;
            background: linear-gradient(45deg, #419666ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .question {
            margin-bottom: 25px;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            border-left: 5px solid #667eea;
            transition: transform 0.2s ease;
        }
        .question:hover {
            transform: translateY(-2px);
        }
        label {
            font-weight: bold;
            color: #555;
            margin-bottom: 10px;
            display: block;
        }
        textarea {
            width: 100%;
            height: 120px;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-family: inherit;
            font-size: 16px;
            resize: vertical;
            transition: border-color 0.3s ease;
            box-sizing: border-box;
        }
        textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 10px rgba(102, 126, 234, 0.3);
        }
        button[type="submit"] {
            display: block;
            margin: 30px auto 0;
            padding: 15px 30px;
            background: linear-gradient(45deg, #4ecdc4, #44a08d);
            color: white;
            border: none;
            border-radius: 25px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(78, 205, 196, 0.3);
            margin-top: 2rem;
            margin-bottom: 3rem;
        }
        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(78, 205, 196, 0.4);
        }
        @media (max-width: 768px) {
            .container {
                margin: 20px;
                padding: 15px;
            }
            h1 {
                font-size: 1.5em;
            }
            .question {
                padding: 15px;
            }
            textarea {
                height: 100px;
            }
        }
    </style>
</head>
<body>
    <!-- Audio Element untuk Musik Latar -->
    <audio id="bgMusic" loop preload="auto">
        <source src="guruku.mp3" type="audio/mpeg">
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

    <div class="header-section">
        <a href="#" id="backBtn" class="back-btn"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <div class="container">
        <h1>Setelah kamu mencoba bermain dan belajar dengan Edu-Health QR Kuartet, yuk ceritakan pengalamanmu!</h1>
        <form id="storyForm">
            <div class="question">
                <label for="q1">Apa yang paling kamu suka dari kegiatan belajar dengan menggunakan Media Edu-Healt QR Kuartet?</label>
                <textarea id="q1" name="q1" required></textarea>
            </div>
            <div class="question">
                <label for="q2">Apa hal baru yang kamu pelajari?</label>
                <textarea id="q2" name="q2" required></textarea>
            </div>
            <div class="question">
                <label for="q3">Apakah kamu jadi lebih paham tentang cara menjaga diri dan menghargai tubuhmu sendiri?</label>
                <textarea id="q3" name="q3" required></textarea>
            </div>
            <button type="submit">Kirim Cerita</button>
        </form>
    </div>
    <script src="script.js?v=1.1"></script>
<script>
(function(){
    var form = document.getElementById('storyForm');
    if (!form) return;

    form.addEventListener('submit', function(e){
        e.preventDefault();

        var btn = form.querySelector('button[type="submit"]');
        if (btn) { btn.disabled = true; btn.textContent = 'Menyimpan...'; }

        // Ambil jawaban
        var answers = {
            q1: document.getElementById('q1').value,
            q2: document.getElementById('q2').value,
            q3: document.getElementById('q3').value
        };

        // Ambil cookie user
        function getCookie(name){
            var v = document.cookie.match('(^|;)\\s*' + name + '\\s*=\\s*([^;]+)');
            return v ? decodeURIComponent(v.pop()) : '';
        }

        var gender = getCookie('edu_user_gender') || '';

        // Payload khusus untuk Sheet2
        var payload = {
            type: "cerita",
            name: getCookie('edu_user_name') || '',
            kelas: getCookie('edu_user_kelas') || '',
            gender: gender,
            answers: answers
        };

        // Kirim ke file penyimpanan khusus cerita
        fetch('includes/save_cerita.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        })
        .then(r => r.text())
        .then(() => {
            // Setelah berhasil menyimpan cerita, kembali ke halaman awal
            window.location.href = 'index.html';
        })
        .catch(() => {
            // Jika terjadi error saat menyimpan, tetap kembali ke halaman awal
            window.location.href = 'index.html';
        });
    });
})();
</script>

<!-- Back button behavior: go to previous page if available, otherwise use gender cookie -->
<script>
(function(){
    function getCookie(name){
        var v = document.cookie.match('(^|;)\\s*' + name + '\\s*=\\s*([^;]+)');
        return v ? decodeURIComponent(v.pop()) : '';
    }

    var back = document.getElementById('backBtn');
    if (!back) return;

    back.addEventListener('click', function(e){
        e.preventDefault();

        // If there is a same-origin referrer, prefer history.back()
        try{
            var ref = document.referrer || '';
            if (ref && ref.indexOf(location.origin) === 0){
                history.back();
                return;
            }
        }catch(err){ /* ignore */ }

        // Fallback to gender-based pages
        var gender = getCookie('edu_user_gender') || '';
        if (gender === 'laki-laki'){
            window.location.href = 'gender-laki-laki.php';
            return;
        }
        if (gender === 'perempuan'){
            window.location.href = 'gender-perempuan.php';
            return;
        }

        // Last-resort: if referrer exists, go there; otherwise go to index
        if (document.referrer) window.location.href = document.referrer;
        else window.location.href = 'index.html';
    });
})();
</script>

</body>
</html>