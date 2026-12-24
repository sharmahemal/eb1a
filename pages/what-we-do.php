<?php
$title = 'What We Do';
$description = 'EB1A Green Card, EB2 NIW Green Card, O-1A Visa, Career Coaching, EB1A Profile Building and O1A Profile Building.';
page_hero('What We Do', 'Expert guidance for every step of your U.S. visa and green card journey.', ['What We Do' => null], 'banner-statue.jpg');
?>
<section class="section">
  <div class="container">
    <?php section_head('Our Services', 'Seven Ways We Help You [Succeed]', 'We specialize in guiding professionals through the EB1A, EB2 NIW, and O1A visa processes, along with tailored career coaching and profile building.'); ?>
    <div class="svc-rows">
      <?php foreach ($SERVICES as $i => $s): ?>
        <article class="svc-row<?= $i % 2 ? ' reverse' : '' ?>">
          <a href="<?= service_url($s) ?>" class="svc-row-img"><img src="<?= img($s['image']) ?>" alt="<?= e($s['title']) ?>" loading="lazy"></a>
          <div class="svc-row-text">
            <span class="eyebrow"><?= sprintf('%02d', $i + 1) ?> — <?= e($s['tagline']) ?></span>
            <h2><?= e($s['title']) ?></h2>
            <p class="lead"><?= e($s['headline']) ?></p>
            <p><?= e(strtok($s['intro'], "\n")) ?></p>
            <ul class="check-list two-col">
              <?php foreach ($s['highlights'] as $h): ?><li><?= icon('check') ?><?= e($h) ?></li><?php endforeach; ?>
            </ul>
            <a class="btn btn-grad btn-arrow" href="<?= service_url($s) ?>">Read More<span class="btn-circle"><?= icon('arrow-ur') ?></span></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php cta_band(); ?>
