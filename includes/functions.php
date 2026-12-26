<?php
/** Helper functions used by every page. */

// PHP 7.4 compatibility
if (!function_exists('str_starts_with')) {
    function str_starts_with(string $h, string $n): bool { return $n === '' || strpos($h, $n) === 0; }
}
if (!function_exists('str_ends_with')) {
    function str_ends_with(string $h, string $n): bool { return $n === '' || substr($h, -strlen($n)) === $n; }
}

function base_url(): string
{
    static $base = null;
    if ($base !== null) return $base;
    if (SITE_URL !== '') return $base = rtrim(SITE_URL, '/');
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    // Use one origin for production links, canonical tags and structured data.
    if (preg_match('/^(?:www\.)?eb1a\.io(?::[0-9]+)?$/i', $host)) {
        return $base = 'https://eb1a.io';
    }
    $https  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
           || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $scheme = $https ? 'https' : 'http';
    $dir    = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    $dir    = rtrim($dir, '/');
    return $base = $scheme . '://' . $host . $dir;
}

/** Path part of the base URL (e.g. "/eb1a-php" or ""). */
function base_path(): string
{
    return rtrim(parse_url(base_url(), PHP_URL_PATH) ?? '', '/');
}

/** Build a link to a page by its key in $ROUTES, with an optional child slug. */
function url(string $key = 'home', string $child = ''): string
{
    global $ROUTES;
    $path = $ROUTES[$key] ?? $key;
    if ($child !== '') $path = trim($path . '/' . $child, '/');
    if ($path === '') return base_url() . '/';
    return PRETTY_URLS
        ? base_url() . '/' . $path
        : base_url() . '/index.php?route=' . $path;
}

function service_url(array $s): string { return url('what-we-do', $s['slug']); }
function post_url(array $p): string    { return url('blog', $p['slug']); }
function news_url(array $pr): string  { return url('news', $pr['slug']); }

function asset(string $file): string
{
    $file = ltrim($file, '/');
    $url = base_url() . '/assets/' . $file;
    if ($file === 'css/style.css' || $file === 'js/main.js') {
        $path = dirname(__DIR__) . '/assets/' . $file;
        $hash = is_readable($path) ? hash_file('sha256', $path) : false;
        if ($hash !== false) {
            $url .= '?v=' . substr($hash, 0, 12);
        }
    }
    return $url;
}

/** Image URL; uses the smaller .webp copy when one sits next to the original. */
function img(string $file): string
{
    $webp = preg_replace('/\.(jpe?g|png)$/i', '.webp', $file);
    if ($webp !== $file && is_file(dirname(__DIR__) . '/assets/img/' . $webp)) $file = $webp;
    return asset('img/' . $file);
}

/** width/height attributes so the page does not jump while images load. */
function img_size(string $file): string
{
    $size = @getimagesize(dirname(__DIR__) . '/assets/img/' . $file);
    return $size ? $size[3] : '';
}

/** Keep meta descriptions short enough for search results, without trailing "…". */
function meta_trim(string $text, int $max = 160): string
{
    if (mb_strlen($text) <= $max) return $text;
    $cut = mb_substr($text, 0, $max);
    if (preg_match('/^.{50,}[.!?]["\x{201D}\x{2019}]?(?= |$)/su', $cut, $m)) return $m[0];
    $cut = mb_substr($cut, 0, $max - 1);
    if (preg_match('/^.{80,}(?=[,;:\x{2014}])/su', $cut, $m)) return rtrim($m[0]) . '.';
    return rtrim(preg_replace('/\s+\S*$/u', '', $cut), ' ,;:—-') . '.';
}

function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

/** Wrap the part of a heading between [ and ] in an accent colour. */
function accent(string $s): string
{
    return preg_replace('/\[(.+?)\]/', '<span class="accent">$1</span>', e($s));
}

/** Turn plain text with blank-line breaks into paragraphs. */
function paras(string $text): string
{
    $out = '';
    foreach (preg_split('/\n\s*\n/', trim($text)) as $p) $out .= '<p>' . e($p) . '</p>';
    return $out;
}

/** Visa names in headings are written EB-1A, EB-2 NIW and O-1A. */
function visa_name(string $s): string { return str_replace(['EB1A ', 'EB2 NIW', 'O1A '], ['EB-1A ', 'EB-2 NIW', 'O-1A '], $s); }

/** Booking link that records which page it was clicked on. No personal details. */
// WhatsApp chat that starts with a message naming the page the visitor is on.
function whatsapp_url(): string
{
    global $path, $page;
    $url = ($path ?? '') === '' ? url('home') : base_url() . '/' . $path;
    $from = ($page ?? '') === '404' ? 'your website' : 'this page: ' . $url;
    return WHATSAPP_URL . '?text=' . rawurlencode("Hello, I am contacting you from $from");
}

function booking_url(): string
{
    global $path, $page;
    $name = ($page ?? '') === '404' ? 'not-found' : (($path ?? '') === '' ? 'home' : basename($path));
    return BOOKING_URL . '?utm_source=website&utm_medium=cta&utm_campaign=' . rawurlencode($name);
}

/** One short booking prompt after the second section of a blog post, matched to its topic. */
function booking_box(array $p): string
{
    $slug = $p['slug'];
    $asks = ['judging' => 'Not sure your judging work counts?', 'salary' => 'Not sure your pay meets the high salary test?',
        'critical-role' => 'Not sure your role counts as critical?', 'membership' => 'Not sure your memberships count?',
        'published-material' => 'Not sure your media coverage counts?', 'citations' => 'Not sure your citations are enough?',
        'visa-bulletin' => 'Not sure what the latest dates mean for you?', 'uk-' => 'Not sure you fit the UK Global Talent route?',
        'o1a' => 'Not sure you are ready for O-1A?', 'niw' => 'Not sure your work fits EB-2 NIW?', 'h1b' => 'Weighing options beyond H-1B?'];
    $ask = 'Not sure which path fits your work?';
    foreach ($asks as $key => $text) if (strpos($slug, $key) !== false) { $ask = $text; break; }
    return '<div class="post-cta post-cta-inline"><div><strong>' . e($ask) . '</strong><p>Book a free 30-minute call.</p></div>' . btn_book('Book a Call') . '</div>';
}

/** Put $box before the third H2, so it follows the second section. */
function after_second_section(string $html, string $box): string
{
    if (preg_match_all('/<h2[\s>]/', $html, $m, PREG_OFFSET_CAPTURE) && isset($m[0][2])) {
        return substr_replace($html, $box, $m[0][2][1], 0);
    }
    return $html;
}

function str_contains_text(string $haystack, string $needle): bool { return strpos($haystack, $needle) !== false; }

function is_active(string $key): bool
{
    global $CURRENT_SECTION;
    return $CURRENT_SECTION === $key;
}

function find_by_slug(array $items, string $slug): ?array
{
    foreach ($items as $it) if ($it['slug'] === $slug) return $it;
    return null;
}

function faqs_tagged(array $faqs, string $tag, int $limit = 6): array
{
    $out = array_values(array_filter($faqs, fn($f) => in_array($tag, $f['tags'], true)));
    return array_slice($out, 0, $limit);
}

function csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}

/** Small inline SVG icon set (stroke icons). */
function icon(string $name, string $class = 'ico'): string
{
    $p = [
        'award'     => '<circle cx="12" cy="8" r="6"/><path d="M15.5 13.5 17 22l-5-3-5 3 1.5-8.5"/>',
        'users'     => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/>',
        'news'      => '<path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8M15 18h-5M10 6h8v4h-8z"/>',
        'gavel'     => '<path d="m14 13-7.5 7.5a2.1 2.1 0 0 1-3-3L11 10"/><path d="m16 16 6-6M8 8l6-6M9 7l8 8M21 11l-8-8"/>',
        'book'      => '<path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>',
        'briefcase' => '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
        'dollar'    => '<path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>',
        'bulb'      => '<path d="M9 18h6M10 22h4M15.1 14c.2-1 .7-1.7 1.4-2.5A6 6 0 1 0 7.5 11.5c.8.8 1.3 1.5 1.4 2.5"/>',
        'palette'   => '<circle cx="13.5" cy="6.5" r="1"/><circle cx="17.5" cy="10.5" r="1"/><circle cx="8.5" cy="7.5" r="1"/><circle cx="6.5" cy="12.5" r="1"/><path d="M12 2a10 10 0 0 0 0 20c.9 0 1.7-.7 1.7-1.7 0-.4-.2-.8-.4-1.1-.3-.3-.4-.7-.4-1.1 0-.9.7-1.7 1.7-1.7h2A5.6 5.6 0 0 0 22 11c0-5-4.5-9-10-9Z"/>',
        'chart'     => '<path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/>',
        'grad'      => '<path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>',
        'flag'      => '<path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1zM4 22v-7"/>',
        'star'      => '<path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>',
        'check'     => '<path d="M20 6 9 17l-5-5"/>',
        'arrow'     => '<path d="M5 12h14M12 5l7 7-7 7"/>',
        'arrow-ur'  => '<path d="M7 17 17 7M7 7h10v10"/>',
        'arrow-l'   => '<path d="M19 12H5M12 19l-7-7 7-7"/>',
        'mail'      => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>',
        'pin'       => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
        'calendar'  => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
        'shield'    => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
        'target'    => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
        'compass'   => '<circle cx="12" cy="12" r="10"/><path d="m16.2 7.8-2.1 6.4-6.4 2.1 2.1-6.4z"/>',
        'rocket'    => '<path d="M4.5 16.5c-1.5 1.3-2 5-2 5s3.7-.5 5-2c.7-.8.7-2.1-.1-2.9a2.2 2.2 0 0 0-2.9-.1z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.9A12.9 12.9 0 0 1 22 2c0 2.7-.8 7.5-6 11a22.4 22.4 0 0 1-4 2z"/><path d="M9 12H4s.6-3 2-4c1.6-1.1 5 0 5 0M12 15v5s3-.6 4-2c1.1-1.6 0-5 0-5"/>',
        'globe'     => '<circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
        'file'      => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/>',
        'search'    => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
        'pen'       => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>',
        'chat'      => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
        'clock'     => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
        'layers'    => '<path d="m12 2 10 5-10 5L2 7z"/><path d="m2 17 10 5 10-5M2 12l10 5 10-5"/>',
        'quote'     => '<path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/>',
        'menu'      => '<path d="M3 6h18M3 12h18M3 18h18"/>',
        'x'         => '<path d="M18 6 6 18M6 6l12 12"/>',
        'chevron'   => '<path d="m6 9 6 6 6-6"/>',
        'plus'      => '<path d="M12 5v14M5 12h14"/>',
        'linkedin'  => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/>',
        'instagram' => '<rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.4A4 4 0 1 1 12.6 8 4 4 0 0 1 16 11.4zM17.5 6.5h.01"/>',
        'facebook'  => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
    ];
    $d = $p[$name] ?? $p['star'];
    return '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
}
