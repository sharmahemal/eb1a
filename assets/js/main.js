/* EB1A — small, dependency-free site scripts */
(function () {
  // Keep navigation legible once the banner scrolls under the header.
  var homeHeader = document.querySelector('.home-header');
  if (homeHeader) {
    var updateHeader = function () {
      homeHeader.classList.toggle('is-scrolled', window.scrollY > 32);
    };
    updateHeader();
    window.addEventListener('scroll', updateHeader, { passive: true });
  }

  // Mobile menu
  var toggle = document.querySelector('.nav-toggle');
  var nav = document.querySelector('.main-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var hb = document.querySelector('.site-header').getBoundingClientRect().bottom;
      nav.style.setProperty('--nav-top', hb + 'px');
      var open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open);
      document.body.style.overflow = open ? 'hidden' : '';
    });
    nav.querySelectorAll('.has-drop > a').forEach(function (a) {
      a.addEventListener('click', function (e) {
        if (window.innerWidth <= 1060) {
          var li = a.parentElement;
          if (!li.classList.contains('open')) { e.preventDefault(); li.classList.add('open'); }
        }
      });
    });
  }

  // Hero slider
  var hero = document.querySelector('[data-hero]');
  if (hero) {
    // The announcement can wrap as the viewport or font size changes.
    var bar = document.querySelector('.topbar');
    if (bar) {
      var sizeHero = function () {
        hero.style.setProperty('--bar-height', bar.offsetHeight + 'px');
      };
      sizeHero();
      if (window.ResizeObserver) new ResizeObserver(sizeHero).observe(bar);
      else window.addEventListener('resize', sizeHero);
    }
    var slides = hero.querySelectorAll('.hero-slide');
    var dots = hero.querySelectorAll('[data-go]');
    var idx = 0, timer;
    // Banner pictures after the first load shortly before they are shown.
    var loadBg = function (s) {
      if (s.dataset.bg) { s.style.setProperty('--hero-bg', "url('" + s.dataset.bg + "')"); s.removeAttribute('data-bg'); }
    };
    setTimeout(function () { loadBg(slides[1 % slides.length]); }, 3000);
    var go = function (n) {
      idx = (n + slides.length) % slides.length;
      loadBg(slides[idx]); loadBg(slides[(idx + 1) % slides.length]);
      slides.forEach(function (s, i) { s.classList.toggle('is-active', i === idx); });
      dots.forEach(function (d, i) { d.classList.toggle('is-active', i === idx); });
      restart();
    };
    var restart = function () { clearInterval(timer); timer = setInterval(function () { go(idx + 1); }, idx === 0 ? 8000 : 6500); };
    dots.forEach(function (d) { d.addEventListener('click', function () { go(+d.dataset.go); }); });
    hero.querySelector('[data-hprev]').addEventListener('click', function () { go(idx - 1); });
    hero.querySelector('[data-hnext]').addEventListener('click', function () { go(idx + 1); });
    restart();
  }

  // Testimonial slider
  document.querySelectorAll('[data-slider]').forEach(function (sl) {
    var track = sl.querySelector('.t-track');
    var step = function () { var c = track.querySelector('.t-card'); return c ? c.offsetWidth + 24 : 300; };
    sl.querySelector('[data-prev]').addEventListener('click', function () { track.scrollBy({ left: -step(), behavior: 'smooth' }); });
    sl.querySelector('[data-next]').addEventListener('click', function () {
      if (track.scrollLeft + track.clientWidth >= track.scrollWidth - 5) track.scrollTo({ left: 0, behavior: 'smooth' });
      else track.scrollBy({ left: step(), behavior: 'smooth' });
    });
  });

  // FAQ search
  var filter = document.getElementById('faqFilter');
  if (filter) {
    filter.addEventListener('input', function () {
      var q = filter.value.trim().toLowerCase(), shown = 0;
      document.querySelectorAll('#faqAll .faq').forEach(function (f) {
        var hit = !q || f.textContent.toLowerCase().indexOf(q) > -1;
        f.hidden = !hit; if (hit) shown++;
      });
      document.getElementById('faqEmpty').hidden = shown > 0;
    });
  }


  // News Load More
  document.querySelectorAll('[data-load-more-section]').forEach(function (sec) {
    var btn = sec.querySelector('[data-load-more-btn]');
    var meta = sec.querySelector('[data-load-more-meta]');
    var batch = parseInt(sec.dataset.batch || '3', 10);
    if (!btn) return;
    btn.addEventListener('click', function () {
      var hidden = Array.prototype.slice.call(sec.querySelectorAll('[data-press-card][hidden]'));
      hidden.slice(0, batch).forEach(function (card) {
        card.hidden = false;
        card.classList.add('in');
      });
      var total = sec.querySelectorAll('[data-press-card]').length;
      var remaining = sec.querySelectorAll('[data-press-card][hidden]').length;
      var shown = total - remaining;
      if (meta) meta.textContent = 'Showing ' + shown + ' of ' + total + ' news articles';
      if (remaining === 0) btn.hidden = true;
    });
  });

  // Blog: show the next cards as the reader nears the end of the list.
  document.querySelectorAll('[data-scroll-load]').forEach(function (sec) {
    var end = sec.querySelector('[data-scroll-end]');
    var batch = parseInt(sec.dataset.batch || '9', 10);
    if (!end) return;
    function show(count) {
      var hidden = Array.prototype.slice.call(sec.querySelectorAll('[data-press-card][hidden]'));
      hidden.slice(0, count).forEach(function (card) {
        card.hidden = false;
        card.classList.add('in');
      });
      return hidden.length > count;
    }
    if (!('IntersectionObserver' in window)) { show(Infinity); return; }
    var watcher = new IntersectionObserver(function (entries) {
      if (!entries[0].isIntersecting) return;
      watcher.unobserve(end);
      if (show(batch)) watcher.observe(end);   // checks again in case the end is still in view
      else end.remove();
    }, { rootMargin: '0px 0px 300px 0px' });
    watcher.observe(end);
  });

  // Case studies: filter the cards by pathway, field, month and RFE.
  document.querySelectorAll('[data-story-list]').forEach(function (sec) {
    var selects = Array.prototype.slice.call(sec.querySelectorAll('[data-filter]'));
    var cards = Array.prototype.slice.call(sec.querySelectorAll('.story-card'));
    function apply() {
      var shown = 0;
      cards.forEach(function (card) {
        var match = selects.every(function (s) { return !s.value || card.getAttribute('data-' + s.dataset.filter) === s.value; });
        card.hidden = !match;
        if (match) { card.classList.add('in'); shown++; }
      });
      sec.querySelector('[data-story-count]').textContent = shown;
      sec.querySelector('[data-story-empty]').hidden = shown > 0;
    }
    selects.forEach(function (s) { s.addEventListener('change', apply); });
    apply();   // browsers can restore earlier choices on Back
  });

  // Measure booking and WhatsApp clicks in Google Analytics.
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[href*="calendly.com"], a[href*="wa.me"]');
    if (!a || typeof window.gtag !== 'function') return;
    window.gtag('event', a.href.indexOf('wa.me') > -1 ? 'whatsapp_click' : 'book_call_click', { page_path: location.pathname });
  });

  // Count a message only when the server confirms it was sent.
  if (document.querySelector('[data-form-sent]') && typeof window.gtag === 'function') {
    window.gtag('event', 'generate_lead', { page_path: location.pathname });
  }

  // Back to top (works on desktop and mobile; header is sticky so #top alone does nothing)
  document.querySelectorAll('.to-top').forEach(function (a) {
    a.addEventListener('click', function (e) {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  });

  // Reveal on scroll
  if ('IntersectionObserver' in window) {
    var els = document.querySelectorAll('.service-card,.post-card,.step,.criteria-card,.why-card,.path-card,.hub-card,.split-text,.svc-row,.contact-card');
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
    }, { threshold: 0.12 });
    els.forEach(function (el) { el.classList.add('reveal'); io.observe(el); });
  }
})();
