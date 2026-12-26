<?php
$title = 'Resources';
$description = 'EB1A blog articles, news, and frequently asked questions about EB-1A, EB-2 NIW and O-1A.';
page_hero('Resources', 'Practical guidance, news, and answers to help you build a strong self-petition profile.', ['Resources' => null], 'banner-building.jpg');
$prInitial = 6;
$prTotal   = count($NEWS_ARTICLES);
?>
<section class="section section-tight">
  <div class="container hub-grid">
    <a class="hub-card" href="<?= url('blog') ?>">
      <span class="service-ico"><?= icon('book') ?></span>
      <h2>Blog</h2>
      <p>Expert insights, step-by-step strategies, and real success tips to help you understand USCIS expectations.</p>
      <span class="link-arrow">Read the Blog <?= icon('arrow') ?></span>
    </a>
    <a class="hub-card" href="<?= url('news') ?>">
      <span class="service-ico"><?= icon('news') ?></span>
      <h2>News</h2>
      <p>Timely U.S. immigration updates covering visa bulletins, H-1B rules, student visas, and green card policy.</p>
      <span class="link-arrow">Explore News <?= icon('arrow') ?></span>
    </a>
    <a class="hub-card" href="<?= url('case-studies') ?>">
      <span class="service-ico"><?= icon('users') ?></span>
      <h2>Case Studies</h2>
      <p><?= count($STORIES['stories']) ?> fictional case examples showing evidence, challenges and outcomes, for learning.</p>
      <span class="link-arrow">Read the Examples <?= icon('arrow') ?></span>
    </a>
    <a class="hub-card" href="<?= url('faqs') ?>">
      <span class="service-ico"><?= icon('chat') ?></span>
      <h2>FAQs</h2>
      <p><?= count($FAQS) ?> answers about eligibility, criteria, timelines, premium processing, RFEs and more.</p>
      <span class="link-arrow">Browse FAQs <?= icon('arrow') ?></span>
    </a>
  </div>
</section>

<section class="section tinted" id="news" data-load-more-section data-batch="6">
  <div class="container">
    <div class="head-row">
      <?php section_head('Resources', '[News]', 'Stay informed on U.S. visa updates, policy proposals, and green card developments.', false); ?>
      <a class="btn btn-outline" href="<?= url('news') ?>">View All News</a>
    </div>
    <div class="posts-grid">
      <?php foreach ($NEWS_ARTICLES as $idx => $pr) news_card($pr, $idx >= $prInitial); ?>
    </div>
    <?php if ($prTotal > $prInitial): ?>
      <div class="load-more-wrap">
        <button type="button" class="btn btn-grad btn-arrow" data-load-more-btn>
          Load More<span class="btn-circle"><?= icon('plus') ?></span>
        </button>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="head-row">
      <?php section_head('Blog', 'Latest [Articles]', '', false); ?>
      <a class="btn btn-outline" href="<?= url('blog') ?>">View All Blogs</a>
    </div>
    <div class="posts-grid">
      <?php foreach (array_slice($POSTS, 0, 3) as $p) post_card($p); ?>
    </div>
  </div>
</section>

<section class="section tinted">
  <div class="container faq-split">
    <div>
      <?php section_head('FAQs', 'Popular [Questions]', '', false); ?>
      <a class="btn btn-grad" href="<?= url('faqs') ?>">See All FAQs</a>
    </div>
    <?php faq_list(array_slice($FAQS, 4, 6)); ?>
  </div>
</section>
<?php cta_band(); ?>
