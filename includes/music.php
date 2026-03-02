<?php
// Include ini menambahkan script global untuk halaman

// Hitung prefix relatif dari halaman saat ini ke root project (folder yang berisi style.css & script.js).
// Ini membuat asset path konsisten baik saat project di-root domain maupun di subfolder (mis. /EDU-Health/).
$assetPrefix = '';
if (isset($_SERVER['SCRIPT_FILENAME'])) {
    $projectRoot = realpath(dirname(__DIR__));
    $scriptDir = realpath(dirname($_SERVER['SCRIPT_FILENAME']));

    if ($projectRoot && $scriptDir) {
        // Normalisasi separator agar aman di Windows/Mac/Linux.
        $projectRootNorm = str_replace('\\', '/', $projectRoot);
        $scriptDirNorm = str_replace('\\', '/', $scriptDir);

        if (strpos($scriptDirNorm, $projectRootNorm) === 0) {
            $relative = ltrim(substr($scriptDirNorm, strlen($projectRootNorm)), '/');
            if ($relative !== '') {
                $depth = substr_count($relative, '/') + 1;
                $assetPrefix = str_repeat('../', $depth);
            }
        }
    }
}
?>
<!-- Script global (path relatif dihitung otomatis agar aman di subfolder) -->
<script src="<?= htmlspecialchars($assetPrefix, ENT_QUOTES) ?>script.js?v=1.2"></script>
<!-- Script untuk menyimpan jawaban (jika ada form quiz pada halaman) -->
<script src="<?= htmlspecialchars($assetPrefix, ENT_QUOTES) ?>includes/save_answers.js"></script>
<!-- Script to assist autoplaying voice narration when browsers block immediate autoplay. -->
<script src="<?= htmlspecialchars($assetPrefix, ENT_QUOTES) ?>includes/voice-autoplay.js"></script>
