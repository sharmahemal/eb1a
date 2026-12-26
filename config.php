<?php
/**
 * ================================================================
 *  SITE SETTINGS — edit this file to change URLs and contact info
 * ================================================================
 */

/*
 | SITE_URL — the address where the site lives, WITHOUT a trailing slash.
 |   Examples:  'https://eb1a.io'
 |              'https://www.yourdomain.com'
 |              'http://localhost/eb1a-php'
 | Leave it empty ('') and the site detects its own address automatically
 | (works on any domain and in any sub-folder).
 */
define('SITE_URL', '');

/*
 | PRETTY_URLS — true gives clean links like /what-we-do/eb1a-green-card
 | (needs Apache mod_rewrite + the included .htaccess, or the nginx rule in README).
 | Set to false if your hosting does not support URL rewriting: links become
 | index.php?route=what-we-do/eb1a-green-card and everything still works.
 */
define('PRETTY_URLS', true);

/* Brand & contact details */
define('SITE_NAME',    'EB1A');
define('SITE_BRAND',   'EB1A.io');              // used in titles and search metadata
define('SITE_TAGLINE', 'EB1A Green Card Experts | Fast and Proven Approval Support');
define('CONTACT_EMAIL', 'contact@eb1a.io');      // contact form messages are sent here
define('CONTACT_ADDRESS', 'Dallas, Texas, USA');
define('BOOKING_URL', 'https://calendly.com/contact-eb1a/30min');
define('WHATSAPP_NUMBER', '+1-925-789-8533');
define('WHATSAPP_URL', 'https://wa.me/19257898533');

$SOCIAL = [
    'LinkedIn'  => 'https://www.linkedin.com/company/eb1a/',
    'Instagram' => 'https://www.instagram.com/eb1a.greencard/',
    'Facebook'  => 'https://www.facebook.com/profile.php?id=61579544607264',
];

/*
 | PAGE URLS — change the right-hand side to rename any page address.
 | Example: 'contact' => 'get-in-touch' makes the contact page /get-in-touch
 | Every menu, button and link on the site updates automatically.
 | Service pages live under 'what-we-do' and blog posts under 'blog';
 | their own slugs are set in data/services.php and data/blog.php.
 */
$ROUTES = [
    'home'          => '',
    'what-we-do'    => 'what-we-do',
    'who-we-are'    => 'who-we-are',
    'about-us'      => 'who-we-are/about-us',
    'why-choose-us' => 'who-we-are/why-choose-us',
    'resources'     => 'resources',
    'blog'          => 'resources/blog',
    'faqs'          => 'resources/faqs',
    'case-studies' => 'resources/case-studies',
    'news' => 'resources/news',
    'privacy-policy' => 'privacy-policy',
    'terms-of-use' => 'terms-of-use',
    'refund-policy' => 'refund-policy',
    'contact'       => 'contact-us',
];
