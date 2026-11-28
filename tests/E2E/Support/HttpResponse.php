<?php

declare(strict_types=1);

namespace WinCart\Tests\E2E\Support;

if (!class_exists(\WinCart\Http\HttpResponse::class)) {
    require_once dirname(__DIR__, 3) . '/src/Http/HttpResponse.php';
}

if (!class_exists(HttpResponse::class, false)) {
    class_alias(\WinCart\Http\HttpResponse::class, HttpResponse::class);
}
