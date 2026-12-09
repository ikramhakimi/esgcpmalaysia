<?php

$whatsapp_url = 'https://wa.me/60125496238?text=';
$exam_dates   = ['2026-12-19', '2027-03-27', '2027-06-26', '2027-09-25', '2027-12-04'];
$today        = new DateTimeImmutable('today', new DateTimeZone('Asia/Kuala_Lumpur'));

$training_options = [
  [
    'label' => 'Individual',
    'value' => $whatsapp_url . rawurlencode('Hi, I’m interested in joining the next ESGCP training intake as an individual. '
      . 'Could you share the dates, fees, inclusions and registration steps?'),
  ],
  [
    'label' => 'Corporate team',
    'value' => $whatsapp_url . rawurlencode('Hi, I’m interested in the next ESGCP training intake for a corporate team. '
      . 'Could you share group registration options, fees and HRD Corp claim details?'),
  ],
];

$exam_options = [];
$next_exam    = null;
foreach ($exam_dates as $date) {
  $session = new DateTimeImmutable($date, $today->getTimezone());
  if ($session < $today) {
    continue;
  }

  $next_exam  = $next_exam ?? $session;
  $date_label = $session->format('j F Y');
  $exam_options[] = [
    'label' => $date_label,
    'value' => $whatsapp_url . rawurlencode('Hi, could I check availability and how to register for the '
      . $date_label . ' ESGCP examination?'),
  ];
}

$training_button = [
  'label'   => 'Ask About Training',
  'href'    => $whatsapp_url . rawurlencode('Hi, could you share the next ESGCP training intake and how to register?'),
  'color'   => 'primary',
  'icon'    => 'whatsapp-line',
  'js_hook' => 'js-component-faculty-intake-action',
];

$exam_button = [
  'label'   => 'Ask About the Exam',
  'href'    => $whatsapp_url . rawurlencode(
    'Hi, could you share availability and registration details for the ESGCP examination?'
  ),
  'color'   => 'secondary',
  'icon'    => 'arrow-right-line',
  'js_hook' => 'js-component-faculty-intake-action',
];

$headline = [
  'id'          => 'investment-title',
  'title'       => 'Plan your next step.',
  'eyebrow'     => 'Dates, fees and registration',
  'description' => 'Ask the programme team about training registration or a published examination session.',
];

?>
<section id="investment" aria-labelledby="investment-title" class="section scroll-mt-24 bg-tone-50 lg:px-6">
  <div class="container">
    <header class="section-header mb-8">
      <?php section('faculty/_headline', $headline); ?>
    </header>
    <div class="intake-grid grid gap-4 md:grid-cols-2">
      <article id="training-enquiry"
        class="intake-card flex flex-col gap-3 p-5 rounded-xl border border-tone-200 bg-white scroll-mt-24
          sm:p-6 js-component-faculty-intake">
        <header class="intake-card-header flex items-center gap-3">
          <span class="intake-icon grid size-10 place-items-center rounded-lg bg-tone-50 color-strong">
            <?php svg('dossier-line', 'intake-glyph size-5'); ?>
          </span>
          <h3 class="intake-title font-semibold color-strong">Training intake</h3>
        </header>
        <p class="intake-status mt-1 text-xl font-semibold leading-[1.3] color-strong
          md:text-2xl">Next dates to be announced</p>
        <p class="intake-detail text-sm">
          The 23–25 November 2026 intake was RM 4,500. Ask for the next intake’s dates, fees and inclusions.
        </p>
        <p class="intake-claim text-sm">Published as HRD Corp Claimable · Programme no. 10001752441</p>
        <div class="intake-field w-full max-w-xs mt-auto pt-2" data-intake-field hidden>
          <?php component('forms/field', [
            'id'      => 'registration-type',
            'label'   => 'Registration Type',
            'type'    => 'select',
            'options' => $training_options,
          ]); ?>
        </div>
        <div class="intake-action"><?php component('button', $training_button); ?></div>
      </article>

      <article id="examination"
        class="intake-card flex flex-col gap-3 p-5 rounded-xl border border-tone-200 bg-white scroll-mt-24
          sm:p-6 js-component-faculty-intake">
        <header class="intake-card-header flex items-center gap-3">
          <span class="intake-icon grid size-10 place-items-center rounded-lg bg-tone-50 color-strong">
            <?php svg('calendar-line', 'intake-glyph size-5'); ?>
          </span>
          <h3 class="intake-title font-semibold color-strong">ESGCP examination</h3>
        </header>
        <?php if ($next_exam): ?>
          <p class="intake-status mt-1 text-xl font-semibold leading-[1.3] color-strong md:text-2xl">
            <time id="exam-date" datetime="<?= e($next_exam->format('Y-m-d')); ?>">
              <?= e($next_exam->format('j F Y')); ?>
            </time>
          </p>
          <p class="intake-detail text-sm">Next published examination</p>
        <?php else: ?>
          <p class="intake-status mt-1 text-xl font-semibold leading-[1.3] color-strong
            md:text-2xl">Next dates to be announced</p>
          <p class="intake-detail text-sm">Ask the programme team about the next examination session.</p>
        <?php endif; ?>
        <p class="intake-venue text-sm">Nottingham Future Students Centre, Menara Axis, Petaling Jaya</p>
        <?php if ($exam_options): ?>
          <div class="intake-field w-full max-w-xs mt-auto pt-2" data-intake-field hidden>
            <?php component('forms/field', [
              'id'      => 'examination-session',
              'label'   => 'Examination Session',
              'type'    => 'select',
              'options' => $exam_options,
            ]); ?>
          </div>
        <?php endif; ?>
        <div class="intake-action"><?php component('button', $exam_button); ?></div>
      </article>
    </div>
  </div>
</section>
