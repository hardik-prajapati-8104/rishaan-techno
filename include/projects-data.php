<?php
/**
 * Rishaan Techno - Projects data loader
 * ------------------------------------------------------------------
 * All project content lives in data/projects.json.
 * projects.php (listing) and project-details.php (single project)
 * are both driven by that file. Edit the JSON to change any content.
 */

function projects_all()
{
    static $projects = null;
    if ($projects === null) {
        $file = __DIR__ . '/../data/projects.json';
        $json = is_file($file) ? file_get_contents($file) : '';
        $data = json_decode($json, true);
        $projects = (is_array($data) && isset($data['projects']) && is_array($data['projects'])) ? $data['projects'] : [];
    }
    return $projects;
}

function project_find($slug)
{
    foreach (projects_all() as $p) {
        if ($p['slug'] === $slug) {
            return $p;
        }
    }
    return null;
}

function project_url(array $p)
{
    return 'project-details.php?slug=' . rawurlencode($p['slug']);
}

/**
 * Projects shown in the "Our Project" sections (services page, etc.).
 * Set "featured": true on a project in data/projects.json to show it there.
 * If fewer than $limit are flagged, the list is filled with the next projects.
 */
function projects_featured($limit = 3)
{
    $all = projects_all();
    $picked = [];
    foreach ($all as $i => $p) {
        if (!empty($p['featured'])) { $p['_n'] = $i; $picked[] = $p; }
    }
    foreach ($all as $i => $p) {
        if (count($picked) >= $limit) { break; }
        if (empty($p['featured'])) { $p['_n'] = $i; $picked[] = $p; }
    }
    return array_slice($picked, 0, $limit);
}

/** Sorted list of categories => number of projects. */
function project_categories()
{
    $counts = [];
    foreach (projects_all() as $p) {
        $counts[$p['category']] = isset($counts[$p['category']]) ? $counts[$p['category']] + 1 : 1;
    }
    ksort($counts);
    return $counts;
}

/** Listing URL that keeps the active category while paging. */
function projects_list_url($page = 1, $category = '')
{
    $params = [];
    if ($category !== '') { $params['category'] = $category; }
    if ($page > 1)        { $params['page'] = $page; }
    return 'projects.php' . ($params ? '?' . http_build_query($params) : '');
}

/** Local images used if the online image cannot be loaded. */
function project_fallback($type = 'card', $n = 0)
{
    $n = (int) $n;
    if ($type === 'hero') {
        return 'assets/images/innerpage/project/project-single1.jpg';
    }
    if ($type === 'gallery') {
        return 'assets/images/innerpage/project/project-single' . (($n % 3) + 2) . '.jpg';
    }
    return 'assets/images/innerpage/project/project-img' . (($n % 8) + 1) . '.jpg';
}

/** Escape helper (safe to call more than once per request). */
if (!function_exists('prj_e')) {
    function prj_e($s)
    {
        return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    }
}

/** Image tag with graceful fallback to a local image. */
function project_img($src, $alt, $type = 'card', $fallbackIndex = 0, $class = '')
{
    return '<img src="' . prj_e($src) . '" alt="' . prj_e($alt) . '" loading="lazy"'
        . ($class !== '' ? ' class="' . prj_e($class) . '"' : '')
        . ' onerror="this.onerror=null;this.src=\'' . prj_e(project_fallback($type, $fallbackIndex)) . '\';">';
}
