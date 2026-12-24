<?php
$title = 'About Us';
$description = '10 years of experience in Green Card & Visa Immigration. Expert guidance for EB1A, EB2 NIW and O1A visas.';
page_hero('About Us', 'Empowering top performers to break limits and lead with impact.', ['Who We Are' => url('who-we-are'), 'About Us' => null], 'banner-flag.jpg');
about_block('company-grid.png', true);
?>
<section class="section">
  <?php services_menu($headerServices, 'What We Do', 'Services Built Around [Your Goals]', 'Three US visa pathways, the UK Global Talent Visa and career coaching. Choose the service that fits where you want to go next.'); ?>
</section>
<?php cta_band(); ?>
