<?php

$marquee_items = seed('curriculum.highlights', []);

?>
<div
  class="marquee marquee-highlights text-sm my-2 bg-orange-600 text-white [--marquee-gap:5] js-component-marquee"
  role="region"
  aria-label="Programme highlights"
  data-autoplay="true"
  data-autoplay-mobile="true"
  data-autoplay-fill="true"
>
  <div class="marquee-viewport js-component-marquee-viewport" tabindex="0">
    <div class="marquee-track js-component-marquee-track">
      <ul class="marquee-group">
        <?php foreach ($marquee_items as $marquee_item): ?>
          <li class="flex-center gap-5 py-5">
            <?php svg('star-s-fill', 'size-5 text-white'); ?>
            <span><?= htmlspecialchars($marquee_item); ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</div>
