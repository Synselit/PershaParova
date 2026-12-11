<?php $section = $site['serviceSection']; ?>
<section id="services" class="section services" aria-labelledby="services-title">
    <div class="container">
        <div class="section-head">
            <div>
                <p class="eyebrow"><?= e($section['label']) ?></p>
                <h2 id="services-title"><?= e($section['title']) ?></h2>
            </div>
            <p><?= e($section['intro']) ?></p>
        </div>
        <div class="service-grid">
            <?php foreach ($site['services'] as $service): ?>
                <article class="service-card<?= isset($service['photo']) ? ' service-featured' : '' ?>" id="service-<?= e($service['id']) ?>">
                    <?php if (isset($service['photo'])): ?>
                        <?php $photo = $site['photos'][$service['photo']]; ?>
                        <div class="service-photo">
                            <img src="<?= e(photoUrl($photo)) ?>" alt="<?= e($photo['alt']) ?>" width="<?= $photo['width'] ?>" height="<?= $photo['height'] ?>" loading="lazy" decoding="async">
                            <span class="photo-label"><?= e($ui['photoLabel']) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="service-body">
                        <h3><?= e($service['title']) ?></h3>
                        <p><?= e($service['summary']) ?></p>
                        <details class="service-details">
                            <summary>
                                <?= e($ui['details']) ?><span class="sr-only"> · <?= e($service['title']) ?></span>
                                <span class="plus" aria-hidden="true"></span>
                            </summary>
                            <div class="service-detail-body">
                                <p><?= e($service['detail']) ?></p>
                                <a class="text-link" href="#contacts"><?= e($ui['book']) ?><span aria-hidden="true">↗</span></a>
                            </div>
                        </details>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
