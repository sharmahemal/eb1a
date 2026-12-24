<?php
$p = $params['item'];
$title = $p['title'];
$description = $p['excerpt'];
page_hero($p['title'], '', ['Resources' => url('resources'), 'Blog' => url('blog'), 'Article' => null], 'banner-building.jpg');
$others = array_values(array_filter($POSTS, fn($x) => $x['slug'] !== $p['slug']));
?>
<section class="section">
  <div class="container post-layout">
    <article class="post-content">
      <div class="post-meta big"><span><?= icon('calendar') ?> <?= e($p['date']) ?></span><span><?= icon('users') ?> <?= e($p['author']) ?></span><span class="tag"><?= e($p['category']) ?></span></div>
      <img class="post-hero-img" src="<?= img($p['image']) ?>" alt="">
      <div class="prose"><?= $p['content'] ?></div>
      <div class="post-cta">
        <div><strong>Not sure which path fits your profile?</strong><p>Book a free 30-minute profile assessment and we will map your evidence to the right one.</p></div>
        <?= btn_book('Book a Free Assessment') ?>
      </div>
    </article>
    <aside class="post-side">
      <div class="side-card">
        <h3>More Articles</h3>
        <?php foreach (array_slice($others, 0, 4) as $o): ?>
          <a class="side-post" href="<?= post_url($o) ?>"><img src="<?= img($o['image']) ?>" alt="" loading="lazy"><span><?= e($o['title']) ?><small><?= e($o['date']) ?></small></span></a>
        <?php endforeach; ?>
      </div>
      <div class="side-card side-cta">
        <h3>Our Services</h3>
        <ul>
          <?php foreach ($SERVICES as $s): ?><li><a href="<?= service_url($s) ?>"><?= icon($s['icon']) ?><?= e($s['title']) ?></a></li><?php endforeach; ?>
        </ul>
      </div>
    </aside>
  </div>
</section>
<?php cta_band(); ?>
