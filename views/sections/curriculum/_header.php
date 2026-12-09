<?php

$header_links = seed('curriculum.navigation', []);

?>
<?php // Fixed h-17 and -mb-17 let the sticky header overlay the hero without pushing it down. ?>
<nav
  class="site-header sticky top-2.5 z-1 -mb-17 transition-transform duration-300 ease-out bg-tone-200
    data-hidden:-translate-y-full
    motion-reduce:transition-none
    js-site-header"
  aria-label="Main"
>
  <div class="flex items-center justify-between h-17 px-6 text-sm">
    <div class="site-mark flex-center gap-2">
      <div class="site-logo grid grid-cols-2 w-8 gap-px">
        <div class="aspect-square bg-tone-500 rounded-xs"></div>
        <div class="aspect-square bg-tone-500 rounded-xs"></div>
        <div class="aspect-square bg-tone-500 rounded-xs"></div>
        <div class="aspect-square bg-tone-500 rounded-xs"></div>
      </div>
      <div><?= e(seed('curriculum.programme.brand')); ?></div>
    </div>
    <div class="flex-center gap-4">
      <?php foreach ($header_links as $header_link): ?>
        <a href="<?= e($header_link['href']); ?>" class="link"><?= e($header_link['label']); ?></a>
      <?php endforeach; ?>
    </div>
    <div>
      <a href="<?= e(seed('curriculum.links.register')); ?>">Register</a>
    </div>
  </div>
</nav>
