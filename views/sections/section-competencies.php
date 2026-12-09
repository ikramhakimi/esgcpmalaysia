<?php

$competencies = [
  'Technical competencies'    => [
    'ESG reporting',
    'Carbon management',
    'Sustainability assessment',
    'ESG compliance',
    'Risk management',
  ],
  'Strategic competencies'    => [
    'ESG leadership',
    'Strategic sustainability planning',
    'Stakeholder management',
    'ESG transformation',
  ],
  'Professional competencies' => [
    'Communication skills',
    'Ethical decision-making',
    'Critical thinking',
    'Problem solving',
    'Collaboration and teamwork',
  ],
];

?>
<section id="competencies" aria-labelledby="competencies-title"
  class="section scroll-mt-24 border-b border-tone-200 lg:px-6">
  <div class="container">
    <header class="section-header mb-8">
      <h2 id="competencies-title" class="section-title text-3xl font-semibold leading-tight color-strong md:text-4xl">
        Core ESG competencies
      </h2>
    </header>
    <div class="competencies grid gap-5 md:grid-cols-3">
      <?php foreach ($competencies as $title => $skills): ?>
        <?php component('card', [
          'title'   => $title,
          'content' => static function () use ($skills): void {
            ?>
            <ul class="competency-skills grid gap-2 pl-5 text-sm list-disc">
              <?php foreach ($skills as $skill): ?>
                <li class="competency-skill"><?= e($skill); ?></li>
              <?php endforeach; ?>
            </ul>
            <?php
          },
        ]); ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
