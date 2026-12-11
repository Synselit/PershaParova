<?php

declare(strict_types=1);

$root = dirname(__DIR__);
require $root . '/app/PhpContentRepository.php';
require $root . '/app/render.php';

function makeDirectory(string $path): void
{
    if (!is_dir($path) && !mkdir($path, 0755, true) && !is_dir($path)) {
        throw new RuntimeException('Не вдалося створити каталог ' . $path);
    }
}

function putOutput(string $path, string $content): void
{
    if (file_put_contents($path, $content) !== strlen($content)) {
        throw new RuntimeException('Не вдалося записати ' . $path);
    }
}

try {
    $output = $root . '/dist';
    $source = $root . '/public/assets';
    ob_start();
    try {
        renderSite((new PhpContentRepository())->getSite());
        $html = (string) ob_get_contents();
    } finally {
        ob_end_clean();
    }

    $assets = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($source, FilesystemIterator::SKIP_DOTS));
    foreach ($assets as $file) {
        $target = $output . '/assets' . substr($file->getPathname(), strlen($source));
        makeDirectory(dirname($target));
        if (!$file->isFile() || !copy($file->getPathname(), $target)) {
            throw new RuntimeException('Не вдалося скопіювати ' . $file->getFilename());
        }
    }
    putOutput($output . '/.nojekyll', '');
    putOutput($output . '/index.html', $html);
    fwrite(STDOUT, "Статичну версію зібрано в dist/\n");
} catch (Throwable $error) {
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
}
