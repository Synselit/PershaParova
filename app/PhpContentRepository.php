<?php

declare(strict_types=1);

require_once __DIR__ . '/ContentRepository.php';

final class PhpContentRepository implements ContentRepository
{
    public function getSite(): array
    {
        return require dirname(__DIR__) . '/content/site.php';
    }
}
