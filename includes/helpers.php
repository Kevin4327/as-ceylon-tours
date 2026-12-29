<?php
declare(strict_types=1);

/**
 * Core helper functions for A S Ceylon Tours
 */

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_url(): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? null) == 443);
    $scheme = $https ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    if ($scriptDir === '/' || $scriptDir === '.') {
        $scriptDir = '';
    }
    return $scheme . '://' . $host . $scriptDir;
}

function base_path(): string
{
    $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    if ($scriptDir === '/' || $scriptDir === '.') {
        return '';
    }
    return $scriptDir;
}

function asset_url(string $path): string
{
    return base_path() . '/assets/' . ltrim($path, '/');
}

function url_for(string $lang, string $route = ''): string
{
    $route = trim($route, '/');
    $prefix = base_path() . '/' . $lang;
    return $route === '' ? $prefix . '/' : $prefix . '/' . $route;
}

function t(array $strings, string $key, string $fallback = ''): string
{
    $parts = explode('.', $key);
    $val = $strings;
    foreach ($parts as $p) {
        if (!is_array($val) || !array_key_exists($p, $val)) {
            return $fallback !== '' ? $fallback : $key;
        }
        $val = $val[$p];
    }
    return is_string($val) ? $val : ($fallback !== '' ? $fallback : $key);
}

function wa_url(array $config, string $lang, string $tourName = ''): string
{
    $number = $config['whatsapp_number'];
    if ($tourName !== '') {
        $templates = [
            'en' => "Hello A S Ceylon Tours, I am interested in the {$tourName}. Could you please provide more information?",
            'de' => "Hallo A S Ceylon Tours, ich interessiere mich für die Tour \"{$tourName}\". Könnten Sie mir bitte weitere Informationen senden?",
            'ru' => "Здравствуйте, A S Ceylon Tours! Меня интересует экскурсия «{$tourName}». Подскажите, пожалуйста, подробности.",
        ];
    } else {
        $templates = [
            'en' => "Hello A S Ceylon Tours, I am planning a trip to Sri Lanka and would like to enquire about your tours.",
            'de' => "Hallo A S Ceylon Tours, ich plane eine Reise nach Sri Lanka und möchte mich gerne über Ihre Touren informieren.",
            'ru' => "Здравствуйте, A S Ceylon Tours! Я планирую поездку на Шри-Ланку и хотел(а) бы узнать подробнее о ваших экскурсиях.",
        ];
    }
    $msg = $templates[$lang] ?? $templates['en'];
    return 'https://wa.me/' . $number . '?text=' . rawurlencode($msg);
}

/**
 * Render a responsive <picture> element with WebP source if available, falling back to JPG.
 */
function picture_tag(
    string $relPathNoExt,
    string $alt,
    string $class = '',
    bool $eager = false,
    string $sizes = '100vw'
): string {
    $root = dirname(__DIR__);
    $webpFs = $root . '/assets/images/' . $relPathNoExt . '.webp';
    $jpgFs  = $root . '/assets/images/' . $relPathNoExt . '.jpg';
    $pngFs  = $root . '/assets/images/' . $relPathNoExt . '.png';

    $loading = $eager ? 'eager' : 'lazy';
    $fetchPriority = $eager ? ' fetchpriority="high"' : '';
    $decoding = $eager ? 'sync' : 'async';

    $fallbackSrc = asset_url('images/' . $relPathNoExt . '.jpg');
    if (!is_file($jpgFs) && is_file($pngFs)) {
        $fallbackSrc = asset_url('images/' . $relPathNoExt . '.png');
    }

    $fallbackFs = is_file($jpgFs) ? $jpgFs : (is_file($pngFs) ? $pngFs : '');
    $dimAttrs = '';
    if ($fallbackFs !== '') {
        static $dimCache = [];
        if (!isset($dimCache[$fallbackFs])) {
            $info = @getimagesize($fallbackFs);
            $dimCache[$fallbackFs] = ($info && !empty($info[0]) && !empty($info[1]))
                ? ' width="' . (int) $info[0] . '" height="' . (int) $info[1] . '"'
                : '';
        }
        $dimAttrs = $dimCache[$fallbackFs];
    }

    $html = '<picture>';
    if (is_file($webpFs)) {
        $webpSrc = asset_url('images/' . $relPathNoExt . '.webp');
        $html .= '<source srcset="' . e($webpSrc) . '" type="image/webp" sizes="' . e($sizes) . '">';
    }
    $cls = $class !== '' ? ' class="' . e($class) . '"' : '';
    $html .= '<img src="' . e($fallbackSrc) . '" alt="' . e($alt) . '"' . $cls . $dimAttrs
          . ' loading="' . $loading . '" decoding="' . $decoding . '"' . $fetchPriority . '>';
    $html .= '</picture>';
    return $html;
}

function csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (!$token || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}
