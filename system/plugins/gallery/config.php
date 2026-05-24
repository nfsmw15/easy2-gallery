<?php
/**
 * Gallery plugin – Konfiguration
 *
 * Diese Datei wird von run.php, gallery.php, img.php und createthumb.php geladen.
 * Einstellungen hier anpassen — keine Änderungen in system/config.user.php nötig.
 *
 * Copyright (C) 2026 Andreas P. <https://nfsmw15.de>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
declare(strict_types=1);

// Pfad zum Foto-Ordner (relativ zur Webroot, mit abschließendem Slash)
$gallery_photos_path = 'gallery/';

// Interner Seitenparameter — muss mit dem Menülink übereinstimmen (?p=gallery)
$seite               = 'p=gallery&';
$path_to_minigalnano = 'templates/gallery/';

// Thumbnails pro Seite (ganzzahlig)
$thumbs_pr_page      = '12';

// Ordner-Icon-Farbe: blue | black | vista | purple | green | grey
$folder_color        = 'black';

// Sortierung: name | date     Richtung: ASC | DESC
$sorting_folders     = 'date';
$sorting_files       = 'date';
$sortdir_folders     = 'DESC';
$sortdir_files       = 'DESC';

// Beschriftungen
$label_home          = 'Galerie';
$label_new           = 'Neu';
$label_page          = '';
$label_all           = 'Alle';
$label_noimages      = 'Keine Bilder';
$label_loading       = 'Laden...';

// Erweiterte Einstellungen
$thumb_size          = 300;   // Thumbnail-Größe in Pixel (quadratisch)
$label_max_length    = 30;    // Max. Zeichen für Ordnernamen in der Ansicht
$display_exif        = 0;     // 1 = EXIF-Daten (Datum, Kamera) unter Bildern anzeigen
