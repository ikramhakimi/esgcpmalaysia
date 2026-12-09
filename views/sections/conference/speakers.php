<?php

$speakers = seed('curriculum.trainers', []);

// Card colours cycle in this order. Seed portraits are 64px avatars, too small for these cards,
// so a placeholder icon shows until larger photos are added.
$speaker_colors = ['bg-orange-600', 'bg-amber-400', 'bg-blue-500', 'bg-green-600'];

?>
<section class="speakers py-20 md:py-30" aria-labelledby="speakers-heading">
  <div class="section-container w-full max-w-6xl mx-auto px-6">
    <h2 id="speakers-heading" class="section-title font-semibold text-4xl color-strong md:text-5xl">
      Meet the <span class="text-violet-700">trainers</span>
      <span class="block">leading the programme</span>
    </h2>
    <ul class="speakers-list grid gap-6 mt-10 sm:grid-cols-3 md:mt-12">
      <?php foreach ($speakers as $speaker_index => $speaker): ?>
        <li class="speaker-item flex flex-col gap-4 min-w-0">
          <div
            class="speaker-photo flex-center aspect-square rounded-lg
              <?= $speaker_colors[$speaker_index % count($speaker_colors)]; ?> text-white/70"
            aria-hidden="true"
          >
            <?php svg('user-line', 'size-16'); ?>
          </div>
          <div class="speaker-content min-w-0">
            <h3 class="speaker-name font-semibold text-lg color-strong"><?= e($speaker['name']); ?></h3>
            <p class="speaker-role text-sm color-default">
              <?= e($speaker['role']); ?> · <?= e($speaker['company']); ?>
            </p>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
