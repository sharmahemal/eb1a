</main>

<footer class="site-footer">
  <div class="container footer-grid">
    <div class="footer-about">
      <a class="brand brand-light" href="<?= url('home') ?>">
        <img src="<?= img('logo.png') ?>" alt="EB1A.io" width="52" height="52">
        <span class="brand-text"><strong>EB1A</strong><small>Green Card Experts</small></span>
      </a>
      <p>We specialize in guiding professionals through the EB1A, EB2 NIW, O1A and UK Global Talent visa processes, along with tailored career coaching.</p>
      <div class="socials">
        <?php foreach ($SOCIAL as $name => $link): ?>
          <a href="<?= e($link) ?>" target="_blank" rel="noopener" aria-label="<?= e($name) ?>"><?= icon(strtolower($name)) ?></a>
        <?php endforeach; ?>
      </div>
    </div>

    <div>
      <h3>What We Do</h3>
      <ul>
        <?php foreach ($footerServices as $s): ?>
          <li><a href="<?= service_url($s) ?>"><?= e($s['title']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div>
      <h3>Company</h3>
      <ul>
        <li><a href="<?= url('home') ?>">Home</a></li>
        <li><a href="<?= url('about-us') ?>">About Us</a></li>
        <li><a href="<?= url('why-choose-us') ?>">Why Choose Us</a></li>
        <li><a href="<?= url('blog') ?>">Blog</a></li>
        <li><a href="<?= url('news') ?>">News</a></li>
        <li><a href="<?= url('case-studies') ?>">Case Studies</a></li>
        <li><a href="<?= url('faqs') ?>">FAQs</a></li>
        <li><a href="<?= url('contact') ?>">Contact Us</a></li>
      </ul>
    </div>

    <div>
      <h3>Get in Touch</h3>
      <ul class="footer-contact">
        <li><?= icon('pin') ?> <?= e(CONTACT_ADDRESS) ?></li>
        <li><?= icon('mail') ?> <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a></li>
        <li><?= icon('calendar') ?> <a href="<?= e(booking_url()) ?>" target="_blank" rel="noopener">Book a free 30-minute call</a></li>
      </ul>
    </div>
  </div>

  <p id="disclaimer" class="container footer-disclaimer">
    <strong>Disclaimer</strong> — EB1A provides educational resources, career guidance and feedback on your professional profile. We do not provide legal advice or represent you before immigration authorities. Every case is different, and past results do not guarantee approval or a particular processing time. Immigration requirements can change, so check the latest official guidance and consult a qualified immigration lawyer before making decisions about your case.
  </p>

  <div class="footer-bottom">
    <div class="container">
      <span>© <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.</span>
      <nav class="policy-links" aria-label="Legal and privacy">
        <a href="<?= e(url('privacy-policy')) ?>"<?= $page === 'privacy-policy' ? ' aria-current="page"' : '' ?>>Privacy Policy</a>
        <a href="<?= e(url('terms-of-use')) ?>"<?= $page === 'terms-of-use' ? ' aria-current="page"' : '' ?>>Terms of Use</a>
        <a href="<?= e(url('refund-policy')) ?>"<?= $page === 'refund-policy' ? ' aria-current="page"' : '' ?>>Refund Policy</a>
      </nav>
      <a href="#top" class="to-top">Back to Top ↑</a>
    </div>
  </div>
</footer>

<a class="whatsapp-float" href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat with us on WhatsApp at <?= e(WHATSAPP_NUMBER) ?>" title="Chat on WhatsApp: <?= e(WHATSAPP_NUMBER) ?>">
  <svg viewBox="0 0 32 32" aria-hidden="true" focusable="false"><path fill="currentColor" d="M16.004 3.2c-7.06 0-12.8 5.74-12.8 12.8 0 2.26.59 4.46 1.71 6.4L3.2 28.8l6.58-1.72a12.76 12.76 0 0 0 6.224 1.62h.006c7.058 0 12.796-5.74 12.796-12.8 0-3.42-1.332-6.634-3.75-9.052A12.715 12.715 0 0 0 16.004 3.2Zm0 23.33h-.005a10.62 10.62 0 0 1-5.41-1.48l-.388-.23-3.905 1.024 1.043-3.806-.253-.402a10.58 10.58 0 0 1-1.622-5.636c0-5.862 4.77-10.632 10.634-10.632 2.84 0 5.51 1.107 7.516 3.116a10.562 10.562 0 0 1 3.112 7.52c0 5.862-4.77 10.626-10.622 10.626Zm5.83-7.96c-.32-.16-1.89-.932-2.184-1.04-.293-.107-.506-.16-.72.16-.212.32-.824 1.04-1.01 1.253-.186.213-.373.24-.692.08-.32-.16-1.35-.498-2.572-1.586-.95-.847-1.592-1.894-1.778-2.214-.186-.32-.02-.493.14-.652.144-.143.32-.373.48-.56.16-.186.213-.32.32-.533.106-.213.053-.4-.027-.56-.08-.16-.72-1.732-.986-2.372-.26-.623-.523-.538-.72-.548l-.613-.01c-.213 0-.56.08-.853.4-.293.32-1.12 1.093-1.12 2.666 0 1.573 1.146 3.092 1.306 3.306.16.213 2.255 3.443 5.464 4.828.763.33 1.359.527 1.823.675.766.244 1.464.21 2.015.127.615-.092 1.89-.773 2.156-1.52.266-.746.266-1.386.186-1.52-.08-.133-.293-.213-.613-.373Z"/></svg>
</a>

<!-- Google tag (Google Analytics) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-Y9DKWBY69E"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-Y9DKWBY69E');
</script>
<!-- End Google tag (Google Analytics) -->

<!-- Meta Pixel Code -->
<script>
  !function(f,b,e,v,n,t,s)
  {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
  n.callMethod.apply(n,arguments):n.queue.push(arguments)};
  if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
  n.queue=[];t=b.createElement(e);t.async=!0;
  t.src=v;s=b.getElementsByTagName(e)[0];
  s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
  fbq('init', '1883953239217545');
  fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=1883953239217545&ev=PageView&noscript=1" alt="" /></noscript>
<!-- End Meta Pixel Code -->

<script src="<?= asset('js/main.js') ?>" defer></script>
</body>
</html>
