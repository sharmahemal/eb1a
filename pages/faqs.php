<?php
$title = 'FAQs';
$description = 'Answers to common questions about EB-1A, EB-2 NIW, O-1A, criteria, premium processing, RFEs and timelines.';
page_hero('Frequently Asked Questions', 'General information about EB-1A, EB-2 NIW and O-1A petitions.', ['Resources' => url('resources'), 'FAQs' => null], 'banner-statue.jpg');
$half = (int) ceil(count($FAQS) / 2);
?>
<section class="section">
  <div class="container">
    <?php section_head('General Information', 'Everything You [Need to Know]', 'Can’t find your answer? Book a free 30-minute call and ask us directly.'); ?>
    <div class="faq-search">
      <?= icon('search') ?>
      <input type="search" id="faqFilter" placeholder="Search questions… e.g. premium processing, RFE, salary" aria-label="Search FAQs">
    </div>
    <div class="faq-cols" id="faqAll">
      <?php faq_list(array_slice($FAQS, 0, $half)); ?>
      <?php faq_list(array_slice($FAQS, $half)); ?>
    </div>
    <p class="faq-empty" id="faqEmpty" hidden>No questions match your search.</p>
  </div>
</section>
<?php cta_band(); ?>
