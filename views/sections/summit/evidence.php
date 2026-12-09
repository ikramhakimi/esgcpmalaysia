<?php

$agenda        = seed('curriculum.agenda', []);
$trainers      = seed('curriculum.trainers', []);
$photos        = seed('summit.photos');
$gallery       = ['foundations', 'group_work', 'workshop'];
$session_count = 0;

foreach ($agenda as $day) {
  foreach ($day['sessions'] as $session) {
    if ($session['type'] !== 'Break') {
      $session_count++;
    }
  }
}

$stats = [
  ['value' => count($agenda),    'label' => 'Days of training'],
  ['value' => $session_count,    'label' => 'Scheduled sessions'],
  ['value' => count($trainers),  'label' => 'Trainers and speakers'],
];

?>
<section class="summit-section summit-evidence" aria-labelledby="evidence-heading">
  <header class="summit-section-heading summit-section-heading-center summit-wrap">
    <span class="summit-label summit-label-blue">Programme at a glance</span>
    <h2 class="summit-heading" id="evidence-heading">Learn with ESG practitioners</h2>
  </header>
  <div class="summit-gallery">
    <?php foreach ($gallery as $photo_key): ?>
      <img
        src="<?= e(asset_url($photos[$photo_key]['path'])); ?>"
        alt="<?= e($photos[$photo_key]['alt']); ?>"
        loading="lazy"
      >
    <?php endforeach; ?>
  </div>
  <dl class="summit-wrap summit-stats">
    <?php foreach ($stats as $stat): ?>
      <div class="summit-stat">
        <dt><?= e($stat['label']); ?></dt>
        <dd><?= e($stat['value']); ?></dd>
      </div>
    <?php endforeach; ?>
  </dl>
</section>
