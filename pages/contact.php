<?php
$title = 'Contact Us';
$description = 'Get in touch with EB1A in Dallas, Texas. Email contact@eb1a.io or book a free 30-minute consultation.';

$errors = [];
$old = ['name' => '', 'email' => '', 'phone' => '', 'service' => '', 'message' => ''];
$sent = ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' && isset($_GET['sent']);

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    foreach ($old as $k => $_) $old[$k] = trim((string) ($_POST[$k] ?? ''));

    if (!hash_equals($_SESSION['csrf'] ?? '', (string) ($_POST['csrf'] ?? ''))) $errors[] = 'Your session expired. Please try again.';
    if (!empty($_POST['website'])) $errors[] = 'Spam detected.';                       // honeypot field
    if ($old['name'] === '' || mb_strlen($old['name']) > 100) $errors[] = 'Please enter your name.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (mb_strlen($old['phone']) > 30) $errors[] = 'Phone number is too long.';
    if (mb_strlen($old['message']) < 10 || mb_strlen($old['message']) > 3000) $errors[] = 'Please write a message (10–3000 characters).';

    if (!$errors) {
        $clean = fn($v) => str_replace(["\r", "\n"], ' ', $v);
        $body  = "New enquiry from the website\n\n"
               . "Name: {$old['name']}\nEmail: {$old['email']}\nPhone: {$old['phone']}\n"
               . "Interested in: {$old['service']}\n\nMessage:\n{$old['message']}\n";
        $headers = 'From: ' . SITE_NAME . ' Website <no-reply@' . preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? 'localhost') . ">\r\n"
                 . 'Reply-To: ' . $clean($old['email']) . "\r\n"
                 . "Content-Type: text/plain; charset=UTF-8\r\n";
        $mailed = is_callable('mail') && @mail(CONTACT_EMAIL, 'Website enquiry: ' . $clean($old['name']), $body, $headers);

        // Count the backup as saved only if the entire CSV row was appended.
        $saved = false;
        $row = fopen('php://memory', 'w+');
        if ($row) {
            $length = fputcsv($row, [date('c'), $old['name'], $old['email'], $old['phone'], $old['service'], $old['message']], ',', '"', '\\');
            $csv = stream_get_contents($row, -1, 0);
            fclose($row);
            if ($length > 0 && $csv !== false && strlen($csv) === $length) {
                $saved = @file_put_contents(__DIR__ . '/../storage/messages.csv', $csv, FILE_APPEND | LOCK_EX) === $length;
            }
        }

        if ($mailed || $saved) {
            unset($_SESSION['csrf']);
            header('Location: ' . url('contact') . (PRETTY_URLS ? '?' : '&') . 'sent=1#form');
            exit;
        }
        $errors[] = 'We could not send or save your message. Please try again.';
    }
}
$token = csrf_token();
page_hero('Contact Us', 'Get in touch — we would love to hear about your goals.', ['Contact Us' => null], 'banner-flag.jpg');
?>
<section class="section">
  <div class="container contact-cards">
    <div class="contact-card">
      <span class="service-ico"><?= icon('pin') ?></span>
      <h2 class="card-title">Our Address</h2>
      <p><?= e(CONTACT_ADDRESS) ?></p>
    </div>
    <div class="contact-card">
      <span class="service-ico"><?= icon('mail') ?></span>
      <h2 class="card-title">Email Address</h2>
      <p><a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a></p>
    </div>
    <div class="contact-card">
      <span class="service-ico"><?= icon('calendar') ?></span>
      <h2 class="card-title">Book a Call</h2>
      <p><a href="<?= e(booking_url()) ?>" target="_blank" rel="noopener">Free 30-minute session</a></p>
    </div>
  </div>
</section>

<section class="section tinted" id="form">
  <div class="container contact-grid">
    <div class="contact-intro">
      <span class="eyebrow">Contact Us</span>
      <h2>Get in <span class="accent">touch</span></h2>
      <p>Curious if you qualify for a Green Card or Visa? Send us a message, or book your free 30-minute session to explore how our solutions can support your needs.</p>
      <ul class="check-list">
        <li><?= icon('check') ?>Know whether you have a strong case right now</li>
        <li><?= icon('check') ?>Learn what gaps exist and how to fill them</li>
        <li><?= icon('check') ?>Get your realistic timeline and the right visa path</li>
      </ul>
      <div class="socials dark">
        <?php foreach ($SOCIAL as $name => $link): ?>
          <a href="<?= e($link) ?>" target="_blank" rel="noopener" aria-label="<?= e($name) ?>"><?= icon(strtolower($name)) ?></a>
        <?php endforeach; ?>
      </div>
    </div>

    <form class="contact-form" method="post" action="<?= url('contact') ?>#form">
      <?php if ($sent): ?>
        <div class="alert success" data-form-sent>Thank you! Your message has been sent. We’ll get back to you shortly.</div>
      <?php endif; ?>
      <?php if ($errors): ?>
        <div class="alert error"><?php foreach ($errors as $er) echo '<div>' . e($er) . '</div>'; ?></div>
      <?php endif; ?>
      <input type="hidden" name="csrf" value="<?= e($token) ?>">
      <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <div class="form-row">
        <label>Full Name *<input type="text" name="name" required maxlength="100" value="<?= e($old['name']) ?>" placeholder="Your name"></label>
        <label>Email *<input type="email" name="email" required value="<?= e($old['email']) ?>" placeholder="you@example.com"></label>
      </div>
      <div class="form-row">
        <label>Phone<input type="tel" name="phone" maxlength="30" value="<?= e($old['phone']) ?>" placeholder="+1 555 000 0000"></label>
        <label>Interested In
          <select name="service">
            <option value="">Select a service</option>
            <?php foreach ($SERVICES as $s): ?>
              <option<?= $old['service'] === $s['title'] ? ' selected' : '' ?>><?= e($s['title']) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
      </div>
      <label>Message *<textarea name="message" rows="5" required maxlength="3000" placeholder="Tell us a little about your background and goals"><?= e($old['message']) ?></textarea></label>
      <small>We use your details to respond to your message. Read our <a href="<?= e(url('privacy-policy')) ?>" target="_blank" rel="noopener"><u>Privacy Policy</u> (opens in a new tab)</a>.</small>
      <button type="submit" class="btn btn-grad btn-block">Send Message</button>
      <?= whatsapp_link('btn-block') ?>
    </form>
  </div>
</section>

<section class="map-wrap">
  <iframe title="Map of Dallas, Texas" src="https://maps.google.com/maps?q=<?= urlencode(CONTACT_ADDRESS) ?>&z=10&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</section>
