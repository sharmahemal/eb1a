<?php
$title = 'Terms of Use';
$description = 'Guidelines for using our website, sharing information and booking services.';
page_hero($title, $description, [$title => null], 'banner-flag.jpg');
?>
<section class="section">
  <div class="container prose policy">
    <p class="policy-date">Updated <time datetime="2026-12-21">21 December 2026</time></p>
    <h2>Using this website</h2>
    <p>By using eb1a.io, you agree to these terms. You can browse our resources, contact our team and book a consultation.</p>
    <h2 class="post-h">Sharing our content</h2>
    <p>You may share links to our articles and save copies for personal reference. Please ask us before republishing our guides, using our branding or selling copies of our materials, unless the law already allows that use.</p>
    <h2 class="post-h">Submitting information</h2>
    <p>Provide accurate contact details and only share material you have permission to send. Do not impersonate someone else, send spam, interfere with the website or attempt to access private records. Our <a href="<?= e(url('privacy-policy')) ?>">Privacy Policy</a> explains how we handle enquiries.</p>
    <h2 class="post-h">Consultations and paid services</h2>
    <p>Booking a free consultation does not commit you to a purchase. For paid work, refer to your service agreement for the scope, fees and delivery schedule. Our <a href="<?= e(url('refund-policy')) ?>">Refund Policy</a> explains how to request a cancellation or refund.</p>
    <h2 class="post-h">External services</h2>
    <p>Links to booking tools, messaging apps and other websites take you to services run by other organisations. Their terms apply when you use them.</p>
    <h2 class="post-h">Changes and questions</h2>
    <p>We may update these terms as our website changes. The date on this page shows the latest revision. For questions or permission to reuse content, email <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a>.</p>
  </div>
</section>
