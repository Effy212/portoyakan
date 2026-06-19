<?php
// Global bootstrap. Required at the top of every page.

declare(strict_types=1);

define('SITE_NAME', 'Ahmad Fathi Yakan');
define('SITE_AUTHOR', 'Ahmad Fathi Yakan');
define('BASE_URL', ''); // empty = relative to domain root; set if in subdir

// Errors: show during dev, suppress output in prod-like.
ini_set('display_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/includes/functions.php';

$lang = resolve_lang();

$t = require __DIR__ . '/lang/' . $lang . '.php';
if (!is_array($t)) {
    $t = [];
}

// Default page key (override in each page file before including header).
$page = $page ?? 'home';
