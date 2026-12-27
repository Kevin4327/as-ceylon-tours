<?php
declare(strict_types=1);

$galleryCats = $T['gallery']['categories'];
$waGeneral = wa_url($config, $lang);
?>

<section class="page-hero page-hero--photo">
    <div class="page-hero-bg" aria-hidden="true">
        <?= picture_tag('editorial/tour-galle-fort', $T['gallery']['hero_heading'], '', true, '100vw') ?>
    </div>
    <div class="page-hero-scrim" aria-hidden="true"></div>
    <div class="container page-hero-inner">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="<?= e(url_for($lang, '')) ?>"><?= e($T['nav']['home']) ?></a>
            <span aria-hidden="true">/</span>
            <span><?= e($T['nav']['gallery']) ?></span>
        </nav>
        <h1 class="page-hero-title"><?= e($T['gallery']['hero_heading']) ?></h1>
        <p class="page-hero-sub"><?= e($T['gallery']['hero_sub']) ?></p>
    </div>
</section>

<section class="section" data-gallery-root>
    <div class="container">
        <div class="filter-bar" role="tablist" aria-label="Gallery categories">
            <?php foreach ($galleryCats as $catKey => $catLabel): ?>
                <button class="filter-btn<?= $catKey === 'all' ? ' is-active' : '' ?>"
                        type="button"
                        data-gallery-filter="<?= e($catKey) ?>"
                        aria-pressed="<?= $catKey === 'all' ? 'true' : 'false' ?>">
                    <?= e($catLabel) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="gallery-grid" data-lightbox-group>
            <?php foreach ($galleryData as $item):
                $altText = $item['alt'][$lang] ?? $item['alt']['en'];
            ?>
                <button class="gallery-item"
                        type="button"
                        data-gallery-item="<?= e($item['category']) ?>"
                        data-lightbox-src="<?= e(asset_url('images/' . $item['image'] . '.jpg')) ?>"
                        data-lightbox-alt="<?= e($altText) ?>">
                    <?= picture_tag($item['image'], $altText, '', false, '(min-width: 640px) 30vw, 46vw') ?>
                </button>
            <?php endforeach; ?>
        </div>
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

<!-- Accessible Lightbox -->
<div class="lightbox" hidden data-lightbox role="dialog" aria-modal="true" aria-label="Photo viewer">
    <button class="lightbox-btn lightbox-close" type="button" aria-label="<?= e($T['gallery']['lightbox_close']) ?>" data-lightbox-close>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
    </button>
    <button class="lightbox-btn lightbox-prev" type="button" aria-label="<?= e($T['gallery']['lightbox_prev']) ?>" data-lightbox-prev>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M15 18l-6-6 6-6"/></svg>
    </button>
    <figure class="lightbox-figure">
        <img class="lightbox-img" src="" alt="" data-lightbox-img>
        <figcaption class="lightbox-caption" data-lightbox-caption></figcaption>
    </figure>
    <button class="lightbox-btn lightbox-next" type="button" aria-label="<?= e($T['gallery']['lightbox_next']) ?>" data-lightbox-next>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 18l6-6-6-6"/></svg>
    </button>
</div>
