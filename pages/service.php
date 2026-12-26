<?php
$s = $params['item'];
$title = $s['title'];
$description = $s['headline'] . ' — ' . $s['tagline'] . '.';
page_hero($s['h1'] ?? $s['title'], $s['headline'], ['What We Do' => url('what-we-do'), $s['title'] => null], $s['banner'], $s['slug'] === 'eb1a-green-card' ? btn_book('Book a Consultation') : '');

$related = faqs_tagged($FAQS, $s['faq_tag'], 6);
if (count($related) < 4) {
    foreach (faqs_tagged($FAQS, $s['faq_tag'] === 'o1a' ? 'eb1a' : 'general', 10) as $f) {
        if (count($related) >= 5) break;
        if (!in_array($f, $related, true)) $related[] = $f;
    }
}
?>
<section class="section">
  <div class="container svc-intro">
    <div class="svc-intro-text">
      <span class="eyebrow"><?= e($s['tagline']) ?></span>
      <h2><?= e(visa_name($s['title'])) ?></h2>
      <?= paras($s['intro']) ?>
    </div>
    <aside class="svc-aside">
      <img src="<?= img($s['image']) ?>" alt="<?= e($s['title']) ?>" <?= img_size($s['image']) ?>>
      <div class="aside-card">
        <h3>Key Highlights</h3>
        <ul class="check-list">
          <?php foreach ($s['highlights'] as $h): ?><li><?= icon('check') ?><?= e($h) ?></li><?php endforeach; ?>
        </ul>
        <?= btn_book('Book a Consultation', 'btn-block') ?>
        <?= whatsapp_link('btn-block') ?>
      </div>
    </aside>
  </div>
</section>

<section class="section tinted">
  <div class="container">
    <?php section_head($s['short'], $s['items_title'], $s['items_intro']); ?>
    <div class="criteria-grid<?= count($s['items']) <= 3 ? ' three' : '' ?>">
      <?php foreach ($s['items'] as $n => $item): [$ic, $h, $p] = $item; $guide = isset($item[3]) ? find_by_slug($POSTS, $item[3]) : null; ?>
        <div class="criteria-card">
          <span class="c-num"><?= sprintf('%02d', $n + 1) ?></span>
          <span class="service-ico"><?= icon($ic) ?></span>
          <h3><?= e($h) ?></h3>
          <p><?= e($p) ?></p>
          <?php if ($guide): ?><p><a href="<?= post_url($guide) ?>"><u>Read: <?= e($guide['title']) ?></u></a></p><?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php $guides = array_filter(array_map(fn($slug) => find_by_slug($POSTS, $slug), (require __DIR__ . '/../data/service-guides.php')[$s['slug']] ?? [])); ?>
<?php if ($guides): ?>
<section class="section">
  <div class="container">
    <?php section_head('Guides', 'Read [Before You Start]', 'Articles from our blog on this path.'); ?>
    <div class="prose">
      <ul>
        <?php foreach ($guides as $g): ?><li><a href="<?= post_url($g) ?>"><?= e($g['title']) ?></a></li><?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>
<?php endif; ?>

<?php $example = [
    'eb1a-green-card' => 1, 'eb2-niw-green-card' => 57, 'o1a-visa' => 31, 'uk-global-talent-visa' => 101,
    'career-coaching' => 104, 'eb1a-profile-building' => 5, 'o1a-profile-building' => 33, 'eb2-niw-profile-building' => 58,
][$s['slug']] ?? null; ?>
<?php if ($example): ?>
<section class="section">
  <div class="container">
    <?php section_head('From Our Library', 'A Fictional [Case Study]', 'An invented story for learning. It is not a client result.'); ?>
    <div class="posts-grid story-single"><?php story_card($STORIES['stories'][$example - 1]); ?></div>
  </div>
</section>
<?php endif; ?>

<?php if ($related): ?>
<section class="section">
  <div class="container faq-split">
    <div>
      <?php section_head('FAQs', 'Questions about [' . $s['short'] . ']', 'Answers to what professionals ask us most about this path.', false); ?>
      <a class="btn btn-outline" href="<?= url('faqs') ?>">See All FAQs</a>
    </div>
    <?php faq_list($related); ?>
  </div>
</section>
<?php endif; ?>

<section class="section tinted">
  <?php services_menu(array_filter($headerServices, fn($o) => $o['slug'] !== $s['slug']), 'Explore More', 'Other Ways We [Can Help]', 'Compare our other services and choose the one that fits your profile and goals.'); ?>
</section>
<?php cta_band(); ?>
