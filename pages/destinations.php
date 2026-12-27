<?php
declare(strict_types=1);

$waGeneral = wa_url($config, $lang);

// Real GPS coordinates [lat, lng] for all 11 Sri Lanka destinations
$geoCoords = [
    'bentota'      => [6.4211, 79.9988],
    'hikkaduwa'    => [6.1395, 80.1063],
    'galle'        => [6.0329, 80.2168],
    'sinharaja'    => [6.4056, 80.4600],
    'udawalawe'    => [6.4746, 80.8987],
    'yala'         => [6.3728, 81.5169],
    'ella'         => [6.8667, 81.0466],
    'nuwara-eliya' => [6.9497, 80.7891],
    'kandy'        => [7.2906, 80.6337],
    'dambulla'     => [7.8567, 80.6492],
    'sigiriya'     => [7.9570, 80.7603],
];

// Build lightweight JSON payload for Leaflet map & spotlight panel
$mapPayload = [];
foreach ($destinationsData as $dSlug => $dest) {
    $tourLinks = [];
    foreach ($dest['tours'] as $tSlug) {
        if (!isset($toursData['items'][$tSlug])) continue;
        $tourLinks[] = [
            'title' => $toursData['items'][$tSlug]['title'][$lang],
            'url'   => url_for($lang, 'tours/' . $tSlug),
        ];
    }
    $coords = $geoCoords[$dSlug] ?? [7.0, 80.7];
    $mapPayload[$dSlug] = [
        'slug'   => $dSlug,
        'name'   => $dest['name'][$lang],
        'intro'  => $dest['intro'][$lang],
        'image'  => asset_url('images/' . $dest['image'] . '.jpg'),
        'lat'    => $coords[0],
        'lng'    => $coords[1],
        'isHome' => ($dSlug === 'bentota'),
        'homeLabel' => $T['destinations']['home_base'],
        'tours'  => $tourLinks,
        'waUrl'  => wa_url($config, $lang, $dest['name'][$lang]),
    ];
}
$firstDest = $mapPayload['bentota'];
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">

<section class="page-hero page-hero--photo">
    <div class="page-hero-bg" aria-hidden="true">
        <?= picture_tag('editorial/tour-sigiriya', $T['destinations']['hero_heading'], '', true, '100vw') ?>
    </div>
    <div class="page-hero-scrim" aria-hidden="true"></div>
    <div class="container page-hero-inner">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="<?= e(url_for($lang, '')) ?>"><?= e($T['nav']['home']) ?></a>
            <span aria-hidden="true">/</span>
            <span><?= e($T['nav']['destinations']) ?></span>
        </nav>
        <h1 class="page-hero-title"><?= e($T['destinations']['hero_heading']) ?></h1>
        <p class="page-hero-sub"><?= e($T['destinations']['hero_sub']) ?></p>
    </div>
</section>

<!-- Interactive Real Sri Lanka Map (Leaflet + CartoDB Voyager) -->
<section class="section section--warm" data-sl-map-root>
    <div class="container">
        <div class="section-header">
            <div class="section-header-copy">
                <h2 class="section-title"><?= e($T['destinations']['map_heading']) ?></h2>
                <p class="section-subtitle"><?= e($T['destinations']['map_hint']) ?></p>
            </div>
        </div>

        <div class="sl-map-layout">
            <div class="sl-map-canvas sl-map-canvas--leaflet">
                <div id="sl-leaflet-map" class="sl-leaflet-map" role="region" aria-label="Interactive map of Sri Lanka showing A S Ceylon Tours destinations"></div>
            </div>

            <!-- Live Destination Spotlight Panel -->
            <div class="sl-map-panel" data-map-panel>
                <div class="sl-map-panel-media">
                    <img src="<?= e($firstDest['image']) ?>" alt="<?= e($firstDest['name']) ?>" data-map-img>
                </div>
                <div class="sl-map-panel-body">
                    <div class="sl-map-panel-head">
                        <h3 class="sl-map-panel-title" data-map-title><?= e($firstDest['name']) ?></h3>
                        <span class="sl-map-home-badge" data-map-home-badge><?= e($T['destinations']['home_base']) ?></span>
                    </div>
                    <p class="sl-map-panel-intro" data-map-intro><?= e($firstDest['intro']) ?></p>

                    <div class="sl-map-panel-tours">
                        <span class="sl-map-panel-label"><?= e($T['destinations']['experiences_label']) ?></span>
                        <div class="dest-tour-links" data-map-tours>
                            <?php foreach ($firstDest['tours'] as $tl): ?>
                                <a class="tag-link" href="<?= e($tl['url']) ?>"><?= e($tl['title']) ?></a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="sl-map-panel-actions">
                        <a class="btn btn--wa" href="<?= e($firstDest['waUrl']) ?>" target="_blank" rel="noopener noreferrer" data-map-wa>
                            <?= e($T['common']['book_whatsapp']) ?>
                        </a>
                        <a class="btn btn--outline-dark" href="#bentota" data-map-jump>
                            <?= e($T['common']['explore_more']) ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Destination Pills -->
        <div class="sl-map-pills" role="tablist" aria-label="Sri Lanka destinations">
            <?php foreach ($destinationsData as $dSlug => $dest): ?>
                <button class="filter-btn<?= $dSlug === 'bentota' ? ' is-active' : '' ?>"
                        type="button"
                        data-map-pill="<?= e($dSlug) ?>"
                        aria-pressed="<?= $dSlug === 'bentota' ? 'true' : 'false' ?>">
                    <?= e($dest['name'][$lang]) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <script type="application/json" data-sl-map-json><?= json_encode($mapPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
    </div>
</section>

<!-- Full Destination Cards Grid -->
<section class="section">
    <div class="container">
        <p class="section-subtitle" style="margin-bottom: 2.25rem; max-width: 72ch;">
            <?= e($T['destinations']['note']) ?>
        </p>

        <div class="dest-detail-grid">
            <?php foreach ($destinationsData as $dSlug => $dest): ?>
                <article class="dest-detail-card" id="<?= e($dSlug) ?>">
                    <div class="dest-detail-media">
                        <?= picture_tag($dest['image'], $dest['name'][$lang] . ', Sri Lanka', '', false, '(min-width: 640px) 46vw, 94vw') ?>
                    </div>
                    <div class="dest-detail-body">
                        <h2 class="dest-detail-title"><?= e($dest['name'][$lang]) ?></h2>
                        <p class="dest-detail-intro"><?= e($dest['intro'][$lang]) ?></p>

                        <?php if (!empty($dest['tours'])): ?>
                            <div class="dest-tour-links" aria-label="<?= e($T['destinations']['experiences_label']) ?>">
                                <?php foreach ($dest['tours'] as $tSlug):
                                    if (!isset($toursData['items'][$tSlug])) continue;
                                ?>
                                    <a class="tag-link" href="<?= e(url_for($lang, 'tours/' . $tSlug)) ?>">
                                        <?= e($toursData['items'][$tSlug]['title'][$lang]) ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </article>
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
                <a class="btn btn--outline-light" href="<?= e(url_for($lang, 'tours')) ?>">
                    <?= e($T['common']['explore_tours']) ?>
                </a>
            </div>
        </div>
    </div>
</section>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin="" defer></script>
