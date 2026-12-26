<?php
$title = 'Why Choose Us';
$description = 'Expert guidance, evidence-led planning and personalized support for EB1A, EB2 NIW, O-1A and UK Global Talent.';
page_hero('Why Choose Us', 'Clear, strategic guidance tailored to your profile.', ['Who We Are' => url('who-we-are'), 'Why Choose Us' => null], 'banner-statue.jpg');
why_block();
testimonials_block($TESTIMONIALS);
cta_band();
