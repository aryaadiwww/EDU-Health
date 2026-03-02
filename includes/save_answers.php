<?php
// includes/save_answers.php
// Menerima POST JSON atau form untuk menyimpan jawaban ke data/answers.csv

// project root
$projectRoot = dirname(__DIR__);
$dataDir = $projectRoot . DIRECTORY_SEPARATOR . 'data';
if (!is_dir($dataDir)) mkdir($dataDir, 0755, true);
$answersFile = $dataDir . DIRECTORY_SEPARATOR . 'answers.csv';

// baca input JSON jika ada
$input = file_get_contents('php://input');
$data = null;
if ($input) {
    $maybe = json_decode($input, true);
    if (json_last_error() === JSON_ERROR_NONE) $data = $maybe;
}

// fallback ke $_POST
if (!$data) $data = $_POST;

// ambil user dari cookie jika tidak dikirim
$name = isset($data['name']) ? $data['name'] : (isset($_COOKIE['edu_user_name']) ? $_COOKIE['edu_user_name'] : '');
$kelas = isset($data['kelas']) ? $data['kelas'] : (isset($_COOKIE['edu_user_kelas']) ? $_COOKIE['edu_user_kelas'] : '');
$gender = isset($data['gender']) ? $data['gender'] : (isset($_COOKIE['edu_user_gender']) ? $_COOKIE['edu_user_gender'] : '');

$tema = isset($data['tema']) ? $data['tema'] : '';
$page = isset($data['page']) ? $data['page'] : '';
$answers = isset($data['answers']) ? $data['answers'] : array();
$timestamp = date('c');

// --- NORMALISASI DATA --- //

// Tema: "tema1" → "1"
if (!empty($tema)) {
    $tema = str_replace('tema', '', strtolower($tema));
}

// Page / Kode kartu: "1A.php" → "1A"
if (!empty($page)) {
    $page = str_replace('.php', '', $page);
}

// Gender: "laki-laki" → "Laki-Laki", "perempuan" → "Perempuan"
if (!empty($gender)) {
    $genderLower = strtolower($gender);

    if ($genderLower === "laki-laki") $gender = "Laki-Laki";
    else if ($genderLower === "perempuan") $gender = "Perempuan";
}

// Normalize answers to JSON string
$answersJson = is_string($answers) ? $answers : json_encode($answers, JSON_UNESCAPED_UNICODE);

$id = time() . rand(1000,9999);

$isNew = !file_exists($answersFile) || filesize($answersFile) === 0;
$fp = fopen($answersFile, 'a');
if ($fp) {
    if ($isNew) {
        fputcsv($fp, ['name','kelas','gender','tema','page','answers_json','created_at']);
    }

    // simpan ke CSV
    fputcsv($fp, [$name, $kelas, $gender, $tema, $page, $answersJson, $timestamp]);
    fclose($fp);

    // Kirim ke Google Spreadsheet via Apps Script
    $webhookUrl = "https://script.google.com/macros/s/AKfycbzTN0L9cEVnMJ2eojxvooelE_i-rhBj9S7mC9H3xssvwMsqqE8kBBvpzmbDBnAKblWO/exec";

    // Siapkan postData
    $postData = [
        "name" => $name,
        "kelas" => $kelas,
        "gender" => $gender,   // SUDAH DIPERBAIKI
        "tema" => $tema,       // "1"
        "page" => $page,       // "1A"
    ];

    // Pastikan $answers adalah array associative
    if (is_string($answers)) {
        $answersArr = json_decode($answers, true);
    } else {
        $answersArr = $answers;
    }

    // Pisahkan ke kolom
    $postData['answer_1'] = isset($answersArr['q1']) ? $answersArr['q1'] : '';
    $postData['answer_2'] = isset($answersArr['q2']) ? $answersArr['q2'] : '';
    $postData['answer_3'] = isset($answersArr['q3']) ? $answersArr['q3'] : '';

    // POST ke Apps Script
    $options = [
        "http" => [
            "header"  => "Content-type: application/json",
            "method"  => "POST",
            "content" => json_encode($postData),
        ],
    ];

    $context = stream_context_create($options);
    $result = file_get_contents($webhookUrl, false, $context);

    header('Content-Type: application/json');
    echo json_encode(['ok' => true]);
    exit;
}

// Error jika gagal menulis CSV
header('Content-Type: application/json', true, 500);
echo json_encode(['ok' => false, 'error' => 'Tidak dapat menulis file']);
exit;
