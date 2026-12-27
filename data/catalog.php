<?php
/**
 * Dynamic catalog loader backed by storage/content.json.
 * Edit content visually via /admin/ without touching PHP code.
 */
require_once __DIR__ . '/../config/content.php';

$CMS        = $CMS ?? load_content();
$CATEGORIES = $CMS['categories'];
$PRODUCTS   = $CMS['products'];
$NEWS       = $CMS['news'];
$STRENGTHS  = $CMS['strengths'];
$ABOUT      = $CMS['about'];
