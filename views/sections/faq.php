<?php $section = $site['faq']; $reviews = $site['reviews']; ?>
<section id="reviews" class="reviews" aria-labelledby="reviews-title">
    <div class="container reviews-inner">
        <div><h2 id="reviews-title"><?= e($reviews['title']) ?></h2><p><?= e($reviews['intro']) ?></p></div>
        <div class="reviews-links">
            <?php foreach ($reviews['links'] as $link): ?>
                <a class="button button-outline" href="<?= e($link['url']) ?>"><?= e($link['label']) ?><span aria-hidden="true">↗</span></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section id="faq" class="section faq" aria-labelledby="faq-title">
    <div class="container faq-layout">
        <div><p class="eyebrow"><?= e($section['label']) ?></p><h2 id="faq-title"><?= e($section['title']) ?></h2></div>
        <div class="faq-list">
            <?php foreach ($section['items'] as $item): ?>
                <details>
                    <summary><?= e($item['question']) ?><span class="plus" aria-hidden="true"></span></summary>
                    <p><?= e($item['answer']) ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>
