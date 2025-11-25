<?php
// user_info.php - tampilkan form nama & kelas sebelum masuk ke halaman gender
// Jika POST maka simpan ke CSV (data/users.csv), set cookie, lalu redirect ke halaman gender yang dipilih

function safe($v){ return trim(htmlspecialchars($v, ENT_QUOTES)); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? safe($_POST['name']) : '';
    $kelas = isset($_POST['kelas']) ? safe($_POST['kelas']) : '';
    $gender = isset($_POST['gender']) ? safe($_POST['gender']) : '';

    if ($name === '' || $kelas === '' || ($gender !== 'laki-laki' && $gender !== 'perempuan')) {
        $err = 'Silakan isi semua kolom.';
    } else {
        // siapkan folder data
        $dataDir = __DIR__ . DIRECTORY_SEPARATOR . 'data';
        // project root is one level up from this file
        $projectRoot = dirname(__DIR__);
        $dataDir = $projectRoot . DIRECTORY_SEPARATOR . 'data';
        if (!is_dir($dataDir)) mkdir($dataDir, 0755, true);

        $usersFile = $dataDir . DIRECTORY_SEPARATOR . 'users.csv';
        $userId = time() . rand(1000,9999);
        $timestamp = date('c');
        $row = [$userId, $name, $kelas, $gender, $timestamp];

        $isNew = !file_exists($usersFile) || filesize($usersFile) === 0;
        $fp = fopen($usersFile, 'a');
        if ($fp) {
            if ($isNew) fputcsv($fp, ['id','name','kelas','gender','created_at']);
            fputcsv($fp, $row);
            fclose($fp);
        }

        // set cookie agar halaman quiz tahu user yang sedang aktif (7 hari)
        setcookie('edu_user_id', $userId, time()+60*60*24*7, '/');
        setcookie('edu_user_name', $name, time()+60*60*24*7, '/');
        setcookie('edu_user_kelas', $kelas, time()+60*60*24*7, '/');
        setcookie('edu_user_gender', $gender, time()+60*60*24*7, '/');

        // redirect ke halaman gender
        if ($gender === 'laki-laki') {
            header('Location: gender-laki-laki.php');
            exit;
        } else {
            header('Location: gender-perempuan.php');
            exit;
        }
    }
}
// GET: tampilkan form
$gender = isset($_GET['gender']) ? ($_GET['gender'] === 'perempuan' ? 'perempuan' : 'laki-laki') : 'laki-laki';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-masiscale=1">
    <title>Identitas Siswa - EDU-Health</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700;900&family=Fredoka+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Small local overrides to ensure the form is centered and inputs are in one card */
        .center-card {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 16px;
        }
        .center-card .card {
            background: #ffffffcc;
            backdrop-filter: blur(4px);
            padding: 22px 24px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
            max-width: 520px;
            width: 100%;
            text-align: center;
        }
        .center-card .card h2 { margin: 0 0 8px; }
        .center-card .card p { margin: 0 0 18px; color: #333; }
        .form-row { margin-bottom: 12px; text-align: left; }
        .form-row label { display:block; font-weight:700; margin-bottom:6px; }
        .form-row input[type="text"], .form-row input[type="email"], .form-row input[type="tel"]{
            display:block;
            width: calc(100% - 28px);
            max-width: 420px;
            margin: 0 auto;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 15px;
        }
        .kirim-wrap{ display:flex; justify-content:center; margin-top:14px; }
        .btn-primary{ padding:10px 20px; border-radius:8px; font-weight:700; }
        /* Error box centered */
        .error{ background:#ffe6e6; color:#8a1f1f; padding:10px 12px; border-radius:8px; margin:8px auto; max-width:420px; }
    </style>
</head>
<body class="panduan">
    <?php include __DIR__ . '/includes/music.php'; ?>
    <a class="back-floating" href="pilih-gender.php"><i class="fas fa-arrow-left"></i> Kembali</a>
    <div class="container">
        <div class="center-card login-card">
            <div class="card">
                <h2 class="login-title">Isi Nama & Kelas</h2>
                <p class="login-sub">Masukkan identitas agar jawaban dapat tersimpan sesuai nama dan kelas.</p>

                <?php if (!empty($err)): ?><div class="error"><?php echo $err; ?></div><?php endif; ?>

                <form method="post" action="user_info.php">
                    <input type="hidden" name="gender" value="<?php echo $gender; ?>">

                    <div class="form-row">
                        <label for="name">Nama</label>
                        <input id="name" type="text" name="name" required placeholder="Nama lengkap">
                    </div>

                    <div class="form-row">
                        <label for="kelas">Kelas</label>
                        <input id="kelas" type="text" name="kelas" required placeholder="Contoh: 7A">
                    </div>

                    <div class="kirim-wrap">
                        <button type="submit" class="btn btn-primary">Simpan & Lanjutkan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
