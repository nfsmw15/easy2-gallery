# Changelog — easy2-gallery

## [1.0.1] — 2026-05-25

### Geändert
- Lightbox komplett auf vanilla JS umgestellt — kein jQuery mehr nötig (BS5-kompatibel)
- Schließen-Button absolut positioniert, unabhängig von Bootstrap-Modal-Header-Klassen
- Lightbox funktioniert jetzt mit BS3, BS4 und BS5

---

## [1.0.0] — 2026-05-24

### Breaking Changes
- **Plugin-Architektur**: Die Erweiterung ist jetzt ein natives Easy2-Plugin. Keine manuellen Eingriffe in Systemdateien nötig.
- `config.user.example.php` entfernt — Konfiguration liegt jetzt in `system/plugins/gallery/config.php`.

### Neu
- `system/plugins/gallery/run.php` — wird von Easy2 automatisch beim Seitenaufruf geladen
- `system/plugins/gallery/config.php` — zentrale Konfigurationsdatei für alle Gallery-Skripte
- Auto-Registrierung des Galerie-Seiteneintrags in der Datenbank beim ersten Aufruf
- Korrekter `session_name('EASY_2')` in `img.php` und `createthumb.php` — Login-Schutz funktioniert jetzt auch für direkt aufgerufene Skripte
- Responsive Lightbox: 95 vw breit, Bildhöhe `calc(92vh - 110px)` — passt sich jeder Fenstergröße an
- Breadcrumb und Pagination korrekt für BS3 und BS4

### Vereinfachte Installation
Vorher: Dateien kopieren + `config.user.php` bearbeiten + Seite und Menüpunkt in der CMS-Verwaltung anlegen.
Jetzt: Dateien kopieren + nur Menüpunkt anlegen.

---

## [0.3.0] — 2026-04-19

### Sicherheit
- Login-Schutz: `img.php` und `createthumb.php` prüfen jetzt die Easy2-Session — Bilder sind ohne Login nicht abrufbar
- Engerer Pfad-Schutz in `createthumb.php`: Zugriff auf konfigurierten Foto-Ordner begrenzt

### Konfiguration
- Neuer Config-Parameter `$gallery_photos_path` — Foto-Ordner ist frei wählbar (Standard: `gallery/`)

---

## [0.2.0] — 2026-04-19

### Kompatibilität
- Bootstrap 3 und Bootstrap 4 werden unterstützt — Grid-Klassen und Button-Styles werden anhand `BS_VERSION` automatisch gewählt

---

## [0.1.0] — 2026-04-17

### Erstveröffentlichung
- Basiert auf **MiniGal Nano** von Timo Klingler (MIT-Lizenz)
- Ordnerbasierte Galerie, Thumbnail-Generierung via PHP GD
- Lightbox, Paginierung, Sortierung, EXIF-Anzeige
- Path-Traversal-Schutz in `img.php` und `createthumb.php`
