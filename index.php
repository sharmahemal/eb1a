<?php
/**
 * Front controller: every page request comes through here.
 * Pages live in /pages, content in /data, shared layout in /includes.
 */
declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/partials.php';
require __DIR__ . '/includes/about-blocks.php';

$SERVICES     = require __DIR__ . '/data/services.php';
$POSTS        = array_merge(require __DIR__ . '/data/blog-series.php', require __DIR__ . '/data/blog.php');
usort($POSTS, fn($a, $b) => strtotime($b['date']) <=> strtotime($a['date']));   // newest first
$FAQS         = require __DIR__ . '/data/faqs.php';
$TESTIMONIALS = require __DIR__ . '/data/testimonials.php';
$NEWS_ARTICLES = require __DIR__ . '/data/news.php';
$STORIES      = json_decode(file_get_contents(__DIR__ . '/data/case-studies.json'), true);   // fictional examples

/* ---- Work out the requested path ---- */
if (isset($_GET['route'])) {
    $path = (string) $_GET['route'];
} else {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $bp = base_path();
    if ($bp !== '' && str_starts_with($path, $bp)) $path = substr($path, strlen($bp));
    $path = preg_replace('#^/index\.php#', '', $path);
}
$path = trim(rawurldecode($path), '/');

if (in_array($path, [
    'resources/blog/rural-india-to-us-citizenship',
    'resources/blog/from-rural-india-to-us-citizenship-an-extraordinary-immigrant-journey',
], true)) {
    http_response_code(410);
    header('X-Robots-Tag: noindex');
    header('Content-Type: text/html; charset=utf-8');
    echo '<!doctype html><html lang="en"><meta charset="utf-8"><title>Page removed | EB1A</title>';
    echo '<h1>This article has been removed</h1><a href="' . e(url('blog')) . '">Browse the blog</a></html>';
    exit;
}

if ($path === 'disclaimer') {
    header('Location: ' . url('home') . '#disclaimer', true, 301);
    exit;
}

// Redirect known legacy paths before matching the current routes.
$blogRedirects = require __DIR__ . '/data/redirects.php';
$legacyNews = 'resources/press-releases';
$target = null;
$historicalRedirects = require __DIR__ . '/data/historical-redirects.php';
if (isset($historicalRedirects[$path])) {
    $target = url(...$historicalRedirects[$path]);
} elseif (isset($blogRedirects[$path])) {
    $target = url('blog', $blogRedirects[$path]);
} elseif ($path === $legacyNews) {
    $target = url('news');
} elseif (str_starts_with($path, $legacyNews . '/') || str_starts_with($path, $ROUTES['news'] . '/')) {
    $isLegacy = str_starts_with($path, $legacyNews . '/');
    $prefix = $isLegacy ? $legacyNews : $ROUTES['news'];
    $slug = substr($path, strlen($prefix) + 1);
    $newsRedirects = require __DIR__ . '/data/news-redirects.php';
    $finalSlug = $newsRedirects[$slug] ?? $slug;
    if (($isLegacy || $finalSlug !== $slug) && find_by_slug($NEWS_ARTICLES, $finalSlug)) {
        $target = url('news', $finalSlug);
    }
}
// One address per page: /index.php and trailing slashes go to the clean URL.
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if ($target === null && PRETTY_URLS && !isset($_GET['route']) && in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
    $hasIndex = strpos($requestPath, base_path() . '/index.php') === 0;
    if ($hasIndex || ($path !== '' && str_ends_with($requestPath, '/'))) {
        $target = url($path === '' ? 'home' : $path);
    }
}
if ($target !== null) {
    $query = $_GET;
    unset($query['route']);
    if ($query) {
        $target .= (strpos($target, '?') === false ? '?' : '&') . http_build_query($query);
    }
    header('Location: ' . $target, true, 301);
    exit;
}

/* ---- Match it to a page ---- */
$page = null;
$params = [];
$byPath = array_flip($ROUTES);

if (isset($byPath[$path])) {
    $page = $byPath[$path];
} else {
    foreach (['what-we-do' => 'service', 'blog' => 'blog-post', 'news' => 'news-article', 'case-studies' => 'case-study'] as $parent => $tpl) {
        $prefix = $ROUTES[$parent] . '/';
        if (str_starts_with($path, $prefix)) {
            $slug = substr($path, strlen($prefix));
            $list = ['what-we-do' => $SERVICES, 'blog' => $POSTS, 'news' => $NEWS_ARTICLES, 'case-studies' => $STORIES['stories']][$parent];
            if ($item = find_by_slug($list, $slug)) {
                $page = $tpl;
                $params['item'] = $item;
            }
            break;
        }
    }
}

$sectionOf = [
    'home' => 'home', 'what-we-do' => 'what-we-do', 'service' => 'what-we-do',
    'who-we-are' => 'who-we-are', 'about-us' => 'who-we-are', 'why-choose-us' => 'who-we-are',
    'resources' => 'resources', 'blog' => 'resources', 'blog-post' => 'resources', 'faqs' => 'resources', 'news' => 'resources', 'news-article' => 'resources', 'case-studies' => 'case-studies', 'case-study' => 'case-studies',
    'contact' => 'contact',
];

if ($page === null) {
    http_response_code(404);
    $page = '404';
}
$CURRENT_SECTION = $sectionOf[$page] ?? '';

// Match the homepage banner order. Additional services stay in the footer.
$servicesBySlug = array_column($SERVICES, null, 'slug');
$headerServices = [];
foreach (['eb1a-green-card', 'eb2-niw-green-card', 'o1a-visa', 'uk-global-talent-visa', 'career-coaching'] as $serviceSlug) {
    if (isset($servicesBySlug[$serviceSlug])) {
        $headerServices[$serviceSlug] = $servicesBySlug[$serviceSlug];
    }
}
$footerServices = $headerServices + $servicesBySlug;
// Keep immigration and profile-building links together before coaching.
if (isset($footerServices['career-coaching'])) {
    unset($footerServices['career-coaching']);
    $footerServices['career-coaching'] = $servicesBySlug['career-coaching'];
}
/* Pages set $title, $description and output their HTML. */
ob_start();
require __DIR__ . '/pages/' . $page . '.php';
$content = ob_get_clean();

require __DIR__ . '/includes/header.php';
echo $content;
require __DIR__ . '/includes/footer.php';
