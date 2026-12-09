<?php

$header_links = $header_links ?? [];
$header_event = seed('curriculum.event', []);

?>
<header
  class="site-header sticky top-0 z-20 bg-tone-200/90 backdrop-blur transition-transform duration-300 ease-out
    data-hidden:-translate-y-full
    motion-reduce:transition-none
    js-site-header"
>
  <nav class="flex items-center justify-between gap-6 h-16 max-w-6xl mx-auto px-6 text-sm" aria-label="Main">
    <a href="#" class="site-mark flex items-center gap-2 color-strong">
      <span class="site-logo grid grid-cols-2 w-7 gap-px" aria-hidden="true">
        <span class="aspect-square rounded-xs bg-tone-800"></span>
        <span class="aspect-square rounded-xs bg-tone-800"></span>
        <span class="aspect-square rounded-xs bg-tone-800"></span>
        <span class="aspect-square rounded-xs bg-tone-800"></span>
      </span>
      <span class="font-semibold"><?= e(seed('curriculum.programme.brand')); ?></span>
    </a>
    <ul class="site-nav hidden items-center gap-6 md:flex">
      <?php foreach ($header_links as $header_link): ?>
        <li>
          <a
            href="<?= e($header_link['href']); ?>"
            class="site-nav-link font-medium color-default
              hover:color-strong"
          >
            <?= e($header_link['label']); ?>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
    <div class="site-actions flex items-center gap-4">
      <span class="site-event hidden color-muted lg:inline">
        <?= e($header_event['city']); ?> · <?= e($header_event['dates_label']); ?>
      </span>
      <a href="<?= e(seed('curriculum.links.register')); ?>" class="button button-small button-secondary button-pill">
        Register
      </a>
    </div>
  </nav>
</header>
