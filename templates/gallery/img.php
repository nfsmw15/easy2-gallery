<?php
/**
 * Secure image serving script
 * Copyright (C) 2026 Andreas P. <https://nfsmw15.de>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
declare(strict_types=1);

require_once __DIR__ . '/../../system/plugins/gallery/config.php';

// Login-Schutz: nur eingeloggte Benutzer dürfen Bilder sehen
// session_name muss mit Easy2-index.php übereinstimmen
if (session_status() === PHP_SESSION_NONE) {
    session_name('EASY_2');
    session_start();
}
if (empty($_SESSION['ml_login_uik'])) {
    http_response_code(403);
    exit();
}

if (!isset($_GET['filename'])) {
    http_response_code(400);
    exit();
}

$requested = $_GET['filename'];
$requested = str_replace(['..', '\\', "\0"], '', $requested);
$requested = ltrim($requested, '/');

$webroot    = realpath(__DIR__ . '/../../');
$photosPath = rtrim(isset($gallery_photos_path) ? $gallery_photos_path : 'templates/gallery/photos', '/');
$base       = realpath($webroot . '/' . $photosPath);
$absPath    = realpath($webroot . '/' . $requested);

if ($base === false || $absPath === false || strpos($absPath, $base) !== 0) {
    http_response_code(403);
    exit();
}

if (!is_file($absPath)) {
    http_response_code(404);
    exit();
}

$ext  = strtolower(pathinfo($absPath, PATHINFO_EXTENSION));
$mime = match($ext) {
    'jpg', 'jpeg' => 'image/jpeg',
    'png'         => 'image/png',
    'gif'         => 'image/gif',
    'webp'        => 'image/webp',
    default       => null,
};

if ($mime === null) {
    http_response_code(403);
    exit();
}

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($absPath));
header('Cache-Control: private, max-age=3600');
readfile($absPath);
exit();
