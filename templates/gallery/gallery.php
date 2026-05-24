<?php
/**
 * Gallery entry point – EASY 2.0 integration
 * Copyright (C) 2026 Andreas P. <https://nfsmw15.de>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
require_once __DIR__ . '/../../system/plugins/gallery/config.php';

if (!defined('GALLERY_ROOT')) {
    define('GALLERY_ROOT', $path_to_minigalnano);
}
require(__DIR__ . '/index.php');
?>