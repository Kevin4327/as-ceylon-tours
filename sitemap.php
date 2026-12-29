<?php
declare(strict_types=1);

header('Content-Type: application/xml; charset=UTF-8');

$config = require __DIR__ . '/config/site.php';
require_once __DIR__ . '/includes/helpers.php';
$toursData = require __DIR__ . '/data/tours.php';

$base = rtrim(base_url(), '/');
$isLocal = str_contains($base, '127.0.0.1') || str_contains($base, 'localhost');
if (!$isLocal && !empty($config['canonical_origin'])) {
    $base = rtrim($config['canonical_origin'], '/');
}
$langs = $config['supported_langs'];

$routes = [
    ''             => ['priority' => '1.0', 'changefreq' => 'weekly'],
    'about'        => ['priority' => '0.8', 'changefreq' => 'monthly'],
    'tours'        => ['priority' => '0.9', 'changefreq' => 'weekly'],
    'destinations' => ['priority' => '0.8', 'changefreq' => 'monthly'],
    'gallery'      => ['priority' => '0.7', 'changefreq' => 'monthly'],
    'contact'      => ['priority' => '0.8', 'changefreq' => 'monthly'],
];

foreach (array_keys($toursData['items']) as $slug) {
    $routes['tours/' . $slug] = ['priority' => '0.85', 'changefreq' => 'weekly'];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xhtml="http://www.w3.org/1999/xhtml">
<?php foreach ($routes as $route => $meta): ?>
<?php foreach ($langs as $lang):
    $loc = $base . '/' . $lang . ($route === '' ? '/' : '/' . $route);
?>
  <url>
    <loc><?= e($loc) ?></loc>
<?php foreach ($langs as $altLang):
    $altLoc = $base . '/' . $altLang . ($route === '' ? '/' : '/' . $route);
?>
    <xhtml:link rel="alternate" hreflang="<?= e($altLang) ?>" href="<?= e($altLoc) ?>" />
<?php endforeach; ?>
    <xhtml:link rel="alternate" hreflang="x-default" href="<?= e($base . '/en' . ($route === '' ? '/' : '/' . $route)) ?>" />
    <changefreq><?= e($meta['changefreq']) ?></changefreq>
    <priority><?= e($meta['priority']) ?></priority>
  </url>
<?php endforeach; ?>
<?php endforeach; ?>
</urlset>
