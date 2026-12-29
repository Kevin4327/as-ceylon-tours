<?php
declare(strict_types=1);

/**
 * SEO Metadata, Hreflang, Open Graph, Twitter Card & Schema.org JSON-LD
 */
$baseUrl = rtrim(base_url(), '/');
$canonicalPath = $currentRoute === '' ? "/{$lang}/" : "/{$lang}/{$currentRoute}";
$canonicalUrl = $baseUrl . $canonicalPath;

$ogImageRel = $seo['og_image'] ?? 'editorial/hero-bentota-coast';
$ogImageUrl = $baseUrl . '/assets/images/' . $ogImageRel . '.jpg';
$locale = $config['lang_labels'][$lang]['locale'] ?? 'en_US';

// LocalBusiness / TravelAgency Schema (only verified business details)
$orgSchema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'TravelAgency',
    'name'        => $config['brand_name'],
    'description' => $seo['description'],
    'url'         => $baseUrl . '/' . $lang . '/',
    'telephone'   => $config['phone_display'],
    'image'       => $ogImageUrl,
    'founder'     => [
        '@type' => 'Person',
        'name'  => $config['contact_person'],
    ],
    'address'     => [
        '@type'           => 'PostalAddress',
        'streetAddress'   => 'Pahurumulla',
        'addressLocality' => 'Bentota',
        'postalCode'      => '80500',
        'addressCountry'  => 'LK',
    ],
    'sameAs'      => array_values(array_filter([
        $config['google_profile_url'] ?? '',
    ])),
    'areaServed'  => [
        '@type' => 'Country',
        'name'  => 'Sri Lanka',
    ],
    'availableLanguage' => ['English', 'German', 'Russian'],
];

// BreadcrumbList Schema
$breadcrumbSchema = null;
if (!empty($seo['breadcrumbs'])) {
    $items = [];
    foreach ($seo['breadcrumbs'] as $idx => $crumb) {
        $items[] = [
            '@type'    => 'ListItem',
            'position' => $idx + 1,
            'name'     => $crumb['name'],
            'item'     => $baseUrl . $crumb['url'],
        ];
    }
    $breadcrumbSchema = [
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => $items,
    ];
}

// TouristTrip Schema on individual tour pages
$tripSchema = null;
if (!empty($seo['tour_schema'])) {
    $tour = $seo['tour_schema'];
    $tripSchema = [
        '@context'    => 'https://schema.org',
        '@type'       => 'TouristTrip',
        'name'        => $tour['title'][$lang],
        'description' => $tour['overview'][$lang],
        'image'       => $baseUrl . '/assets/images/' . $tour['image'] . '.jpg',
        'provider'    => [
            '@type'     => 'TravelAgency',
            'name'      => $config['brand_name'],
            'telephone' => $config['phone_display'],
            'url'       => $baseUrl . '/' . $lang . '/',
        ],
    ];
}
?>
<title><?= e($seo['title']) ?></title>
<meta name="description" content="<?= e($seo['description']) ?>">
<link rel="canonical" href="<?= e($canonicalUrl) ?>">
<?php foreach ($config['supported_langs'] as $altLang):
    $altHref = $baseUrl . ($currentRoute === '' ? "/{$altLang}/" : "/{$altLang}/{$currentRoute}");
?>
<link rel="alternate" hreflang="<?= e($altLang) ?>" href="<?= e($altHref) ?>">
<?php endforeach; ?>
<link rel="alternate" hreflang="x-default" href="<?= e($baseUrl . ($currentRoute === '' ? '/en/' : '/en/' . $currentRoute)) ?>">

<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e($config['brand_name']) ?>">
<meta property="og:locale" content="<?= e($locale) ?>">
<meta property="og:title" content="<?= e($seo['title']) ?>">
<meta property="og:description" content="<?= e($seo['description']) ?>">
<meta property="og:url" content="<?= e($canonicalUrl) ?>">
<meta property="og:image" content="<?= e($ogImageUrl) ?>">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($seo['title']) ?>">
<meta name="twitter:description" content="<?= e($seo['description']) ?>">
<meta name="twitter:image" content="<?= e($ogImageUrl) ?>">

<script type="application/ld+json"><?= json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php if ($breadcrumbSchema): ?>
<script type="application/ld+json"><?= json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php endif; ?>
<?php if ($tripSchema): ?>
<script type="application/ld+json"><?= json_encode($tripSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php endif; ?>
