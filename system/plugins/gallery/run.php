<?php
/**
 * Gallery plugin – Easy2-PHP8 entry point
 *
 * Wird von system/run.user.php automatisch bei jedem Seitenaufruf eingebunden.
 * Registriert den Galerie-Seiteneintrag einmalig in der Datenbank.
 *
 * Voraussetzungen (durch Easy2 bereits erfüllt):
 *   - EASY_WEBROOT definiert
 *   - Prefix definiert
 *   - $db (PDO) verfügbar
 *   - BS_VERSION verfügbar
 *
 * Copyright (C) 2026 Andreas P. <https://nfsmw15.de>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
declare(strict_types=1);

require_once __DIR__ . '/config.php';

// ---------------------------------------------------------------------------
// Galerie-Seite einmalig in der DB registrieren
// Eine Lock-Datei (.installed) verhindert wiederholte DB-Abfragen.
// ---------------------------------------------------------------------------
$_galLock = __DIR__ . '/.installed';

if (!file_exists($_galLock)) {
    try {
        $_galDb = $db ?? $pdo ?? null;

        if ($_galDb instanceof \PDO) {
            $_galStmt = $_galDb->prepare(
                'SELECT `id` FROM `' . Prefix . '_sites` WHERE `filename` = ? LIMIT 1'
            );
            $_galStmt->execute(['gallery']);

            if ($_galStmt->fetch() === false) {
                $_galDb->prepare(
                    'INSERT INTO `' . Prefix . '_sites`
                     (`title`, `filename`, `dir`, `type`,
                      `start_site`, `start_site_login`, `errorsite`, `logout_site`)
                     VALUES (?, ?, ?, ?, 0, 0, 0, 0)'
                )->execute(['Galerie', 'gallery', 'gallery/', 'php']);
            }

            file_put_contents($_galLock, date('c') . "\n");
        }
    } catch (\Throwable) {
        // Seite konnte nicht auto-registriert werden → manuell in der DB anlegen.
    } finally {
        unset($_galStmt, $_galDb);
    }
}

unset($_galLock);
