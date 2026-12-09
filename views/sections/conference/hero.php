<?php

/**
 * Component: Conference hero
 * Purpose:   Event title with stickers, register action, dates and a live countdown.
 * Structure: Centered headline block; footer row with event facts (left) and countdown (right).
 * Data:      seed('curriculum.programme'), seed('curriculum.event'). The countdown renders a server-side value
 *            and assets/js/countdown.js keeps it ticking.
 */

$hero_programme = seed('curriculum.programme', []);
$hero_event     = seed('curriculum.event', []);
$hero_timezone  = new DateTimeZone('Asia/Kuala_Lumpur');
$hero_start     = new DateTimeImmutable($hero_event['starts_at'], $hero_timezone);
$hero_remaining = max(0, $hero_start->getTimestamp() - time());
$hero_countdown = sprintf(
  '%02d:%02d:%02d:%02d',
  intdiv($hero_remaining, 86400),
  intdiv($hero_remaining % 86400, 3600),
  intdiv($hero_remaining % 3600, 60),
  $hero_remaining % 60,
);

// Decorative stickers around the headline; hidden below md so they stay clear of the text.
$hero_stickers = [
  ['image' => 'sticker-1.png', 'class' => 'left-[8%] top-[18%] size-20 -rotate-12'],
  ['image' => 'sticker-2.png', 'class' => 'right-[10%] top-[12%] size-16 rotate-12'],
  ['image' => 'sticker-3.png', 'class' => 'right-[6%] bottom-[22%] size-24 -rotate-6'],
];

?>
<section class="hero relative flex flex-col min-h-[calc(100svh-4rem)] overflow-hidden" aria-labelledby="hero-heading">
  <ul class="hero-stickers" aria-hidden="true">
    <?php foreach ($hero_stickers as $hero_sticker): ?>
      <li class="hero-sticker absolute hidden <?= $hero_sticker['class']; ?> md:block">
        <img
          class="size-full object-contain"
          src="<?= e(asset_url('assets/images/stickers/' . $hero_sticker['image'])); ?>"
          alt=""
          width="256"
          height="256"
        >
      </li>
    <?php endforeach; ?>
  </ul>

  <div class="hero-body flex flex-1 flex-col items-center justify-center w-full max-w-6xl mx-auto px-6 py-16 text-center">
    <h1 id="hero-heading" class="hero-title font-semibold text-5xl leading-none color-strong md:text-7xl lg:text-8xl">
      <span class="block"><?= e($hero_event['year']); ?></span>
      <span class="block text-violet-700"><?= e($hero_programme['name_lines'][0]); ?></span>
      <span class="block"><?= e($hero_programme['name_lines'][1]); ?>.</span>
    </h1>
    <p class="hero-description max-w-md mt-6 text-base color-default">
      <?= e($hero_programme['summary']); ?>
      <?= e($hero_programme['hrd_corp']['label']); ?>.
    </p>
    <div class="hero-actions mt-8">
      <a href="<?= e(seed('curriculum.links.register')); ?>" class="button button-large button-secondary button-pill">
        Register
      </a>
    </div>
  </div>

  <div class="hero-footer flex items-end justify-between gap-6 w-full max-w-6xl mx-auto px-6 pb-8 text-sm">
    <p class="hero-event color-strong">
      <span class="block font-medium"><?= e($hero_event['venue']); ?></span>
      <span class="block color-muted"><?= e($hero_event['city']); ?> · <?= e($hero_event['dates_label']); ?></span>
    </p>
    <div class="hero-countdown text-right">
      <p class="hero-countdown-label color-muted">Time remaining</p>
      <p class="sr-only">Programme starts <?= e($hero_event['dates_label']); ?></p>
      <time
        class="hero-countdown-value block font-mono text-xl tabular-nums color-strong md:text-2xl js-countdown"
        datetime="<?= $hero_start->format('c'); ?>"
        aria-hidden="true"
      >
        <?= $hero_countdown; ?>
      </time>
    </div>
  </div>
</section>
