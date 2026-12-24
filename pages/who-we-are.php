<?php
$title = 'Who We Are';
$description = 'Learn about the EB1A team and why professionals choose us for EB1A, EB2 NIW and O-1A guidance.';
page_hero('Who We Are', 'An expert team dedicated to delivering exceptional value for your immigration journey.', ['Who We Are' => null], 'banner-flag.jpg');
?>
<section class="section section-tight">
  <div class="container hub-grid">
    <a class="hub-card" href="<?= url('about-us') ?>">
      <span class="service-ico"><?= icon('users') ?></span>
      <h2>About Us</h2>
      <p>10 years of experience in Green Card &amp; Visa Immigration, with certified and reliable consultants.</p>
      <span class="link-arrow">Read About Us <?= icon('arrow') ?></span>
    </a>
    <a class="hub-card" href="<?= url('why-choose-us') ?>">
      <span class="service-ico"><?= icon('shield') ?></span>
      <h2>Why Choose Us</h2>
      <p>Expert guidance, a proven track record and personalized support for your unique immigration needs.</p>
      <span class="link-arrow">Why Choose Us <?= icon('arrow') ?></span>
    </a>
  </div>
</section>
<?php about_block(); why_block(); testimonials_block($TESTIMONIALS); cta_band(); ?>
