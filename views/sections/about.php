<?php $section = $site['about']; $photo = $site['photos']['finish']; ?>
<section id="about" class="section about" aria-labelledby="about-title">
    <div class="container about-layout">
        <div class="about-photo">
            <img src="<?= e(photoUrl($photo)) ?>" alt="<?= e($photo['alt']) ?>" width="<?= $photo['width'] ?>" height="<?= $photo['height'] ?>" loading="lazy" decoding="async">
            <span class="photo-label"><?= e($ui['photoLabel']) ?></span>
        </div>
        <div class="about-copy">
            <p class="eyebrow"><?= e($section['label']) ?></p>
            <h2 id="about-title"><?= e($section['title']) ?></h2>
            <p class="about-intro"><?= e($section['intro']) ?></p>
            <ul class="benefits">
                <?php foreach ($section['benefits'] as $benefit): ?>
                    <li><h3><?= e($benefit['title']) ?></h3><p><?= e($benefit['text']) ?></p></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
