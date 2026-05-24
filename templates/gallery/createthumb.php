<?php
/**
 * createthumb.php – Thumbnail-Generator
 *
 * Based on MiniGal Nano (https://github.com/timo-klingler/minigalnano)
 * MiniGal Nano is MIT Licensed, Copyright (c) Timo Klingler
 *
 * Modifications & extensions:
 * Copyright (C) 2026 Andreas P. <https://nfsmw15.de>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 *
 * Fixes:
 *  - GD-Extension-Prüfung mit sauberem Fallback
 *  - Korrekte Funktion imagecreatetruecolor() (lowercase)
 *  - exit() nach Header + Fehler-Output damit kein weiterer Code läuft
 *  - JPEG-Rotation via EXIF korrigiert (target war leer beim rotate)
 *  - Security: filename wird bereinigt (kein Path-Traversal)
 */

error_reporting(0); // Keine PHP-Fehler als Bild-Output
ini_set('memory_limit', '256M'); // DSC-Fotos brauchen ~50MB+ unkomprimiert

require_once __DIR__ . '/../../system/plugins/gallery/config.php';

// Login-Schutz (session_name muss mit Easy2-index.php übereinstimmen)
if (session_status() === PHP_SESSION_NONE) {
    session_name('EASY_2');
    session_start();
}
if (empty($_SESSION['ml_login_uik'])) {
    http_response_code(403);
    exit();
}

// --- Sicherheit: Pfad auf den konfigurierten Foto-Ordner begrenzen ---
$docRoot    = realpath(__DIR__ . '/../../');
$photosBase = realpath($docRoot . '/' . rtrim($gallery_photos_path, '/'));

$filename = ltrim(str_replace("\0", '', $_GET['filename'] ?? ''), '/');
$absFile  = realpath($docRoot . '/' . $filename);
if (!$absFile || $photosBase === false || !str_starts_with($absFile, $photosBase)) {
    $absFile = '';
}
$filename = $absFile;
$size     = isset($_GET['size']) && is_numeric($_GET['size']) ? (int)$_GET['size'] : 120;
$size     = max(20, min(1200, $size));

// --- Content-Type setzen ---
if      (preg_match('/\.(jpg|jpeg)$/i', $filename)) $contentType = 'image/jpeg';
elseif  (preg_match('/\.gif$/i',        $filename)) $contentType = 'image/gif';
elseif  (preg_match('/\.png$/i',        $filename)) $contentType = 'image/png';
else    $contentType = 'image/jpeg';

header('Content-type: ' . $contentType);

// --- GD prüfen ---
if (!extension_loaded('gd') || !function_exists('imagecreatetruecolor')) {
    $img = imagecreate(1, 1);
    $col = imagecolorallocate($img, 200, 200, 200);
    imagefill($img, 0, 0, $col);
    imagejpeg($img);
    exit();
}

// --- Datei prüfen ---
if (!is_file($filename) || !is_readable($filename)) {
    $img = imagecreatetruecolor($size, $size);
    $bg  = imagecolorallocate($img, 220, 220, 220);
    $fg  = imagecolorallocate($img, 100, 100, 100);
    imagefilledrectangle($img, 0, 0, $size, $size, $bg);
    imagestring($img, 3, (int)($size/2) - 4, (int)($size/2) - 7, '?', $fg);
    imagejpeg($img, null, 85);
    exit();
}

// --- Originalbild laden ---
$source = null;
if      (preg_match('/\.(jpg|jpeg)$/i', $filename)) $source = @imagecreatefromjpeg($filename);
elseif  (preg_match('/\.gif$/i',        $filename)) $source = @imagecreatefromgif($filename);
elseif  (preg_match('/\.png$/i',        $filename)) $source = @imagecreatefrompng($filename);

if (!$source) {
    $img = imagecreatetruecolor($size, $size);
    $bg  = imagecolorallocate($img, 200, 200, 200);
    imagefilledrectangle($img, 0, 0, $size, $size, $bg);
    imagejpeg($img, null, 85);
    exit();
}

// --- EXIF-Rotation für JPEGs ---
if (preg_match('/\.(jpg|jpeg)$/i', $filename)
    && function_exists('exif_read_data')
    && function_exists('imagerotate')) {
    $exif = @exif_read_data($filename);
    if (!empty($exif['Orientation'])) {
        switch ($exif['Orientation']) {
            case 3: $source = imagerotate($source, 180, 0); break;
            case 6: $source = imagerotate($source, 270, 0); break;
            case 8: $source = imagerotate($source, 90,  0); break;
        }
    }
}

// --- Bildgröße ermitteln und quadratisch zuschneiden ---
$origW = imagesx($source);
$origH = imagesy($source);

if ($origW > $origH) {
    $srcX = (int)(($origW - $origH) / 2);
    $srcY = 0;
    $srcS = $origH;
} else {
    $srcX = 0;
    $srcY = (int)(($origH - $origW) / 2);
    $srcS = $origW;
}

// --- Thumbnail erstellen ---
$target = imagecreatetruecolor($size, $size);

if (preg_match('/\.png$/i', $filename)) {
    imagealphablending($target, false);
    imagesavealpha($target, true);
    $transparent = imagecolorallocatealpha($target, 255, 255, 255, 127);
    imagefilledrectangle($target, 0, 0, $size, $size, $transparent);
}

imagecopyresampled($target, $source, 0, 0, $srcX, $srcY, $size, $size, $srcS, $srcS);

// --- Ausgeben ---
if (preg_match('/\.gif$/i', $filename)) {
    imagegif($target);
} elseif (preg_match('/\.png$/i', $filename)) {
    imagepng($target, null, 7);
} else {
    imagejpeg($target, null, 92);
}

exit();
