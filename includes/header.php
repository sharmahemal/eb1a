<?php
$pageTitle = isset($title) && $title !== '' ? $title . ' | ' . SITE_BRAND : SITE_TAGLINE;
if (mb_strlen($pageTitle) > 60 && !empty($title)) $pageTitle = $title;   // Google cuts long titles
$pageDesc  = $description ?? 'Expert guidance for EB1A, EB2 NIW, O-1A and UK Global Talent visas, profile building and career coaching for professionals.';
$coreMeta = require __DIR__ . '/../data/meta.php';
if (isset($coreMeta[$path]) && $page !== '404') [$pageTitle, $pageDesc] = $coreMeta[$path];
if ($page === 'blog-post') $pageTitle = (require __DIR__ . '/../data/seo-titles.php')[$params['item']['slug']] ?? $pageTitle;
if (in_array($page, ['blog-post', 'news-article'], true)) $pageDesc = (require __DIR__ . '/../data/descriptions.php')[$params['item']['slug']] ?? $pageDesc;
$pageDesc = meta_trim($pageDesc);
require __DIR__ . '/seo.php';
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDesc) ?>">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($pageDesc) ?>">
<meta property="og:type" content="<?= e($ogType) ?>">
<meta name="robots" content="<?= e($robots) ?>">
<meta name="author" content="<?= e(SITE_BRAND) ?>">
<meta property="og:site_name" content="<?= e(SITE_BRAND) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<?php if ($ogSize): ?>
<meta property="og:image:width" content="<?= (int) $ogSize[0] ?>">
<meta property="og:image:height" content="<?= (int) $ogSize[1] ?>">
<?php endif; ?>
<meta name="twitter:image" content="<?= e($ogImage) ?>">
<meta property="og:locale" content="en_US">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($pageTitle) ?>">
<meta name="twitter:description" content="<?= e($pageDesc) ?>">
<?php if ($canonical !== ''): ?>
<meta property="og:url" content="<?= e($canonical) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<?php endif; ?>
<?php if ($structured): ?>
<script type="application/ld+json"><?= json_encode($structured, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<?php endif; ?>
<link rel="icon" type="image/png" href="<?= img('favicon.png') ?>">
<?php if ($page === 'home'): ?>
<link rel="preload" as="image" href="<?= img('hero-global.jpg') ?>" fetchpriority="high">
<?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body id="top">
<div class="topbar">
  <div class="container">
    Free 30-minute profile assessment — find out which visa path fits you.
    <a href="<?= e(booking_url()) ?>" target="_blank" rel="noopener">Book a call →</a>
  </div>
</div>

<?php if ($page === 'home'): ?><div class="home-nav-overlay"><?php endif; ?>
<header class="site-header<?= $page === 'home' ? ' home-header' : '' ?>">
  <div class="container nav-wrap">
    <a class="brand" href="<?= url('home') ?>" aria-label="<?= e(SITE_NAME) ?> home">
      <img src="<?= img('logo.png') ?>" alt="EB1A.io" width="52" height="52">
      <span class="brand-text"><strong>EB1A</strong><small>Green Card Experts</small></span>
    </a>

    <button class="nav-toggle" aria-label="Open menu" aria-expanded="false"><?= icon('menu') ?></button>

    <nav class="main-nav" aria-label="Main">
      <ul>
        <li><a href="<?= url('home') ?>" class="<?= is_active('home') ? 'active' : '' ?>">Home</a></li>

        <li class="has-drop">
          <a href="<?= url('what-we-do') ?>" class="<?= is_active('what-we-do') ? 'active' : '' ?>">What We Do <?= icon('chevron', 'ico chev') ?></a>
          <div class="dropdown dropdown-wide">
            <?php foreach ($headerServices as $s): ?>
              <a href="<?= service_url($s) ?>" class="drop-item">
                <span class="drop-ico"><?= icon($s['icon']) ?></span>
                <span><strong><?= e($s['title']) ?></strong><small><?= e($s['tagline']) ?></small></span>
              </a>
            <?php endforeach; ?>
          </div>
        </li>

        <li class="has-drop">
          <a href="<?= url('who-we-are') ?>" class="<?= is_active('who-we-are') ? 'active' : '' ?>">Who We Are <?= icon('chevron', 'ico chev') ?></a>
          <div class="dropdown">
            <a href="<?= url('about-us') ?>" class="drop-item"><span class="drop-ico"><?= icon('users') ?></span><span><strong>About Us</strong><small>Our story and expertise</small></span></a>
            <a href="<?= url('why-choose-us') ?>" class="drop-item"><span class="drop-ico"><?= icon('shield') ?></span><span><strong>Why Choose Us</strong><small>What sets us apart</small></span></a>
          </div>
        </li>

        <li class="has-drop">
          <a href="<?= url('resources') ?>" class="<?= is_active('resources') ? 'active' : '' ?>">Resources <?= icon('chevron', 'ico chev') ?></a>
          <div class="dropdown">
            <a href="<?= url('blog') ?>" class="drop-item"><span class="drop-ico"><?= icon('book') ?></span><span><strong>Blog</strong><small>Insights and strategies</small></span></a>
            <a href="<?= url('news') ?>" class="drop-item"><span class="drop-ico"><?= icon('news') ?></span><span><strong>News</strong><small>Policy briefings &amp; visa updates</small></span></a>
            <a href="<?= url('case-studies') ?>" class="drop-item"><span class="drop-ico"><?= icon('users') ?></span><span><strong>Case Studies</strong><small>Fictional case examples</small></span></a>
            <a href="<?= url('faqs') ?>" class="drop-item"><span class="drop-ico"><?= icon('chat') ?></span><span><strong>FAQs</strong><small>Answers to common questions</small></span></a>
          </div>
        </li>

        <li><a href="<?= url('case-studies') ?>" class="<?= is_active('case-studies') ? 'active' : '' ?>">Case Studies</a></li>
        <li><a href="<?= url('contact') ?>" class="<?= is_active('contact') ? 'active' : '' ?>">Contact Us</a></li>
      </ul>
      <a class="btn btn-grad nav-cta" href="<?= e(booking_url()) ?>" target="_blank" rel="noopener">Book a Consultation</a>
    </nav>
  </div>
</header>
<?php if ($page === 'home'): ?></div><?php endif; ?>
<main>
