<?php

/**
 * Component: Presentation switcher
 * Purpose: Switch between the two homepage presentations.
 * Structure: A floating navigation pill with one link per page.
 * Data: current_page is the active page slug.
 */
$presentation_pages = [
  'home-curriculum' => 'Curriculum',
  'home-summit'     => 'Summit',
];

?>
<div class="presentation-switcher fixed inset-x-0 bottom-4 z-30 flex justify-center pointer-events-none">
  <nav
    class="presentation-switcher-links flex gap-1 p-1 font-sans rounded-full bg-tone-950 shadow-lg pointer-events-auto"
    aria-label="Homepage presentations"
  >
    <?php foreach ($presentation_pages as $page => $label): ?>
      <?php $is_current = $current_page === $page; ?>
      <a
        href="<?= e(asset_url($page)); ?>"
        class="presentation-switcher-link flex items-center min-h-11 px-4 text-xs font-semibold rounded-full
          <?= $is_current ? 'bg-white color-strong' : 'text-white'; ?>"
        <?php if ($is_current): ?>aria-current="page"<?php endif; ?>
      ><?= e($label); ?></a>
    <?php endforeach; ?>
  </nav>
</div>
