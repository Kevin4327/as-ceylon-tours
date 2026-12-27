<?php
declare(strict_types=1);

$categories = $toursData['categories'];
$waGeneral = wa_url($config, $lang);
?>

<section class="page-hero page-hero--photo">
    <div class="page-hero-bg" aria-hidden="true">
        <?= picture_tag('editorial/hero-sea-fishing', $T['tours']['hero_heading'], '', true, '100vw') ?>
    </div>
    <div class="page-hero-scrim" aria-hidden="true"></div>
    <div class="container page-hero-inner">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="<?= e(url_for($lang, '')) ?>"><?= e($T['nav']['home']) ?></a>
            <span aria-hidden="true">/</span>
            <span><?= e($T['nav']['tours']) ?></span>
        </nav>
        <h1 class="page-hero-title"><?= e($T['tours']['hero_heading']) ?></h1>
        <p class="page-hero-sub"><?= e($T['tours']['hero_sub']) ?></p>
    </div>
</section>

<section class="section" data-tour-filter-root>
    <div class="container">
        <div class="filter-bar" role="tablist" aria-label="Tour categories">
            <button class="filter-btn is-active" type="button" data-tour-filter="all" aria-pressed="true">
                <?= e($T['common']['all_categories']) ?>
            </button>
            <?php foreach ($categories as $catKey): ?>
                <button class="filter-btn" type="button" data-tour-filter="<?= e($catKey) ?>" aria-pressed="false">
                    <?= e($T['tours']['categories'][$catKey]) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <?php foreach ($categories as $catKey):
            $catTours = array_filter($toursData['items'], fn($item) => $item['category'] === $catKey);
            if (empty($catTours)) continue;
        ?>
            <div class="tour-category-block" data-tour-category="<?= e($catKey) ?>">
                <h2 class="tour-category-title"><?= e($T['tours']['categories'][$catKey]) ?></h2>
                <div class="card-grid">
                    <?php foreach ($catTours as $tSlug => $tour):
                        $tTitle = $tour['title'][$lang];
                    ?>
                        <article class="tour-card">
                            <a class="tour-card-media" href="<?= e(url_for($lang, 'tours/' . $tSlug)) ?>">
                                <?= picture_tag($tour['image'], $tTitle, '', false, '(min-width: 960px) 30vw, (min-width: 640px) 46vw, 94vw') ?>
                            </a>
                            <div class="tour-card-body">
                                <span class="tour-card-cat"><?= e($T['tours']['categories'][$catKey]) ?></span>
                                <h3 class="tour-card-title">
                                    <a href="<?= e(url_for($lang, 'tours/' . $tSlug)) ?>"><?= e($tTitle) ?></a>
                                </h3>
                                <p class="tour-card-desc"><?= e($tour['short'][$lang]) ?></p>
                                <div class="tour-card-actions">
                                    <a class="text-link" href="<?= e(url_for($lang, 'tours/' . $tSlug)) ?>">
                                        <?= e($T['common']['explore_more']) ?>
                                    </a>
                                    <a class="wa-inline-link" href="<?= e(wa_url($config, $lang, $tTitle)) ?>" target="_blank" rel="noopener noreferrer">
                                        <?= e($T['nav']['whatsapp_cta']) ?>
                                    </a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="section section--ocean">
    <div class="container">
        <div class="cta-band">
            <div class="cta-band-copy">
                <h2 class="section-title"><?= e($T['home']['cta_heading']) ?></h2>
                <p class="section-subtitle"><?= e($T['home']['cta_desc']) ?></p>
            </div>
            <div class="cta-band-actions">
                <a class="btn btn--wa" href="<?= e($waGeneral) ?>" target="_blank" rel="noopener noreferrer">
                    <?= e($T['common']['chat_whatsapp']) ?>
                </a>
                <a class="btn btn--outline-light" href="<?= e(url_for($lang, 'contact')) ?>">
                    <?= e($T['common']['contact_us']) ?>
                </a>
            </div>
        </div>
    </div>
</section>
