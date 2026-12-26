<?php
$title = 'Immigration and Career Case Studies';
$description = 'Fictional, educational case studies of EB-1A, O-1A, EB-2 NIW, UK Global Talent and career cases.';
page_hero($title, 'Case studies for learning. Start with a decision you face and compare the records with your own career.', ['Resources' => url('resources'), 'Case Studies' => null], 'banner-building.jpg');
$stories = $STORIES['stories'];
?>
<section class="section">
  <div class="container">
    <div class="posts-grid">
      <?php foreach ($stories as $s) story_card($s); ?>
    </div>
  </div>
</section>

<section class="section tinted">
  <div class="container prose">
    <h2>Request for Evidence case studies (EB-1A)</h2>
    <ul>
      <?php foreach ($stories as $s): if ($s['path'] === 'EB-1A' && story_has_rfe($s)): ?>
        <li><a href="<?= story_url($s) ?>"><?= e($s['title']) ?></a></li>
      <?php endif; endforeach; ?>
    </ul>
    <h2>How to read the evidence</h2>
    <p>EB-1A and O-1A case studies highlight a possible evidence category. Each case study covers only part of a hypothetical petition. A label does not establish that an officer accepted a criterion or that a similar profile qualifies.</p>
    <p>For a National Interest Waiver, first consider the underlying EB-2 qualification. Then assess all three questions from Matter of Dhanasar, even when a case study focuses on just one:</p>
    <ol>
      <li>Does the proposed endeavor have substantial merit and national importance?</li>
      <li>Is the person well positioned to advance that endeavor?</li>
      <li>On balance, would the United States benefit from waiving the job offer and labor certification requirements?</li>
    </ol>
    <p>UK case studies distinguish digital technology endorsement from the separate visa decision. Career coaching outcomes are professional milestones only. Filing, response and decision dates are fictional and cannot predict processing times.</p>
    <h2>Further reading</h2>
    <ul>
      <?php foreach (array_combine(['EB-1A criteria: 8 CFR 204.5(h)', 'O-1A criteria: 8 CFR 214.2(o)', 'National Interest Waiver: Matter of Dhanasar', 'GOV.UK: Global Talent in digital technology', 'GOV.UK: endorsement evidence and recommendations'], $STORIES['references']) as $label => $link): ?>
        <li><a href="<?= e($link) ?>" target="_blank" rel="noopener"><?= e($label) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php cta_band(); ?>
