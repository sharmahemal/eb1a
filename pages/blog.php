<?php
$title = 'Blog';
$description = 'Practical guides on EB-1A, EB-2 NIW, O-1A, UK Global Talent and visa bulletins.';
page_hero('Blog', 'Clear, practical guidance on U.S. and UK talent visas, green cards and immigration updates.', ['Resources' => url('resources'), 'Blog' => null], 'banner-building.jpg');
$first = 21;   // cards shown at first
$batch = 9;    // cards added each time the reader nears the end of the list
?>
<section class="section" data-scroll-load data-batch="<?= $batch ?>">
  <div class="container">
    <p class="blog-intro">Featuring expert insights, step-by-step strategies, and real success tips to help you build a strong profile, understand USCIS expectations, and navigate your self-petition journey with confidence.</p>
    <div class="posts-grid">
      <?php foreach ($POSTS as $i => $p) post_card($p, $i >= $first); ?>
    </div>
    <?php if (count($POSTS) > $first): ?><div data-scroll-end aria-hidden="true"></div><?php endif; ?>
  </div>
</section>
<?php cta_band(); ?>
