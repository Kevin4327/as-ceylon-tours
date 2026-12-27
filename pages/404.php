<?php
declare(strict_types=1);
?>
<section class="page-hero">
    <div class="container page-hero-inner">
        <h1 class="page-hero-title"><?= e($T['not_found']['title']) ?></h1>
        <p class="page-hero-sub"><?= e($T['not_found']['desc']) ?></p>
        <div style="margin-top: 1.5rem;">
            <a class="btn btn--primary" href="<?= e(url_for($lang, '')) ?>"><?= e($T['not_found']['cta']) ?></a>
        </div>
    </div>
</section>
