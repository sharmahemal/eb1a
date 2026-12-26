<?php
$title = 'About Us';
$description = 'What EB1A.io does, what we do not do (legal advice) and how we work on EB-1A, EB-2 NIW, O-1A and UK Global Talent cases.';
page_hero('About Us', 'Empowering top performers to break limits and lead with impact.', ['Who We Are' => url('who-we-are'), 'About Us' => null], 'banner-flag.jpg');
about_block('company-grid.png', true);
?>
<section class="section">
  <?php services_menu($headerServices, 'Our Services', 'Services Built Around [Your Goals]', 'Three US visa pathways, the UK Global Talent Visa and career coaching. Choose the service that fits where you want to go next.'); ?>
</section>
<?php cta_band(); ?>
