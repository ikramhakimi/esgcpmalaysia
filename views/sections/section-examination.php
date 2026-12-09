<?php

$exam_specs = [
  ['value' => '60', 'label' => 'Multiple-choice questions'],
  ['value' => '90', 'label' => 'Minutes to complete'],
  ['value' => '70%', 'label' => 'Passing score'],
];
$exam_dates = ['2026-12-19', '2027-03-27', '2027-06-26', '2027-09-25', '2027-12-04'];
$next_exam  = new DateTimeImmutable($exam_dates[0]);
$date_items = [];
foreach ($exam_dates as $date) {
  $date_items[$date] = ['label' => (new DateTimeImmutable($date))->format('d M Y')];
}

?>
<section id="examination" aria-labelledby="examination-title" class="section scroll-mt-24 bg-tone-950 lg:px-6">
  <div class="container grid items-start gap-10 lg:grid-cols-2">
    <div class="section-copy color-invert-default">
      <p class="section-label text-xs font-semibold tracking-wide uppercase">The ESGCP examination</p>
      <h2 id="examination-title" class="section-title mt-3 text-3xl font-semibold leading-tight color-invert-strong
        md:text-4xl">
        Your next step towards professional certification.
      </h2>
      <p class="section-description max-w-md mt-4">
        Demonstrate your ESG knowledge through the ESG Certified Professional examination.
        Certification is awarded upon passing.
      </p>
      <p class="section-description max-w-md mt-3">
        The syllabus draws on public materials from Bursa Malaysia, with an emphasis on Malaysian ESG reporting and
        compliance. It also covers public guidance from the Task Force on Climate-Related Financial Disclosures (TCFD),
        the Science Based Targets initiative (SBTi) and the International Sustainability Standards Board (ISSB).
      </p>
      <dl class="exam-specs grid grid-cols-3 gap-3 my-6">
        <?php foreach ($exam_specs as $spec): ?>
          <div class="exam-spec flex flex-col gap-1">
            <dt class="exam-spec-label text-xs"><?= e($spec['label']); ?></dt>
            <dd class="exam-spec-value text-xl font-semibold leading-[1.3] color-invert-strong
              md:text-2xl"><?= e($spec['value']); ?></dd>
          </div>
        <?php endforeach; ?>
      </dl>
      <p class="exam-note flex items-center gap-2 mb-4 text-sm">
        <?php svg('dossier-line', 'exam-icon size-5 shrink-0'); ?>
        In-person, computer-based · English &amp; Malay
      </p>
      <a href="https://esgcpmalaysia.com/examination-handbook" target="_blank" rel="noopener"
        class="exam-link text-sm font-medium text-white underline underline-offset-4">
        Explore the examination handbook
      </a>
    </div>
    <div class="schedule grid gap-5 min-w-0 p-4 rounded-xl bg-white sm:p-6">
      <div class="schedule-heading flex flex-wrap items-center justify-between gap-3">
        <h3 class="schedule-title text-xl font-semibold leading-[1.3] color-strong
          md:text-2xl">Plan your next step.</h3>
        <?php component('badge', ['label' => 'Exam schedule', 'tone' => 'positive']); ?>
      </div>
      <div class="schedule-current py-4 border-t border-b border-tone-200" aria-live="polite">
        <p class="schedule-exam font-semibold color-strong">ESGCP Examination</p>
        <time id="exam-date" datetime="<?= e($exam_dates[0]); ?>" class="schedule-date text-sm">
          <?= e($next_exam->format('l, j F Y')); ?>
        </time>
      </div>
      <p class="schedule-location flex items-start gap-2 text-sm">
        <?php svg('map-pin-2-line', 'schedule-icon size-5 shrink-0 color-positive'); ?>
        <span>Published venue: Nottingham Future Students Centre, Menara Axis, Petaling Jaya.<br>
          Confirm your session venue with the organiser.</span>
      </p>
      <div class="schedule-options min-w-0 js-component-home-dates">
        <p class="schedule-label mb-2 text-sm font-medium color-strong">Explore published exam dates</p>
        <?php component('tabs', [
          'id'      => 'exam-dates',
          'label'   => 'Published exam dates',
          'items'   => $date_items,
          'active'  => $exam_dates[0],
          'mode'    => 'controls',
          'variant' => 'pill',
          'size'    => 'small',
        ]); ?>
      </div>
      <?php component('button', [
        'label'         => 'Enquire About an Examination',
        'href'          => 'https://wa.me/60125496238',
        'color'         => 'primary',
        'aria_controls' => 'enquiry-dialog',
        'js_hook'       => 'js-component-modal-open',
      ]); ?>
      <p class="schedule-note text-xs color-muted">Published dates are subject to change.</p>
    </div>
  </div>
</section>
