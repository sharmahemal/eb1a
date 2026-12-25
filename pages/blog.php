<?php
$title = 'Blog';
$description = 'Practical guides on EB-1A, EB-2 NIW, O-1A, UK Global Talent and visa bulletins.';
page_hero('Blog', 'Clear, practical guidance on U.S. and UK talent visas, green cards and immigration updates.', ['Resources' => url('resources'), 'Blog' => null], 'banner-building.jpg');
$featured = $POSTS[0];
$perLoad  = 20;   // cards shown at first, and added by each "Load More"
?>
<section class="section" data-load-more-section data-batch="<?= $perLoad ?>">
  <div class="container">
    <article class="featured-post">
      <a href="<?= post_url($featured) ?>" class="post-img"><img src="<?= img($featured['image']) ?>" alt="<?= e($featured['title']) ?>" <?= img_size($featured['image']) ?>></a>
      <div class="featured-body">
        <span class="eyebrow">Featured</span>
        <div class="post-meta"><span><?= icon('calendar') ?> <?= e($featured['date']) ?></span><span class="tag"><?= e($featured['category']) ?></span></div>
        <h2><a href="<?= post_url($featured) ?>"><?= e($featured['title']) ?></a></h2>
        <p><?= e($featured['excerpt']) ?></p>
        <a class="btn btn-grad btn-arrow" href="<?= post_url($featured) ?>">Read Article<span class="btn-circle"><?= icon('arrow-ur') ?></span></a>
      </div>
    </article>
    <p class="blog-intro">Featuring expert insights, step-by-step strategies, and real success tips to help you build a strong profile, understand USCIS expectations, and navigate your self-petition journey with confidence.</p>
    <div class="posts-grid">
      <?php foreach (array_slice($POSTS, 1) as $i => $p) post_card($p, $i >= $perLoad); ?>
    </div>
    <?php if (count($POSTS) - 1 > $perLoad): ?>
      <div class="load-more-wrap">
        <button type="button" class="btn btn-grad btn-arrow" data-load-more-btn>
          Load More<span class="btn-circle"><?= icon('plus') ?></span>
        </button>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php cta_band(); ?>
