<?php
// Lightweight .env loader (no Composer needed)
function load_env_file($path) {
    if (!is_file($path)) return;
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (str_starts_with(ltrim($line), '#')) continue;
        $pos = strpos($line, '=');
        if ($pos === false) continue;
        $key = trim(substr($line, 0, $pos));
        $val = trim(substr($line, $pos + 1));
        if ($val !== '' && ($val[0]==='"' || $val[0]==="'")) {
            $val = trim($val, "\"' ");
        }
        if ($key !== '' && getenv($key) === false) {
            putenv($key.'='.$val);
            $_ENV[$key] = $val;
        }
    }
}

// Load .env from project root if present
load_env_file(__DIR__ . '/../.env');

// Database configuration (env first, fallback defaults)
$DB_HOST = getenv('DB_HOST') ?: '127.0.0.1';
$DB_NAME = getenv('DB_NAME') ?: 'expense_db';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') ?: '';
?>

