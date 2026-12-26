<?php
$pr = $params['item'];
$title = $pr['title'];
$description = $pr['excerpt'];
page_hero(
    $pr['title'],
    '',
    ['Resources' => url('resources'), 'News' => url('news'), 'Update' => null],
    'banner-building.jpg'
);
$others = array_values(array_filter($NEWS_ARTICLES, fn($x) => $x['slug'] !== $pr['slug']));
?>
<section class="section">
  <div class="container post-layout">
    <article class="post-content">
      <div class="post-meta big">
        <span><?= icon('calendar') ?> <?= e($pr['date']) ?></span>
        <?php if (!empty($pr['updated'])): ?><span><?= icon('calendar') ?> Updated <?= e(date('F j, Y', strtotime($pr['updated']))) ?></span><?php endif; ?>
        <span class="tag"><?= e($pr['category']) ?></span>
      </div>
      <img class="post-hero-img" src="<?= img($pr['image']) ?>" alt="<?= e($pr['title']) ?>" <?= img_size($pr['image']) ?>>
      <?php // Articles that only use H3 get H2 tags (styled as before) so levels do not skip. ?>
      <?php $body = str_replace('href="/', 'href="' . base_url() . '/', $pr['content']); ?>
      <div class="prose"><?= str_contains($body, '<h2') ? $body : str_replace(['<h3>', '</h3>'], ['<h2 class="sub">', '</h2>'], $body) ?></div>
      <div class="post-cta">
        <div>
          <strong>Want to see how these changes affect your case?</strong>
          <p>Book a free 30-minute assessment to review your EB-1A, EB-2 NIW, O-1A or UK Global Talent options.</p>
        </div>
        <?= btn_book('Book a Free Assessment') ?>
      </div>
    </article>

    <aside class="post-side">
      <div class="side-card">
        <h3>More News</h3>
        <?php foreach (array_slice($others, 0, 4) as $o): ?>
          <a class="side-post" href="<?= news_url($o) ?>">
            <img src="<?= img($o['image']) ?>" <?= img_size($o['image']) ?> alt="<?= e($o['title']) ?>" loading="lazy">
            <span><?= e($o['title']) ?><small><?= e($o['date']) ?></small></span>
          </a>
        <?php endforeach; ?>
      </div>
      <div class="side-card side-cta">
        <h3>Our Services</h3>
        <ul>
          <?php foreach ($footerServices as $s): ?>
            <li><a href="<?= service_url($s) ?>"><?= icon($s['icon']) ?><?= e($s['title']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </aside>
  </div>
</section>
<?php cta_band(); ?>
