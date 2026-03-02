<?php
// Serve panduan media image through PHP to avoid static-server MIME/permission issues.
// This script intentionally serves a single, fixed file (no user input).

$imagePath = __DIR__ . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'panduanmedia.jpeg';
if (!is_file($imagePath)) {
    // Fallback to .jpg if .jpeg is not present (e.g., on some deployments).
    $alt = __DIR__ . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'panduanmedia.jpg';
    if (is_file($alt)) $imagePath = $alt;
    else {
        http_response_code(404);
        header('Content-Type: text/plain; charset=utf-8');
        echo "Image not found.";
        exit;
    }
}

header('Content-Type: image/jpeg');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: public, max-age=86400');
header('Content-Length: ' . filesize($imagePath));

readfile($imagePath);
exit;

