<?php
$s = $params['item'];
$title = $s['title'] . ' (Fictional Example)';
$description = 'Fictional ' . $s['path'] . ' example: ' . $s['role'] . ', ' . $s['city'] . '. ' . $s['focus'] . '.';
page_hero($s['title'], $s['role'] . ' • ' . $s['city'], ['Resources' => url('resources'), 'Case Studies' => url('case-studies'), 'Example' => null], 'banner-building.jpg');
$all = $STORIES['stories'];
$at = array_search($s['slug'], array_column($all, 'slug'), true);
$related = array_slice(array_values(array_filter(array_merge(array_slice($all, $at + 1), array_slice($all, 0, $at)), fn($x) => $x['path'] === $s['path'])), 0, 4);
$service = find_by_slug($SERVICES, story_service($s));
?>
<section class="section">
  <div class="container post-layout">
    <article class="post-content">
      <div class="post-meta big"><span class="tag tag-fiction">Fictional example</span><span class="tag"><?= e($s['path']) ?></span><span class="tag"><?= e($s['status']) ?></span></div>
      <?= story_notice() ?>
      <p class="story-focus"><?= e($s['focus']) ?></p>
      <dl class="story-facts">
        <?php foreach ($s['facts'] as [$label, $value]): ?><div><dt><?= e(str_replace(['u.s.', ' / '], ['U.S.', ', '], ucfirst(mb_strtolower($label)))) ?></dt><dd><?= e($value) ?></dd></div><?php endforeach; ?>
      </dl>
      <div class="prose">
        <?php foreach ($s['sections'] as [$head, $text]): ?>
          <?php [$name, $dates] = array_pad(explode(' / ', $head, 2), 2, ''); ?>
          <h2 class="post-h"><?= e($name) ?></h2>
          <?php if ($dates): ?><p class="post-note"><?= e($dates) ?></p><?php endif; ?>
          <p><?= e($text) ?></p>
        <?php endforeach; ?>
        <h2 class="post-h">Three lessons, three questions</h2>
        <ol>
          <?php foreach ($s['lessons'] as [$lesson, $question]): ?><li><strong><?= e($lesson) ?></strong> <?= e($question) ?></li><?php endforeach; ?>
        </ol>
        <p class="post-note"><?= e($s['note']) ?></p>
      </div>
      <?php if ($service): ?><p class="prose related-reading">How we help: <a href="<?= service_url($service) ?>"><?= e($service['title']) ?></a></p><?php endif; ?>
      <div class="post-cta">
        <div><strong>Which records can you verify in your own career?</strong><p>Book a free 30-minute call and bring the closing questions with you.</p></div>
        <?= btn_book('Book a Free Assessment') ?>
      </div>
    </article>
    <aside class="post-side">
      <div class="side-card">
        <h3>More <?= e($s['path']) ?> Examples</h3>
        <?php foreach ($related as $o): ?>
          <a class="side-post side-story" href="<?= story_url($o) ?>"><span><?= e($o['title']) ?><small>Fictional example • <?= e($o['role']) ?></small></span></a>
        <?php endforeach; ?>
        <p><a class="link-arrow" href="<?= url('case-studies') ?>">All case studies <?= icon('arrow') ?></a></p>
      </div>
      <div class="side-card side-cta">
        <h3>Our Services</h3>
        <ul><?php foreach ($footerServices as $f): ?><li><a href="<?= service_url($f) ?>"><?= icon($f['icon']) ?><?= e($f['title']) ?></a></li><?php endforeach; ?></ul>
      </div>
    </aside>
  </div>
</section>
<?php cta_band(); ?>
