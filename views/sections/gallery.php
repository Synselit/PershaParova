<?php $section = $site['gallery']; $initialPhoto = $site['photos'][$section['photos'][0]]; ?>
<section id="gallery" class="section gallery" aria-labelledby="gallery-title">
    <div class="container">
        <div class="section-head">
            <div>
                <p class="eyebrow"><?= e($section['label']) ?></p>
                <h2 id="gallery-title"><?= e($section['title']) ?></h2>
            </div>
            <p><?= e($meta['demoMedia']) ?></p>
        </div>
        <div class="gallery-grid">
            <?php foreach ($section['photos'] as $key): ?>
                <?php $photo = $site['photos'][$key]; ?>
                <a class="gallery-tile" href="<?= e(photoUrl($photo)) ?>" data-gallery-item aria-label="<?= e($ui['openImage'] . ' · ' . $photo['caption']) ?>">
                    <img src="<?= e(photoUrl($photo)) ?>" alt="<?= e($photo['alt']) ?>" width="<?= $photo['width'] ?>" height="<?= $photo['height'] ?>" loading="lazy" decoding="async">
                    <span class="gallery-overlay"><span data-caption><?= e($photo['caption']) ?></span><span class="gallery-expand plus" aria-hidden="true"></span></span>
                </a>
            <?php endforeach; ?>
        </div>
        <dialog id="lightbox" class="lightbox" aria-labelledby="lightbox-title" aria-describedby="lightbox-note">
            <button type="button" class="lightbox-close icon-button" data-close aria-label="<?= e($ui['close']) ?>" autofocus>×</button>
            <div class="lightbox-stage">
                <button type="button" class="icon-button" data-step="-1" aria-label="<?= e($ui['previous']) ?>">‹</button>
                <figure>
                    <img src="<?= e(photoUrl($initialPhoto)) ?>" alt="<?= e($initialPhoto['alt']) ?>" data-lightbox-image loading="lazy">
                    <figcaption>
                        <div id="lightbox-title" aria-live="polite"></div>
                        <small id="lightbox-note"><?= e($meta['demoMedia']) ?></small>
                    </figcaption>
                </figure>
                <button type="button" class="icon-button" data-step="1" aria-label="<?= e($ui['next']) ?>">›</button>
            </div>
        </dialog>
    </div>
</section>
