<?php
// =============================================================
//  Language detection & switching
//  Include at the very top of every page (before any HTML)
//  Usage: require_once 'includes/lang.php';
// =============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Honour explicit ?lang= parameter
if (isset($_GET['lang']) && in_array($_GET['lang'], ['es', 'en'], true)) {
    $_SESSION['lang'] = $_GET['lang'];
}

// Default to Spanish
$lang = $_SESSION['lang'] ?? 'es';

// Load translation strings
$langFile = __DIR__ . '/../lang/' . $lang . '.php';
if (file_exists($langFile)) {
    require $langFile;
} else {
    require __DIR__ . '/../lang/es.php';
}

// Helper: build a URL keeping the current lang in the session
// Links are just normal hrefs — lang persists via session.
// Use this to build the lang-switch link for the current page.
function lang_switch_url(string $targetLang): string {
    $qs = $_SERVER['QUERY_STRING'] ?? '';
    // Remove existing lang param
    parse_str($qs, $params);
    $params['lang'] = $targetLang;
    return '?' . http_build_query($params);
}
