<?php
declare(strict_types=1);

$waGeneral = wa_url($config, $lang);
$contactT  = $T['contact'];
$fieldsT   = $contactT['fields'];
$valT      = $contactT['validation'];

$preselectedTour = isset($_GET['tour']) && is_string($_GET['tour']) ? trim($_GET['tour']) : '';

$formData = [
    'name'       => '',
    'email'      => '',
    'country'    => '',
    'tour'       => $preselectedTour,
    'date'       => '',
    'travellers' => '',
    'message'    => '',
];
$formStatus = null; // 'success' | 'error'
$formFeedback = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $token    = $_POST['csrf_token'] ?? '';
    $honeypot = trim((string) ($_POST['website_url'] ?? ''));

    $formData['name']       = trim((string) ($_POST['name'] ?? ''));
    $formData['email']      = trim((string) ($_POST['email'] ?? ''));
    $formData['country']    = trim((string) ($_POST['country'] ?? ''));
    $formData['tour']       = trim((string) ($_POST['tour'] ?? ''));
    $formData['date']       = trim((string) ($_POST['date'] ?? ''));
    $formData['travellers'] = trim((string) ($_POST['travellers'] ?? ''));
    $formData['message']    = trim((string) ($_POST['message'] ?? ''));

    $lastSubmit = $_SESSION['last_contact_submit'] ?? 0;

    if (!verify_csrf($token)) {
        $formStatus = 'error';
        $formFeedback = $valT['csrf_error'];
    } elseif ($honeypot !== '') {
        $formStatus = 'error';
        $formFeedback = $valT['spam_error'];
    } elseif ((time() - (int) $lastSubmit) < 15) {
        $formStatus = 'error';
        $formFeedback = $valT['rate_limit'];
    } elseif (mb_strlen($formData['name']) < 2) {
        $formStatus = 'error';
        $formFeedback = $valT['name_required'];
    } elseif (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $formStatus = 'error';
        $formFeedback = $valT['email_invalid'];
    } elseif (mb_strlen($formData['message']) < 8) {
        $formStatus = 'error';
        $formFeedback = $valT['message_short'];
    } else {
        // Sanitize header-breaking characters
        $safeName  = str_replace(["\r", "\n"], ' ', $formData['name']);
        $safeEmail = str_replace(["\r", "\n"], '', $formData['email']);
        $tourLabel = $toursData['items'][$formData['tour']]['title']['en'] ?? ($formData['tour'] ?: 'General / Custom');

        $body = "New Tour Enquiry — A S Ceylon Tours\n"
              . "-------------------------------------\n"
              . "Language: {$lang}\n"
              . "Name: {$safeName}\n"
              . "Email: {$safeEmail}\n"
              . "Country: {$formData['country']}\n"
              . "Preferred Tour: {$tourLabel}\n"
              . "Preferred Date: {$formData['date']}\n"
              . "Travellers: {$formData['travellers']}\n\n"
              . "Message:\n{$formData['message']}\n";

        $_SESSION['last_contact_submit'] = time();

        $recipient = !empty($config['contact_recipient_email'])
            ? $config['contact_recipient_email']
            : $config['contact_email'];

        if (!empty($config['email_configured']) && !empty($recipient)) {
            $fromEmail = $config['contact_email'] ?: 'info@asceylontours.com';
            $headers = [
                'MIME-Version: 1.0',
                'Content-Type: text/plain; charset=UTF-8',
                'From: ' . $config['brand_name'] . ' <' . $fromEmail . '>',
                'Reply-To: ' . $safeName . ' <' . $safeEmail . '>',
            ];
            if (!empty($config['contact_cc_email'])) {
                $headers[] = 'Cc: ' . $config['contact_cc_email'];
            }
            $sent = @mail(
                $recipient,
                'New Tour Enquiry: ' . $tourLabel,
                $body,
                implode("\r\n", $headers),
                '-f ' . $fromEmail
            );
            if ($sent) {
                $formStatus = 'success';
                $formFeedback = $valT['success_sent'];
                $formData = array_fill_keys(array_keys($formData), '');
            } else {
                $formStatus = 'error';
                $formFeedback = $valT['send_failed'];
            }
        } else {
            // Safe fallback when email address is not yet configured on cPanel
            $storageDir = dirname(__DIR__) . '/config/enquiries';
            if (!is_dir($storageDir)) {
                @mkdir($storageDir, 0750, true);
            }
            @file_put_contents(
                $storageDir . '/enquiries.log',
                '[' . date('c') . "]\n" . $body . "\n",
                FILE_APPEND | LOCK_EX
            );
            $formStatus = 'success';
            $formFeedback = $valT['success_logged'];
            $formData = array_fill_keys(array_keys($formData), '');
        }
    }
}

$csrf = csrf_token();
?>

<section class="page-hero page-hero--photo">
    <div class="page-hero-bg" aria-hidden="true">
        <?= picture_tag('editorial/hero-bentota-coast', $contactT['hero_heading'], '', true, '100vw') ?>
    </div>
    <div class="page-hero-scrim" aria-hidden="true"></div>
    <div class="container page-hero-inner">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="<?= e(url_for($lang, '')) ?>"><?= e($T['nav']['home']) ?></a>
            <span aria-hidden="true">/</span>
            <span><?= e($T['nav']['contact']) ?></span>
        </nav>
        <h1 class="page-hero-title"><?= e($contactT['hero_heading']) ?></h1>
        <p class="page-hero-sub"><?= e($contactT['hero_sub']) ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-card">
                <h2><?= e($contactT['details_heading']) ?></h2>
                <dl class="contact-list">
                    <div>
                        <dt class="contact-list-label"><?= e($contactT['person_label']) ?></dt>
                        <dd class="contact-list-val" style="margin:0;"><?= e($config['contact_person']) ?></dd>
                    </div>
                    <div>
                        <dt class="contact-list-label"><?= e($contactT['phone_label']) ?></dt>
                        <dd class="contact-list-val" style="margin:0;">
                            <a href="tel:<?= e($config['phone_href']) ?>"><?= e($config['phone_display']) ?></a>
                        </dd>
                    </div>
                    <div>
                        <dt class="contact-list-label"><?= e($fieldsT['email']) ?></dt>
                        <dd class="contact-list-val" style="margin:0; font-size: var(--text-base);">
                            <a href="mailto:<?= e($config['contact_email']) ?>"><?= e($config['contact_email']) ?></a>
                        </dd>
                    </div>
                    <div>
                        <dt class="contact-list-label"><?= e($contactT['location_label']) ?></dt>
                        <dd class="contact-list-val" style="margin:0;"><?= e($config['location']) ?></dd>
                    </div>
                    <div>
                        <dt class="contact-list-label"><?= e($contactT['languages_label']) ?></dt>
                        <dd style="margin:0; font-weight:500;"><?= e($contactT['languages_val']) ?></dd>
                    </div>
                </dl>

                <div style="display:grid; gap:0.65rem;">
                    <a class="btn btn--wa btn--full" href="<?= e($waGeneral) ?>" target="_blank" rel="noopener noreferrer">
                        <?= e($T['common']['chat_whatsapp']) ?>
                    </a>
                    <a class="btn btn--outline-dark btn--full" href="tel:<?= e($config['phone_href']) ?>">
                        <?= e($T['common']['call_us']) ?> <?= e($config['phone_display']) ?>
                    </a>
                    <?php if (!empty($config['google_profile_url'])): ?>
                        <a class="btn btn--outline-dark btn--full" href="<?= e($config['google_profile_url']) ?>" target="_blank" rel="noopener noreferrer">
                            <?= e($T['common']['google_profile']) ?>
                        </a>
                    <?php endif; ?>
                </div>

                <div class="map-box">
                    <h3 style="font-size:1.25rem; margin-bottom:0.5rem;"><?= e($contactT['map_heading']) ?></h3>
                    <?php if (!empty($config['google_maps_embed_url'])): ?>
                        <iframe src="<?= e($config['google_maps_embed_url']) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Bentota, Sri Lanka map"></iframe>
                    <?php else: ?>
                        <p style="font-size: var(--text-xs); color: var(--color-muted);"><?= e($contactT['map_placeholder']) ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="contact-form">
                <h2 style="font-size: var(--text-2xl); margin-bottom: 0.45rem;"><?= e($contactT['form_heading']) ?></h2>
                <p style="font-size: var(--text-sm); color: var(--color-muted);"><?= e($contactT['form_intro']) ?></p>

                <?php if ($formStatus !== null): ?>
                    <div class="alert alert--<?= e($formStatus) ?>" role="status">
                        <?= e($formFeedback) ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= e(url_for($lang, 'contact')) ?>" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                    <div class="field-honeypot" aria-hidden="true">
                        <label for="website_url">Website</label>
                        <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="form-grid form-grid--2col">
                        <div class="field">
                            <label for="f-name"><?= e($fieldsT['name']) ?> *</label>
                            <input type="text" id="f-name" name="name" required autocomplete="name" value="<?= e($formData['name']) ?>">
                        </div>

                        <div class="field">
                            <label for="f-email"><?= e($fieldsT['email']) ?> *</label>
                            <input type="email" id="f-email" name="email" required autocomplete="email" value="<?= e($formData['email']) ?>">
                        </div>

                        <div class="field">
                            <label for="f-country"><?= e($fieldsT['country']) ?></label>
                            <input type="text" id="f-country" name="country" autocomplete="country-name" value="<?= e($formData['country']) ?>">
                        </div>

                        <div class="field">
                            <label for="f-tour"><?= e($fieldsT['tour']) ?></label>
                            <select id="f-tour" name="tour">
                                <option value=""><?= e($fieldsT['tour_placeholder']) ?></option>
                                <option value="custom"<?= $formData['tour'] === 'custom' ? ' selected' : '' ?>><?= e($fieldsT['tour_custom']) ?></option>
                                <?php foreach ($toursData['items'] as $tSlug => $tItem): ?>
                                    <option value="<?= e($tSlug) ?>"<?= $formData['tour'] === $tSlug ? ' selected' : '' ?>>
                                        <?= e($tItem['title'][$lang]) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="field">
                            <label for="f-date"><?= e($fieldsT['date']) ?></label>
                            <input type="date" id="f-date" name="date" value="<?= e($formData['date']) ?>">
                        </div>

                        <div class="field">
                            <label for="f-travellers"><?= e($fieldsT['travellers']) ?></label>
                            <input type="number" id="f-travellers" name="travellers" min="1" max="50" value="<?= e($formData['travellers']) ?>">
                        </div>
                    </div>

                    <div class="form-grid" style="margin-top: 1.15rem;">
                        <div class="field">
                            <label for="f-message"><?= e($fieldsT['message']) ?> *</label>
                            <textarea id="f-message" name="message" rows="5" required><?= e($formData['message']) ?></textarea>
                        </div>

                        <div>
                            <button class="btn btn--primary" type="submit"><?= e($fieldsT['submit']) ?></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
