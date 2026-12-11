<?php

declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function asset(string $path): string
{
    return './assets/' . $path;
}

function photoUrl(array $photo): string
{
    return asset('images/' . $photo['file']);
}

function renderSite(array $site): void
{
    $meta = $site['meta'];
    $business = $site['business'];
    $ui = $site['ui'];
    require dirname(__DIR__) . '/views/site.php';
}
