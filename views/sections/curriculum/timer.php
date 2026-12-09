<?php

$timer_event    = seed('curriculum.event', []);
$timer_start    = new DateTimeImmutable($timer_event['starts_at']);
$timer_datetime = $timer_start->format('Y-m-d\TH:i');
$timer_month    = $timer_start->format('M');
$timer_day      = $timer_start->format('j');
$timer_time     = $timer_start->format('H:i');
$timer_links    = seed('curriculum.links', []);

?>
<section class="timer pt-30 md:pt-40">
  <div class="section-container flex flex-col items-center w-full max-w-6xl mx-auto px-6 text-center">
    <a
      href="<?= e($timer_links['calendar']); ?>"
      class="timer-calendar inline-flex items-center gap-2 font-medium text-violet-700 hover:text-violet-800"
    >
      <?php svg('calendar-line', 'size-5'); ?>
      <span>Save to Calendar</span>
      <?php svg('arrow-right-s-line', 'size-5'); ?>
    </a>
    <time
      class="timer-date flex items-center gap-1 mt-6 p-1.5 font-display font-semibold text-3xl leading-none
        rounded-2xl bg-tone-900 text-white
        sm:gap-2 sm:p-2 sm:text-5xl sm:rounded-3xl"
      datetime="<?= $timer_datetime; ?>"
    >
      <span class="timer-month px-4 py-4 rounded-xl bg-tone-800 sm:px-8 sm:py-6 sm:rounded-2xl"><?= $timer_month; ?></span>
      <span class="timer-day px-4 py-4 rounded-xl bg-tone-800 sm:px-8 sm:py-6 sm:rounded-2xl"><?= $timer_day; ?></span>
      <span class="timer-separator size-1.5 mx-1 rounded-full bg-tone-500 sm:size-2 sm:mx-2" aria-hidden="true"></span>
      <span class="timer-time px-4 py-4 rounded-xl bg-tone-800 sm:px-8 sm:py-6 sm:rounded-2xl"><?= $timer_time; ?></span>
    </time>
    <p class="timer-description max-w-md mt-8 text-base color-default">
      Registration opens at <?= e($timer_event['registration']); ?>. The opening address starts at
      <?= e($timer_time); ?> in the Main Hall, <?= e($timer_event['venue']); ?>.
    </p>
    <div class="timer-actions mt-6">
      <a href="<?= e($timer_links['venue']); ?>" class="button button-large button-secondary button-pill">View Venue</a>
    </div>
  </div>
</section>
