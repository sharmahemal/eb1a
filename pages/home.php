<?php
$title = '';
$description = 'EB1A Green Card Experts — expert guidance for EB1A, EB2 NIW, O-1A and UK Global Talent visas, profile building and career coaching. Book a free 30-minute profile assessment.';
$slides = [
    ['hero-global.jpg', 'EB-1A, EB-2 NIW, O-1A and UK Global Talent Strategy', 'From U.S. green cards and work visas to the UK Global Talent Visa and personalized career coaching, we help exceptional professionals take their next step.', null, 'EB-1A • EB-2 NIW • O-1A • UK GLOBAL TALENT • CAREER COACHING'],
    ['hero-1.jpg', 'EB-1A Green Card for Extraordinary Ability', 'Simplify and speed up your self-petition journey — no job offer and no labor certification required.', $SERVICES[0]],
    ['hero-2.jpg', 'EB-2 NIW Green Card – Your Launchpad', 'Your Launchpad to the Green Card – Easier Start, Stronger Finish. For experts whose work advances the national interest.', $SERVICES[1]],
    ['hero-3.jpg', 'O-1A Visa – More than a Visa', 'A smart strategy to stay, work, and build your case for the future, with unlimited extensions and multiple employers.', $SERVICES[2]],
    ['hero-4.jpg', 'UK Global Talent Visa', 'Get expert guidance on your UK Global Talent Visa application, from assessing your profile to choosing the evidence that best shows your impact.', ['slug' => 'uk-global-talent-visa', 'short' => 'UK Global Talent Visa'], 'TAKE YOUR TALENT GLOBAL'],
    ['hero-5.jpg', 'Career Coaching', 'Work one-on-one with a coach to clarify your career goals, prepare for interviews, and plan your next move.', ['slug' => 'career-coaching', 'short' => 'Career Coaching'], 'UNLOCK YOUR FULL POTENTIAL'],
];
$paths = [];
foreach (array_slice($slides, 1) as $slide) {
    $paths[] = find_by_slug($SERVICES, $slide[3]['slug']);
}
$pathText = [
    'EB-1A offers an independent green-card route for people who can demonstrate extraordinary ability in their field.',
    'Qualified professionals may seek an EB-2 national interest waiver based on their proposed work; an approved waiver removes the job-offer and labor-certification requirements.',
    'For extraordinary talent who need fast U.S. work authorization through an employer or agent, while building toward a green card.',
    'For established and emerging leaders in digital technology, arts and culture, or academia and research who want to work in the UK.',
    'Get one-on-one support to choose your next role, improve your resume and prepare for interviews.',
];
?>
<section class="hero" data-hero>
  <?php foreach ($slides as $i => [$bg, $h, $p, $svc]): ?>
    <div class="hero-slide<?= $i === 0 ? ' is-active' : '' ?>" <?= $i === 0 ? 'style' : 'data-bg' ?>="<?= $i === 0 ? "--hero-bg:url('" . img($bg) . "')" : img($bg) ?>">
      <div class="container hero-content">
        <span class="hero-kicker"><?= e($slides[$i][4] ?? 'EB-1A • EB-2 NIW • O-1A • UK GLOBAL TALENT') ?></span>
        <?php if ($i === 0): ?><h1><?= str_replace('O-1A', '<span style="white-space:nowrap">O-1A</span>', e($h)) ?></h1><p class="hero-slogan">Your Talent. Your Future. Global Opportunities.</p><?php else: ?><h2 class="h1"><?= e($h) ?></h2><?php endif; ?>
        <p><?= e($p) ?></p>
        <div class="hero-actions">
          <?= btn_book('Book a Free Consultation') ?>
          <a class="btn btn-ghost" href="<?= $svc ? service_url($svc) : url("what-we-do") ?>">Explore <?= e($svc['short'] ?? 'Our Services') ?></a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
  <div class="hero-dots" role="group" aria-label="Select banner">
    <?php foreach ($slides as $i => $_): ?>
      <button class="<?= $i === 0 ? 'is-active' : '' ?>" data-go="<?= $i ?>" aria-label="Slide <?= $i + 1 ?>"></button>
    <?php endforeach; ?>
  </div>
  <div class="hero-arrows">
    <button class="round-btn light" data-hprev aria-label="Previous slide"><?= icon('arrow-l') ?></button>
    <button class="round-btn light" data-hnext aria-label="Next slide"><?= icon('arrow') ?></button>
  </div>
</section>

<section class="section paths-section" id="find-your-path">
  <div class="container">
    <?php
    section_head('', 'Find the Right [Path] for You', 'Choose a goal to see the service and its key features.');
    $goals = [
        'Settle in the U.S. through my achievements',
        'Pursue a green card through my proposed work',
        'Work in the U.S. in my field of expertise',
        'Build my career in the UK',
        'Prepare for a new role or promotion',
    ];
    ?>
    <div class="goal-picker">
      <?php foreach ($paths as $i => $s):
        $selected = $s['slug'] === 'eb1a-green-card';
        $label = str_replace(['EB1A', 'EB2 NIW', 'O1A'], ['EB-1A', 'EB-2 NIW', 'O-1A'], $s['title']);
      ?>
        <button type="button" class="goal-choice" aria-expanded="<?= $selected ? 'true' : 'false' ?>" aria-controls="goal-<?= $i ?>">
          <span class="path-ico" aria-hidden="true"><?= icon($s['icon']) ?></span>
          <span><?= e($goals[$i]) ?><strong><?= e($label) ?></strong></span>
          <b aria-hidden="true">→</b>
        </button>
        <article class="goal-panel" id="goal-<?= $i ?>" <?= $selected ? '' : 'hidden' ?>>
          <img src="<?= img($slides[$i + 1][0]) ?>" alt="<?= e($label) ?>" <?= img_size($slides[$i + 1][0]) ?> loading="lazy">
          <div>
            <h3><?= e($label) ?></h3>
            <p class="path-tag"><?= e($s['headline']) ?></p>
            <p><?= e($pathText[$i]) ?></p>
            <ul class="check-list compact">
              <?php foreach ($s['highlights'] as $h): ?><li><?= icon('check') ?><?= e($h) ?></li><?php endforeach; ?>
            </ul>
            <a class="link-arrow" href="<?= service_url($s) ?>" aria-label="Read more about <?= e($label) ?>">Read More <?= icon('arrow') ?></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
  <script>
  (() => {
    const choices = document.querySelectorAll('#find-your-path .goal-choice');
    choices.forEach(button => button.addEventListener('click', () => {
      choices.forEach(item => {
        item.setAttribute('aria-expanded', String(item === button));
        document.getElementById(item.getAttribute('aria-controls')).hidden = item !== button;
      });
      if (matchMedia('(max-width: 860px)').matches) button.scrollIntoView({block:'start'});
    }));
  })();
  </script>
</section>

<section id="how-it-works" class="section journey home-compact-section">
  <div class="container">
    <?php section_head('How It Works', 'What happens [after you book?]'); ?>
    <ol class="steps">
      <?php
      $steps = [
        ['search', 'Discuss your goals', 'Tell us about your work and what you want to do next. Bring your CV and a few examples of your achievements.'],
        ['target', 'Compare your options', 'Explore U.S. or UK visa routes, or decide which career goals to focus on with a coach.'],
        ['file', 'Build your plan', 'Identify the evidence to gather for your application or the skills to practice for your next role.'],
      ];
      foreach ($steps as $n => [$ic, $h, $p]): ?>
        <li class="step">
          <span class="step-ico" aria-hidden="true"><?= icon($ic) ?></span>
          <span class="step-num">Step <?= sprintf('%02d', $n + 1) ?></span>
          <h3><?= e($h) ?></h3>
          <p><?= e($p) ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
    <div class="journey-booking">
      <div>
        <h3>Start with a free 30-minute consultation</h3>
        <p>Bring your questions about immigration or career growth.</p>
      </div>
      <?= btn_book('Book a Free Consultation') ?>
    </div>
  </div>
</section>

<section class="section about-agency" id="about-agency">
  <div class="container split">
    <div class="split-media">
      <img src="<?= img('company-grid.png') ?>" alt="Logos of companies including Walmart, Apple, Microsoft, Amazon and Netflix" loading="lazy" class="logo-cloud" <?= img_size('company-grid.png') ?>>
      <div class="caption"><h3>Professionals We’ve Supported</h3>Our clients include professionals working at some of the world’s leading organizations.</div>
    </div>
    <div class="split-text">
      <span class="eyebrow">About EB1A.io</span>
      <h2>Your Talent. Our Expertise.<br><span class="accent">A World of Opportunities.</span></h2>
      <p class="lead">At EB1A.io, we help ambitious professionals, researchers, entrepreneurs, and industry leaders turn their achievements into global career and immigration opportunities.</p>
      <p>From securing your future in the United States to exploring opportunities in the United Kingdom, we provide personalized guidance tailored to your professional background and long-term goals.</p>
      <h3>Our expertise includes</h3>
      <ul class="check-list">
        <li><?= icon('check') ?><span><strong>EB-1A Green Card</strong> — Extraordinary ability and professional recognition.</span></li>
        <li><?= icon('check') ?><span><strong>EB-2 NIW Green Card</strong> — Advancing work of national importance.</span></li>
        <li><?= icon('check') ?><span><strong>O-1A Visa</strong> — U.S. work opportunities for exceptional talent.</span></li>
        <li><?= icon('check') ?><span><strong>UK Global Talent Visa</strong> — Opportunities for established and emerging leaders.</span></li>
        <li><?= icon('check') ?><span><strong>Career Coaching</strong> — Personalized career planning and professional growth.</span></li>
      </ul>
      <div class="btn-row"><?= btn_book('Book a Free Consultation') ?><a class="btn btn-outline" href="<?= url('about-us') ?>">About Us</a></div>
    </div>
  </div>
</section>

<section class="section home-compact-section">
  <div class="container">
    <div class="head-row">
      <?php section_head('Examples', 'Fictional [Case Studies]', 'Invented examples that show how evidence is organised. They are not client results.', false); ?>
      <a class="btn btn-outline" href="<?= url('case-studies') ?>">View All Case Studies</a>
    </div>
    <div class="posts-grid">
      <?php foreach ([0, 31, 56] as $i) story_card($STORIES['stories'][$i]); ?>
    </div>
  </div>
</section>

<?php testimonials_block($TESTIMONIALS); ?>

<section class="section blog-section home-compact-section">
  <div class="container">
    <div class="head-row">
      <?php section_head('Blog', 'Latest from our [Blog]', 'Clear, practical guidance on the EB1A visa process, featuring expert insights, step-by-step strategies, and real success tips.', false); ?>
      <a class="btn btn-outline" href="<?= url('blog') ?>">View All Blogs</a>
    </div>
    <div class="posts-grid">
      <?php foreach (array_slice($POSTS, 0, 3) as $p) post_card($p); ?>
    </div>
  </div>
</section>

<section class="section faq-section home-compact-section">
  <div class="container faq-split">
    <div>
      <?php section_head('FAQs', 'Common Questions About [EB1A]', 'Straight answers to the questions professionals ask us most.', false); ?>
      <a class="btn btn-grad" href="<?= url('faqs') ?>">See All FAQs</a>
    </div>
    <?php faq_list(array_slice($FAQS, 4, 5)); ?>
  </div>
</section>

<?php cta_band(); ?>
