<?php
declare(strict_types=1);

$navItems = [
    'home'         => ['label' => $T['nav']['home'],         'route' => ''],
    'about'        => ['label' => $T['nav']['about'],        'route' => 'about'],
    'tours'        => ['label' => $T['nav']['tours'],        'route' => 'tours'],
    'destinations' => ['label' => $T['nav']['destinations'], 'route' => 'destinations'],
    'gallery'      => ['label' => $T['nav']['gallery'],      'route' => 'gallery'],
    'contact'      => ['label' => $T['nav']['contact'],      'route' => 'contact'],
];
$isHome = ($page === 'home');
$waGeneral = wa_url($config, $lang);
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require __DIR__ . '/seo.php'; ?>
    <link rel="icon" type="image/svg+xml" href="<?= e(asset_url('images/favicon.svg')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset_url('css/tokens.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/style.css')) ?>">
</head>
<body class="<?= $isHome ? 'is-home' : 'is-inner' ?>">
<a class="skip-link" href="#main-content"><?= e($T['common']['skip_to_content']) ?></a>

<header class="site-header<?= $isHome ? ' site-header--overlay' : ' site-header--solid' ?>" data-header>
    <div class="container header-inner">
        <a class="brand" href="<?= e(url_for($lang, '')) ?>" aria-label="<?= e($config['brand_name']) ?>">
            <span class="brand-mark" aria-hidden="true">
                <svg width="32" height="32" viewBox="0 0 64 64" fill="none">
                    <rect width="64" height="64" rx="16" fill="currentColor" fill-opacity="0.14"/>
                    <circle cx="32" cy="32" r="25" stroke="currentColor" stroke-width="2.2" stroke-opacity="0.5"/>
                    <circle cx="32" cy="21" r="6" fill="currentColor"/>
                    <path d="M14 36.5C19.5 32.5 24.5 32.5 30 36.5C35.5 40.5 40.5 40.5 46 36.5C47.8 35.2 49.4 34.4 51 34" stroke="currentColor" stroke-width="3.6" stroke-linecap="round"/>
                    <path d="M14 45C19.5 41 24.5 41 30 45C35.5 49 40.5 49 46 45C47.8 43.7 49.4 42.9 51 42.5" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-opacity="0.78"/>
                </svg>
            </span>
            <span class="brand-text">
                <span class="brand-name"><?= e($config['brand_name']) ?></span>
                <span class="brand-sub"><?= e($config['location']) ?></span>
            </span>
        </a>

        <nav class="main-nav" aria-label="Main navigation">
            <ul class="nav-list">
                <?php foreach ($navItems as $key => $item): ?>
                    <li>
                        <a class="nav-link<?= $activeNav === $key ? ' is-active' : '' ?>"
                           href="<?= e(url_for($lang, $item['route'])) ?>"
                           <?= $activeNav === $key ? 'aria-current="page"' : '' ?>>
                            <?= e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <div class="header-actions">
            <div class="lang-switcher" role="navigation" aria-label="<?= e($T['nav']['lang_label']) ?>">
                <?php foreach ($config['supported_langs'] as $code): ?>
                    <a class="lang-pill<?= $lang === $code ? ' is-current' : '' ?>"
                       href="<?= e(url_for($code, $currentRoute)) ?>"
                       hreflang="<?= e($code) ?>"
                       <?= $lang === $code ? 'aria-current="true"' : '' ?>>
                        <?= e($config['lang_labels'][$code]['code']) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <a class="btn btn--wa-nav" href="<?= e($waGeneral) ?>" target="_blank" rel="noopener noreferrer">
                <svg class="icon-wa" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M20.52 3.48A11.82 11.82 0 0 0 12.06 0C5.49 0 .14 5.34.14 11.92c0 2.1.55 4.15 1.59 5.96L0 24l6.29-1.65a11.88 11.88 0 0 0 5.77 1.47h.01c6.57 0 11.92-5.35 11.92-11.92 0-3.18-1.24-6.17-3.47-8.42ZM12.07 21.8h-.01a9.87 9.87 0 0 1-5.04-1.38l-.36-.21-3.73.98.99-3.64-.24-.37a9.84 9.84 0 0 1-1.52-5.26c0-5.45 4.44-9.89 9.91-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 0 1 2.9 7c0 5.45-4.44 9.87-9.9 9.87Zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.39-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.08-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.21 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.42-.07-.12-.27-.2-.57-.35Z"/>
                </svg>
                <span><?= e($T['nav']['whatsapp_cta']) ?></span>
            </a>

            <button class="menu-toggle" type="button"
                    aria-expanded="false"
                    aria-controls="mobile-drawer"
                    aria-label="<?= e($T['nav']['menu_open']) ?>"
                    data-menu-toggle>
                <span class="menu-toggle-bar"></span>
                <span class="menu-toggle-bar"></span>
                <span class="menu-toggle-bar"></span>
            </button>
        </div>
    </div>
</header>

<div class="mobile-drawer" id="mobile-drawer" hidden data-mobile-drawer>
    <div class="mobile-drawer-panel">
        <div class="mobile-drawer-head">
            <span class="brand-name"><?= e($config['brand_name']) ?></span>
            <button class="drawer-close" type="button" aria-label="<?= e($T['nav']['menu_close']) ?>" data-menu-close>
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M18 6 6 18M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <nav aria-label="Mobile navigation">
            <ul class="mobile-nav-list">
                <?php foreach ($navItems as $key => $item): ?>
                    <li>
                        <a class="mobile-nav-link<?= $activeNav === $key ? ' is-active' : '' ?>"
                           href="<?= e(url_for($lang, $item['route'])) ?>">
                            <?= e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <div class="mobile-drawer-foot">
            <div class="lang-switcher lang-switcher--drawer">
                <?php foreach ($config['supported_langs'] as $code): ?>
                    <a class="lang-pill<?= $lang === $code ? ' is-current' : '' ?>"
                       href="<?= e(url_for($code, $currentRoute)) ?>"
                       hreflang="<?= e($code) ?>">
                        <?= e($config['lang_labels'][$code]['name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
            <a class="btn btn--primary btn--full" href="<?= e($waGeneral) ?>" target="_blank" rel="noopener noreferrer">
                <?= e($T['common']['contact_whatsapp']) ?>
            </a>
        </div>
    </div>
</div>

<main id="main-content">
