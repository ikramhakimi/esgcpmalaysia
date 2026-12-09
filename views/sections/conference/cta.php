<?php

$cta_event = seed('curriculum.event', []);

// Decorative stickers in the banner corners; the third one shows from sm.
$cta_stickers = [
  ['image' => 'sticker-1.png', 'class' => 'left-[6%] top-8 size-14 -rotate-12 sm:size-20'],
  ['image' => 'sticker-2.png', 'class' => 'right-[6%] bottom-8 size-14 rotate-12 sm:size-20'],
  ['image' => 'sticker-3.png', 'class' => 'hidden left-[16%] bottom-10 size-16 rotate-6 sm:block'],
];

?>
<section class="cta pb-20 md:pb-30" aria-labelledby="cta-heading">
  <div class="section-container w-full max-w-6xl mx-auto px-6">
    <div class="cta-banner relative px-6 py-20 overflow-hidden text-center rounded-xl bg-violet-700 md:py-28">
      <ul class="cta-stickers" aria-hidden="true">
        <?php foreach ($cta_stickers as $cta_sticker): ?>
          <li class="cta-sticker absolute <?= $cta_sticker['class']; ?>">
            <img
              class="size-full object-contain"
              src="<?= e(asset_url('assets/images/stickers/' . $cta_sticker['image'])); ?>"
              alt=""
              width="256"
              height="256"
              loading="lazy"
            >
          </li>
        <?php endforeach; ?>
      </ul>
      <p class="cta-label text-sm font-medium text-violet-200">
        <?= e($cta_event['dates_label']); ?> · <?= e($cta_event['city']); ?>
      </p>
      <h2 id="cta-heading" class="cta-title mt-3 font-semibold text-4xl text-white md:text-6xl">
        Train in ESG. Work
        <span class="block">towards <span class="text-amber-300">certification.</span></span>
      </h2>
      <div class="cta-actions mt-8">
        <a href="<?= e(seed('curriculum.links.register')); ?>" class="button button-large button-default button-pill">
          Register
        </a>
      </div>
    </div>
  </div>
</section>
