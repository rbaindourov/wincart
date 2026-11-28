<?php

/**
 * winCart HTTP SAPI Front Controller (Zero-Dependency Edition)
 * Works seamlessly with PHP's built-in server (`php -S 127.0.0.1:8000 -t public`),
 * Nginx + PHP-FPM, Apache mod_rewrite, and FrankenPHP/Caddy.
 */

declare(strict_types=1);

if (PHP_SAPI === 'cli-server') {
    $urlPath = (string)(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
    $staticCandidate = __DIR__ . $urlPath;
    if ($urlPath !== '/' && is_file($staticCandidate)) {
        return false;
    }
}

require dirname(__DIR__) . '/src/autoload.php';

use WinCart\Http\Kernel;

$method = (string)($_SERVER['REQUEST_METHOD'] ?? 'GET');
$uri = (string)($_SERVER['REQUEST_URI'] ?? '/');
$rawBody = file_get_contents('php://input');
$body = ($rawBody !== false && $rawBody !== '') ? $rawBody : null;

// Reconstruct form-urlencoded body if PHP already consumed php://input on multipart/form POSTs
if ($body === null && !empty($_POST)) {
    $body = http_build_query($_POST);
}

$headers = [];
if (function_exists('getallheaders')) {
    foreach ((array)getallheaders() as $k => $v) {
        $headers[(string)$k] = (string)$v;
    }
} else {
    foreach ($_SERVER as $key => $value) {
        if (str_starts_with($key, 'HTTP_')) {
            $headerName = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($key, 5)))));
            $headers[$headerName] = (string)$value;
        }
    }
}
if (!isset($headers['Cookie']) && !empty($_SERVER['HTTP_COOKIE'])) {
    $headers['Cookie'] = (string)$_SERVER['HTTP_COOKIE'];
}
if (!isset($headers['Authorization']) && !empty($_SERVER['HTTP_AUTHORIZATION'])) {
    $headers['Authorization'] = (string)$_SERVER['HTTP_AUTHORIZATION'];
}

$env = [];
foreach ($_ENV as $k => $v) {
    if (is_scalar($v)) {
        $env[(string)$k] = (string)$v;
    }
}

$kernel = new Kernel($env);
$response = $kernel->handleRequest($method, $uri, $body, $headers);

http_response_code($response->getStatusCode());
foreach ($response->getHeaders() as $headerName => $values) {
    $replace = strtolower((string)$headerName) !== 'set-cookie';
    foreach ((array)$values as $val) {
        header("{$headerName}: {$val}", $replace);
        $replace = false;
    }
}

echo $response->getBody();
