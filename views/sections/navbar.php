<?php

$programme_links = [
  ['label' => 'What you’ll learn', 'href' => '#programme'],
  ['label' => 'Who it’s for', 'href' => '#audience'],
  ['label' => 'Programme fee', 'href' => '#investment'],
];
$resource_links  = [
  ['label' => 'Examination handbook', 'href' => 'https://esgcpmalaysia.com/examination-handbook'],
  ['label' => 'Events & gallery', 'href' => 'https://esgcpmalaysia.com/launching-symposium'],
  ['label' => 'Frequently asked questions', 'href' => '#faq'],
];
$desktop_links = [
  ['label' => 'About ESGCP', 'href' => '#about'],
  ['label' => 'Programme', 'id' => 'navbar-programme', 'items' => $programme_links, 'align' => 'start'],
  ['label' => 'Examination', 'href' => '#examination'],
  ['label' => 'Resources', 'id' => 'navbar-resources', 'items' => $resource_links, 'align' => 'end'],
];
$enquiry_button  = [
  'label'         => 'Enquire Now',
  'href'          => 'https://wa.me/60125496238',
  'color'         => 'primary',
  'aria_controls' => 'enquiry-dialog',
  'js_hook'       => 'js-component-modal-open',
];

?>
<div id="home" class="announcement px-5 py-2 text-center text-xs bg-tone-950 text-white">
  Practical ESG skills. A more sustainable future.
  <a href="#programme" class="announcement-link ml-1 whitespace-nowrap underline underline-offset-4">Discover ESGCP</a>
</div>
<header class="navbar sticky top-0 z-30 border-b border-tone-200 bg-white lg:px-6">
  <div class="navbar-inner container flex items-center justify-between gap-6 py-4">
    <?php section('brand', ['brand_tile_size' => 'size-4']); ?>
    <nav aria-label="Main navigation" class="navbar-links hidden items-center gap-5 text-sm lg:flex">
      <?php foreach ($desktop_links as $link): ?>
        <?php if (isset($link['items'])): ?>
          <div class="navbar-dropdown js-component-dropdown" data-align="<?= e($link['align']); ?>">
            <button type="button" popovertarget="<?= e($link['id']); ?>"
              class="link link-subtle inline-flex items-center gap-1 h-11 js-component-dropdown-trigger">
              <?= e($link['label']); ?>
              <?php svg('arrow-down-s-line', 'navbar-icon size-4'); ?>
            </button>
            <div id="<?= e($link['id']); ?>" popover role="menu" aria-label="<?= e($link['label']); ?>"
              class="navbar-dropdown-menu fixed p-2 rounded-lg border border-tone-200 bg-white shadow-sm
                js-component-dropdown-menu">
              <?php foreach ($link['items'] as $item): ?>
                <a href="<?= e($item['href']); ?>" role="menuitem"
                  class="link link-subtle block px-3 py-3 rounded-md hover:bg-tone-100">
                  <?= e($item['label']); ?>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php else: ?>
          <a class="link link-subtle inline-flex items-center h-11" href="<?= e($link['href']); ?>">
            <?= e($link['label']); ?>
          </a>
        <?php endif; ?>
      <?php endforeach; ?>
      <?php component('button', $enquiry_button); ?>
    </nav>
    <details class="navbar-mobile lg:hidden js-component-home-navbar">
      <summary class="navbar-toggle flex items-center gap-2 h-11 px-2 text-sm font-medium color-strong cursor-pointer">
        <?php svg('menu-line', 'navbar-icon size-5'); ?>
        Menu
      </summary>
      <nav aria-label="Mobile navigation"
        class="navbar-panel absolute inset-x-0 top-full grid gap-3 px-5 py-4 border-b border-tone-200 bg-white">
        <a class="link" href="#about">About ESGCP</a>
        <?php foreach ($programme_links as $item): ?>
          <a class="link" href="<?= e($item['href']); ?>"><?= e($item['label']); ?></a>
        <?php endforeach; ?>
        <a class="link" href="#examination">Examination</a>
        <?php foreach ($resource_links as $item): ?>
          <a class="link" href="<?= e($item['href']); ?>"><?= e($item['label']); ?></a>
        <?php endforeach; ?>
        <div class="navbar-action"><?php component('button', $enquiry_button); ?></div>
      </nav>
    </details>
  </div>
</header>
