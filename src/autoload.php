<?php

/**
 * Zero-dependency PSR-4 bootstrapper for winCart.
 * Uses Composer's optimized autoloader when present (e.g. dev/test environments),
 * and falls back to native SPL PSR-4 class loading when deployed from a raw .zip
 * without Composer on shared or edge PHP hosts.
 */

declare(strict_types=1);

$composerAutoload = dirname(__DIR__) . '/vendor/autoload.php';
if (is_file($composerAutoload)) {
    require_once $composerAutoload;
    return;
}

spl_autoload_register(static function (string $class): void {
    $prefix = 'WinCart\\';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = __DIR__ . '/' . str_replace('\\', '/', $relativeClass) . '.php';
    if (is_file($file)) {
        require $file;
    }
});
