<?php

/**
 * Page: Summit
 * Purpose: Present the ESGCP programme in the Summit theme.
 * Structure: Programme masthead, curriculum sections and footer, with a single main landmark.
 * Data: Programme facts come from the curriculum seed and Summit copy comes from the summit seed.
 */
$page_title        = seed('curriculum.meta.title');
$page_current      = 'home-summit';
$page_description  = seed('curriculum.meta.description');
$page_styles       = ['assets/css/themes/summit.css'];
$page_scripts      = ['summit-schedule'];
$page_display_font = 'Boldonse';
$page_has_main     = true;

?>
<div class="summit" id="top">
  <a class="summit-skip" href="#summit-content">Skip to content</a>
  <?php section('summit/hero'); ?>

  <main id="summit-content" tabindex="-1">
    <?php section('summit/overview'); ?>
    <?php section('summit/schedule'); ?>
    <?php section('summit/spotlight'); ?>
    <?php section('summit/trainers'); ?>
    <?php section('summit/evidence'); ?>
    <?php section('summit/supporters'); ?>
    <?php section('summit/support'); ?>
    <?php section('summit/pricing'); ?>
    <?php section('summit/exam'); ?>
    <?php section('summit/venue'); ?>
  </main>

  <?php section('summit/_footer'); ?>
</div>
<?php component('partials/presentation-switcher', ['current_page' => $page_current]); ?>
