<?php
declare(strict_types=1);

/**
 * Built-in PHP development server router (mirrors .htaccess for local preview).
 * Usage: php -S 127.0.0.1:8080 router.php
 */
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');

if ($uri === '/sitemap.xml') {
    require __DIR__ . '/sitemap.php';
    return true;
}

$file = __DIR__ . $uri;
if ($uri !== '/' && is_file($file)) {
    // Prevent direct access to internal PHP directories
    if (preg_match('#^/(config|includes|data|languages|pages)/#', $uri)) {
        http_response_code(403);
        echo 'Forbidden';
        return true;
    }
    return false; // Let PHP serve static assets
}

require __DIR__ . '/index.php';
return true;
