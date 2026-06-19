<?php
// Helper functions. No side effects, no I/O (except data array reads).

if (!defined('SITE_NAME')) {
    http_response_code(500);
    exit('Config not loaded.');
}

/** HTML-escape a value for output. */
function e($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Translate a key. Supports dot notation: t('nav.home').
 * Falls back to the key itself if missing (makes missing strings obvious).
 */
function t(string $key, array $vars = []): string {
    global $t;
    $value = $t;
    foreach (explode('.', $key) as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return $key;
        }
        $value = $value[$segment];
    }
    $str = is_string($value) ? $value : $key;
    foreach ($vars as $k => $v) {
        $str = str_replace('{' . $k . '}', (string) $v, $str);
    }
    return $str;
}

/** Resolve current language ('id' or 'en'). Query > cookie > default. */
function resolve_lang(): string {
    $allowed = ['id', 'en'];
    if (isset($_GET['lang']) && in_array($_GET['lang'], $allowed, true)) {
        setcookie('lang', $_GET['lang'], [
            'expires' => time() + 60 * 60 * 24 * 30,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        return $_GET['lang'];
    }
    if (isset($_COOKIE['lang']) && in_array($_COOKIE['lang'], $allowed, true)) {
        return $_COOKIE['lang'];
    }
    return 'id';
}

/** Other-language code for the toggle link. */
function other_lang(): string {
    global $lang;
    return $lang === 'id' ? 'en' : 'id';
}

/** Return 'active' if target matches current page (for nav highlighting). */
function active(string $target): string {
    global $page;
    return $target === $page ? 'active' : '';
}

/** Build a URL preserving the current language param. */
function url(string $path = ''): string {
    $base = defined('BASE_URL') ? BASE_URL : '/';
    return rtrim($base, '/') . '/' . ltrim($path, '/');
}

/** Build a language-switch URL for the current page. */
function lang_switch_url(string $to): string {
    $script = basename($_SERVER['SCRIPT_NAME']);
    $qs = '';
    if (!empty($_GET)) {
        $copy = $_GET;
        unset($copy['lang']);
        if (!empty($copy)) {
            $qs = '&' . http_build_query($copy);
        }
    }
    return $script . '?lang=' . $to . $qs;
}

/** Load a data array file (data/*.php returns array). */
function load_data(string $name): array {
    $path = __DIR__ . '/../data/' . $name . '.php';
    if (!is_file($path)) {
        return [];
    }
    $data = require $path;
    return is_array($data) ? $data : [];
}

/** Localize a {id,en} field given current language. */
function loc(array $field): string {
    global $lang;
    return $field[$lang] ?? $field['en'] ?? $field['id'] ?? '';
}

/** Localize a {id,en} array-of-strings field given current language. */
function loc_arr(array $field): array {
    global $lang;
    $list = $field[$lang] ?? $field['en'] ?? $field['id'] ?? [];
    return is_array($list) ? $list : [];
}
