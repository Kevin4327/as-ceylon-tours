<?php
declare(strict_types=1);

$waGeneral = wa_url($config, $lang);
?>

<section class="page-hero page-hero--photo">
    <div class="page-hero-bg" aria-hidden="true">
        <?= picture_tag('editorial/hero-river-safari', $T['about']['hero_heading'], '', true, '100vw') ?>
    </div>
    <div class="page-hero-scrim" aria-hidden="true"></div>
    <div class="container page-hero-inner">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="<?= e(url_for($lang, '')) ?>"><?= e($T['nav']['home']) ?></a>
            <span aria-hidden="true">/</span>
            <span><?= e($T['nav']['about']) ?></span>
        </nav>
        <h1 class="page-hero-title"><?= e($T['about']['hero_heading']) ?></h1>
        <p class="page-hero-sub"><?= e($T['about']['hero_sub']) ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="split">
            <div>
                <h2 class="section-title"><?= e($T['about']['story_heading']) ?></h2>
                <p style="margin-top: 1.1rem;"><?= e($T['about']['story_p1']) ?></p>
                <p><?= e($T['about']['story_p2']) ?></p>
                <p><?= e($T['about']['story_p3']) ?></p>
            </div>

            <div class="split-media split-media--portrait">
                <?= picture_tag('real/gamini-guests-1', $T['home']['trust_caption'], '', false, '(min-width: 960px) 46vw, 94vw') ?>
                <div class="media-caption"><?= e($config['contact_person']) ?> — <?= e($config['location']) ?></div>
            </div>
        </div>
    </div>
</section>

<section class="section section--warm">
    <div class="container">
        <div class="section-header-copy">
            <h2 class="section-title"><?= e($T['about']['lang_heading']) ?></h2>
            <p class="section-subtitle"><?= e($T['about']['lang_intro']) ?></p>
        </div>

        <div class="lang-cards-grid">
            <?php foreach ($T['about']['lang_cards'] as $card): ?>
                <article class="lang-card">
                    <div class="lang-card-code"><?= e($card['code']) ?></div>
                    <h3><?= e($card['name']) ?></h3>
                    <p><?= e($card['desc']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="split">
            <div class="split-media">
                <?= picture_tag('real/bentota-safari-group', 'Bentota River Safari guests on the mangroves', '', false, '(min-width: 960px) 46vw, 94vw') ?>
            </div>
            <div>
                <h2 class="section-title"><?= e($T['about']['roots_heading']) ?></h2>
                <p style="margin-top: 1rem;"><?= e($T['about']['roots_body']) ?></p>
                <div class="hero-actions" style="margin-top: 1.75rem;">
                    <a class="btn btn--primary" href="<?= e(url_for($lang, 'tours')) ?>">
                        <?= e($T['common']['explore_tours']) ?>
                    </a>
                    <a class="btn btn--wa" href="<?= e($waGeneral) ?>" target="_blank" rel="noopener noreferrer">
                        <?= e($T['common']['chat_whatsapp']) ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
