<?php

$expect          = seed('curriculum.outcomes', []);
$expect_items    = $expect['items'] ?? [];
$expect_audience = seed('curriculum.programme.audience');

?>
<section class="expect pt-30 md:pt-40" aria-labelledby="expect-heading">
  <div class="section-container w-full max-w-6xl mx-auto px-6">
    <div class="section-header pb-6 border-b border-tone-300">
      <h2 id="expect-heading" class="section-title font-normal text-base color-strong">What you’ll gain</h2>
    </div>
    <div class="expect-intro pt-8 md:pt-12">
      <p class="expect-intro-title max-w-3xl font-display font-semibold text-2xl color-strong md:text-3xl"><?= e($expect['title']); ?></p>
      <p class="expect-intro-description max-w-xl mt-2 text-base color-default">
        <?= e($expect['description']); ?>
        <?= e($expect_audience); ?>
      </p>
    </div>
    <ul class="expect-list grid md:grid-cols-2">
      <?php foreach ($expect_items as $expect_item): ?>
        <li
          class="expect-item flex flex-col gap-4 py-8 border-b border-tone-300
            last:border-b-0 
            md:pr-10 md:nth-last-2:border-b-0"
        >
          <span class="expect-icon flex-center size-12 rounded-md bg-violet-700 text-white md:size-14">
            <?php svg($expect_item['icon'], 'size-6'); ?>
          </span>
          <div class="expect-content">
            <h3 class="expect-title font-semibold text-2xl color-strong"><?= e($expect_item['title']); ?></h3>
            <p class="expect-description max-w-md mt-2 text-base color-default"><?= e($expect_item['description']); ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
