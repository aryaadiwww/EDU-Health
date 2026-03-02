<?php
// pilih-gender.php: Halaman pilihan jenis kelamin
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pilih Jenis Kelamin - EDU Health</title>
	    <link rel="stylesheet" href="style.css?v=1.3" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:opsz,wght@6..12,300;6..12,400;6..12,600;6..12,700;6..12,800;6..12,900&family=Fredoka:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <!-- Styles moved to style.css under body.pilih-gender namespace to avoid duplicate backgrounds -->
</head>
<body class="pilih-gender">
    <div class="container">
        <div class="header">
            <h1>Pilih Jenis Kelamin</h1>
            <p>Silakan pilih untuk melanjutkan ke materi yang sesuai!</p>
        </div>
        
        <div class="gender-choices">
            <!-- Kartu Laki-laki bergaya quartet -->
            <div class="gender-card quartet-card theme-blue">
                <div class="quartet-card-header">
                    <span class="quartet-card-title">Laki-laki</span>
                </div>
                <div class="quartet-card-body">
                    <div class="gender-icon">
                        <img src="images/pria.png" alt="Laki-laki" loading="lazy" />
                    </div>
                    <a class="btn" href="user_info.php?gender=laki-laki">Masuk</a>
                </div>
            </div>

            <!-- Kartu Perempuan bergaya quartet -->
            <div class="gender-card quartet-card theme-pink">
                <div class="quartet-card-header">
                    <span class="quartet-card-title">Perempuan</span>
                </div>
                <div class="quartet-card-body">
                    <div class="gender-icon">
                        <img src="images/wanita.png" alt="Perempuan" loading="lazy" />
                    </div>
                    <a class="btn" href="user_info.php?gender=perempuan">Masuk</a>
                </div>
            </div>
        </div>
    </div>
    <script src="script.js?v=1.2"></script>
</body>
</html>
