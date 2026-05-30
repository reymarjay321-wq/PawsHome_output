<?php
// ============================================================
// Partial: Theme Helper
// Reads the 'paws_theme' cookie server-side so the correct
// data-theme is baked into the HTML response — zero flash.
// ============================================================
$_THEME = in_array($_COOKIE['paws_theme'] ?? '', ['dark', 'light'])
    ? $_COOKIE['paws_theme']
    : 'light';
