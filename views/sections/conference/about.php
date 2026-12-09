<?php

$about_programme = seed('curriculum.programme', []);
$about_agenda    = seed('curriculum.agenda', []);
$about_exam      = seed('curriculum.exam', []);

// Facts are counted from the seed so they stay in step with the agenda and exam content.
$about_sessions = 0;
foreach ($about_agenda as $about_day) {
  foreach ($about_day['sessions'] as $about_session) {
    $about_sessions += $about_session['type'] === 'Break' ? 0 : 1;
  }
}

$about_stats = [
  ['value' => count($about_agenda),             'label' => 'Days in Kuala Lumpur'],
  ['value' => $about_sessions,                  'label' => 'Modules and workshops'],
  ['value' => count($about_exam['modules']),    'label' => 'Exam topics'],
  ['value' => $about_exam['facts'][0]['value'], 'label' => 'Exam questions'],
];

?>
<section class="about py-20 bg-tone-100 md:py-30" aria-labelledby="about-heading">
  <div class="section-container w-full max-w-6xl mx-auto px-6">
    <div class="about-body grid gap-6 md:grid-cols-[1fr_2fr] md:gap-16">
      <h2 id="about-heading" class="section-label font-sans font-medium text-sm text-violet-700">
        About the programme
      </h2>
      <p class="about-statement font-display font-semibold text-2xl leading-tight color-strong md:text-4xl">
        <?= e($about_programme['summary']); ?>
        <?= e(seed('curriculum.outcomes.description')); ?>
      </p>
    </div>
    <dl class="about-stats grid grid-cols-2 gap-x-6 gap-y-10 mt-16 pt-10 border-t border-tone-300 md:grid-cols-4 md:mt-24">
      <?php foreach ($about_stats as $about_stat): ?>
        <div class="about-stat flex flex-col">
          <dt class="about-stat-label order-last mt-2 text-sm color-muted"><?= e($about_stat['label']); ?></dt>
          <dd class="about-stat-value font-display font-semibold text-5xl color-strong md:text-6xl">
            <?= e($about_stat['value']); ?>
          </dd>
        </div>
      <?php endforeach; ?>
    </dl>
  </div>
</section>
