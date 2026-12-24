<?php
$title = 'Blog';
$description = 'Clear, practical guidance on the EB1A visa process, featuring expert insights, step-by-step strategies, and real success tips.';
page_hero('Blog', 'Our blog is your go-to resource for clear, practical guidance on the EB1A visa process.', ['Resources' => url('resources'), 'Blog' => null], 'banner-building.jpg');
$featured = $POSTS[0];
?>
<section class="section">
  <div class="container">
    <article class="featured-post">
      <a href="<?= post_url($featured) ?>" class="post-img"><img src="<?= img($featured['image']) ?>" alt=""></a>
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
      <?php foreach (array_slice($POSTS, 1) as $p) post_card($p); ?>
    </div>
  </div>
</section>
<?php cta_band(); ?>
