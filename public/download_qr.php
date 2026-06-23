<?php

require_once __DIR__ . '/../config/bootstrap.php';

if (!isLoggedIn()) {
    http_response_code(403);
    exit('Forbidden');
}

$profileUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/profile.php';
$qrApiUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=400x400&data=' . urlencode($profileUrl);

$qrImageData = @file_get_contents($qrApiUrl);

if ($qrImageData === false) {
    http_response_code(500);
    exit('Unable to generate QR code');
}

header('Content-Type: image/png');
header('Content-Disposition: attachment; filename="profile_qr_' . date('Y-m-d_His') . '.png"');
header('Content-Length: ' . strlen($qrImageData));

echo $qrImageData;
exit;
