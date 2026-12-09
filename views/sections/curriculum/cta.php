<?php

// Collage photos; `class` holds each photo's position, size, and tilt. Desktop shows all five, mobile shows three.
$cta_photos = [
  [
    'src'   => 'assets/images/home/faculty-group-work.webp',
    'class' => 'left-0 top-24 w-1/2 -rotate-6 z-1 sm:-left-4 sm:top-20 sm:w-[36%]',
  ],
  [
    'src'   => 'assets/images/home/faculty-event.webp',
    'class' => 'hidden sm:block sm:left-[28%] sm:top-0 sm:w-[34%] sm:rotate-6',
  ],
  [
    'src'   => 'assets/images/home/faculty-workshop.webp',
    'class' => 'hidden sm:block sm:left-[22%] sm:top-[58%] sm:w-[24%] sm:rotate-3 sm:z-2',
  ],
  [
    'src'   => 'assets/images/home/faculty-foundations.webp',
    'class' => 'left-[30%] top-4 w-[42%] rotate-3 sm:left-[47%] sm:top-24 sm:w-[24%] sm:-rotate-12 sm:z-1',
  ],
  [
    'src'   => 'assets/images/home/forest-canopy.jpg',
    'class' => 'right-0 top-28 w-1/2 rotate-6 z-2 sm:-right-2 sm:top-16 sm:w-[34%] sm:z-0',
  ],
];

$cta_year  = seed('curriculum.event.year');
$cta_links = seed('curriculum.links', []);

?>
<section class="cta overflow-hidden pt-16 bg-tone-950 md:pt-24" aria-labelledby="cta-heading">
  <div class="section-container flex flex-col items-center w-full max-w-6xl mx-auto px-6 text-center">
    <h2 id="cta-heading" class="cta-title font-semibold text-4xl text-white md:text-6xl">
      Join the <span class="block"><?= e($cta_year); ?> cohort</span>
    </h2>
    <p class="cta-description max-w-md mt-4 text-base color-invert-default">
      Learn from ESG practitioners, work through Malaysian case studies and sit the ESGCP exam.
    </p>
    <div class="cta-actions flex flex-wrap justify-center gap-3 mt-8">
      <a href="<?= e($cta_links['register']); ?>" class="button button-large button-default button-pill">Register</a>
      <a
        href="<?= e($cta_links['enquiry']); ?>"
        class="button button-large button-pill border border-white/70 text-white hover:bg-white/10"
      >
        Ask a Question
      </a>
    </div>
  </div>
  <div class="cta-photos relative h-72 mt-16 sm:h-96 md:mt-24 lg:h-[28rem]" aria-hidden="true">
    <?php foreach ($cta_photos as $cta_photo): ?>
      <img
        class="cta-photo absolute aspect-4/3 object-cover p-1.5 rounded-lg bg-white shadow-2xl sm:p-2
          <?= $cta_photo['class']; ?>"
        src="<?= e(asset_url($cta_photo['src'])); ?>"
        alt=""
        loading="lazy"
      >
    <?php endforeach; ?>
  </div>
</section>
