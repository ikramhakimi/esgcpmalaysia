<?php

/**
 * Component: Curriculum agenda
 * Purpose:   Day-by-day programme schedule.
 * Structure: Stacked session list per day on mobile; time-grid board (days across, hours down) from lg.
 * Data:      $agenda_days[] from seed('curriculum.agenda'), each with label, date, sessions[] (start, end, title,
 *            type, room).
 *            Times use HH:MM on 30-minute steps within $agenda_start_hour–$agenda_end_hour.
 */

$agenda_start_hour = 10;
$agenda_end_hour   = 18;
$agenda_hours      = range($agenda_start_hour, $agenda_end_hour - 1);

$agenda_days = seed('curriculum.agenda', []);

// Converts HH:MM to a 1-based board row (row 1 holds the day headers, one row per 30 minutes).
$agenda_row = static function (string $time) use ($agenda_start_hour): int {
  [$hour, $minute] = array_map('intval', explode(':', $time));

  return 2 + (($hour - $agenda_start_hour) * 2) + intdiv($minute, 30);
};

?>
<section class="agenda py-16 md:py-24" aria-labelledby="agenda-heading">
  <div class="container px-6!">
    <div class="section-header pb-6 border-b border-tone-300">
      <h2 id="agenda-heading" class="section-title font-normal text-base color-strong">What’s on the agenda</h2>
    </div>

    <div
      class="agenda-board
        lg:grid lg:grid-cols-[5rem_repeat(3,minmax(0,1fr))] lg:grid-rows-[auto_repeat(16,4rem)] lg:gap-x-3 lg:gap-y-2"
    >
      <span class="agenda-board-spacer hidden lg:block lg:col-start-1 lg:row-start-1" aria-hidden="true"></span>

      <?php foreach ($agenda_hours as $agenda_hour): ?>
        <span
          class="agenda-hour hidden pt-3 text-sm tabular-nums border-t border-tone-300 color-strong
            lg:block lg:col-start-1 lg:row-[var(--agenda-start)/span_2]"
          style="--agenda-start: <?= $agenda_row(sprintf('%02d:00', $agenda_hour)); ?>;"
          aria-hidden="true"
        >
          <?= sprintf('%02d:00', $agenda_hour); ?>
        </span>
      <?php endforeach; ?>

      <?php foreach ($agenda_days as $agenda_day_index => $agenda_day): ?>
        <div
          class="agenda-day flex flex-col gap-4 py-8 border-b border-tone-300
            last:border-b-0
            lg:contents"
          style="--agenda-column: <?= $agenda_day_index + 2; ?>;"
        >
          <h3
            class="agenda-day-header flex items-baseline gap-2
              lg:col-[var(--agenda-column)] lg:row-start-1 lg:flex-col lg:items-center lg:gap-1 lg:pt-8 lg:pb-6"
          >
            <span class="agenda-day-label text-sm color-muted"><?= e($agenda_day['label']); ?></span>
            <span class="agenda-day-date font-semibold text-xl color-strong lg:text-3xl"><?= e($agenda_day['date']); ?></span>
          </h3>

          <ol class="agenda-sessions flex flex-col gap-3 lg:contents">
            <?php foreach ($agenda_day['sessions'] as $agenda_session): ?>
              <?php
              $session_start = $agenda_row($agenda_session['start']);
              $session_span  = $agenda_row($agenda_session['end']) - $session_start;
              ?>
              <li
                class="agenda-session flex flex-col justify-between gap-4 p-4 rounded-md bg-tone-300/60
                  lg:col-[var(--agenda-column)] lg:row-[var(--agenda-start)/span_var(--agenda-span)] lg:overflow-hidden"
                style="--agenda-start: <?= $session_start; ?>; --agenda-span: <?= $session_span; ?>;"
              >
                <div class="agenda-session-header">
                  <p class="agenda-session-time text-xs tabular-nums color-muted">
                    <time><?= e($agenda_session['start']); ?></time> – <time><?= e($agenda_session['end']); ?></time>
                  </p>
                  <p class="agenda-session-title mt-1 font-medium text-base color-strong"><?= e($agenda_session['title']); ?></p>
                </div>
                <p class="agenda-session-meta flex flex-wrap items-center gap-x-2 text-xs color-default">
                  <span class="agenda-session-type"><?= e($agenda_session['type']); ?></span>
                  <span class="agenda-session-separator size-1 rounded-full bg-tone-500" aria-hidden="true"></span>
                  <span class="agenda-session-room"><?= e($agenda_session['room']); ?></span>
                </p>
              </li>
            <?php endforeach; ?>
          </ol>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
