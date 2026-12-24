<?php
$title = 'About Us';
$description = '10 years of experience in Green Card & Visa Immigration. Expert guidance for EB1A, EB2 NIW and O1A visas.';
page_hero('About Us', 'Empowering top performers to break limits and lead with impact.', ['Who We Are' => url('who-we-are'), 'About Us' => null], 'banner-flag.jpg');
about_block('company-grid.png', true);
?>
<section class="section">
  <div class="container">
    <?php section_head('What We Do', 'Services Built Around [Your Goals]'); ?>
    <div class="services-grid">
      <?php foreach ($SERVICES as $s) service_card($s); ?>
    </div>
  </div>
</section>
<?php cta_band(); ?>
