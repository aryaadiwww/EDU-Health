<?php
// perempuan.php: Halaman daftar tema untuk perempuan
$themes = [
    ['title' => 'Tema 1 : Ciri Pubertas secara umum', 'file' => 'perempuan/tema1/narasi1.php'],
    ['title' => 'Tema 2 : Ciri Pubertas pada perempuan', 'file' => 'perempuan/tema2/narasi2.php'],
    ['title' => 'Tema 3 : Merawat Diri Saat mentruasi', 'file' => 'perempuan/tema3/narasi3.php'],
    ['title' => 'Tema 4 : Bagian tubuh yang tidak boleh disentuh orang lain', 'file' => 'perempuan/tema4/narasi4.php'],
    ['title' => 'Tema 5 : Hubungan yang Sehat', 'file' => 'perempuan/tema5/narasi5.php'],
    ['title' => 'Tema 6 : Menghargai Diri Sendiri', 'file' => 'perempuan/tema6/narasi6.php'],
    ['title' => 'Tema 7 : Kemanan secara online', 'file' => 'perempuan/tema7/narasi7.php'],
    ['title' => 'Tema 8 : Kapan memerlukan bantuan?', 'file' => 'perempuan/tema8/narasi8.php'],
];
// Watermark icons per theme (aligned by index); use emoji for lightweight icons.
$images = [
    'images/tema1cewe.png',
    'images/tema2cewe.png',
    'images/tema3cewe.png',
    'images/tema4cewe.png',
    'images/tema5cewe.png',
    'images/tema6cewe.png',
    'images/tema7cewe.png',
    'images/tema8cewe.png',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tema Perempuan - EDU Health</title>
	    <link rel="stylesheet" href="style.css?v=1.3" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:opsz,wght@6..12,300;6..12,400;6..12,600;6..12,700;6..12,800;6..12,900&family=Fredoka:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        /* Typography for themes page: Fredoka for headings/buttons, Nunito for body */
        body.themes-page, body.themes-page-perempuan { font-family: 'Nunito', sans-serif; }
        .themes-page .header h1,
        .themes-page .card h3,
        .themes-page .btn { font-family: 'Fredoka', sans-serif !important; font-weight: 700; }
    </style>
</head>
<body class="themes-page themes-page-perempuan">
    <div class="container" id="laki-themes">
        <div class="header">
            <h1>Pilih Tema</h1>
        </div>
	        <div class="grid">
	            <?php foreach ($themes as $i => $t): ?>
	                <?php $rawTitle = $t['title']; $parts = explode(':', $rawTitle, 2); $desc = isset($parts[1]) ? trim($parts[1]) : $rawTitle; ?>
	                <div class="card">
	                    <a class="card-link" href="<?= htmlspecialchars($t['file']) ?>">
	                        <h3>Tema <?= $i+1 ?></h3>
	                        <div class="card-media">
	                            <img src="<?= htmlspecialchars($images[$i] ?? '') ?>" alt="Tema <?= $i+1 ?>" loading="lazy" />
	                        </div>
	                        <div class="card-desc"><?= htmlspecialchars($desc) ?></div>
	                    </a>
	                </div>
	            <?php endforeach; ?>
	        </div>
	    </div>
	    <script src="script.js?v=1.2"></script>
	</body>
	</html>
