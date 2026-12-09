<?php

$page_title       = 'Design Reference | ESGCP Malaysia';
$page_description = 'Design foundations and component examples for ESGCP Malaysia.';
$page_current     = 'design';
$page_scripts     = [
  'toggle-collapse',
  'file-upload',
  'image-field',
  'drawer',
  'modal',
  'tabs',
  'overlays',
  'repeater',
  'list-field',
  'stepper',
  'design',
  'marquee',
  'app',
];
$design_sections = require __DIR__ . '/../../includes/design-sections.php';

?>
<div class="design-page mx-auto max-w-6xl px-5 py-10">
  <header class="design-header max-w-3xl">
    <h1 class="design-title  -semibold leading-tight color-strong md:text-5xl">Design Reference</h1>
    <p class="design-description mt-3 text-base">Foundations and reusable components for ESGCP Malaysia.</p>
  </header>
  <details class="design-navigation mt-6">
    <summary class="design-navigation-toggle cursor-pointer font-medium color-strong">Browse Sections</summary>
    <?php component('components/design/sidebar', ['navigation_groups' => $design_sections]); ?>
  </details>
  <?php foreach ($design_sections as $design_group): ?>
    <?php foreach ($design_group as $design_section): ?>
      <?php component('components/design/sections/' . $design_section['file']); ?>
    <?php endforeach; ?>
  <?php endforeach; ?>
</div>
