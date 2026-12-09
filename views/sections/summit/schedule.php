<?php

$agenda       = seed('curriculum.agenda', []);
$dates_label  = seed('curriculum.event.dates_label');
$day_titles   = seed('summit.schedule.day_titles', []);
$descriptions = seed('summit.schedule.session_descriptions', []);
$timezone     = new DateTimeZone('Asia/Kuala_Lumpur');
$meta_colors  = [
  'bg-(--summit-yellow)',
  'bg-(--summit-blue)',
  'bg-(--summit-yellow)',
  'bg-(--summit-peach)',
  'bg-(--summit-lilac)',
];

?>
<section
  class="summit-section summit-wrap summit-schedule pb-[clamp(2.5rem,6vw,6rem)]!"
  id="schedule"
  aria-labelledby="schedule-heading"
>
  <header class="summit-section-heading summit-section-heading-end">
    <span class="summit-label summit-label-lilac"><?= e($dates_label); ?></span>
    <h2 class="summit-heading" id="schedule-heading">Your three-day schedule</h2>
  </header>

  <div class="summit-schedule-layout grid gap-[clamp(1rem,3vw,3rem)] mt-[clamp(1.5rem,4vw,3.5rem)]
    min-[52.001rem]:grid-cols-[minmax(7rem,1fr)_minmax(0,4fr)]
    js-component-summit-schedule">
    <div class="summit-schedule-side">
      <div
        class="summit-day-links grid grid-cols-3 gap-1.5 min-[52.001rem]:grid-cols-1 min-[52.001rem]:justify-items-start
          js-component-summit-day-links"
        aria-label="Programme days"
      >
        <?php foreach ($agenda as $day_index => $day): ?>
          <a
            class="summit-day-link grid justify-center justify-items-center gap-x-1.5 items-center min-h-11 px-2.5
              py-1.5 text-xs font-semibold leading-tight whitespace-nowrap uppercase rounded-sm border
              border-(--summit-line) hover:border-(--summit-ink) hover:bg-(--summit-lilac)
              aria-selected:border-(--summit-ink) aria-selected:bg-(--summit-lilac)
              min-[35.001rem]:grid-cols-[auto_auto] js-component-summit-day-link"
            id="summit-tab-<?= $day_index + 1; ?>"
            href="#summit-day-<?= $day_index + 1; ?>"
          >
            <span>Day <?= $day_index + 1; ?></span>
            <span class="font-normal text-(--summit-muted)"><?= e($day['date']); ?></span>
          </a>
        <?php endforeach; ?>
      </div>
      <span
        class="summit-schedule-word hidden mt-8 font-(family-name:--summit-display)
          text-[length:clamp(3.5rem,7.3vw,9rem)] leading-none tracking-tight uppercase text-white
          rotate-180 [writing-mode:vertical-rl] [-webkit-text-stroke:1px_var(--summit-line)]
          min-[52.001rem]:block"
        aria-hidden="true"
      >Schedule</span>
    </div>

    <div class="summit-days">
      <?php foreach ($agenda as $day_index => $day): ?>
        <?php $day_title = $day_titles[$day['date']] ?? $day['date']; ?>
        <section
          class="summit-day [&:not(:first-child):not([role=tabpanel])]:mt-12 js-component-summit-day"
          id="summit-day-<?= $day_index + 1; ?>"
          aria-labelledby="summit-day-title-<?= $day_index + 1; ?>"
        >
          <header class="summit-day-header flex items-start justify-between gap-3 mb-4 sm:items-end">
            <div>
              <p class="summit-kicker">Day <?= $day_index + 1; ?> · <?= e($day['date']); ?></p>
              <h3
                class="summit-day-title mt-0.5! text-(length:--summit-text-xl) font-bold leading-tight tracking-tight"
                id="summit-day-title-<?= $day_index + 1; ?>"
              >
                <?= e($day_title); ?>
              </h3>
            </div>
            <p class="summit-day-time text-xs whitespace-nowrap text-(--summit-muted)">Malaysia Time</p>
          </header>

          <ol class="summit-sessions relative grid gap-3 [--summit-timeline-width:3rem]
            before:absolute before:inset-y-0 before:left-[calc(var(--summit-timeline-width)/2)]
            before:w-px before:bg-(--summit-line) sm:[--summit-timeline-width:3.25rem]" role="list">
            <?php foreach ($day['sessions'] as $session_index => $session): ?>
              <?php
              $description  = $descriptions[$session['title']] ?? '';
              $start        = DateTimeImmutable::createFromFormat('!H:i', $session['start'], $timezone);
              $end          = DateTimeImmutable::createFromFormat('!H:i', $session['end'], $timezone);
              $start_format = $start->format('i') === '00' ? 'gA' : 'g:iA';
              $is_break     = $session['type'] === 'Break';
              $meta_color   = $is_break ? 'bg-transparent' : $meta_colors[$session_index % count($meta_colors)];
              ?>
              <li class="summit-session relative grid grid-cols-[var(--summit-timeline-width)_minmax(0,1fr)]
                items-start gap-x-1.5 sm:gap-x-3.5">
                <time
                  class="summit-session-start justify-self-center px-0.5 py-0.5 text-xs font-semibold leading-tight
                    tabular-nums whitespace-nowrap bg-white"
                  datetime="<?= e($session['start']); ?>"
                  aria-hidden="true"
                >
                  <?= e($start->format($start_format)); ?>
                </time>
                <article class="summit-session-card rounded-(--summit-radius) border border-(--summit-line)
                  overflow-hidden<?= $is_break ? ' bg-(--summit-paper)' : ''; ?>">
                  <div class="summit-session-copy px-4 py-4">
                    <p class="summit-session-time mb-3! text-xs tabular-nums text-(--summit-muted)">
                      <time class="whitespace-nowrap" datetime="<?= e($session['start']); ?>">
                        <?= e($start->format('g:i A')); ?>
                      </time>
                      <span aria-hidden="true">–</span><span class="sr-only"> to </span>
                      <time class="whitespace-nowrap" datetime="<?= e($session['end']); ?>">
                        <?= e($end->format('g:i A')); ?>
                      </time>
                    </p>
                    <h4 class="summit-session-title font-(family-name:--summit-display) text-base font-normal
                      leading-tight tracking-tight uppercase lg:text-xl xl:text-2xl"><?= e($session['title']); ?></h4>
                    <?php if ($description !== ''): ?>
                      <p class="summit-session-description mt-4! text-sm text-(--summit-muted)">
                        <?= e($description); ?>
                      </p>
                    <?php endif; ?>
                  </div>
                  <dl class="summit-session-meta grid grid-cols-2 divide-x divide-black/15 text-xs font-semibold
                    border-t border-black/15 <?= e($meta_color); ?>">
                    <div>
                      <dt class="sr-only">Format</dt>
                      <dd class="flex items-center gap-2 px-4 py-3">
                        <?php svg('calendar-line'); ?> <?= e($session['type']); ?>
                      </dd>
                    </div>
                    <div>
                      <dt class="sr-only">Room</dt>
                      <dd class="flex items-center gap-2 px-4 py-3">
                        <?php svg('map-pin-2-line'); ?> <?= e($session['room']); ?>
                      </dd>
                    </div>
                  </dl>
                </article>
              </li>
            <?php endforeach; ?>
          </ol>
        </section>
      <?php endforeach; ?>
    </div>
  </div>
</section>
