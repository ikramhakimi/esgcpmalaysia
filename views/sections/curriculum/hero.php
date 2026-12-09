<?php

// Topic chips dropped into the hero by assets/js/hero-chips.js. Pills, circles and stickers all work;
// the script reads each chip's rendered size, so classes control the physics shape.
// `mobile` => false hides a chip below md so the pile stays clear of the hero content on small screens.
$hero_topics       = seed('curriculum.topics', []);
$hero_chip_pill    = 'items-center px-5 py-2.5 text-base whitespace-nowrap rounded-full md:px-5 md:py-2.5 md:text-sm';
$hero_chip_circle  = 'items-center justify-center size-14 text-xl font-semibold rounded-full md:size-14';
$hero_chip_sticker = 'items-center justify-center size-25 md:size-20';
$hero_chips        = [
  ['label' => $hero_topics['climate-risk'],         'mobile' => true,  'class' => $hero_chip_pill . ' bg-blue-500 color-invert-strong'],
  ['label' => $hero_topics['nsrf'],                 'mobile' => false, 'class' => $hero_chip_pill . ' bg-white color-strong'],
  ['label' => 'E',                                  'mobile' => true,  'class' => $hero_chip_circle . ' bg-green-600 color-invert-strong'],
  ['label' => $hero_topics['ifrs-s1-s2'],           'mobile' => true,  'class' => $hero_chip_pill . ' bg-orange-600 color-invert-strong'],
  ['image' => 'sticker-1.png',                      'mobile' => true,  'class' => $hero_chip_sticker],
  ['label' => $hero_topics['ghg-accounting'],       'mobile' => false, 'class' => $hero_chip_pill . ' bg-amber-400 color-strong'],
  ['label' => 'S',                                  'mobile' => true,  'class' => $hero_chip_circle . ' bg-amber-400 color-strong'],
  ['label' => $hero_topics['governance'],           'mobile' => true,  'class' => $hero_chip_pill . ' bg-green-600 color-invert-strong'],
  ['image' => 'sticker-2.png',                      'mobile' => false, 'class' => $hero_chip_sticker],
  ['label' => $hero_topics['gri'],                  'mobile' => false, 'class' => $hero_chip_pill . ' bg-tone-900 color-invert-strong'],
  ['label' => 'G',                                  'mobile' => true,  'class' => $hero_chip_circle . ' bg-blue-500 color-invert-strong'],
  ['label' => $hero_topics['bursa-srg'],            'mobile' => false, 'class' => $hero_chip_pill . ' bg-blue-500 color-invert-strong'],
  ['image' => 'sticker-3.png',                      'mobile' => true,  'class' => $hero_chip_sticker],
  ['label' => $hero_topics['nature'],               'mobile' => false, 'class' => $hero_chip_pill . ' bg-white color-strong'],
  ['label' => $hero_topics['transition-planning'],  'mobile' => false, 'class' => $hero_chip_pill . ' bg-orange-600 color-invert-strong'],
];

// Event facts shown above the headline. Location matches the venue section.
$hero_badges = [
  ['icon' => 'calendar-line',  'label' => seed('curriculum.event.dates_label')],
  ['icon' => 'map-pin-2-line', 'label' => seed('curriculum.event.venue')],
];

?>
<section class="hero relative flex flex-col justify-center min-h-[calc(100vh-1.25rem)] overflow-hidden">
  <div class="section-container relative w-full max-w-6xl mx-auto px-6 text-center">
    <ul class="hero-badges flex flex-wrap items-center justify-center gap-2">
      <?php foreach ($hero_badges as $hero_badge): ?>
        <li class="hero-badge inline-flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-full bg-white color-strong">
          <?php svg($hero_badge['icon'], 'size-4 shrink-0'); ?>
          <span><?= e($hero_badge['label']); ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
    <div class="hero-headline my-10">
      <h1 class="font-semibold text-7xl color-strong">
        Train in ESG. Work 
        <br>
        towards certification.
      </h1>
    </div>
    <div class="hero-actions">
      <a href="<?= e(seed('curriculum.links.register')); ?>" class="button button-large button-secondary button-pill">
        Register
      </a>
    </div>
  </div>
  <?php // Static row without JS or with reduced motion; the script takes over positioning on load. ?>
  <ul
    class="hero-chips absolute inset-0 flex flex-wrap content-end items-end justify-center gap-2 p-6
      pointer-events-none select-none
      js-hero-chips"
    aria-label="Programme topics"
  >
    <?php foreach ($hero_chips as $hero_chip): ?>
      <?php $hero_chip_display = $hero_chip['mobile'] ? 'flex' : 'hidden md:flex'; ?>
      <?php if (!empty($hero_chip['image'])): ?>
        <li
          class="hero-chip hero-chip-sticker <?= $hero_chip_display; ?> <?= e($hero_chip['class']); ?>
            pointer-events-auto touch-none cursor-grab
            js-hero-chip"
          aria-hidden="true"
        >
          <img
            class="hero-chip-image size-full object-contain pointer-events-none"
            src="<?= e(asset_url('assets/images/stickers/' . $hero_chip['image'])); ?>"
            alt=""
            width="256"
            height="256"
            draggable="false"
          >
        </li>
      <?php else: ?>
        <li
          class="hero-chip <?= $hero_chip_display; ?> <?= e($hero_chip['class']); ?>
            pointer-events-auto touch-none cursor-grab
            js-hero-chip"
        >
          <?= e($hero_chip['label']); ?>
        </li>
      <?php endif; ?>
    <?php endforeach; ?>
  </ul>
</section>
