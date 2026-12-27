<?php
declare(strict_types=1);

$tour = $currentTour;
$tourTitle = $tour['title'][$lang];
$catLabel  = $T['tours']['categories'][$tour['category']] ?? '';
$waTour    = wa_url($config, $lang, $tourTitle);
$detailT   = $T['tours']['detail'];

// Pick up to 3 related tours
$related = [];
foreach ($toursData['items'] as $rSlug => $rTour) {
    if ($rSlug === $tour['slug']) continue;
    if ($rTour['category'] === $tour['category']) {
        $related[$rSlug] = $rTour;
    }
    if (count($related) >= 3) break;
}
if (count($related) < 3) {
    foreach ($toursData['featured_slugs'] as $fSlug) {
        if ($fSlug === $tour['slug'] || isset($related[$fSlug])) continue;
        if (isset($toursData['items'][$fSlug])) {
            $related[$fSlug] = $toursData['items'][$fSlug];
        }
        if (count($related) >= 3) break;
    }
}
?>

<section class="page-hero page-hero--photo">
    <div class="page-hero-bg" aria-hidden="true">
        <?= picture_tag($tour['image'], $tourTitle, '', true, '100vw') ?>
    </div>
    <div class="page-hero-scrim" aria-hidden="true"></div>
    <div class="container page-hero-inner">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="<?= e(url_for($lang, '')) ?>"><?= e($T['nav']['home']) ?></a>
            <span aria-hidden="true">/</span>
            <a href="<?= e(url_for($lang, 'tours')) ?>"><?= e($T['nav']['tours']) ?></a>
            <span aria-hidden="true">/</span>
            <span><?= e($tourTitle) ?></span>
        </nav>
        <h1 class="page-hero-title"><?= e($tourTitle) ?></h1>
        <p class="page-hero-sub"><?= e($tour['short'][$lang]) ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="tour-layout">
            <div class="tour-prose">
                <div class="tour-block">
                    <h2><?= e($detailT['overview_heading']) ?></h2>
                    <p><?= e($tour['overview'][$lang]) ?></p>
                </div>

                <div class="tour-block">
                    <h2><?= e($detailT['highlights_heading']) ?></h2>
                    <ul class="check-list">
                        <?php foreach ($tour['highlights'][$lang] as $hl): ?>
                            <li>
                                <svg class="check-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 6 9 17l-5-5"/>
                                </svg>
                                <span><?= e($hl) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <?php if (!empty($tour['gallery'])): ?>
                    <div class="tour-block">
                        <h2><?= e($detailT['gallery_heading']) ?></h2>
                        <div class="gallery-grid" style="margin-top: 1rem;" data-lightbox-group>
                            <?php foreach ($tour['gallery'] as $gIdx => $gImg): ?>
                                <button class="gallery-item" type="button"
                                        data-lightbox-src="<?= e(asset_url('images/' . $gImg . '.jpg')) ?>"
                                        data-lightbox-alt="<?= e($tourTitle) ?>">
                                    <?= picture_tag($gImg, $tourTitle, '', false, '(min-width: 960px) 22vw, 46vw') ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="tour-block">
                    <h2><?= e($detailT['info_heading']) ?></h2>
                    <p><?= e($detailT['info_note']) ?></p>
                    <table class="tour-info-table">
                        <tbody>
                            <?php foreach ($detailT['info_rows'] as $row): ?>
                                <tr>
                                    <th scope="row"><?= e($row['label']) ?></th>
                                    <td><?= e($row['value']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <a class="text-link" href="<?= e(url_for($lang, 'tours')) ?>">
                    <?= e($T['common']['back_to_tours']) ?>
                </a>
            </div>

            <aside class="tour-sidebar" aria-label="Tour enquiry">
                <span class="tour-card-cat"><?= e($catLabel) ?></span>
                <h2><?= e($detailT['enquire_box_title']) ?></h2>
                <p><?= e($detailT['enquire_box_desc']) ?></p>
                <a class="btn btn--wa btn--full" href="<?= e($waTour) ?>" target="_blank" rel="noopener noreferrer">
                    <?= e($T['common']['book_whatsapp']) ?>
                </a>
                <a class="btn btn--outline-dark btn--full" href="<?= e(url_for($lang, 'contact')) ?>?tour=<?= e(urlencode($tour['slug'])) ?>">
                    <?= e($T['common']['contact_us']) ?>
                </a>
                <div style="font-size: var(--text-xs); color: var(--color-muted); padding-top: 0.5rem; border-top: 1px solid var(--color-border-subtle);">
                    <strong><?= e($config['contact_person']) ?></strong><br>
                    <a href="tel:<?= e($config['phone_href']) ?>"><?= e($config['phone_display']) ?></a><br>
                    <?= e($config['location']) ?>
                </div>
            </aside>
        </div>
    </div>
</section>

<!-- Related Experiences -->
<section class="section section--warm">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title"><?= e($detailT['related_heading']) ?></h2>
            <a class="btn btn--outline-dark" href="<?= e(url_for($lang, 'tours')) ?>">
                <?= e($T['common']['view_all_tours']) ?>
            </a>
        </div>

        <div class="card-grid">
            <?php foreach ($related as $rSlug => $rTour): ?>
                <article class="tour-card">
                    <a class="tour-card-media" href="<?= e(url_for($lang, 'tours/' . $rSlug)) ?>">
                        <?= picture_tag($rTour['image'], $rTour['title'][$lang], '', false, '(min-width: 960px) 30vw, 94vw') ?>
                    </a>
                    <div class="tour-card-body">
                        <h3 class="tour-card-title">
                            <a href="<?= e(url_for($lang, 'tours/' . $rSlug)) ?>"><?= e($rTour['title'][$lang]) ?></a>
                        </h3>
                        <p class="tour-card-desc"><?= e($rTour['short'][$lang]) ?></p>
                        <div class="tour-card-actions">
                            <a class="text-link" href="<?= e(url_for($lang, 'tours/' . $rSlug)) ?>">
                                <?= e($T['common']['explore_more']) ?>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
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
