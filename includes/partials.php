<?php
/** Reusable page blocks. */

function page_hero(string $title, string $subtitle, array $crumbs, string $bg = 'banner-building.jpg', string $action = ''): void
{ ?>
  <section class="page-hero" style="--hero-bg:url('<?= img($bg) ?>')">
    <div class="container">
      <nav class="crumbs" aria-label="Breadcrumb">
        <a href="<?= url('home') ?>">Home</a>
        <?php foreach ($crumbs as $label => $link): ?>
          <span>/</span><?php if ($link): ?><a href="<?= $link ?>"><?= e($label) ?></a><?php else: ?><span aria-current="page"><?= e($label) ?></span><?php endif; ?>
        <?php endforeach; ?>
      </nav>
      <h1><?= e($title) ?></h1>
      <?php if ($subtitle): ?><p><?= e($subtitle) ?></p><?php endif; ?>
      <?php if ($action): ?><div class="btn-row"><?= $action ?></div><?php endif; ?>
    </div>
  </section>
<?php }

function section_head(string $eyebrow, string $title, string $text = '', bool $center = true): void
{ ?>
  <div class="section-head<?= $center ? ' center' : '' ?>">
    <?php if ($eyebrow): ?><span class="eyebrow"><?= e($eyebrow) ?></span><?php endif; ?>
    <h2><?= accent($title) ?></h2>
    <?php if ($text): ?><p><?= e($text) ?></p><?php endif; ?>
  </div>
<?php }

function btn_book(string $label = 'Book a Consultation', string $extra = ''): string
{
    return '<a class="btn btn-grad btn-arrow ' . e($extra) . '" href="' . e(booking_url()) . '" target="_blank" rel="noopener">' . e($label) . '<span class="btn-circle">' . icon('arrow-ur') . '</span></a>';
}

function whatsapp_link(string $extra = ''): string
{
    return '<a class="btn btn-outline wa-link ' . e($extra) . '" href="' . e(whatsapp_url()) . '" target="_blank" rel="noopener noreferrer">Chat on WhatsApp</a>';
}

function cta_band(): void
{ ?>
  <section class="cta-band">
    <div class="container cta-inner">
      <div>
        <h2>Curious if you qualify for a Green Card or Visa?</h2>
        <p>Contact us today and book your free 30-minute session to explore how our solutions can support your needs.</p>
      </div>
      <div class="cta-actions">
        <a class="btn btn-light btn-arrow" href="<?= e(booking_url()) ?>" target="_blank" rel="noopener">Book a Call<span class="btn-circle"><?= icon('arrow-ur') ?></span></a>
        <a class="btn btn-outline-light" href="<?= url('contact') ?>">Contact Us</a>
      </div>
    </div>
  </section>
<?php }

function faq_list(array $faqs): void
{ ?>
  <div class="faq-list">
    <?php foreach ($faqs as $i => $f): ?>
      <details class="faq"<?= $i === 0 ? ' open' : '' ?>>
        <summary><span><?= e($f['q']) ?></span><span class="faq-ico"><?= icon('plus') ?></span></summary>
        <div class="faq-body"><?= paras($f['a']) ?></div>
      </details>
    <?php endforeach; ?>
  </div>
<?php }

function testimonials_block(array $items): void
{ ?>
  <section class="section testimonials">
    <div class="container">
      <?php section_head('Testimonials', 'What our [Customers Say]', 'Real WhatsApp approval messages and replies from our EB1A team.'); ?>
      <div class="t-slider" data-slider>
        <div class="t-track">
          <?php foreach ($items as $item):
            $name = $item['name'];
            $role = $item['role'] ?? 'EB-1A Client';
            $badge = $item['badge'] ?? 'EB1A';
            $quote = $item['quote'] ?? '';
            $theme = ($item['theme'] ?? 'dark') === 'light' ? 'wa-light' : 'wa-dark';
            $messages = $item['messages'] ?? [];
          ?>
            <figure class="t-card wa-card">
              <div class="wa-chat <?= $theme ?>" aria-label="WhatsApp conversation with <?= e($name) ?>">
                <div class="wa-chat-inner">
                  <?php foreach ($messages as $m):
                    $isEb1a = ($m['from'] ?? '') === 'eb1a';
                  ?>
                    <div class="wa-bubble <?= $isEb1a ? 'wa-out' : 'wa-in' ?>">
                      <?php if (!empty($m['sender'])): ?>
                        <div class="wa-sender"><?= e($m['sender']) ?></div>
                      <?php endif; ?>
                      <?php if (!empty($m['reply_text'])): ?>
                        <div class="wa-reply-box">
                          <?php if (!empty($m['reply_sender'])): ?><span class="wa-reply-sender"><?= e($m['reply_sender']) ?></span><?php endif; ?>
                          <span class="wa-reply-text"><?= e($m['reply_text']) ?></span>
                        </div>
                      <?php endif; ?>
                      <div class="wa-msg">
                        <?php if (!empty($m['mention'])): ?><span class="wa-mention"><?= e($m['mention']) ?></span> <?php endif; ?>
                        <?= e($m['text']) ?>
                      </div>
                      <div class="wa-meta">
                        <span class="wa-time"><?= e($m['time'] ?? '') ?></span>
                        <?php if ($isEb1a): ?><span class="wa-ticks" aria-hidden="true">✓✓</span><?php endif; ?>
                      </div>
                      <?php if (!empty($m['reaction'])): ?>
                        <span class="wa-reaction" aria-hidden="true"><?= e($m['reaction']) ?></span>
                      <?php endif; ?>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
              <div class="wa-card-body">
                <figcaption class="wa-author">
                  <span class="t-avatar wa-avatar"><?= e(mb_substr($name, 0, 1)) ?></span>
                  <div class="wa-author-info">
                    <strong><?= e($name) ?></strong>
                    <div class="t-stars" role="img" aria-label="5 out of 5 stars"><?= str_repeat(icon('star', 'ico star'), 5) ?></div>
                  </div>
                </figcaption>
                <div class="wa-role-pill">
                  <span class="wa-badge"><?= e($badge) ?></span>
                  <span class="wa-role"><?= e($role) ?></span>
                </div>
                <blockquote class="wa-quote">“<?= e($quote) ?>”</blockquote>
              </div>
            </figure>
          <?php endforeach; ?>
        </div>
        <div class="t-controls">
          <button class="round-btn" data-prev aria-label="Previous"><?= icon('arrow-l') ?></button>
          <button class="round-btn" data-next aria-label="Next"><?= icon('arrow') ?></button>
        </div>
      </div>
    </div>
  </section>
<?php }

function post_card(array $p, bool $hidden = false): void
{ ?>
  <article class="post-card" data-press-card<?= $hidden ? ' hidden' : '' ?>>
    <a href="<?= post_url($p) ?>" class="post-img"><img src="<?= img($p['image']) ?>" alt="<?= e($p['title']) ?>" <?= img_size($p['image']) ?> loading="lazy"></a>
    <div class="post-body">
      <div class="post-meta"><span><?= icon('calendar') ?> <?= e($p['date']) ?></span><span class="tag"><?= e($p['category']) ?></span></div>
      <h3><a href="<?= post_url($p) ?>"><?= e($p['title']) ?></a></h3>
      <p><?= e($p['excerpt']) ?></p>
      <a href="<?= post_url($p) ?>" class="link-arrow">Read More <?= icon('arrow') ?></a>
    </div>
  </article>
<?php }

function news_card(array $pr, bool $hidden = false): void
{ ?>
  <article class="post-card press-card" data-press-card<?= $hidden ? ' hidden' : '' ?>>
    <a href="<?= news_url($pr) ?>" class="post-img"><img src="<?= img($pr['image']) ?>" alt="<?= e($pr['title']) ?>" <?= img_size($pr['image']) ?> loading="lazy"></a>
    <div class="post-body">
      <div class="post-meta"><span><?= icon('calendar') ?> <?= e($pr['date']) ?></span><span class="tag"><?= e($pr['category']) ?></span></div>
      <h3><a href="<?= news_url($pr) ?>"><?= e($pr['title']) ?></a></h3>
      <p><?= e($pr['excerpt']) ?></p>
      <a href="<?= news_url($pr) ?>" class="link-arrow">Read Update <?= icon('arrow') ?></a>
    </div>
  </article>
<?php }

/** "What We Do" list: intro on the left, numbered services on the right. [Words] in the heading are accented. */
function services_menu(array $services, string $eyebrow, string $heading, string $intro): void
{ ?>
  <div class="container svc-menu">
    <div class="svc-menu-intro">
      <span class="eyebrow"><?= e($eyebrow) ?></span>
      <h2><?= preg_replace('/\[(.+?)\]/', '<span class="accent">$1</span>', e($heading)) ?></h2>
      <p><?= e($intro) ?></p>
      <?= btn_book('Book a Free Consultation') ?>
    </div>
    <ol class="svc-menu-list">
      <?php foreach (array_values($services) as $i => $s): ?>
        <li>
          <a href="<?= service_url($s) ?>">
            <span class="svc-menu-num"><?= sprintf('%02d', $i + 1) ?></span>
            <span class="service-ico"><?= icon($s['icon']) ?></span>
            <span class="svc-menu-text"><strong><?= e($s['title']) ?></strong><small><?= e($s['tagline']) ?></small></span>
            <span class="svc-menu-go"><?= icon('arrow-ur') ?></span>
          </a>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
<?php }

function service_card(array $s): void
{ ?>
  <a class="service-card" href="<?= service_url($s) ?>">
    <span class="service-ico"><?= icon($s['icon']) ?></span>
    <h3><?= e($s['title']) ?></h3>
    <p><?= e($s['tagline']) ?></p>
    <span class="link-arrow">Learn More <?= icon('arrow') ?></span>
  </a>
<?php }

/* ---- Case studies. Every one is a fictional example and must be shown as such. ---- */
function story_url(array $s): string { return url('case-studies', $s['slug']); }
function story_has_rfe(array $s): bool { return str_contains($s['status'], 'RFE'); }
function story_date(array $s): int
{
    $range = explode(' to ', $s['facts'][3][1]);
    return (int) strtotime(str_replace('Sept', 'Sep', end($range)));
}
function story_service(array $s): string
{
    return ['EB-1A' => 'eb1a-green-card', 'O-1A' => 'o1a-visa', 'EB-2 NIW' => 'eb2-niw-green-card', 'UK Global Talent' => 'uk-global-talent-visa'][$s['path']] ?? 'career-coaching';
}
function story_notice(): string
{
    return '<p class="story-notice"><strong>These are fictional examples.</strong> All profiles, dates, approvals and milestones are invented for educational use. “We” shows how a team might work. They are not client results and not legal advice.</p>';
}
function story_card(array $s): void
{ ?>
  <article class="post-card story-card" data-path="<?= e($s['path']) ?>" data-field="<?= e($s['field']) ?>" data-month="<?= date('Y-m', story_date($s)) ?>" data-rfe="<?= story_has_rfe($s) ? 'yes' : 'no' ?>">
    <div class="post-body">
      <div class="post-meta"><span class="tag tag-fiction">Fictional example</span><span class="tag"><?= e($s['path']) ?></span></div>
      <h3><a href="<?= story_url($s) ?>"><?= e($s['title']) ?></a></h3>
      <p><?= e($s['role']) ?> • <?= e($s['city']) ?></p>
      <p><?= e($s['focus']) ?></p>
      <a href="<?= story_url($s) ?>" class="link-arrow">Read the Example <?= icon('arrow') ?></a>
    </div>
  </article>
<?php }
