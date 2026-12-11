<?php $section = $site['comparison']; ?>
<section id="comparison" class="section comparison" aria-labelledby="comparison-title">
    <div class="container comparison-layout">
        <div class="comparison-copy">
            <p class="eyebrow"><?= e($section['label']) ?></p>
            <h2 id="comparison-title"><?= e($section['title']) ?></h2>
            <p id="comparison-help"><?= e($section['intro']) ?></p>
            <p class="comparison-notice"><?= e($section['notice']) ?></p>
        </div>
        <div class="comparison-frame" data-comparison>
            <?php foreach (['before', 'after'] as $side): ?>
                <?php $photo = $site['photos'][$side]; ?>
                <div class="comparison-image comparison-<?= e($side) ?>">
                    <img src="<?= e(photoUrl($photo)) ?>" alt="<?= e($photo['alt']) ?>" width="<?= $photo['width'] ?>" height="<?= $photo['height'] ?>" loading="lazy" decoding="async" draggable="false">
                    <span class="comparison-tag"><?= e($section[$side]) ?></span>
                </div>
            <?php endforeach; ?>
            <div class="comparison-divider" aria-hidden="true"><span>‹ ›</span></div>
            <input class="comparison-input" type="range" min="0" max="100" value="50" aria-label="<?= e($section['control']) ?>" aria-describedby="comparison-help" hidden>
        </div>
    </div>
</section>
