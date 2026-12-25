<?php
/** SEO metadata derived from the existing visible website, without invented reviews. */
$seoPages = json_decode(file_get_contents(__DIR__ . '/../data/seo.json'), true);
$seo = $seoPages[$path] ?? null;
$canonical = $page === '404' ? '' : ($path === '' ? url('home') : (PRETTY_URLS ? base_url() . '/' . $path : base_url() . '/index.php?route=' . rawurlencode($path)));
$ogType = in_array($page, ['blog-post', 'news-article'], true) ? 'article' : 'website';
$robots = $page === '404' ? 'noindex, follow' : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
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

if ($page === 'news-article' && in_array($params['item']['slug'], require __DIR__ . '/../data/noindex-news.php', true)) {
    $robots = 'noindex, follow';
}

/* Social share image: the article's own picture, otherwise the site default. */
$ogFile = in_array($page, ['blog-post', 'news-article'], true) ? $params['item']['image'] : 'og-default.jpg';
$ogImage = asset('img/' . $ogFile);
$ogSize = @getimagesize(__DIR__ . '/../assets/img/' . $ogFile) ?: null;

/* One Organization and WebSite definition for every page. */
if ($page !== '404') {
    $site = json_decode(file_get_contents(__DIR__ . '/../data/organization-schema.json'), true)['@graph'];
    $rest = array_filter($structured['@graph'] ?? [], fn($n) => !in_array($n['@type'] ?? '', ['Organization', 'WebSite'], true));
    $structured = ['@context' => 'https://schema.org', '@graph' => array_merge($site, array_values($rest))];
}

/* Keep structured data in step with the brand, the visible metadata and the FAQs. */
if (!empty($structured['@graph'])) {
    foreach ($structured['@graph'] as &$node) {
        $type = $node['@type'] ?? '';
        if ($type !== 'Organization' && $type !== 'WebSite' && isset($node['url'], $node['description'])) {
            $node['description'] = $pageDesc;
        }
        if (in_array($type, ['Article', 'BlogPosting', 'NewsArticle'], true)) {
            $node['author'] = ['@type' => 'Organization', 'name' => 'EB1A.io Team', 'url' => seo_absolute('/who-we-are/about-us')];
            $node['image'] = $ogImage;
            if (!empty($node['datePublished'])) $node['dateModified'] = !empty($params['item']['updated']) ? date('Y-m-d', strtotime($params['item']['updated'])) : $node['datePublished'];
        }
    }
    unset($node);
}
/* Say what each service is and where it applies. */
if ($page === 'service' && !empty($structured['@graph'])) {
    foreach ($structured['@graph'] as &$node) {
        if (($node['@type'] ?? '') !== 'Service') continue;
        $node['serviceType'] = visa_name($params['item']['title']);
        $node['areaServed'] = ['@type' => 'Country', 'name' => $params['item']['slug'] === 'uk-global-talent-visa' ? 'United Kingdom' : 'United States'];
    }
    unset($node);
}
/* Posts signed by a person carry their own article data. */
if ($page === 'blog-post' && ($params['item']['author'] ?? 'EB1A Team') !== 'EB1A Team') {
    $item = $params['item'];
    $structured['@graph'][] = [
        '@type' => 'BlogPosting', '@id' => $canonical . '#article', 'url' => $canonical,
        'headline' => $item['title'], 'description' => $pageDesc, 'image' => $ogImage,
        'datePublished' => date('Y-m-d', strtotime($item['date'])),
        'dateModified' => date('Y-m-d', strtotime($item['updated'] ?? $item['date'])),
        'author' => ['@type' => 'Person', 'name' => $item['author']],
        'publisher' => ['@type' => 'Organization', 'name' => SITE_BRAND],
    ];
}
$faqSchema = $page === 'faqs' ? $FAQS : ($page === 'home' ? array_slice($FAQS, 4, 5) : []);
if ($faqSchema) {
    $structured = $structured ?: ['@context' => 'https://schema.org', '@graph' => []];
    $structured['@graph'][] = ['@type' => 'FAQPage', '@id' => $canonical . '#faq', 'mainEntity' => array_map(
        fn($f) => ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]],
        array_values($faqSchema)
    )];
}
