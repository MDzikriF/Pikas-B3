<?php

declare(strict_types=1);

// 1. Layani file statis aman dari public/ jika dipanggil melalui router catch-all Vercel
$publicRoot = realpath(__DIR__ . '/../public');
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if ($publicRoot !== false && $requestPath !== '/') {
    $candidate = realpath($publicRoot . DIRECTORY_SEPARATOR . ltrim(rawurldecode($requestPath), '/\\'));
    if (
        $candidate !== false
        && str_starts_with($candidate, $publicRoot . DIRECTORY_SEPARATOR)
        && is_file($candidate)
    ) {
        $ext = strtolower(pathinfo($candidate, PATHINFO_EXTENSION));
        $mimeMap = [
            'css'  => 'text/css; charset=utf-8',
            'js'   => 'application/javascript; charset=utf-8',
            'json' => 'application/json; charset=utf-8',
            'geojson' => 'application/geo+json; charset=utf-8',
            'png'  => 'image/png',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            'gif'  => 'image/gif',
            'svg'  => 'image/svg+xml',
            'ico'  => 'image/x-icon',
            'txt'  => 'text/plain; charset=utf-8',
            'woff' => 'font/woff',
            'woff2'=> 'font/woff2',
        ];
        if (isset($mimeMap[$ext])) {
            header('Content-Type: ' . $mimeMap[$ext]);
            header('Cache-Control: public, max-age=86400');
            readfile($candidate);
            exit;
        }
    }
}

// 2. Siapkan direktori writable di /tmp untuk serverless read-only filesystem Vercel
$tmpBootstrap = '/tmp/bootstrap';
$tmpStorage   = '/tmp/storage';

$dirs = [
    $tmpBootstrap,
    "$tmpStorage/app/tmp_frames",
    "$tmpStorage/app/public/detections",
    "$tmpStorage/framework/cache/data",
    "$tmpStorage/framework/sessions",
    "$tmpStorage/framework/views",
    "$tmpStorage/logs",
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

$setVercelEnv = static function (string $key, string $value, bool $overwrite = false): void {
    $current = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
    if ($overwrite || $current === false || $current === '') {
        $_ENV[$key]    = $value;
        $_SERVER[$key] = $value;
        putenv("{$key}={$value}");
    }
};

$setVercelEnv('VERCEL', '1', true);
$setVercelEnv('LARAVEL_STORAGE_PATH', $tmpStorage, true);
$setVercelEnv('VIEW_COMPILED_PATH', "$tmpStorage/framework/views", true);

$setVercelEnv('APP_CONFIG_CACHE', "$tmpBootstrap/config.php", true);
$setVercelEnv('APP_EVENTS_CACHE', "$tmpBootstrap/events.php", true);
$setVercelEnv('APP_PACKAGES_CACHE', "$tmpBootstrap/packages.php", true);
$setVercelEnv('APP_ROUTES_CACHE', "$tmpBootstrap/routes-v7.php", true);
$setVercelEnv('APP_SERVICES_CACHE', "$tmpBootstrap/services.php", true);

// Log ke stderr agar terbaca di Vercel Function Logs
$setVercelEnv('LOG_CHANNEL', 'stderr');

// Jika DB_CONNECTION belum diatur ke PostgreSQL/MySQL (masih sqlite), siapkan fallback aman di /tmp
$dbConn = $_ENV['DB_CONNECTION'] ?? $_SERVER['DB_CONNECTION'] ?? getenv('DB_CONNECTION');
if ($dbConn === false || $dbConn === '' || $dbConn === 'sqlite') {
    $bundledSqlite = __DIR__ . '/../database/database.sqlite';
    $tmpSqlite     = '/tmp/database.sqlite';
    if (!file_exists($tmpSqlite) && file_exists($bundledSqlite)) {
        @copy($bundledSqlite, $tmpSqlite);
    }
    if (file_exists($tmpSqlite)) {
        $setVercelEnv('DB_CONNECTION', 'sqlite');
        $setVercelEnv('DB_DATABASE', $tmpSqlite, true);
    }
    $setVercelEnv('SESSION_DRIVER', 'file', true);
    $setVercelEnv('CACHE_STORE', 'file', true);
    $setVercelEnv('QUEUE_CONNECTION', 'sync', true);
} else {
    $setVercelEnv('SESSION_DRIVER', 'file');
    $setVercelEnv('CACHE_STORE', 'file');
    $setVercelEnv('QUEUE_CONNECTION', 'sync');
}

// Pastikan Symfony/Laravel tidak memotong prefix '/api' dari REQUEST_URI
// karena entrypoint serverless Vercel berada di '/api/index.php'.
$_SERVER['SCRIPT_NAME']     = '/index.php';
$_SERVER['PHP_SELF']        = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/../public/index.php';

require __DIR__ . '/../public/index.php';
