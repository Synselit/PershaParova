<?php $hero = $site['hero']; $photo = $site['photos']['hero']; ?>
<section class="hero" aria-labelledby="hero-title">
    <picture class="hero-photo">
        <source media="(max-width: 640px)" srcset="<?= e(asset('images/hero-mobile.webp')) ?>">
        <img src="<?= e(photoUrl($photo)) ?>" alt="" width="<?= $photo['width'] ?>" height="<?= $photo['height'] ?>" fetchpriority="high">
    </picture>
    <div class="container hero-inner">
        <p class="eyebrow hero-eyebrow"><span aria-hidden="true"></span><?= e($hero['eyebrow']) ?></p>
        <h1 id="hero-title"><?= e($hero['title'][0]) ?> <br><em><?= e($hero['title'][1]) ?></em></h1>
        <p class="hero-intro"><?= e($hero['intro']) ?></p>
        <div class="hero-actions">
            <a class="button button-primary" href="#contacts"><?= e($ui['book']) ?><span aria-hidden="true">↗</span></a>
            <a class="text-link" href="#services"><?= e($hero['services']) ?><span aria-hidden="true">↓</span></a>
        </div>
        <p class="hero-credit"><?= e($hero['photoNote']) ?></p>
    </div>
</section>
<div class="hero-strip">
    <div class="container strip-inner">
        <a href="<?= e($business['route']) ?>" class="strip-location"><span class="location-mark" aria-hidden="true"></span><?= e($business['city'] . ' · ' . $business['address']) ?></a>
        <p><?= e($meta['demo']) ?></p>
        <a class="strip-phone" href="<?= e($business['telephone']) ?>"><?= e($business['phone']) ?><span aria-hidden="true">↗</span></a>
    </div>
</div>
