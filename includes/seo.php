<?php
declare(strict_types=1);

/**
 * Studio Nexa SEO Standard — Metadata, Hreflang, Open Graph, Twitter Card & Unified Schema.org @graph
 */
$baseUrl = rtrim(base_url(), '/');
$isLocal = str_contains($baseUrl, '127.0.0.1') || str_contains($baseUrl, 'localhost');
$siteOrigin = (!$isLocal && !empty($config['canonical_origin']))
    ? rtrim($config['canonical_origin'], '/')
    : $baseUrl;

$canonicalPath = $currentRoute === '' ? "/{$lang}/" : "/{$lang}/{$currentRoute}";
$canonicalUrl  = $siteOrigin . $canonicalPath;

$ogImageRel = $seo['og_image'] ?? 'editorial/hero-bentota-coast';
$ogImageUrl = $siteOrigin . '/assets/images/' . $ogImageRel . '.jpg';
$locale     = $config['lang_labels'][$lang]['locale'] ?? 'en_US';
$is404      = (($httpStatus ?? 200) === 404);

// Stable @id references across all pages
$orgId     = $siteOrigin . '/#organization';
$founderId = $siteOrigin . '/#founder';
$websiteId = $siteOrigin . '/#website';
$webpageId = $canonicalUrl . '#webpage';

$pageTypeMap = [
    'about'        => 'AboutPage',
    'contact'      => 'ContactPage',
    'tours'        => ($currentTour ? 'WebPage' : 'CollectionPage'),
    'destinations' => 'CollectionPage',
    'gallery'      => 'ImageGallery',
];
$webPageType = $pageTypeMap[$page ?? 'home'] ?? 'WebPage';

$graph = [];

// 1. TravelAgency / LocalBusiness Entity (verified facts only)
$orgNode = [
    '@type'           => ['TravelAgency', 'LocalBusiness'],
    '@id'             => $orgId,
    'name'            => $config['brand_name'],
    'alternateName'   => $config['sub_brand'],
    'url'             => $siteOrigin . '/en/',
    'telephone'       => $config['phone_display'],
    'email'           => $config['contact_email'],
    'logo'            => $siteOrigin . '/assets/images/logo.png',
    'image'           => $siteOrigin . '/assets/images/editorial/hero-bentota-coast.jpg',
    'founder'         => ['@id' => $founderId],
    'address'         => [
        '@type'           => 'PostalAddress',
        'streetAddress'   => 'Cinnamon Beach',
        'addressLocality' => 'Bentota',
        'postalCode'      => '80500',
        'addressCountry'  => 'LK',
    ],
    'geo'             => [
        '@type'     => 'GeoCoordinates',
        'latitude'  => 6.4258,
        'longitude' => 79.9977,
    ],
    'areaServed'      => [
        '@type' => 'Country',
        'name'  => 'Sri Lanka',
    ],
    'availableLanguage' => ['English', 'German', 'Russian'],
];
if (!empty($config['google_profile_url'])) {
    $orgNode['sameAs'] = [$config['google_profile_url']];
}
$graph[] = $orgNode;

// 2. Founder Person Entity
$graph[] = [
    '@type'         => 'Person',
    '@id'           => $founderId,
    'name'          => $config['contact_person'],
    'worksFor'      => ['@id' => $orgId],
    'knowsLanguage' => ['English', 'German', 'Russian'],
];

// 3. WebSite Entity
$graph[] = [
    '@type'      => 'WebSite',
    '@id'        => $websiteId,
    'url'        => $siteOrigin . '/en/',
    'name'       => $config['brand_name'],
    'publisher'  => ['@id' => $orgId],
    'inLanguage' => ['en', 'de', 'ru'],
];

// 4. WebPage Entity (for indexable pages)
if (!$is404) {
    $webPageNode = [
        '@type'       => $webPageType,
        '@id'         => $webpageId,
        'url'         => $canonicalUrl,
        'name'        => $seo['title'],
        'description' => $seo['description'],
        'inLanguage'  => $lang,
        'isPartOf'    => ['@id' => $websiteId],
        'about'       => ['@id' => $orgId],
        'primaryImageOfPage' => [
            '@type' => 'ImageObject',
            'url'   => $ogImageUrl,
        ],
    ];

    if (!empty($seo['breadcrumbs'])) {
        $breadcrumbId = $canonicalUrl . '#breadcrumb';
        $webPageNode['breadcrumb'] = ['@id' => $breadcrumbId];

        $items = [];
        foreach ($seo['breadcrumbs'] as $idx => $crumb) {
            $items[] = [
                '@type'    => 'ListItem',
                'position' => $idx + 1,
                'name'     => $crumb['name'],
                'item'     => $siteOrigin . $crumb['url'],
            ];
        }
        $graph[] = [
            '@type'           => 'BreadcrumbList',
            '@id'             => $breadcrumbId,
            'itemListElement' => $items,
        ];
    }

    $graph[] = $webPageNode;
}

// 5. TouristTrip Entity on individual tour detail pages
if (!empty($seo['tour_schema'])) {
    $tour = $seo['tour_schema'];
    $graph[] = [
        '@type'       => 'TouristTrip',
        '@id'         => $canonicalUrl . '#trip',
        'name'        => $tour['title'][$lang],
        'description' => $tour['overview'][$lang],
        'image'       => $siteOrigin . '/assets/images/' . $tour['image'] . '.jpg',
        'url'         => $canonicalUrl,
        'inLanguage'  => $lang,
        'provider'    => ['@id' => $orgId],
        'mainEntityOfPage' => ['@id' => $webpageId],
    ];
}

// 6. FAQPage Entity on homepage (only matching visibly rendered FAQ items)
if (($page ?? '') === 'home' && !empty($T['home']['faq_items'])) {
    $faqEntities = [];
    foreach ($T['home']['faq_items'] as $faq) {
        $faqEntities[] = [
            '@type' => 'Question',
            'name'  => $faq['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text'  => $faq['a'],
            ],
        ];
    }
    $graph[] = [
        '@type'      => 'FAQPage',
        '@id'        => $canonicalUrl . '#faq',
        'inLanguage' => $lang,
        'mainEntity' => $faqEntities,
    ];
}

$schemaDocument = [
    '@context' => 'https://schema.org',
    '@graph'   => $graph,
];
?>
<title><?= e($seo['title']) ?></title>
<meta name="description" content="<?= e($seo['description']) ?>">
<?php if ($is404): ?>
<meta name="robots" content="noindex, follow">
<?php else: ?>
<link rel="canonical" href="<?= e($canonicalUrl) ?>">
<?php foreach ($config['supported_langs'] as $altLang):
    $altHref = $siteOrigin . ($currentRoute === '' ? "/{$altLang}/" : "/{$altLang}/{$currentRoute}");
?>
<link rel="alternate" hreflang="<?= e($altLang) ?>" href="<?= e($altHref) ?>">
<?php endforeach; ?>
<link rel="alternate" hreflang="x-default" href="<?= e($siteOrigin . ($currentRoute === '' ? '/en/' : '/en/' . $currentRoute)) ?>">
<?php endif; ?>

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

<script type="application/ld+json"><?= json_encode($schemaDocument, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php if (!empty($config['ga4_measurement_id'])): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($config['ga4_measurement_id']) ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?= e($config['ga4_measurement_id']) ?>');</script>
<?php endif; ?>
