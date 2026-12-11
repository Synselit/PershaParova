<?php

declare(strict_types=1);

$root = dirname(__DIR__);
require_once $root . '/app/PhpContentRepository.php';
require_once $root . '/app/render.php';

header('Content-Type: text/html; charset=UTF-8');
$site = (new PhpContentRepository())->getSite();
header('X-Robots-Tag: ' . $site['meta']['robots']);
renderSite($site);
