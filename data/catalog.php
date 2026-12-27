<?php
/**
 * Dynamic catalog loader backed by storage/content.json.
 * Edit content visually via /admin/ without touching PHP code.
 */
require_once __DIR__ . '/../config/content.php';

$CMS            = $CMS ?? load_content();
$CATEGORIES     = $CMS['categories'];
$PRODUCTS       = $CMS['products'];
$NEWS           = $CMS['news'];
$STRENGTHS      = $CMS['strengths'];
$ABOUT          = $CMS['about'];
$STATS          = $CMS['stats'] ?? [];
$TRUSTED_PHOTOS = $CMS['trusted_photos'] ?? [];
$CLIENTS        = $CMS['clients'] ?? [];
$PARTNERS       = $CMS['partners'] ?? [];
$RECT_BG        = $CMS['rect_bg'] ?? '';
$ICON_BG        = $CMS['icon_bg'] ?? '';
