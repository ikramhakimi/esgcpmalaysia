<?php

$partners = [
  [
    'role' => 'Programme organiser',
    'name' => 'AEC',
    'full' => 'Allied Environmental Consultants (Malaysia) Sdn Bhd',
  ],
  [
    'role' => 'Academic collaborator',
    'name' => 'University of Nottingham',
    'full' => '',
  ],
  [
    'role' => 'Supporting organisation',
    'name' => 'CHKLC',
    'full' => 'Chamber of Hong Kong Listed Companies',
  ],
];

$headline = [
  'id'      => 'partners-title',
  'title'   => 'Programme organisations',
  'variant' => 'screen-reader',
];

?>
<section class="section-partners py-6 border-b border-tone-200 bg-tone-50 lg:px-6"
  aria-labelledby="partners-title">
  <?php section('faculty/_headline', $headline); ?>
  <ul class="container grid gap-4 md:grid-cols-3">
    <?php foreach ($partners as $partner): ?>
      <li class="partner">
        <p class="partner-role text-xs font-medium color-muted"><?= e($partner['role']); ?></p>
        <p class="partner-name mt-1 font-semibold color-strong"><?= e($partner['name']); ?></p>
        <?php if ($partner['full'] !== ''): ?>
          <p class="partner-description text-xs"><?= e($partner['full']); ?></p>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
</section>
