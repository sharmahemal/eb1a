<?php
$title = 'News';
$description = 'Stay up to date with U.S. immigration news, visa bulletin movements, H-1B policy shifts, and green card updates.';
page_hero(
    'News',
    'Timely U.S. immigration updates, visa policy developments, and green card briefings explained clearly for global professionals.',
    ['Resources' => url('resources'), 'News' => null],
    'banner-building.jpg'
);
$initialCount = 6;
$totalCount   = count($NEWS_ARTICLES);
?>
<section class="section" data-load-more-section data-batch="6">
  <div class="container">
    <?php section_head('News', 'Latest [News] & Policy Updates', 'Follow the latest shifts in U.S. work visas, student rules, PERM sponsorship, and priority dates.'); ?>
    <div class="posts-grid">
      <?php foreach ($NEWS_ARTICLES as $idx => $pr): ?>
        <?php news_card($pr, $idx >= $initialCount); ?>
      <?php endforeach; ?>
    </div>

    <?php if ($totalCount > $initialCount): ?>
      <div class="load-more-wrap">
        <button type="button" class="btn btn-grad btn-arrow" data-load-more-btn>
          Load More<span class="btn-circle"><?= icon('plus') ?></span>
        </button>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php cta_band(); ?>
