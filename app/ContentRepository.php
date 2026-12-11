<?php

declare(strict_types=1);

interface ContentRepository
{
    /** @return array<string, mixed> */
    public function getSite(): array;
}
