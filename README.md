# easy2-gallery

Photo gallery extension for [easy2-php8](https://github.com/nfsmw15/easy2-php8).
Based on [MiniGal Nano](https://github.com/timo-klingler/minigalnano) (MIT License).

> **Hinweis:** Diese Erweiterung funktioniert **nur in Verbindung mit [easy2-php8](https://github.com/nfsmw15/easy2-php8)**. Sie kann nicht eigenständig betrieben werden.

## Features

- On-the-fly Thumbnail-Generierung (kein Cache-Verzeichnis nötig)
- Unterordner-Navigation
- Lightbox mit Tastatursteuerung (Bootstrap Modal)
- Automatische EXIF-Rotation
- Bildunterschriften via `captions.txt`
- Paginierung (konfigurierbar)
- Deckbild pro Ordner via `folder.jpg`
- Kompatibel mit **Bootstrap 3 und Bootstrap 4** (wird automatisch erkannt)
- **Login-Schutz**: Bilder sind ohne easy2-Login nicht abrufbar — auch direkte Links funktionieren nur für eingeloggte Benutzer
- **Plugin-basiert**: läuft out-of-the-box ohne Eingriff in Systemdateien

## Voraussetzungen

- Laufende Installation von **easy2-php8** (BS3- oder BS4-Branch)
- PHP-Extension `php-gd`
- PHP-Extension `php-exif` (optional, für automatische EXIF-Rotation)
- Empfohlen: mindestens 256 MB PHP-Memory-Limit (für große DSLR-Fotos)

## Installation

### 1. Dateien kopieren

Kopiere den Inhalt dieses Repositories in das Stammverzeichnis deiner easy2-php8-Installation. Die Ordnerstruktur muss dabei erhalten bleiben:

```
deine-easy2-installation/
├── gallery/                              ← Foto-Ordner (Name frei wählbar, s. Schritt 3)
│   └── .htaccess                         ← Direktzugriff sperren (s. Schritt 4)
├── js/
│   └── gallery.js                        ← aus diesem Repo
├── system/
│   ├── plugins/
│   │   └── gallery/
│   │       ├── run.php                   ← Plugin-Einstiegspunkt (auto-geladen)
│   │       └── config.php               ← Konfiguration (hier anpassen)
│   └── tpl/
│       └── gallery.tpl                   ← aus diesem Repo
└── templates/
    └── gallery/
        ├── gallery.php                   ← aus diesem Repo
        ├── index.php                     ← aus diesem Repo
        ├── createthumb.php               ← aus diesem Repo
        └── img.php                       ← aus diesem Repo
```

### 2. Menüpunkt anlegen

Lege in der EASY 2.0 Administration unter **Menüverwaltung** einen neuen Menüpunkt an:

| Feld | Wert |
|------|------|
| Name | Galerie (oder beliebig) |
| Link | `?p=gallery` |

Der Seiteneintrag in der Datenbank wird beim ersten Seitenaufruf automatisch vom Plugin angelegt — kein manueller Eingriff in die Seitenverwaltung nötig.

### 3. Fotos hochladen

Lade deine Fotos in den Ordner hoch, der in `system/plugins/gallery/config.php` unter `$gallery_photos_path` konfiguriert ist (Standard: `gallery/`). Unterordner werden automatisch als Alben erkannt.

```
gallery/
├── folder.jpg          ← optionales Deckbild für die Hauptgalerie
├── captions.txt        ← optional: eine Zeile pro Bild: dateiname.jpg|Bildunterschrift
├── bild1.jpg
└── urlaub-2026/
    ├── folder.jpg      ← optionales Deckbild für diesen Ordner
    └── bild2.jpg
```

### 4. .htaccess in den Foto-Ordner legen

Damit Bilder nicht direkt über den Browser abrufbar sind (nur über `img.php` mit Login), muss eine `.htaccess`-Datei im Foto-Ordner liegen:

```apache
Deny from all
```

> **Hinweis:** Der Login-Schutz greift über die easy2-Session. Bilder sind auch über direkte Links (`img.php?filename=...`) ohne Login nicht abrufbar.

### 5. Schreibrechte prüfen

Der Foto-Ordner muss für den Webserver lesbar sein. Das Plugin-Verzeichnis (`system/plugins/gallery/`) benötigt Schreibrecht für die Lock-Datei `.installed`, die nach der ersten erfolgreichen DB-Registrierung angelegt wird.

### 6. Konfiguration anpassen (optional)

Alle Einstellungen befinden sich in `system/plugins/gallery/config.php`:

```php
$gallery_photos_path = 'gallery/';   // Pfad zum Foto-Ordner
$thumbs_pr_page      = '12';         // Thumbnails pro Seite
$folder_color        = 'black';      // blue / black / vista / purple / green / grey
$sorting_folders     = 'date';       // name / date
$sorting_files       = 'date';       // name / date
$sortdir_folders     = 'DESC';       // ASC / DESC
$sortdir_files       = 'DESC';       // ASC / DESC
$thumb_size          = 300;          // Thumbnail-Größe in Pixel
$display_exif        = 0;            // 1 = EXIF-Daten anzeigen
```

## Dateiübersicht

| Datei | Beschreibung |
|-------|--------------|
| `system/plugins/gallery/run.php` | Plugin-Einstiegspunkt (auto-geladen von Easy2) |
| `system/plugins/gallery/config.php` | Konfiguration |
| `templates/gallery/gallery.php` | Einstiegspunkt für EASY 2.0 |
| `templates/gallery/index.php` | Galerie-Logik |
| `templates/gallery/createthumb.php` | Thumbnail-Generator |
| `templates/gallery/img.php` | Sicherer Bild-Auslieferer |
| `system/tpl/gallery.tpl` | HTML-Template |
| `js/gallery.js` | Lightbox-JavaScript |

## Lizenz

Basiert auf MiniGal Nano — MIT License, Copyright (c) Timo Klingler

Modifikationen & Integration:
Copyright (C) 2026 Andreas P. <https://nfsmw15.de>
SPDX-License-Identifier: AGPL-3.0-or-later
