<?php

$footer_links   = seed('curriculum.navigation', []);
$footer_socials = seed('curriculum.socials', []);

?>
<footer class="site-footer py-16 rounded-b-lg bg-tone-900 md:py-24">
  <div class="section-container flex flex-col items-center gap-12 w-full max-w-6xl mx-auto px-6 md:gap-14">
    <div class="footer-brand flex items-center gap-4">
      <span class="footer-logo flex-center size-14 rounded-lg bg-white/10 md:size-16">
        <span class="grid grid-cols-2 w-7 gap-px">
          <span class="aspect-square rounded-xs bg-white"></span>
          <span class="aspect-square rounded-xs bg-white"></span>
          <span class="aspect-square rounded-xs bg-white"></span>
          <span class="aspect-square rounded-xs bg-white"></span>
        </span>
      </span>
      <span class="footer-name text-base leading-snug text-white">ESGCP <span class="block">Malaysia</span></span>
    </div>
    <nav class="footer-nav" aria-label="Footer">
      <ul class="grid grid-cols-2 gap-x-10 gap-y-5 sm:flex sm:flex-wrap sm:justify-center sm:gap-x-12">
        <?php foreach ($footer_links as $footer_link): ?>
          <li>
            <a
              href="<?= e($footer_link['href']); ?>"
              class="footer-link flex items-center gap-3 font-medium text-sm text-white
                hover:text-tone-300"
            >
              <?php svg($footer_link['icon'], 'size-5'); ?>
              <span><?= e($footer_link['label']); ?></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>
    <ul class="footer-socials flex items-center gap-6">
      <?php foreach ($footer_socials as $footer_social): ?>
        <li>
          <a
            href="<?= e($footer_social['href']); ?>"
            class="footer-social flex-center size-10 text-tone-400 hover:text-white"
            aria-label="<?= e($footer_social['label']); ?>"
          >
            <?php svg($footer_social['icon'], 'size-7'); ?>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</footer>
