<?php

$page_title       = seed('curriculum.meta.title');
$page_current     = 'home-conference';
$page_description = seed('curriculum.meta.description');
$page_scripts     = ['site-header', 'tabs', 'countdown'];

// Header and footer links; targets match the section headings on this page.
$conference_links = [
  ['label' => 'Agenda',   'href' => '#agenda-heading'],
  ['label' => 'Trainers', 'href' => '#speakers-heading'],
  ['label' => 'Pricing',  'href' => '#pricing-heading'],
  ['label' => 'FAQ',      'href' => '#faq-heading'],
];

?>
<div class="site-content min-h-screen bg-tone-200">
<?php section('conference/_header', ['header_links' => $conference_links]); ?>
<?php section('conference/hero'); ?>
<?php section('conference/photo'); ?>
<?php section('conference/about'); ?>
<?php section('conference/speakers'); ?>
<?php section('conference/schedule'); ?>
<?php section('conference/partners'); ?>
<?php section('conference/pricing'); ?>
<?php section('conference/gallery'); ?>
<?php section('conference/faq'); ?>
<?php section('conference/venue'); ?>
<?php section('conference/cta'); ?>
<?php section('conference/_footer', ['footer_links' => $conference_links]); ?>
</div>
