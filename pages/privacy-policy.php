<?php
$title = 'Privacy Policy';
$description = 'How EB1A handles your information when you visit our site or contact us.';
page_hero($title, $description, [$title => null], 'banner-flag.jpg');
?>
<section class="section">
  <div class="container prose policy">
    <p class="policy-date">Updated <time datetime="2026-12-21">21 December 2026</time></p>
    <h2>Information you share with us</h2>
    <p>Our contact form asks for your name, email address and message. You can also add a phone number and select a service. Please leave out passport numbers, financial details and sensitive case documents.</p>
    <h2 class="post-h">How we use and store enquiries</h2>
    <p>We use your details to answer your questions and follow up about the service you selected. The form sends your message to our team by email and saves a copy on our server with the submission date and time.</p>
    <p>Our email and hosting providers process information as part of delivering and storing messages. If you have questions about how long we keep a particular enquiry, contact us using the address below.</p>
    <h2 class="post-h">Cookies and page visits</h2>
    <p>The contact form uses a session cookie to help verify submissions. Google Analytics helps us understand how visitors use the site. Meta Pixel records page views to measure advertising performance. These tools may use cookies and send page, browser and device information to Google and Meta.</p>
    <p>You can block or clear cookies in your browser settings. If blocking session cookies prevents the form from working, you can email us directly.</p>
    <h2 class="post-h">Maps, bookings and messages</h2>
    <p>Your browser connects to Google to load fonts and display the map on our contact page. If you book a call through Calendly or contact us on WhatsApp, the provider handles the details you share under its own privacy policy.</p>
    <h2 class="post-h">Your privacy choices</h2>
    <p>To ask for a copy, correction or deletion of your information, email <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a>. Include the email address you used and the approximate date of your enquiry so we can locate it. We may need to confirm your identity before responding.</p>
  </div>
</section>
