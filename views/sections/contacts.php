<?php $section = $site['contacts']; ?>
<section id="contacts" class="section contacts" aria-labelledby="contacts-title">
    <div class="container contacts-layout">
        <div class="contact-cta">
            <p class="eyebrow"><?= e($section['label']) ?></p>
            <h2 id="contacts-title"><?= e($section['title']) ?></h2>
            <p><?= e($section['intro']) ?></p>
            <div class="contact-actions">
                <a class="button button-dark" href="<?= e($business['telephone']) ?>"><?= e($ui['call']) ?><span aria-hidden="true">↗</span></a>
                <a class="text-link" href="<?= e($business['instagram']) ?>"><?= e($section['write']) ?><span aria-hidden="true">↗</span></a>
            </div>
        </div>
        <div class="contact-info">
            <dl>
                <div>
                    <dt><?= e($section['addressLabel']) ?></dt>
                    <dd><?= e($business['city'] . ', ' . $business['address']) ?></dd>
                </div>
                <div>
                    <dt><?= e($section['phoneLabel']) ?></dt>
                    <dd><a href="<?= e($business['telephone']) ?>"><?= e($business['phone']) ?></a></dd>
                </div>
                <div>
                    <dt><?= e($section['instagramLabel']) ?></dt>
                    <dd><a href="<?= e($business['instagram']) ?>"><?= e($business['handle']) ?></a></dd>
                </div>
            </dl>
            <p><?= e($section['hoursNote']) ?></p>
            <a class="button button-outline" href="<?= e($business['route']) ?>"><?= e($section['routeLabel']) ?><span aria-hidden="true">↗</span></a>
        </div>
    </div>
</section>
