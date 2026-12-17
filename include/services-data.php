<?php
/**
 * Rishaan Techno - Services data loader
 * ------------------------------------------------------------------
 * All service content lives in data/services.json.
 * services.php (listing) and service-details.php (single service)
 * are both driven by that file. Edit the JSON to change any content.
 */

function services_all()
{
    static $services = null;
    if ($services === null) {
        $file = __DIR__ . '/../data/services.json';
        $json = is_file($file) ? file_get_contents($file) : '';
        $data = json_decode($json, true);
        $services = (is_array($data) && isset($data['services']) && is_array($data['services'])) ? $data['services'] : [];
    }
    return $services;
}

function service_find($slug)
{
    foreach (services_all() as $s) {
        if ($s['slug'] === $slug) {
            return $s;
        }
    }
    return null;
}

function service_url(array $s)
{
    return 'service-details.php?slug=' . rawurlencode($s['slug']);
}

/** Local images used if the online image cannot be loaded. */
function service_fallback($n = 1)
{
    $n = ((int) $n % 4) + 1;
    return 'assets/images/innerpage/service/service-single' . $n . '.jpg';
}

/** Escape helper (safe to call more than once per request). */
if (!function_exists('svc_e')) {
    function svc_e($s)
    {
        return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    }
}

/** Image tag with graceful fallback to a local image. */
function service_img($src, $alt, $fallbackIndex = 0, $class = '')
{
    return '<img src="' . svc_e($src) . '" alt="' . svc_e($alt) . '" loading="lazy"'
        . ($class !== '' ? ' class="' . svc_e($class) . '"' : '')
        . ' onerror="this.onerror=null;this.src=\'' . svc_e(service_fallback($fallbackIndex)) . '\';">';
}
