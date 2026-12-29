<?php
declare(strict_types=1);

$slides = $T['home']['hero_slides'];
$waGeneral = wa_url($config, $lang);
$waRiver   = wa_url($config, $lang, $toursData['items']['bentota-river-safari']['title'][$lang]);
$previewGallery = array_slice($galleryData, 0, 9);
?>

<!-- Section 1: Full-Width Hero Slider (Aerial Down South Direction) -->
<section class="hero" data-hero-slider>
    <div class="hero-slides" aria-hidden="true">
        <?php foreach ($slides as $idx => $slide): ?>
            <div class="hero-slide<?= $idx === 0 ? ' is-active' : '' ?>" data-hero-slide="<?= $idx ?>">
                <?= picture_tag($slide['image'], $slide['alt'], '', $idx === 0, '100vw') ?>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="hero-scrim" aria-hidden="true"></div>

    <div class="container hero-inner">
        <div class="hero-content">
            <div class="hero-trust">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/>
                </svg>
                <span><?= e($T['home']['trust_badge']) ?></span>
            </div>

            <h1 class="hero-title" data-hero-title><?= e($slides[0]['title']) ?></h1>
            <p class="hero-subtitle" data-hero-subtitle><?= e($slides[0]['subtitle']) ?></p>

            <div class="hero-actions">
                <a class="btn btn--primary" href="<?= e(url_for($lang, 'tours')) ?>">
                    <?= e($T['common']['explore_tours']) ?>
                </a>
                <a class="btn btn--glass" href="<?= e($waGeneral) ?>" target="_blank" rel="noopener noreferrer">
                    <?= e($T['common']['contact_whatsapp']) ?>
                </a>
            </div>
        </div>
    </div>

    <script type="application/json" data-hero-slides-json><?= json_encode(array_map(fn($s) => ['title' => $s['title'], 'subtitle' => $s['subtitle']], $slides), JSON_UNESCAPED_UNICODE) ?></script>

    <!-- Bottom Hero Controls: 01 — 05 + Arrows + Scroll Cue -->
    <div class="hero-controls">
        <div class="container hero-controls-inner">
            <div class="hero-pager">
                <div class="hero-counter" aria-live="polite">
                    <span data-hero-current>01</span>
                    <span class="hero-counter-line" aria-hidden="true"></span>
                    <span class="hero-counter-total"><?= str_pad((string) count($slides), 2, '0', STR_PAD_LEFT) ?></span>
                </div>
                <div class="hero-arrows">
                    <button class="hero-arrow" type="button" aria-label="Previous slide" data-hero-prev>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M15 18l-6-6 6-6"/></svg>
                    </button>
                    <button class="hero-arrow" type="button" aria-label="Next slide" data-hero-next>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 18l6-6-6-6"/></svg>
                    </button>
                </div>
            </div>

            <a class="hero-scroll-cue" href="#introduction" aria-label="<?= e($T['common']['scroll_down']) ?>">
                <span class="hero-scroll-dot"></span>
            </a>
        </div>
    </div>

    <!-- Subtle Right-Edge Vertical Navigation Tabs (Desktop) -->
    <nav class="hero-rail" aria-label="Quick section links">
        <a href="#destinations-section"><?= e($T['home']['rail_destinations']) ?></a>
        <a href="#river-safari-section"><?= e($T['home']['rail_river']) ?></a>
        <a href="#trust-section"><?= e($T['home']['rail_about']) ?></a>
    </nav>
</section>

<!-- Section 2: Introduction -->
<section class="section" id="introduction">
    <div class="container">
        <div class="split">
            <div>
                <h2 class="section-title"><?= e($T['home']['intro_heading']) ?></h2>
                <p class="section-subtitle"><?= e($T['home']['intro_lead']) ?></p>
                <p style="margin-top: 1rem;"><?= e($T['home']['intro_body']) ?></p>

                <ul class="check-list">
                    <?php foreach ($T['home']['intro_points'] as $point): ?>
                        <li>
                            <svg class="check-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 6 9 17l-5-5"/>
                            </svg>
                            <span><?= e($point) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div style="margin-top: 1.75rem;">
                    <a class="btn btn--outline-dark" href="<?= e(url_for($lang, 'about')) ?>">
                        <?= e($T['common']['read_about_us']) ?>
                    </a>
                </div>
            </div>

            <div class="split-media">
                <?= picture_tag('real/bentota-river-temple', 'Scenic island temple along the Bentota River in Sri Lanka', '', false, '(min-width: 960px) 46vw, 94vw') ?>
            </div>
        </div>
    </div>
</section>

<!-- Section 3: Featured Experiences -->
<section class="section section--warm" id="featured-experiences">
    <div class="container">
        <div class="section-header">
            <div class="section-header-copy">
                <h2 class="section-title"><?= e($T['home']['featured_heading']) ?></h2>
                <p class="section-subtitle"><?= e($T['home']['featured_subtitle']) ?></p>
            </div>
            <a class="btn btn--outline-dark" href="<?= e(url_for($lang, 'tours')) ?>">
                <?= e($T['common']['view_all_tours']) ?>
            </a>
        </div>

        <div class="card-grid">
            <?php foreach ($toursData['featured_slugs'] as $fSlug):
                if (!isset($toursData['items'][$fSlug])) continue;
                $tour = $toursData['items'][$fSlug];
                $tourTitle = $tour['title'][$lang];
                $tourCatLabel = $T['tours']['categories'][$tour['category']] ?? '';
            ?>
                <article class="tour-card">
                    <a class="tour-card-media" href="<?= e(url_for($lang, 'tours/' . $fSlug)) ?>">
                        <?= picture_tag($tour['image'], $tourTitle, '', false, '(min-width: 960px) 30vw, (min-width: 640px) 46vw, 94vw') ?>
                    </a>
                    <div class="tour-card-body">
                        <span class="tour-card-cat"><?= e($tourCatLabel) ?></span>
                        <h3 class="tour-card-title">
                            <a href="<?= e(url_for($lang, 'tours/' . $fSlug)) ?>"><?= e($tourTitle) ?></a>
                        </h3>
                        <p class="tour-card-desc"><?= e($tour['short'][$lang]) ?></p>
                        <div class="tour-card-actions">
                            <a class="text-link" href="<?= e(url_for($lang, 'tours/' . $fSlug)) ?>">
                                <?= e($T['common']['explore_more']) ?>
                            </a>
                            <a class="wa-inline-link" href="<?= e(wa_url($config, $lang, $tourTitle)) ?>" target="_blank" rel="noopener noreferrer">
                                <?= e($T['nav']['whatsapp_cta']) ?>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Section 4: Why Choose Us -->
<section class="section" id="why-choose-us">
    <div class="container">
        <div class="section-header">
            <div class="section-header-copy">
                <h2 class="section-title"><?= e($T['home']['why_heading']) ?></h2>
                <p class="section-subtitle"><?= e($T['home']['why_subtitle']) ?></p>
            </div>
        </div>

        <div class="why-grid">
            <?php foreach ($T['home']['why_items'] as $idx => $item): ?>
                <article class="why-card">
                    <div class="why-num">0<?= $idx + 1 ?></div>
                    <h3 class="why-title"><?= e($item['title']) ?></h3>
                    <p class="why-desc"><?= e($item['desc']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Section 5: Bentota River Safari Highlight -->
<section class="section river-highlight" id="river-safari-section">
    <div class="container">
        <div class="river-highlight-grid">
            <div class="river-highlight-media">
                <?= picture_tag('editorial/hero-river-safari', $toursData['items']['bentota-river-safari']['title'][$lang], '', false, '(min-width: 960px) 50vw, 94vw') ?>
            </div>
            <div class="river-highlight-copy">
                <h2><?= e($T['home']['river_heading']) ?></h2>
                <p><?= e($T['home']['river_desc']) ?></p>
                <div class="river-highlight-actions">
                    <a class="btn btn--primary" href="<?= e(url_for($lang, 'tours/bentota-river-safari')) ?>">
                        <?= e($T['home']['river_cta']) ?>
                    </a>
                    <a class="btn btn--outline-light" href="<?= e($waRiver) ?>" target="_blank" rel="noopener noreferrer">
                        <?= e($T['home']['river_wa']) ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 6: Destinations Grid -->
<section class="section section--warm" id="destinations-section">
    <div class="container">
        <div class="section-header">
            <div class="section-header-copy">
                <h2 class="section-title"><?= e($T['home']['dest_heading']) ?></h2>
                <p class="section-subtitle"><?= e($T['home']['dest_subtitle']) ?></p>
            </div>
            <a class="btn btn--outline-dark" href="<?= e(url_for($lang, 'destinations')) ?>">
                <?= e($T['nav']['destinations']) ?>
            </a>
        </div>

        <div class="dest-grid">
            <?php foreach ($destinationsData as $dSlug => $dest):
                $primaryTour = $dest['tours'][0] ?? '';
                $destHref = $primaryTour !== '' ? url_for($lang, 'tours/' . $primaryTour) : url_for($lang, 'destinations');
            ?>
                <a class="dest-tile" href="<?= e($destHref) ?>">
                    <?= picture_tag($dest['image'], $dest['name'][$lang] . ', Sri Lanka', '', false, '(min-width: 960px) 23vw, 46vw') ?>
                    <span class="dest-tile-overlay">
                        <span class="dest-tile-name"><?= e($dest['name'][$lang]) ?></span>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Section 7: Experience & Trust (Authentic Owner Photo) -->
<section class="section" id="trust-section">
    <div class="container">
        <div class="split">
            <div class="split-media split-media--portrait">
                <?= picture_tag('real/gamini-guests-1', $T['home']['trust_caption'], '', false, '(min-width: 960px) 46vw, 94vw') ?>
                <div class="media-caption"><?= e($T['home']['trust_caption']) ?></div>
            </div>

            <div>
                <h2 class="section-title"><?= e($T['home']['trust_heading']) ?></h2>
                <p style="margin-top: 1rem;"><?= e($T['home']['trust_body_1']) ?></p>
                <p><?= e($T['home']['trust_body_2']) ?></p>
                <div class="hero-actions" style="margin-top: 1.75rem;">
                    <a class="btn btn--wa" href="<?= e($waGeneral) ?>" target="_blank" rel="noopener noreferrer">
                        <?= e($T['common']['chat_whatsapp']) ?>
                    </a>
                    <a class="btn btn--outline-dark" href="<?= e(url_for($lang, 'about')) ?>">
                        <?= e($T['nav']['about']) ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 7B: Genuine Google Reviews Carousel -->
<?php if (!empty($reviewsData)): ?>
<section class="section section--warm" id="reviews-section" data-reviews-carousel>
    <div class="container">
        <div class="section-header">
            <div class="section-header-copy">
                <h2 class="section-title"><?= e($T['home']['reviews_heading']) ?></h2>
                <p class="section-subtitle"><?= e($T['home']['reviews_subtitle']) ?></p>
            </div>
            <div class="reviews-header-actions">
                <div class="reviews-nav">
                    <button class="reviews-arrow" type="button" aria-label="Previous review" data-reviews-prev>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M15 18l-6-6 6-6"/></svg>
                    </button>
                    <button class="reviews-arrow" type="button" aria-label="Next review" data-reviews-next>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 18l6-6-6-6"/></svg>
                    </button>
                </div>
                <?php if (!empty($config['google_profile_url'])): ?>
                    <a class="btn btn--outline-dark" href="<?= e($config['google_profile_url']) ?>" target="_blank" rel="noopener noreferrer">
                        <?= e($T['common']['view_on_google']) ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="reviews-track" data-reviews-track tabindex="0" aria-label="Guest reviews">
            <?php foreach ($reviewsData as $rev): ?>
                <article class="review-card">
                    <div class="review-stars" aria-label="<?= (int) $rev['rating'] ?> out of 5 stars">
                        <?php for ($s = 0; $s < (int) $rev['rating']; $s++): ?>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/>
                            </svg>
                        <?php endfor; ?>
                    </div>
                    <blockquote class="review-quote">
                        <p>&ldquo;<?= e($rev['text'][$lang] ?? $rev['text']['en']) ?>&rdquo;</p>
                    </blockquote>
                    <div class="review-footer">
                        <span class="review-author"><?= e($rev['author']) ?></span>
                        <span class="review-source"><?= e($T['home']['reviews_source']) ?></span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="reviews-dots" data-reviews-dots aria-hidden="true">
            <?php foreach ($reviewsData as $rIdx => $_): ?>
                <button class="reviews-dot<?= $rIdx === 0 ? ' is-active' : '' ?>" type="button" data-reviews-dot="<?= $rIdx ?>"></button>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Section 8: Gallery Preview -->
<section class="section" id="gallery-preview">
    <div class="container">
        <div class="section-header">
            <div class="section-header-copy">
                <h2 class="section-title"><?= e($T['home']['gallery_heading']) ?></h2>
                <p class="section-subtitle"><?= e($T['home']['gallery_subtitle']) ?></p>
            </div>
            <a class="btn btn--outline-dark" href="<?= e(url_for($lang, 'gallery')) ?>">
                <?= e($T['common']['view_full_gallery']) ?>
            </a>
        </div>

        <div class="gallery-grid">
            <?php foreach ($previewGallery as $item): ?>
                <a class="gallery-item" href="<?= e(url_for($lang, 'gallery')) ?>">
                    <?= picture_tag($item['image'], $item['alt'][$lang], '', false, '(min-width: 640px) 30vw, 46vw') ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Section 8B: Frequently Asked Questions (Clean Editorial Two-Column Layout) -->
<?php if (!empty($T['home']['faq_items'])): ?>
<section class="section section--warm" id="faq-section">
    <div class="container">
        <div class="faq-layout">
            <div class="faq-intro">
                <h2 class="section-title"><?= e($T['home']['faq_heading']) ?></h2>
                <p class="section-subtitle"><?= e($T['home']['faq_subtitle']) ?></p>
                <div class="faq-intro-cta">
                    <a class="btn btn--outline-dark" href="<?= e($waGeneral) ?>" target="_blank" rel="noopener noreferrer">
                        <?= e($T['common']['chat_whatsapp']) ?>
                    </a>
                </div>
            </div>

            <div class="faq-list">
                <?php foreach ($T['home']['faq_items'] as $idx => $faq): ?>
                    <details class="faq-item"<?= $idx === 0 ? ' open' : '' ?>>
                        <summary class="faq-question">
                            <span class="faq-num">0<?= $idx + 1 ?></span>
                            <span class="faq-q-text"><?= e($faq['q']) ?></span>
                            <span class="faq-icon" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                                    <path d="M12 5v14M5 12h14"/>
                                </svg>
                            </span>
                        </summary>
                        <div class="faq-answer">
                            <p><?= e($faq['a']) ?></p>
                        </div>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Section 9: Final CTA -->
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
