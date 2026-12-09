<?php

$past_intake_speakers = [
  [
    'name'     => 'Ioannes Tang Yu Hoe',
    'role'     => 'Trainer',
    'portrait' => 'assets/images/home/ioannes-tang.webp',
  ],
  [
    'name'     => 'Wendy Gan Siew Wei',
    'role'     => 'Trainer',
    'portrait' => 'assets/images/home/wendy-gan.webp',
  ],
  [
    'name'     => 'Kelsey Chen',
    'role'     => 'Invited speaker',
    'portrait' => 'assets/images/home/kelsey-chen.webp',
  ],
];

$headline = [
  'id'      => 'trainers-title',
  'title'   => 'Trainers and invited speaker',
  'eyebrow' => 'November 2026 intake',
  'variant' => 'inverse',
];

?>
<section id="trainers" aria-labelledby="trainers-title" class="section scroll-mt-24 bg-tone-950 lg:px-6">
  <div class="container">
    <header class="section-header">
      <?php section('faculty/_headline', $headline); ?>
    </header>
    <ul class="past-intake-speakers grid gap-3 mt-5 lg:grid-cols-3">
      <?php foreach ($past_intake_speakers as $speaker): ?>
        <li class="past-intake-speaker flex items-center gap-4 min-w-0 p-5 rounded-xl border border-tone-200 bg-white">
          <?php component('thumbnail', [
            'type'  => 'avatar',
            'size'  => '64',
            'src'   => $speaker['portrait'],
            'class' => 'shrink-0',
          ]); ?>
          <div class="past-intake-copy min-w-0">
            <p class="past-intake-name font-semibold text-pretty color-strong"><?= e($speaker['name']); ?></p>
            <p class="past-intake-role mt-1 text-sm color-muted"><?= e($speaker['role']); ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
