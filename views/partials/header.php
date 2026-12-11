<header class="header">
    <div class="container header-inner">
        <?php require __DIR__ . '/wordmark.php'; ?>
        <button class="menu-toggle" type="button" aria-controls="main-nav" aria-expanded="false" hidden>
            <?= e($ui['menu']) ?><span class="menu-glyph" aria-hidden="true"></span>
        </button>
        <nav class="main-nav" id="main-nav" aria-label="<?= e($ui['navLabel']) ?>">
            <?php foreach ($site['navigation'] as $target => $label): ?>
                <a href="#<?= e($target) ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
        <a class="button button-outline header-book" href="#contacts"><?= e($ui['book']) ?><span aria-hidden="true">↗</span></a>
    </div>
</header>
