<?php

$footer_links   = $footer_links ?? [];
$footer_socials = seed('curriculum.socials', []);
$footer_brand   = seed('curriculum.programme.organiser');

?>
<footer class="site-footer pt-10 overflow-hidden border-t border-tone-300">
  <div class="section-container w-full max-w-6xl mx-auto px-6">
    <div class="footer-top flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
      <nav class="footer-nav" aria-label="Footer">
        <ul class="flex flex-wrap gap-x-6 gap-y-3 text-sm font-medium">
          <?php foreach ($footer_links as $footer_link): ?>
            <li>
              <a href="<?= e($footer_link['href']); ?>" class="footer-link color-strong hover:text-violet-700">
                <?= e($footer_link['label']); ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>
      <div class="footer-socials flex items-center gap-4">
        <span class="text-xs font-medium uppercase color-muted">Follow</span>
        <ul class="flex items-center gap-1">
          <?php foreach ($footer_socials as $footer_social): ?>
            <li>
              <a
                href="<?= e($footer_social['href']); ?>"
                class="footer-social flex-center size-10 color-muted hover:color-strong"
                aria-label="<?= e($footer_social['label']); ?>"
              >
                <?php svg($footer_social['icon'], 'size-5'); ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
    <p class="footer-copyright mt-8 text-xs color-muted">© <?= date('Y'); ?> <?= e($footer_brand); ?>. All rights reserved.</p>

    <?php // SVG text fits the wordmark to the container width without an arbitrary font size. ?>
    <svg class="footer-wordmark w-full h-auto mt-10 -mb-[4%] fill-tone-800" viewBox="0 0 1000 230" aria-hidden="true">
      <text
        class="font-display font-semibold"
        x="0"
        y="210"
        font-size="280"
        textLength="1000"
        lengthAdjust="spacingAndGlyphs"
      >ESGCP</text>
    </svg>
  </div>
</footer>
