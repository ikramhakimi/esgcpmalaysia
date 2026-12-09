<?php

/**
 * Component: Conference schedule
 * Purpose:   Day-by-day session list, one day visible at a time.
 * Structure: Day tabs (assets/js/tabs.js) above a stacked list of session cards. Each card pairs a coloured
 *            time block with the room, title and session type.
 * Data:      seed('curriculum.agenda'): days with label, date, sessions[] (start, end, title, type, room).
 */

$schedule_days = seed('curriculum.agenda', []);

// Time block colour per session type; unknown types fall back to the default.
$schedule_colors = [
  'Keynote'    => 'bg-violet-700 text-white',
  'Module'     => 'bg-blue-500 text-white',
  'Workshop'   => 'bg-green-600 text-white',
  'Panel'      => 'bg-orange-600 text-white',
  'Case study' => 'bg-amber-400 color-strong',
  'Exam'       => 'bg-tone-900 text-white',
  'Break'      => 'bg-tone-200 color-strong',
  'default'    => 'bg-violet-700 text-white',
];

?>
<section class="schedule py-20 bg-tone-100 md:py-30" aria-labelledby="agenda-heading">
  <div class="section-container w-full max-w-4xl mx-auto px-6">
    <div class="section-header text-center">
      <h2 id="agenda-heading" class="section-title font-semibold text-4xl color-strong md:text-5xl">
        Programme <span class="text-violet-700">schedule</span>
      </h2>
      <p class="section-description max-w-md mx-auto mt-3 text-base color-default">
        Modules, workshops and case studies across three days, with the exam on day three.
      </p>
    </div>

    <div class="schedule-tabs mt-8 js-component-tabs">
      <div class="schedule-tabs-list flex justify-center gap-2" role="tablist" aria-label="Programme days">
        <?php foreach ($schedule_days as $day_index => $schedule_day): ?>
          <button
            id="schedule-tab-<?= $day_index; ?>"
            type="button"
            class="schedule-tab min-h-10 px-4 text-sm font-semibold rounded-md bg-tone-200 color-muted cursor-pointer
              hover:color-strong
              focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-tone-800
              aria-selected:bg-tone-800 aria-selected:text-white"
            role="tab"
            aria-selected="<?= $day_index === 0 ? 'true' : 'false'; ?>"
            aria-controls="schedule-panel-<?= $day_index; ?>"
            tabindex="<?= $day_index === 0 ? '0' : '-1'; ?>"
          >
            Day <?= $day_index + 1; ?> · <?= e($schedule_day['date']); ?>
          </button>
        <?php endforeach; ?>
      </div>

      <?php foreach ($schedule_days as $day_index => $schedule_day): ?>
        <div
          id="schedule-panel-<?= $day_index; ?>"
          class="schedule-panel mt-8"
          role="tabpanel"
          aria-labelledby="schedule-tab-<?= $day_index; ?>"
          <?= $day_index === 0 ? '' : 'hidden'; ?>
        >
          <ol class="schedule-sessions flex flex-col gap-3">
            <?php foreach ($schedule_day['sessions'] as $schedule_session): ?>
              <?php $session_color = $schedule_colors[$schedule_session['type']] ?? $schedule_colors['default']; ?>
              <li class="schedule-session grid gap-2 p-2 rounded-lg bg-white sm:grid-cols-[10rem_1fr]">
                <p class="schedule-session-time flex flex-col justify-center p-4 text-sm rounded-md <?= $session_color; ?>">
                  <span class="font-semibold tabular-nums">
                    <time><?= e($schedule_session['start']); ?></time> – <time><?= e($schedule_session['end']); ?></time>
                  </span>
                  <span class="opacity-80"><?= e($schedule_session['type']); ?></span>
                </p>
                <div class="schedule-session-content flex flex-col justify-center gap-1 p-4">
                  <p class="schedule-session-room flex items-center gap-1.5 text-xs font-medium uppercase color-muted">
                    <?php svg('map-pin-2-line', 'size-4 shrink-0'); ?>
                    <span><?= e($schedule_session['room']); ?></span>
                  </p>
                  <h3 class="schedule-session-title font-semibold text-xl color-strong">
                    <?= e($schedule_session['title']); ?>
                  </h3>
                </div>
              </li>
            <?php endforeach; ?>
          </ol>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
