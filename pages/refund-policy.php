<?php
$title = 'Refund Policy';
$description = 'How to cancel a service, ask for a refund or report a billing error.';
page_hero($title, $description, [$title => null], 'banner-flag.jpg');
?>
<section class="section">
  <div class="container prose policy">
    <p class="policy-date">Updated <time datetime="2026-12-21">21 December 2026</time></p>
    <h2>Before you request a refund</h2>
    <p>Our introductory consultation is free. For paid services, check your service agreement for cancellation deadlines, fees and refund conditions. Your agreement and applicable law determine whether you qualify for a full or partial refund.</p>
    <h2 class="post-h">How to make a request</h2>
    <p>Email <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a> from the address you used to book the service. Tell us whether you want to cancel future work, request a refund or both. Include the following details.</p>
    <ul><li>Your name and the service you purchased</li><li>The payment date, amount and invoice or transaction reference</li><li>A brief explanation of your request, including any work you have already received</li></ul>
    <p>Please leave out card numbers, passwords and immigration documents.</p>
    <h2 class="post-h">Work already started</h2>
    <p>When reviewing your request, we consider the terms you agreed to and the work completed so far, such as a profile review or coaching session. A visa refusal or processing delay alone does not establish refund eligibility.</p>
    <h2 class="post-h">Duplicate charges and other fees</h2>
    <p>If you see a duplicate or incorrect charge from EB1A, include the dates and amounts in your email. For fees you paid directly to a government agency or another provider, contact that organisation about its refund process.</p>
    <h2 class="post-h">What happens next</h2>
    <p>We will reply by email with the outcome or ask for any details we still need. If a refund is approved, we will confirm the amount, payment method and expected timing. Your bank or payment provider may take additional time to post the credit.</p>
  </div>
</section>
