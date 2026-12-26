<?php
$p = $params['item'];
$title = $p['title'];
$description = $p['excerpt'];
page_hero($p['title'], '', ['Resources' => url('resources'), 'Blog' => url('blog'), 'Article' => null], 'banner-building.jpg');
// Same-category posts, starting after this one, so every article receives links.
$at = array_search($p['slug'], array_column($POSTS, 'slug'), true);
$rotated = array_merge(array_slice($POSTS, $at + 1), array_slice($POSTS, 0, $at));
$sameCategory = array_filter($rotated, fn($x) => $x['category'] === $p['category']);
$related = array_slice(array_merge($sameCategory, array_filter($rotated, fn($x) => $x['category'] !== $p['category'])), 0, 4);
?>
<section class="section">
  <div class="container post-layout">
    <article class="post-content">
      <div class="post-meta big"><span><?= icon('calendar') ?> <?= e($p['date']) ?></span><span><?= icon('users') ?> <?php if ($p['author'] === 'EB1A Team'): ?><a href="<?= url('about-us') ?>">EB1A.io Team</a><?php else: ?><?= e($p['author']) ?><?php endif; ?></span><?php if (!empty($p['updated'])): ?><span><?= icon('calendar') ?> Updated <?= e(date('F j, Y', strtotime($p['updated']))) ?></span><?php endif; ?><span class="tag"><?= e($p['category']) ?></span></div>
      <img class="post-hero-img" src="<?= img($p['image']) ?>" alt="<?= e($p['title']) ?>" <?= img_size($p['image']) ?>>
      <div class="prose"><?= after_second_section(str_replace('href="/', 'href="' . base_url() . '/', $p['content']), booking_box($p)) ?></div>
      <?php if (!empty($p['sources'])): ?>
      <div class="prose">
        <h2 class="post-h">Sources</h2>
        <ul><?php foreach ($p['sources'] as $label => $link): ?><li><a href="<?= e($link) ?>" target="_blank" rel="noopener"><?= e($label) ?></a></li><?php endforeach; ?></ul>
      </div>
      <?php endif; ?>
      <?php
      // The matching service.
      $topic = $p['slug'];
      $serviceSlug = str_starts_with($topic, 'uk-') ? 'uk-global-talent-visa'
          : (str_starts_with($topic, 'o1a') || str_contains_text($topic, 'o1a') ? 'o1a-visa'
          : (str_contains_text($topic, 'niw') && !str_starts_with($topic, 'eb1a') ? 'eb2-niw-green-card'
          : (str_contains_text($topic, 'eb1a') && str_contains_text($topic, 'criterion') ? 'eb1a-profile-building' : 'eb1a-green-card')));
      $service = find_by_slug($SERVICES, $p['service'] ?? $serviceSlug);
      ?>
      <p class="prose related-reading">How we help: <a href="<?= service_url($service) ?>"><?= e($service['title']) ?></a><?php if ($service['slug'] === 'o1a-visa'): $building = find_by_slug($SERVICES, 'o1a-profile-building'); ?> and <a href="<?= service_url($building) ?>"><?= e($building['title']) ?></a><?php endif; ?></p>
      <div class="post-cta">
        <div><strong>Not sure which path fits your profile?</strong><p>Book a free 30-minute profile assessment and we will map your evidence to the right one.</p></div>
        <?= btn_book('Book a Free Assessment') ?>
      </div>
    </article>
    <aside class="post-side">
      <div class="side-card">
        <h3>Related Articles</h3>
        <?php foreach ($related as $o): ?>
          <a class="side-post" href="<?= post_url($o) ?>"><img src="<?= img($o['image']) ?>" <?= img_size($o['image']) ?> alt="<?= e($o['title']) ?>" loading="lazy"><span><?= e($o['title']) ?><small><?= e($o['date']) ?></small></span></a>
        <?php endforeach; ?>
      </div>
      <div class="side-card side-cta">
        <h3>Our Services</h3>
        <ul>
          <?php foreach ($footerServices as $s): ?><li><a href="<?= service_url($s) ?>"><?= icon($s['icon']) ?><?= e($s['title']) ?></a></li><?php endforeach; ?>
        </ul>
      </div>
    </aside>
  </div>
</section>
<?php cta_band(); ?>
