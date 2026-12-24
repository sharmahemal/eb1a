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
    <div class="prose">
      <h2 class="post-h">Official sources</h2>
      <ul>
        <li><a href="https://www.uscis.gov/policy-manual/volume-6-part-f-chapter-2" target="_blank" rel="noopener">USCIS Policy Manual: extraordinary ability</a></li>
        <li><a href="https://travel.state.gov/content/travel/en/legal/visa-law0/visa-bulletin.html" target="_blank" rel="noopener">U.S. Department of State: Visa Bulletin</a></li>
        <li><a href="https://www.uscis.gov/green-card/green-card-processes-and-procedures/visa-availability-priority-dates/adjustment-of-status-filing-charts-from-the-visa-bulletin" target="_blank" rel="noopener">USCIS: which filing chart to use</a></li>
        <li><a href="https://www.uscis.gov/forms/all-forms/how-do-i-request-premium-processing" target="_blank" rel="noopener">USCIS: premium processing</a></li>
      </ul>
    </div>
  </div>
</section>
<?php cta_band(); ?>
