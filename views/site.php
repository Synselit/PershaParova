<!doctype html>
<html lang="<?= e($meta['lang']) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="<?= e($meta['robots']) ?>">
    <meta name="description" content="<?= e($meta['description']) ?>">
    <meta name="theme-color" content="#101214">
    <title><?= e($meta['title']) ?></title>
    <link rel="icon" href="<?= e(asset('mark.png')) ?>" type="image/png">
    <link rel="stylesheet" href="<?= e(asset('site.css')) ?>">
    <script src="<?= e(asset('site.js')) ?>" defer></script>
</head>
<body id="top">
    <a class="skip" href="#main"><?= e($ui['skip']) ?></a>
    <?php require __DIR__ . '/partials/header.php'; ?>
    <main id="main" tabindex="-1">
        <?php require __DIR__ . '/sections/hero.php'; ?>
        <?php require __DIR__ . '/sections/services.php'; ?>
        <?php require __DIR__ . '/sections/about.php'; ?>
        <?php require __DIR__ . '/sections/comparison.php'; ?>
        <?php require __DIR__ . '/sections/gallery.php'; ?>
        <?php require __DIR__ . '/sections/faq.php'; ?>
        <?php require __DIR__ . '/sections/contacts.php'; ?>
    </main>
    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
