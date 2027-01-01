<?php
declare(strict_types=1);

$waFooter = wa_url($config, $lang);
?>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a class="brand brand--footer" href="<?= e(url_for($lang, '')) ?>">
                    <picture>
                        <source srcset="<?= e(asset_url('images/logo.webp')) ?>" type="image/webp">
                        <img class="brand-logo-img brand-logo-img--footer" src="<?= e(asset_url('images/logo.png')) ?>" alt="<?= e($config['brand_name']) ?>" width="54" height="54" loading="lazy" decoding="async">
                    </picture>
                    <span class="brand-text">
                        <span class="brand-name"><?= e($config['brand_name']) ?></span>
                        <span class="brand-sub"><?= e($config['sub_brand']) ?></span>
                    </span>
                </a>
                <p class="footer-desc"><?= e($T['footer']['description']) ?></p>
                <div class="footer-langs">
                    <span class="footer-meta-label"><?= e($T['footer']['language_title']) ?></span>
                    <div class="lang-switcher lang-switcher--footer">
                        <?php foreach ($config['supported_langs'] as $code): ?>
                            <a class="lang-pill<?= $lang === $code ? ' is-current' : '' ?>"
                               href="<?= e(url_for($code, $currentRoute)) ?>"
                               hreflang="<?= e($code) ?>">
                                <?= e($config['lang_labels'][$code]['code']) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="footer-col">
                <h2 class="footer-heading"><?= e($T['footer']['quick_links']) ?></h2>
                <ul class="footer-links">
                    <li><a href="<?= e(url_for($lang, '')) ?>"><?= e($T['nav']['home']) ?></a></li>
                    <li><a href="<?= e(url_for($lang, 'about')) ?>"><?= e($T['nav']['about']) ?></a></li>
                    <li><a href="<?= e(url_for($lang, 'tours')) ?>"><?= e($T['nav']['tours']) ?></a></li>
                    <li><a href="<?= e(url_for($lang, 'destinations')) ?>"><?= e($T['nav']['destinations']) ?></a></li>
                    <li><a href="<?= e(url_for($lang, 'gallery')) ?>"><?= e($T['nav']['gallery']) ?></a></li>
                    <li><a href="<?= e(url_for($lang, 'contact')) ?>"><?= e($T['nav']['contact']) ?></a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h2 class="footer-heading"><?= e($T['footer']['popular_tours']) ?></h2>
                <ul class="footer-links">
                    <?php foreach ($toursData['popular_slugs'] as $pSlug):
                        if (!isset($toursData['items'][$pSlug])) continue;
                        $pTour = $toursData['items'][$pSlug];
                    ?>
                        <li>
                            <a href="<?= e(url_for($lang, 'tours/' . $pSlug)) ?>">
                                <?= e($pTour['title'][$lang]) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="footer-col">
                <h2 class="footer-heading"><?= e($T['footer']['contact_title']) ?></h2>
                <ul class="footer-contact-list">
                    <li><strong><?= e($config['contact_person']) ?></strong></li>
                    <li><?= e($config['location']) ?></li>
                    <li>
                        <a href="tel:<?= e($config['phone_href']) ?>"><?= e($config['phone_display']) ?></a>
                    </li>
                    <li>
                        <a href="mailto:<?= e($config['contact_email']) ?>"><?= e($config['contact_email']) ?></a>
                    </li>
                    <li>
                        <a class="footer-wa-link" href="<?= e($waFooter) ?>" target="_blank" rel="noopener noreferrer">
                            <?= e($T['common']['chat_whatsapp']) ?>
                        </a>
                    </li>
                    <?php if (!empty($config['google_profile_url'])): ?>
                    <li>
                        <a class="footer-wa-link" href="<?= e($config['google_profile_url']) ?>" target="_blank" rel="noopener noreferrer">
                            <?= e($T['common']['google_profile']) ?>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
                <?php if (!empty($config['social'])): ?>
                    <div class="footer-social">
                        <?php foreach ($config['social'] as $net => $url): if (!$url) continue; ?>
                            <a href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer"><?= e(ucfirst($net)) ?></a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="footer-bottom">
            <p><?= e($T['footer']['copyright']) ?></p>
            <p class="footer-bottom-loc"><?= e($config['location']) ?></p>
        </div>
    </div>
</footer>

<?php require __DIR__ . '/whatsapp.php'; ?>

<script src="<?= e(asset_url('js/main.js')) ?>" defer></script>
</body>
</html>
