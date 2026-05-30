<?php
// ============================================================
// PawsHome - Configuration
// Load from .env file if present, then environment variables
// ============================================================

// Simple .env loader — reads KEY=VALUE pairs, skips comments and blank lines
$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') continue;
        if (strpos($line, '=') === false) continue;
        [$key, $val] = explode('=', $line, 2);
        $key = trim($key);
        $val = trim($val, " \t\"'");
        if ($key !== '' && !array_key_exists($key, $_ENV)) {
            $_ENV[$key] = $val;
            putenv("$key=$val");
        }
    }
}

// --- Database ---
define('DB_HOST',    $_ENV['DB_HOST']    ?? getenv('DB_HOST')    ?: 'localhost');
define('DB_USER',    $_ENV['DB_USER']    ?? getenv('DB_USER')    ?: 'root');
define('DB_PASS',    $_ENV['DB_PASS']    ?? getenv('DB_PASS')    ?: '');
define('DB_NAME',    $_ENV['DB_NAME']    ?? getenv('DB_NAME')    ?: 'pawshome');
define('DB_CHARSET', 'utf8mb4');

// --- App ---
define('APP_NAME',    $_ENV['APP_NAME']    ?? getenv('APP_NAME')    ?: 'PawsHome');
define('APP_VERSION', '1.0.0');

// Detect APP_URL automatically if not set via environment
if (!defined('APP_URL')) {
    $appUrl = $_ENV['APP_URL'] ?? getenv('APP_URL') ?: null;
    if (!$appUrl) {
        $scheme   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
        // Derive base path from this file's location: /config/ is 2 levels deep from web root
        $docRoot  = rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/');
        $basePath = str_replace('\\', '/', substr(__DIR__, strlen($docRoot)));
        $basePath = rtrim(dirname($basePath), '/'); // strip /config
        $appUrl   = $scheme . '://' . $host . $basePath;
    }
    define('APP_URL', rtrim($appUrl, '/'));
}

define('UPLOAD_PATH', __DIR__ . '/../uploads/pets/');
define('UPLOAD_URL',  APP_URL . '/uploads/pets/');

// --- File uploads ---
define('MAX_FILE_SIZE',   5 * 1024 * 1024); // 5 MB
define('ALLOWED_TYPES',   ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);

// --- Sessions ---
define('SESSION_TIMEOUT', (int)($_ENV['SESSION_TIMEOUT'] ?? getenv('SESSION_TIMEOUT') ?: 3600));

// --- Pagination ---
define('ITEMS_PER_PAGE', 12);

// --- Contact & Social ---
define('CONTACT_ADDRESS', $_ENV['CONTACT_ADDRESS'] ?? getenv('CONTACT_ADDRESS') ?: 'Hambongan, Inabanga, Bohol');
define('CONTACT_PHONE',   $_ENV['CONTACT_PHONE']   ?? getenv('CONTACT_PHONE')   ?: '+63 9496707731');
define('CONTACT_EMAIL',   $_ENV['CONTACT_EMAIL']   ?? getenv('CONTACT_EMAIL')   ?: 'bayotr889@gmail.com');

define('SOCIAL_FACEBOOK',  $_ENV['SOCIAL_FACEBOOK']  ?? getenv('SOCIAL_FACEBOOK')  ?: 'https://www.facebook.com/reymarjay.bayot.5');
define('SOCIAL_INSTAGRAM', $_ENV['SOCIAL_INSTAGRAM'] ?? getenv('SOCIAL_INSTAGRAM') ?: 'https://www.instagram.com/bayotreymarjay?igsh=MXQ4cTdibmJucmczYw==');
define('SOCIAL_TWITTER',   $_ENV['SOCIAL_TWITTER']   ?? getenv('SOCIAL_TWITTER')   ?: '');
