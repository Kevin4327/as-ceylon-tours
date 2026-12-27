<?php
declare(strict_types=1);

$waGeneral = wa_url($config, $lang);

/**
 * Geographic pin positions projected onto the Sri Lanka SVG (viewBox 0 0 420 600)
 * Formula: x = 30 + (lon - 79.45) / 2.65 * 360, y = 570 - (lat - 5.80) / 4.15 * 540
 */
$mapPins = [
    'bentota'      => ['x' => 105, 'y' => 489, 'lx' => 92,  'ly' => 486, 'anchor' => 'end',   'home' => true],
    'hikkaduwa'    => ['x' => 118, 'y' => 526, 'lx' => 104, 'ly' => 526, 'anchor' => 'end',   'home' => false],
    'galle'        => ['x' => 135, 'y' => 540, 'lx' => 135, 'ly' => 560, 'anchor' => 'middle','home' => false],
    'sinharaja'    => ['x' => 167, 'y' => 491, 'lx' => 167, 'ly' => 510, 'anchor' => 'middle','home' => false],
    'udawalawe'    => ['x' => 226, 'y' => 487, 'lx' => 226, 'ly' => 506, 'anchor' => 'middle','home' => false],
    'yala'         => ['x' => 311, 'y' => 496, 'lx' => 324, 'ly' => 500, 'anchor' => 'start', 'home' => false],
    'ella'         => ['x' => 247, 'y' => 431, 'lx' => 260, 'ly' => 435, 'anchor' => 'start', 'home' => false],
    'nuwara-eliya' => ['x' => 211, 'y' => 418, 'lx' => 198, 'ly' => 420, 'anchor' => 'end',   'home' => false],
    'kandy'        => ['x' => 192, 'y' => 376, 'lx' => 178, 'ly' => 379, 'anchor' => 'end',   'home' => false],
    'dambulla'     => ['x' => 193, 'y' => 302, 'lx' => 179, 'ly' => 306, 'anchor' => 'end',   'home' => false],
    'sigiriya'     => ['x' => 208, 'y' => 289, 'lx' => 222, 'ly' => 292, 'anchor' => 'start', 'home' => false],
];

// Build lightweight JSON payload for interactive spotlight panel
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
    $mapPayload[$dSlug] = [
        'slug'   => $dSlug,
        'name'   => $dest['name'][$lang],
        'intro'  => $dest['intro'][$lang],
        'image'  => asset_url('images/' . $dest['image'] . '.jpg'),
        'isHome' => ($dSlug === 'bentota'),
        'tours'  => $tourLinks,
        'waUrl'  => wa_url($config, $lang, $dest['name'][$lang]),
    ];
}
$firstDest = $mapPayload['bentota'];
?>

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

<!-- Interactive Sri Lanka Map Section -->
<section class="section section--warm" data-sl-map-root>
    <div class="container">
        <div class="section-header">
            <div class="section-header-copy">
                <h2 class="section-title"><?= e($T['destinations']['map_heading']) ?></h2>
                <p class="section-subtitle"><?= e($T['destinations']['map_hint']) ?></p>
            </div>
        </div>

        <div class="sl-map-layout">
            <div class="sl-map-canvas">
                <svg class="sl-map-svg" viewBox="0 0 420 600" role="img" aria-label="Map of Sri Lanka showing A S Ceylon Tours destinations">
                    <!-- Subtle ocean latitude/longitude grid lines -->
                    <g class="sl-map-grid" aria-hidden="true">
                        <line x1="0" y1="150" x2="420" y2="150"/>
                        <line x1="0" y1="300" x2="420" y2="300"/>
                        <line x1="0" y1="450" x2="420" y2="450"/>
                        <line x1="140" y1="0" x2="140" y2="600"/>
                        <line x1="280" y1="0" x2="280" y2="600"/>
                    </g>

                    <!-- Compass rose (top right) -->
                    <g class="sl-map-compass" transform="translate(362, 58)" aria-hidden="true">
                        <circle cx="0" cy="0" r="22" fill="none" stroke="currentColor" stroke-width="1" stroke-opacity="0.35"/>
                        <path d="M0 -18 L4 -4 L0 -7 L-4 -4 Z" fill="currentColor"/>
                        <path d="M0 18 L3 5 L0 8 L-3 5 Z" fill="currentColor" fill-opacity="0.4"/>
                        <line x1="-14" y1="0" x2="14" y2="0" stroke="currentColor" stroke-width="0.9" stroke-opacity="0.4"/>
                        <text x="0" y="-25" text-anchor="middle" font-size="10" font-weight="700" fill="currentColor">N</text>
                    </g>

                    <!-- Ocean watermark -->
                    <text class="sl-map-ocean-label" x="30" y="575" aria-hidden="true"><?= e($T['destinations']['indian_ocean']) ?></text>

                    <!-- Authentic Sri Lanka Island Coastline Silhouette (projected lat/lon) -->
                    <path class="sl-map-island-halo" d="M 136 42 L 154 44 L 172 52 L 176 66 L 160 72 L 168 88 L 195 112 L 222 142 L 246 172 L 269 196 L 274 214 L 296 244 L 320 278 L 340 318 L 352 356 L 354 396 L 348 438 L 336 472 L 315 504 L 285 524 L 248 538 L 210 550 L 176 554 L 146 548 L 126 534 L 112 512 L 103 486 L 97 454 L 91 424 L 88 394 L 87 362 L 84 328 L 86 296 L 93 266 L 100 236 L 105 204 L 110 174 L 112 146 L 104 126 L 118 112 L 128 96 L 122 82 L 108 68 L 116 52 Z"/>
                    <path class="sl-map-island" d="M 136 42 L 154 44 L 172 52 L 176 66 L 160 72 L 168 88 L 195 112 L 222 142 L 246 172 L 269 196 L 274 214 L 296 244 L 320 278 L 340 318 L 352 356 L 354 396 L 348 438 L 336 472 L 315 504 L 285 524 L 248 538 L 210 550 L 176 554 L 146 548 L 126 534 L 112 512 L 103 486 L 97 454 L 91 424 L 88 394 L 87 362 L 84 328 L 86 296 L 93 266 L 100 236 L 105 204 L 110 174 L 112 146 L 104 126 L 118 112 L 128 96 L 122 82 L 108 68 L 116 52 Z"/>

                    <!-- Subtle dotted excursion routes from Bentota (105, 489) -->
                    <g class="sl-map-routes" aria-hidden="true">
                        <path d="M 105 489 Q 120 520 135 540"/>
                        <path d="M 105 489 Q 168 480 226 487 Q 270 490 311 496"/>
                        <path d="M 105 489 Q 140 435 192 376 Q 212 396 247 431"/>
                        <path d="M 192 376 Q 190 335 193 302 L 208 289"/>
                    </g>

                    <!-- Interactive Destination Pins -->
                    <?php foreach ($mapPins as $pSlug => $pt):
                        if (!isset($destinationsData[$pSlug])) continue;
                        $pName = $destinationsData[$pSlug]['name'][$lang];
                        $isHome = $pt['home'];
                    ?>
                        <g class="sl-map-pin<?= $isHome ? ' is-home is-active' : '' ?>"
                           tabindex="0"
                           role="button"
                           aria-label="<?= e($pName) ?>"
                           aria-pressed="<?= $isHome ? 'true' : 'false' ?>"
                           data-map-pin="<?= e($pSlug) ?>">
                            <circle class="sl-map-pin-hit" cx="<?= $pt['x'] ?>" cy="<?= $pt['y'] ?>" r="15"/>
                            <circle class="sl-map-pin-ring" cx="<?= $pt['x'] ?>" cy="<?= $pt['y'] ?>" r="<?= $isHome ? '10' : '8' ?>"/>
                            <circle class="sl-map-pin-dot" cx="<?= $pt['x'] ?>" cy="<?= $pt['y'] ?>" r="<?= $isHome ? '5.5' : '4.5' ?>"/>
                            <text class="sl-map-pin-label"
                                  x="<?= $pt['lx'] ?>"
                                  y="<?= $pt['ly'] ?>"
                                  text-anchor="<?= e($pt['anchor']) ?>">
                                <?= e($pName) ?>
                            </text>
                        </g>
                    <?php endforeach; ?>
                </svg>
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

        <!-- Quick Destination Pills for fast mobile/keyboard selection -->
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
