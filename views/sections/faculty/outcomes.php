<?php

$outcomes = [
  [
    'icon'  => 'dossier-line',
    'title' => 'Plan an ESG report',
    'body'  => 'Compare reporting frameworks and decide what to include in a sustainability report.',
  ],
  [
    'icon'  => 'compasses-2-line',
    'title' => 'Assess material issues',
    'body'  => 'Practise identifying ESG priorities and working with the stakeholders they affect.',
  ],
  [
    'icon'  => 'leaf-line',
    'title' => 'Understand climate disclosures',
    'body'  => 'Explore climate risk, greenhouse gas accounting and reporting requirements in Malaysia.',
  ],
];

$headline = [
  'id'                => 'outcomes-title',
  'title'             => 'ESG skills you can use at work.',
  'eyebrow'           => 'Learning outcomes',
  'description'       => 'Apply reporting frameworks to Malaysian business cases and develop a sustainability '
    . 'report with your group.',
  'description_class' => 'section-description mt-4',
];

?>
<section id="about" class="section scroll-mt-24 border-t border-tone-200 lg:px-6" aria-labelledby="outcomes-title">
  <div class="container grid items-start gap-8 lg:grid-cols-2">
    <header class="section-header">
      <?php section('faculty/_headline', $headline); ?>
      <p id="audience" class="section-audience mt-4 scroll-mt-24 text-base">
        For sustainability, finance, risk and compliance professionals, and teams involved in ESG reporting.
      </p>
    </header>
    <ul class="outcomes-list">
      <?php foreach ($outcomes as $outcome): ?>
        <li class="outcome flex items-start gap-4 py-4 border-t border-tone-200">
          <?php svg($outcome['icon'], 'outcome-icon size-6 shrink-0 color-positive'); ?>
          <div class="outcome-copy">
            <h3 class="outcome-title font-semibold color-strong"><?= e($outcome['title']); ?></h3>
            <p class="outcome-description mt-1 text-sm"><?= e($outcome['body']); ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
