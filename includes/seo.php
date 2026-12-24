<?php
/** SEO metadata derived from the existing visible website, without invented reviews. */
$seoPages = json_decode(file_get_contents(__DIR__ . '/../data/seo.json'), true);
$seo = $seoPages[$path] ?? null;
$canonical = $page === '404' ? '' : ($path === '' ? url('home') : (PRETTY_URLS ? base_url() . '/' . $path : base_url() . '/index.php?route=' . rawurlencode($path)));
$ogType = in_array($page, ['blog-post', 'news-article'], true) ? 'article' : 'website';
$robots = $page === '404' ? 'noindex, follow' : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
if ($page === 'home' && $seo) $pageTitle = $seo['title'];
function seo_absolute($value) {
    if (is_array($value)) {
        foreach ($value as $key => $child) $value[$key] = seo_absolute($child);
        return $value;
    }
    if (is_string($value) && substr($value, 0, 1) === '/') {
        $parts = explode('#', $value, 2);
        $route = trim($parts[0], '/');
        $link = $route === '' ? url('home') : (PRETTY_URLS ? base_url() . '/' . $route : base_url() . '/index.php?route=' . rawurlencode($route));
        return $link . (isset($parts[1]) ? '#' . $parts[1] : '');
    }
    return $value;
}
$structured = $seo ? seo_absolute($seo['structured']) : null;
