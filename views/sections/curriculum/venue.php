<?php

$venue_event = seed('curriculum.event', []);
$venue_notes = $venue_event['venue_notes'] ?? [];

$venue_details = [
  ['icon' => 'focus-3-line',   'label' => 'Venue',   'value' => $venue_event['venue']],
];

// Position and colour per sticker, in the same order as the venue notes; tags stack tighter on small screens.
$venue_tags = [
  [
    'label' => $venue_notes[0] ?? '',
    'class' => 'right-6 bottom-28 rotate-12 bg-white text-tone-900 sm:right-20 sm:bottom-36',
  ],
  [
    'label' => $venue_notes[1] ?? '',
    'class' => 'right-28 bottom-14 -rotate-6 bg-amber-300 text-tone-900 sm:right-56 sm:bottom-20',
  ],
  [
    'label' => $venue_notes[2] ?? '',
    'class' => 'right-4 bottom-4 -rotate-24 bg-orange-600 text-white sm:right-10 sm:bottom-10',
  ],
];

?>
<section class="venue pt-30 md:pt-40" aria-labelledby="venue-heading">
  <div class="section-container w-full max-w-6xl mx-auto px-6">
    <div class="section-header pb-6 border-b border-tone-300">
      <h2 id="venue-heading" class="section-title font-normal text-base color-strong">
        Venue in <?= e($venue_event['city']); ?>
      </h2>
    </div>
    <div class="venue-card mt-8 overflow-hidden rounded-xl bg-tone-300">
      <div class="venue-header flex flex-col lg:flex-row lg:items-stretch">
        <dl class="venue-details flex flex-col flex-1 gap-6 p-6 sm:flex-row sm:flex-wrap sm:gap-10 md:p-10">
          <?php foreach ($venue_details as $venue_detail): ?>
            <div class="venue-detail flex items-center gap-4">
              <span class="venue-icon flex-center size-12 shrink-0 rounded-md bg-violet-700 text-white md:size-14">
                <?php svg($venue_detail['icon'], 'size-6'); ?>
              </span>
              <div>
                <dt class="venue-label text-base color-muted"><?= e($venue_detail['label']); ?></dt>
                <dd class="venue-value font-display font-semibold text-2xl color-strong md:text-3xl">
                  <?= e($venue_detail['value']); ?>
                </dd>
              </div>
            </div>
          <?php endforeach; ?>
        </dl>
        <div
          class="venue-actions flex items-center px-6 pb-6
            md:px-10 md:pb-10
            lg:p-10 lg:border-l lg:border-tone-400/50"
        >
          <a
            href="<?= e($venue_event['directions']); ?>"
            class="button button-large button-secondary button-pill w-full sm:w-auto"
            target="_blank"
            rel="noopener"
          >
            Get Directions
          </a>
        </div>
      </div>
      <div class="venue-media relative">
        <img
          class="venue-image w-full aspect-4/3 object-cover sm:aspect-video"
          src="<?= e(asset_url('assets/images/home/office-towers.jpg')); ?>"
          alt="Kuala Lumpur city skyline near the event venue"
          loading="lazy"
        >
        <ul class="venue-tags" aria-label="Venue highlights">
          <?php foreach ($venue_tags as $venue_tag): ?>
            <li
              class="venue-tag absolute px-4 py-2 font-medium text-sm rounded-full shadow-lg sm:px-6 sm:py-3 sm:text-xl
                <?= $venue_tag['class']; ?>"
            >
              <?= e($venue_tag['label']); ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</section>
