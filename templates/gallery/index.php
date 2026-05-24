<?php
/**
 * Gallery index – based on MiniGal Nano
 *
 * Based on MiniGal Nano (https://github.com/timo-klingler/minigalnano)
 * MiniGal Nano is MIT Licensed, Copyright (c) Timo Klingler
 *
 * Modifications & extensions:
 * Copyright (C) 2026 Andreas P. <https://nfsmw15.de>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 *
 * Bugfixes gegenüber Original:
 *  - is_directory() existiert nicht in PHP → is_dir()
 *  - Gemischte Bootstrap-Grid-Klassen → einheitlich col-sm-3 + BS3/BS4-kompatibel via BS_VERSION
 *  - Dokumente (PDF/ZIP/...) gehören in den Download-Bereich, nicht hierher
 *  - Pagination-URLs hatten Leerzeichen in der URL
 *  - Lightbox-Hidden-Links waren im falschen Container
 */

error_reporting(E_ERROR);
ini_set('memory_limit', '1024M');

if (!defined('GALLERY_ROOT')) define('GALLERY_ROOT', '');

// Hilfsfunktionen für die Galerie
function checkpermissions($path) {
    // Einfache Berechtigungsprüfung - kann erweitert werden
    return is_readable($path);
}

function getfirstImage($dir) {
    if (!is_dir($dir) || !is_readable($dir)) {
        return false;
    }

    $handle = opendir($dir);
    $images = [];

    while (false !== ($file = readdir($handle))) {
        if ($file === '.' || $file === '..' || $file === 'folder.jpg' || $file === 'captions.txt') {
            continue;
        }

        $fullPath = $dir . '/' . $file;
        if (is_file($fullPath) && preg_match('/\.(jpg|jpeg|png|gif)$/i', $file)) {
            $images[] = $file;
        }
    }
    closedir($handle);

    // Sortiere nach Dateiname und gib das erste zurück
    sort($images);
    return !empty($images) ? $images[0] : false;
}

function readEXIF($path) {
    if (!function_exists('exif_read_data')) {
        return '';
    }
    $exif = @exif_read_data($path, 'EXIF', false);
    if (!$exif) {
        return '';
    }
    $parts = [];
    if (!empty($exif['DateTimeOriginal'])) $parts[] = $exif['DateTimeOriginal'];
    if (!empty($exif['Make']))             $parts[] = $exif['Make'];
    if (!empty($exif['Model']))            $parts[] = $exif['Model'];
    return $parts ? ' [' . implode(', ', $parts) . ']' : '';
}

function padstring($string, $length) {
    if (mb_strlen($string) > $length) {
        return mb_substr($string, 0, $length - 3) . '...';
    }
    return $string;
}

// Bootstrap-Version erkennen (BS_VERSION wird von easy2-php8 in config.inc.php gesetzt)
$_gal_bs4        = defined('BS_VERSION') && BS_VERSION >= 4;
$_gal_col_xs     = $_gal_bs4 ? 'col-6' : 'col-xs-6';
$_gal_thumb_cls  = $_gal_bs4 ? '' : ' thumbnail';
$_gal_btn_cls    = $_gal_bs4 ? 'btn-secondary' : 'btn-default';

// Absoluter Pfad zur Webroot (templates/gallery/ → ../../)
$_gal_docroot = realpath(__DIR__ . '/../../');

// Foto-Basisordner — per $gallery_photos_path konfigurierbar, Fallback auf alten Pfad
$_gal_photos_base = rtrim(isset($gallery_photos_path) ? $gallery_photos_path : 'templates/gallery/photos', '/');

// Aktuelles Verzeichnis sicher ermitteln
$requestDir = isset($_REQUEST['dir']) ? $_REQUEST['dir'] : '';
$requestDir = str_replace(['..', '\\', "\0"], '', $requestDir); // Path-Traversal verhindern
$requestDir = trim($requestDir, '/');

// $thumbdir = relativer Pfad (für URLs), $currentdir = absoluter Pfad (für Dateisystem)
$thumbdir   = $_gal_photos_base . ($requestDir !== '' ? '/' . $requestDir : '');
$currentdir = $_gal_docroot . '/' . $thumbdir;

// Seite und Paginierung
$currentPage = isset($_GET['page']) ? $_GET['page'] : 1;
$thumbsPerPage = (int)$thumbs_pr_page;

// -------------------------------------------------------
// Verzeichnis einlesen
// -------------------------------------------------------
$files = [];
$dirs  = [];
$img_captions = [];

if (!is_dir($currentdir)) {
    die('<div class="container"><div class="alert alert-danger">Galerie-Verzeichnis nicht gefunden: ' . htmlspecialchars($currentdir) . '</div></div>');
}

// Captions laden falls vorhanden
$captionFile = $currentdir . '/captions.txt';
if (file_exists($captionFile)) {
    $lines = file($captionFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '|') !== false) {
            list($fn, $cap) = explode('|', $line, 2);
            $img_captions[trim($fn)] = trim($cap);
        }
    }
}

$handle = opendir($currentdir);
while (false !== ($entry = readdir($handle))) {
    if ($entry === '.' || $entry === '..' || $entry === 'folder.jpg' || $entry === 'captions.txt') {
        continue;
    }

    $fullPath = $currentdir . '/' . $entry;

    // --- ORDNER ---
    if (is_dir($fullPath)) {
        checkpermissions($fullPath);

        // Vorschau-Thumbnail für Ordner
        if (file_exists($fullPath . '/folder.jpg')) {
            $thumbSrc = GALLERY_ROOT . 'createthumb.php?filename=' . rawurlencode($thumbdir . '/' . $entry . '/folder.jpg') . '&size=' . $thumb_size;
        } else {
            $firstImg = getfirstImage($fullPath);
            if ($firstImg) {
                $thumbSrc = GALLERY_ROOT . 'createthumb.php?filename=' . rawurlencode($thumbdir . '/' . $entry . '/' . $firstImg) . '&size=' . $thumb_size;
            } else {
                $thumbSrc = '/images/folder_' . strtolower($folder_color) . '.png';
            }
        }

        $subUrl = '?' . $seite . 'dir=' . ($requestDir !== '' ? rawurlencode($requestDir . '/' . $entry) : rawurlencode($entry));

        $dirs[] = [
            'name' => $entry,
            'date' => filemtime($fullPath),
            'html' => '
            <div class="col-sm-3 ' . $_gal_col_xs . '" style="margin-bottom:20px;">
                <a href="' . $subUrl . '" style="text-decoration:none;">
                    <div class="' . ltrim($_gal_thumb_cls) . '" style="padding:0; overflow:hidden; margin-bottom:0; border-radius:4px; border:1px solid #ddd;">
                        <div style="width:100%; height:150px; overflow:hidden; background:#eee;">
                            <img src="' . htmlspecialchars($thumbSrc) . '"
                                 alt="' . htmlspecialchars($entry) . '"
                                 style="width:100%; height:150px; object-fit:cover; display:block;">
                        </div>
                        <div style="padding:6px 8px; background:#fff; border-top:1px solid #ddd;">
                            <p style="margin:0; font-weight:bold; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; color:#333; font-size:13px;">'
                            . '<i class="fa fa-folder" style="color:#f0ad4e; margin-right:5px;"></i>'
                            . htmlspecialchars(padstring($entry, $label_max_length)) . '</p>
                        </div>
                    </div>
                </a>
            </div>',
        ];
    }

    // --- BILDER ---
    elseif (preg_match('/\.(jpg|jpeg|gif|png)$/i', $entry)) {
        checkpermissions($fullPath);
        if ($display_exif == 1) {
            $img_captions[$entry] = (isset($img_captions[$entry]) ? $img_captions[$entry] : '') . readEXIF($fullPath);
        }
        $caption  = isset($img_captions[$entry]) ? $img_captions[$entry] : '';
        $thumbSrc = GALLERY_ROOT . 'createthumb.php?filename=' . rawurlencode($thumbdir . '/' . $entry) . '&size=' . $thumb_size;

        $files[] = [
            'name' => $entry,
            'date' => filemtime($fullPath),
            'size' => filesize($fullPath),
            'path' => $fullPath,
            'url'  => GALLERY_ROOT . 'img.php?filename=' . rawurlencode($thumbdir . '/' . $entry),
            'caption' => $caption,
            'thumbSrc' => $thumbSrc,
        ];
    }
    // Dokumente (PDF, ZIP etc.) werden hier absichtlich nicht angezeigt → Download-Bereich nutzen
}
closedir($handle);

// -------------------------------------------------------
// Sortierung
// -------------------------------------------------------
function galSort(&$arr, $sortKey, $sortDir) {
    usort($arr, function($a, $b) use ($sortKey, $sortDir) {
        $cmp = ($sortKey === 'date')
            ? $a['date'] <=> $b['date']
            : strcasecmp($a['name'], $b['name']);
        return (strtoupper($sortDir) === 'DESC') ? -$cmp : $cmp;
    });
}
galSort($dirs,  $sorting_folders, $sortdir_folders);
galSort($files, $sorting_files,   $sortdir_files);

// -------------------------------------------------------
// Pagination berechnen
// -------------------------------------------------------
$totalItems = count($dirs) + count($files);
$totalPages = ($thumbsPerPage > 0) ? (int)ceil($totalItems / $thumbsPerPage) : 1;

if ($currentPage === 'all') {
    $offsetStart = 0;
    $offsetEnd   = $totalItems;
} else {
    $currentPage = max(1, (int)$currentPage);
    $offsetStart = ($currentPage - 1) * $thumbsPerPage;
    $offsetEnd   = min($offsetStart + $thumbsPerPage, $totalItems);
}

// -------------------------------------------------------
// Thumbnails zusammenbauen
// -------------------------------------------------------
$thumbnails = '';
$allItems   = array_merge($dirs, $files); // Ordner zuerst, dann Bilder
$dirCount   = count($dirs);

if ($totalItems === 0) {
    $thumbnails = '<div class="col-sm-12"><p class="text-muted text-center" style="padding:30px 0;"><i class="fa fa-picture-o fa-3x"></i><br>' . $label_noimages . '</p></div>';
}

// Versteckte Lightbox-Links für Bilder VOR aktueller Seite
$hiddenBefore = '';
for ($i = 0; $i < $offsetStart - $dirCount; $i++) {
    if ($i >= 0 && isset($files[$i])) {
        $cap = htmlspecialchars($files[$i]['caption']);
        $hiddenBefore .= '<a href="' . htmlspecialchars($files[$i]['url']) . '" rel="lightbox[galerie]" title="' . $cap . '" class="hidden"></a>';
    }
}

// Sichtbare Elemente
for ($i = $offsetStart; $i < $offsetEnd; $i++) {
    if ($i < $dirCount) {
        // Ordner
        $thumbnails .= $dirs[$i]['html'];
    } else {
        // Bild
        $fi = $i - $dirCount;
        if (isset($files[$fi])) {
            $f   = $files[$fi];
            $cap = htmlspecialchars($f['caption']);
            $thumbnails .= '
            <div class="col-sm-3 ' . $_gal_col_xs . '" style="margin-bottom:20px;">
                <a href="' . htmlspecialchars($f['url']) . '" rel="lightbox[galerie]" title="' . $cap . '" style="display:block;">
                    <div style="width:100%; height:150px; overflow:hidden; background:#f5f5f5; border:1px solid #ddd; border-radius:3px;">
                        <img src="' . htmlspecialchars($f['thumbSrc']) . '"
                             alt="' . htmlspecialchars($f['name']) . '"
                             style="width:100%; height:150px; object-fit:cover; display:block; transition:transform 0.2s;">
                    </div>
                </a>
            </div>';
        }
    }
}

// Versteckte Lightbox-Links für Bilder NACH aktueller Seite
$hiddenAfter = '';
$afterStart  = max(0, $offsetEnd - $dirCount);
for ($i = $afterStart; $i < count($files); $i++) {
    $cap = htmlspecialchars($files[$i]['caption']);
    $hiddenAfter .= '<a href="' . htmlspecialchars($files[$i]['url']) . '" rel="lightbox[galerie]" title="' . $cap . '" class="hidden"></a>';
}

// -------------------------------------------------------
// Seitennavigation
// -------------------------------------------------------
$baseUrl         = '?' . $seite . 'dir=' . rawurlencode($requestDir);
$page_navigation = $hiddenBefore . $hiddenAfter;

if ($totalItems > $thumbsPerPage && $thumbsPerPage > 0) {
    for ($p = 1; $p <= $totalPages; $p++) {
        if ($_gal_bs4) {
            $act = ($currentPage == $p) ? ' active' : '';
            $page_navigation .= '<li class="page-item' . $act . '"><a class="page-link" href="' . $baseUrl . '&page=' . $p . '">' . $p . '</a></li>';
        } else {
            $act = ($currentPage == $p) ? ' class="active"' : '';
            $page_navigation .= '<li' . $act . '><a href="' . $baseUrl . '&page=' . $p . '">' . $p . '</a></li>';
        }
    }
    if ($_gal_bs4) {
        $act = ($currentPage === 'all') ? ' active' : '';
        $page_navigation .= '<li class="page-item' . $act . '"><a class="page-link" href="' . $baseUrl . '&page=all">' . $label_all . '</a></li>';
    } else {
        $act = ($currentPage === 'all') ? ' class="active"' : '';
        $page_navigation .= '<li' . $act . '><a href="' . $baseUrl . '&page=all">' . $label_all . '</a></li>';
    }
}

// -------------------------------------------------------
// Breadcrumb-Navigation
// -------------------------------------------------------
$_gal_bc_link = $_gal_bs4 ? '<li class="breadcrumb-item">'        : '<li>';
$_gal_bc_act  = $_gal_bs4 ? '<li class="breadcrumb-item active">' : '<li class="active">';

$breadcrumb_navigation = '';
if ($requestDir !== '') {
    $breadcrumb_navigation = $_gal_bc_link . '<a href="?' . $seite . 'dir=">' . htmlspecialchars($label_home) . '</a></li>';
    $parts     = explode('/', $requestDir);
    $buildPath = '';
    foreach ($parts as $idx => $part) {
        $buildPath .= ($buildPath !== '' ? '/' : '') . $part;
        if ($idx < count($parts) - 1) {
            $breadcrumb_navigation .= $_gal_bc_link . '<a href="?' . $seite . 'dir=' . rawurlencode($buildPath) . '">' . htmlspecialchars($part) . '</a></li>';
        } else {
            $breadcrumb_navigation .= $_gal_bc_act . htmlspecialchars($part) . '</li>';
        }
    }
} else {
    $breadcrumb_navigation = $_gal_bc_act . htmlspecialchars($label_home) . '</li>';
}
unset($_gal_bc_link, $_gal_bc_act);

// -------------------------------------------------------
// Systemnachrichten
// -------------------------------------------------------
$messages_html = '';
if (!empty($messages)) {
    $messages_html = '<div id="gal-messages" class="alert alert-warning alert-dismissible">
        <button type="button" class="close" data-dismiss="alert">&times;</button>'
        . $messages . '</div>';
}

// -------------------------------------------------------
// Template einlesen und ausgeben
// -------------------------------------------------------
$templatefile = './system/tpl/gallery.tpl';

if (!file_exists($templatefile)) {
    echo '<div class="container"><div class="alert alert-danger">Template nicht gefunden: ' . htmlspecialchars($templatefile) . '</div></div>';
    exit();
}

$tpl = file_get_contents($templatefile);
$tpl = str_replace('<% messages %>',              $messages_html,          $tpl);
$tpl = str_replace('<% gallery_root %>',          GALLERY_ROOT,            $tpl);
$tpl = str_replace('<% thumbnails %>',            $thumbnails,             $tpl);
$tpl = str_replace('<% breadcrumb_navigation %>', $breadcrumb_navigation,  $tpl);
$tpl = str_replace('<% page_navigation %>',       $page_navigation,        $tpl);
$tpl = str_replace('<% btn_secondary %>',         $_gal_btn_cls,           $tpl);
echo $tpl;
?>
