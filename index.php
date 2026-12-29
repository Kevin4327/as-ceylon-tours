<?php
declare(strict_types=1);

/**
 * A S Ceylon Tours — Front Controller
 * Routes:
 *   /                     -> redirects to /en/
 *   /{lang}/              -> Home
 *   /{lang}/about         -> About Us
 *   /{lang}/tours         -> Tours & Activities
 *   /{lang}/tours/{slug}  -> Individual Tour Detail
 *   /{lang}/destinations  -> Destinations
 *   /{lang}/gallery       -> Gallery
 *   /{lang}/contact       -> Contact Us
 */

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$config = require __DIR__ . '/config/site.php';
require_once __DIR__ . '/includes/helpers.php';

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$basePath = base_path();
if ($basePath !== '' && str_starts_with($requestPath, $basePath)) {
    $requestPath = substr($requestPath, strlen($basePath));
}
$segments = array_values(array_filter(explode('/', trim($requestPath, '/')), fn($s) => $s !== ''));

// Default root -> redirect to /en/ (preserving preferred session language if set)
if (count($segments) === 0) {
    $preferred = $_SESSION['lang'] ?? $config['default_lang'];
    if (!in_array($preferred, $config['supported_langs'], true)) {
        $preferred = $config['default_lang'];
    }
    header('Location: ' . url_for($preferred, ''), true, 302);
    exit;
}

// Check language prefix
$lang = strtolower($segments[0]);
if (!in_array($lang, $config['supported_langs'], true)) {
    // If someone visits /about or /tours without lang prefix, redirect to /en/...
    $cleanPath = implode('/', $segments);
    header('Location: ' . url_for($config['default_lang'], $cleanPath), true, 302);
    exit;
}

$_SESSION['lang'] = $lang;

// Load translations & structured data
$T = require __DIR__ . "/languages/{$lang}.php";
$toursData = require __DIR__ . '/data/tours.php';
$destinationsData = require __DIR__ . '/data/destinations.php';
$galleryData = require __DIR__ . '/data/gallery.php';
$reviewsData = require __DIR__ . '/data/reviews.php';

// Determine route
$page = $segments[1] ?? 'home';
$slug = $segments[2] ?? '';
$currentRoute = implode('/', array_slice($segments, 1));
$httpStatus = 200;

$activeNav = $page;
$currentTour = null;

switch ($page) {
    case 'home':
        $template = __DIR__ . '/pages/home.php';
        $seo = [
            'title'       => $T['seo']['home_title'],
            'description' => $T['seo']['home_desc'],
            'og_image'    => 'editorial/hero-bentota-coast',
            'breadcrumbs' => [
                ['name' => $T['nav']['home'], 'url' => url_for($lang, '')],
            ],
        ];
        break;

    case 'about':
        $template = __DIR__ . '/pages/about.php';
        $seo = [
            'title'       => $T['seo']['about_title'],
            'description' => $T['seo']['about_desc'],
            'og_image'    => 'real/gamini-guests-1',
            'breadcrumbs' => [
                ['name' => $T['nav']['home'], 'url' => url_for($lang, '')],
                ['name' => $T['nav']['about'], 'url' => url_for($lang, 'about')],
            ],
        ];
        break;

    case 'tours':
        if ($slug !== '') {
            if (isset($toursData['items'][$slug])) {
                $currentTour = $toursData['items'][$slug];
                $currentTour['slug'] = $slug;
                $template = __DIR__ . '/pages/tour-detail.php';
                $seo = [
                    'title'       => $currentTour['seo_title'][$lang] ?? ($currentTour['title'][$lang] . ' | ' . $config['brand_name']),
                    'description' => $currentTour['seo_desc'][$lang] ?? $currentTour['short'][$lang],
                    'og_image'    => $currentTour['image'],
                    'breadcrumbs' => [
                        ['name' => $T['nav']['home'], 'url' => url_for($lang, '')],
                        ['name' => $T['nav']['tours'], 'url' => url_for($lang, 'tours')],
                        ['name' => $currentTour['title'][$lang], 'url' => url_for($lang, 'tours/' . $slug)],
                    ],
                    'tour_schema' => $currentTour,
                ];
            } else {
                $httpStatus = 404;
                $template = __DIR__ . '/pages/404.php';
                $seo = [
                    'title'       => '404 | ' . $config['brand_name'],
                    'description' => $T['seo']['home_desc'],
                    'og_image'    => 'editorial/hero-bentota-coast',
                    'breadcrumbs' => [],
                ];
            }
        } else {
            $template = __DIR__ . '/pages/tours.php';
            $seo = [
                'title'       => $T['seo']['tours_title'],
                'description' => $T['seo']['tours_desc'],
                'og_image'    => 'editorial/hero-river-safari',
                'breadcrumbs' => [
                    ['name' => $T['nav']['home'], 'url' => url_for($lang, '')],
                    ['name' => $T['nav']['tours'], 'url' => url_for($lang, 'tours')],
                ],
            ];
        }
        break;

    case 'destinations':
        $template = __DIR__ . '/pages/destinations.php';
        $seo = [
            'title'       => $T['seo']['destinations_title'],
            'description' => $T['seo']['destinations_desc'],
            'og_image'    => 'editorial/tour-sigiriya',
            'breadcrumbs' => [
                ['name' => $T['nav']['home'], 'url' => url_for($lang, '')],
                ['name' => $T['nav']['destinations'], 'url' => url_for($lang, 'destinations')],
            ],
        ];
        break;

    case 'gallery':
        $template = __DIR__ . '/pages/gallery.php';
        $seo = [
            'title'       => $T['seo']['gallery_title'],
            'description' => $T['seo']['gallery_desc'],
            'og_image'    => 'real/bentota-safari-group',
            'breadcrumbs' => [
                ['name' => $T['nav']['home'], 'url' => url_for($lang, '')],
                ['name' => $T['nav']['gallery'], 'url' => url_for($lang, 'gallery')],
            ],
        ];
        break;

    case 'contact':
        $template = __DIR__ . '/pages/contact.php';
        $seo = [
            'title'       => $T['seo']['contact_title'],
            'description' => $T['seo']['contact_desc'],
            'og_image'    => 'editorial/hero-bentota-coast',
            'breadcrumbs' => [
                ['name' => $T['nav']['home'], 'url' => url_for($lang, '')],
                ['name' => $T['nav']['contact'], 'url' => url_for($lang, 'contact')],
            ],
        ];
        break;

    default:
        $httpStatus = 404;
        $template = __DIR__ . '/pages/404.php';
        $seo = [
            'title'       => '404 | ' . $config['brand_name'],
            'description' => $T['seo']['home_desc'],
            'og_image'    => 'editorial/hero-bentota-coast',
            'breadcrumbs' => [],
        ];
        break;
}

http_response_code($httpStatus);

require __DIR__ . '/includes/header.php';
require $template;
require __DIR__ . '/includes/footer.php';
