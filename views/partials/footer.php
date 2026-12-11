<footer class="footer">
    <div class="container footer-main">
        <?php require __DIR__ . '/wordmark.php'; ?>
        <nav aria-label="<?= e($ui['footerNavLabel']) ?>">
            <?php foreach ($site['navigation'] as $target => $label): ?>
                <a href="#<?= e($target) ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
        <a class="footer-top" href="#top"><?= e($ui['top']) ?> <span aria-hidden="true">↑</span></a>
    </div>
    <div class="container footer-legal">
        <p><?= e($meta['demo']) ?></p>
        <p><?= e($meta['demoMedia']) ?></p>
    </div>
</footer>
<div class="mobile-book">
    <a class="button button-primary" href="#contacts"><?= e($ui['book']) ?><span aria-hidden="true">↗</span></a>
</div>
