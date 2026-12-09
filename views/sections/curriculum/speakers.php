<?php

$speakers = seed('curriculum.trainers', []);

?>
<section class="speakers pt-30 md:pt-40" aria-labelledby="speakers-heading">
  <div class="section-container w-full max-w-6xl mx-auto px-6">
    <div class="section-header pb-6 border-b border-tone-300">
      <h2 id="speakers-heading" class="section-title font-normal text-base color-strong">Trainers and speakers</h2>
    </div>
    <ul class="speakers-list grid gap-10 mt-8 sm:grid-cols-3 sm:gap-6 lg:gap-8">
      <?php foreach ($speakers as $speaker): ?>
        <li class="speaker-item flex flex-col gap-5 min-w-0">
          <?php component('thumbnail', [
            'type' => 'avatar',
            'size' => 'full',
            'src'  => $speaker['portrait'] ?? '',
          ]); ?>
          <div class="speaker-content min-w-0">
            <h3 class="speaker-name font-semibold text-xl text-pretty color-strong md:text-2xl"><?= e($speaker['name']); ?></h3>
            <p class="speaker-role mt-1 text-base color-default"><?= e($speaker['role']); ?></p>
            <p class="speaker-company text-base color-muted"><?= e($speaker['company']); ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
