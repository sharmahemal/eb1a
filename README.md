# EB1A Website — Core PHP

A complete, dependency-free PHP website (no framework, no database).
Requires **PHP 7.4 or newer** (PHP 8.x recommended).

## Pages

| Menu | Pages |
|------|-------|
| Home | `/` |
| What We Do | `/what-we-do` + 6 service pages: EB1A Green Card, EB2 NIW Green Card, O-1A Visa, Career Coaching, EB1A Profile Building, O1A Profile Building |
| Who We Are | `/who-we-are` + About Us, Why Choose Us |
| Resources | `/resources` + Blog (59 articles), Press Releases (98 immigration news updates with Load More), FAQs |
| Contact Us | `/contact-us` (address, email, booking link, message form, map) |

## Install

1. Upload everything inside this folder to your hosting (e.g. `public_html/`,
   or a sub-folder such as `public_html/eb1a/`). Include the hidden `.htaccess` files.
2. Open the site in your browser. That's it.

Make the `storage/` folder writable (permission 755 or 775) so contact-form
messages can be saved there as a backup.

## Changing URLs — edit `config.php`

* **Domain / address** — `SITE_URL`. Leave it `''` to auto-detect, or set e.g.
  `define('SITE_URL', 'https://www.yourdomain.com');`
* **Page addresses** — the `$ROUTES` list. Example: change
  `'contact' => 'contact-us'` to `'contact' => 'get-in-touch'`. All menus and
  buttons update automatically.
* **Service page addresses** — the `'slug'` of each service in `data/services.php`.
* **Blog article addresses** — the `'slug'` of each post in `data/blog.php`.
* **No URL rewriting on your hosting?** Set `define('PRETTY_URLS', false);`
  Links then look like `index.php?route=contact-us` and everything still works.

Also in `config.php`: site name, contact email (form messages go here),
address, booking (Calendly) link and social links.

## Editing content

| What | File |
|------|------|
| Services (titles, text, criteria, highlights) | `data/services.php` |
| Blog articles | `data/blog.php` |
| Press releases & news | `data/press-releases.php` |
| FAQs | `data/faqs.php` |
| Testimonials | `data/testimonials.php` |
| Page layouts | `pages/*.php` |
| Header / menu / footer | `includes/header.php`, `includes/footer.php` |
| Colours, fonts, layout | `assets/css/style.css` (colours at the top in `:root`) |
| Images | `assets/img/` |

## Contact form

Messages are emailed to `CONTACT_EMAIL` with PHP `mail()` and also appended
to `storage/messages.csv` (blocked from public access). If your host does not
send mail from PHP, read the CSV or ask your host to enable `mail()`/SMTP.

## nginx

Apache uses the included `.htaccess`. For nginx add:

```nginx
location / { try_files $uri $uri/ /index.php?$query_string; }
location ~ ^/(data|includes|pages|storage)/ { deny all; }
```

## Run locally

```bash
php -S localhost:8000 router.php
```
then open http://localhost:8000

## SEO and AI-search information

This download includes page-specific titles and descriptions, canonical links,
Open Graph and Twitter tags, crawler settings, and structured company, article,
service and breadcrumb information across all 173 pages. It also includes the
latest homepage spacing and reviewer-name updates.

Set `SITE_URL` in `config.php` to your actual public domain when deploying.
Canonical links and structured-data URLs follow your hosting address automatically.
No sitemap with a guessed domain is included; add one after selecting your public
domain. Search rankings and inclusion in AI answers are not guaranteed.

The contact form requires PHP hosting with mail delivery configured.
