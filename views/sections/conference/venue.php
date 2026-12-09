<?php

$venue_event = seed('curriculum.event', []);

$venue_details = [
  ['icon' => 'focus-3-line',   'label' => $venue_event['venue_full']],
  ['icon' => 'map-pin-2-line', 'label' => $venue_event['address']],
];

?>
<section class="venue py-20 md:py-30" aria-labelledby="venue-heading">
  <div class="section-container w-full max-w-6xl mx-auto px-6">
    <h2 id="venue-heading" class="section-title font-semibold text-4xl color-strong md:text-5xl">
      Find us in the heart
      <span class="block">of <span class="text-violet-700"><?= e($venue_event['city']); ?></span></span>
    </h2>
    <div class="venue-card mt-10 overflow-hidden rounded-xl md:mt-12">
      <div class="venue-header flex flex-col gap-4 p-4 bg-violet-700 text-white sm:flex-row sm:items-center sm:justify-between">
        <ul class="venue-details flex flex-col gap-2 text-sm font-medium sm:flex-row sm:flex-wrap sm:gap-6">
          <?php foreach ($venue_details as $venue_detail): ?>
            <li class="venue-detail flex items-center gap-2">
              <?php svg($venue_detail['icon'], 'size-4 shrink-0'); ?>
              <span><?= e($venue_detail['label']); ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
        <a
          href="<?= e($venue_event['directions']); ?>"
          class="button button-small button-default button-pill shrink-0 self-start sm:self-auto"
          target="_blank"
          rel="noopener"
        >
          Get Directions
        </a>
      </div>
      <img
        class="venue-image w-full aspect-4/3 object-cover sm:aspect-video"
        src="<?= e(asset_url('assets/images/home/office-towers.jpg')); ?>"
        alt="Kuala Lumpur city skyline near the event venue"
        loading="lazy"
      >
    </div>
  </div>
</section>
