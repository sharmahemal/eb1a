<?php
/** Content blocks shared by Who We Are, About Us and Why Choose Us. */

function about_block(string $companyImage = 'logo-cloud.jpg', bool $showUsServiceDetails = false): void
{ ?>
  <section class="section">
    <div class="container split">
      <div class="split-media stacked">
        <img src="<?= img('about-2.jpg') ?>" alt="Smiling professional holding a U.S. flag" loading="lazy">
        <div class="exp-badge"><strong>10</strong><span>Years of<br>Experience</span></div>
      </div>
      <div class="split-text">
        <span class="eyebrow">About Us</span>
        <h2>10 years of experience <span class="accent">Green Card &amp; Visa Immigration</span></h2>
        <p class="lead">We provide an expert team dedicated to delivering exceptional value for your immigration journey. Our certified and reliable Immigration Consultants are committed to helping you achieve a successful outcome on your case.</p>
        <p>We specialize in all types of immigration visas and offer comprehensive services for various countries worldwide.</p>
        <ul class="check-list">
          <li><?= icon('check') ?>Expert guidance for EB1A, EB2 NIW, and O1A visas</li>
          <li><?= icon('check') ?>Trusted consultants with a proven track record</li>
          <li><?= icon('check') ?>Personalized support for your unique immigration needs</li>
        </ul>
        <div class="btn-row"><?= btn_book('Start Your Journey Today') ?></div>
      </div>
    </div>
  </section>

  <section class="section tinted">
    <div class="container split reverse serve-split">
      <div class="split-media">
        <img src="<?= img($companyImage) ?>" alt="Logos of companies including Walmart, Apple, Microsoft, Amazon and Netflix" loading="lazy" class="logo-cloud">
      </div>
      <div class="split-text">
        <span class="eyebrow">Who We Serve</span>
        <h2>Empowering top performers to <span class="accent">break limits and lead with impact.</span></h2>
        <p class="lead">We specialize in guiding professionals through the EB1A, EB2 NIW, and O1A visa processes, along with tailored career coaching.</p>
        <p>With years of experience, we’ve helped countless individuals achieve their dreams of working and thriving abroad. Our team is dedicated to providing personalized strategies to meet your unique goals.</p>
        <div class="mini-stats<?= $showUsServiceDetails ? ' detailed' : '' ?>">
          <?php if ($showUsServiceDetails): ?>
          <div><strong>3</strong><span>US visa pathways (EB-1A, EB-2 NIW, O-1A)</span></div>
          <div><strong>5</strong><span>Service lines (3 US paths + UK Global Talent + Career Coaching)</span></div>
          <div><strong>30 min</strong><span>Free discovery call (eligibility only)</span></div>
          <?php else: ?>
          <div><strong>3</strong><span>Visa pathways</span></div>
          <div><strong>5</strong><span>Specialist services</span></div>
          <div><strong>30 min</strong><span>Free profile assessment</span></div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>
<?php }

function why_block(): void
{
    $reasons = [
        ['shield',  'Expert Guidance',            'Expert guidance for EB1A, EB2 NIW, and O1A visas, with personalized strategies to meet your unique goals.'],
        ['award',   'Proven Track Record',        'Trusted consultants with a proven track record of helping professionals achieve their dreams of working and thriving abroad.'],
        ['users',   'Personalized Support',       'Personalized support for your unique immigration needs. Every question is patiently addressed with actionable feedback.'],
        ['target',  'Honest Profile Evaluation',  'We map your profile carefully against all 10 criteria, evaluate it honestly, and give you a practical roadmap.'],
        ['bulb',    'Extraordinary Ability Specialists', 'We understand how to frame engineering, research and leadership work as extraordinary ability evidence.'],
        ['calendar','Free 30-Minute Assessment',  'Find out whether you have a strong case, what gaps exist, your realistic timeline and which visa fits — with no obligation.'],
    ];
    ?>
  <section class="section">
    <div class="container">
      <?php section_head('Why Choose Us', 'Why Professionals [Choose EB1A]', 'Clear, strategic guidance tailored to your profile — from the first conversation to filing.'); ?>
      <div class="why-grid">
        <?php foreach ($reasons as $n => [$ic, $h, $p]): ?>
          <div class="why-card">
            <span class="service-ico"><?= icon($ic) ?></span>
            <h3><?= e($h) ?></h3>
            <p><?= e($p) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section why-band">
    <div class="container split">
      <div class="split-text">
        <span class="eyebrow light">Our Approach</span>
        <h2>Start with the outcome, <span class="accent-light">not the label</span></h2>
        <p>EB1A sounds impressive. NIW sounds easier. O-1A sounds faster. None of those instincts are decision criteria. We help you choose the path that matches your evidence shape, your timeline, and your sponsor situation — not the one with the strongest brand name.</p>
        <ul class="check-list light">
          <li><?= icon('check') ?>Map your evidence to the right lane before you file</li>
          <li><?= icon('check') ?>Plan for the EB1A blueprint from day one</li>
          <li><?= icon('check') ?>Build evidence that satisfies the higher bar from the start</li>
        </ul>
        <div class="btn-row"><a class="btn btn-light btn-arrow" href="<?= e(BOOKING_URL) ?>" target="_blank" rel="noopener">Book a Free Assessment<span class="btn-circle"><?= icon('arrow-ur') ?></span></a></div>
      </div>
      <div class="split-media">
        <img src="<?= img('hero-1.jpg') ?>" alt="Engineer planning system architecture on a whiteboard" loading="lazy" class="rounded-img">
      </div>
    </div>
  </section>
<?php }
