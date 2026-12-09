<?php

// Mosaic photos; `class` places each photo in the md+ grid (3 columns, 2 rows).
$gallery_photos = [
  [
    'src'   => 'assets/images/home/faculty-workshop.webp',
    'alt'   => 'Panel of speakers taking questions at a programme session',
    'class' => 'md:col-span-2 md:row-span-2',
  ],
  [
    'src'   => 'assets/images/home/faculty-foundations.webp',
    'alt'   => 'Trainer presenting to participants in a classroom session',
    'class' => '',
  ],
  [
    'src'   => 'assets/images/home/faculty-group-work.webp',
    'alt'   => 'Participants talking between sessions',
    'class' => '',
  ],
];

?>
<section class="gallery py-20 md:py-30" aria-labelledby="gallery-heading">
  <div class="section-container w-full max-w-6xl mx-auto px-6">
    <h2 id="gallery-heading" class="section-title font-semibold text-4xl color-strong md:text-5xl">
      Inside the
      <span class="block text-violet-700">programme</span>
    </h2>
    <ul class="gallery-photos grid gap-2 mt-10 md:grid-cols-3 md:grid-rows-[repeat(2,16rem)] md:mt-12 lg:grid-rows-[repeat(2,20rem)]">
      <?php foreach ($gallery_photos as $gallery_photo): ?>
        <li class="gallery-photo <?= $gallery_photo['class']; ?>">
          <img
            class="gallery-photo-image size-full aspect-4/3 object-cover rounded-md md:aspect-auto"
            src="<?= e(asset_url($gallery_photo['src'])); ?>"
            alt="<?= e($gallery_photo['alt']); ?>"
            loading="lazy"
          >
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
