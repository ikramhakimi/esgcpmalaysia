<?php

$stages = [
  'foundations' => [
    'label'       => 'Days 1–2',
    'name'        => 'Build your foundations',
    'summary'     => 'Understand the ESG landscape',
    'title'       => 'Understand the bigger picture.',
    'description' => 'Explore ESG disclosure and reporting foundations, with international standards interpreted '
      . 'through a Malaysian business lens.',
    'topics'      => [
      'ESG in the Malaysian business context',
      'Regulatory & reporting frameworks',
      'Governance & board accountability',
      'Materiality & stakeholder engagement',
      'Climate risk & GHG accounting',
      'Social and governance considerations',
    ],
    'tags'        => ['IFRS S1 & S2', 'GRI', 'BURSA SRG', 'NSRF'],
  ],
  'workshop'    => [
    'label'       => 'Day 3',
    'name'        => 'Put it into practice',
    'summary'     => 'Case studies & report planning',
    'title'       => 'Make the frameworks tangible.',
    'description' => 'Bring your learning into case study workshops and sustainability report planning. '
      . 'Work through how ESG information can be organised and applied.',
    'topics'      => [
      'Case study workshops',
      'Sustainability report planning',
      'Framework comparison',
      'Sectoral examples',
    ],
    'tags'        => ['Practical application', 'Collaborative learning'],
  ],
  'beyond'      => [
    'label'       => 'Beyond the classroom',
    'name'        => 'Keep the learning going',
    'summary'     => 'Collaborate on a sustainability report',
    'title'       => 'Turn learning into a report.',
    'description' => 'Group work continues after the three-day training. Participants collaborate to prepare '
      . 'a sustainability report, building on the foundations and planning covered during the programme.',
    'topics'      => [
      'Continue working with your group',
      'Develop your reporting approach',
      'Apply programme frameworks',
      'Prepare a sustainability report',
    ],
    'tags'        => ['Post-training group work', 'Sustainability report'],
  ],
];

$tabs = [];
foreach ($stages as $key => $stage) {
  $tabs[$key] = [
    'label'   => $stage['label'],
    'content' => static function () use ($stage): void {
      ?>
      <div class="programme-stage p-5">
        <h3 class="programme-stage-name text-xl font-semibold leading-[1.3] color-strong
          md:text-2xl"><?= e($stage['name']); ?></h3>
        <p class="programme-stage-summary mt-1 text-sm color-muted"><?= e($stage['summary']); ?></p>
        <h4 class="programme-stage-title mt-5 font-semibold color-strong"><?= e($stage['title']); ?></h4>
        <p class="programme-description max-w-2xl mt-2 text-sm"><?= e($stage['description']); ?></p>
        <ul class="programme-topics grid gap-3 my-5 pl-5 text-sm list-disc md:grid-cols-2">
          <?php foreach ($stage['topics'] as $topic): ?>
            <li><?= e($topic); ?></li>
          <?php endforeach; ?>
        </ul>
        <ul class="programme-tags flex flex-wrap gap-2 pt-4 border-t border-tone-200">
          <?php foreach ($stage['tags'] as $tag): ?>
            <li><?php component('badge', ['label' => $tag, 'tone' => 'positive']); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php
    },
  ];
}

?>
<section id="programme" aria-labelledby="programme-title" class="section scroll-mt-24 bg-tone-50 lg:px-6">
  <div class="container">
    <header class="section-header mb-8">
      <p class="section-label text-xs font-semibold tracking-wide uppercase color-positive">Your learning journey</p>
      <h2 id="programme-title" class="section-title mt-3 text-3xl font-semibold leading-tight color-strong md:text-4xl">
        From ESG foundations to practical application.
      </h2>
      <p class="section-description max-w-2xl mt-3">
        Apply ESG frameworks to Malaysian business cases. Build skills for a career in sustainability and connect
        with peers and ESG professionals.
      </p>
    </header>
    <div class="programme-curriculum p-4 rounded-xl border border-tone-200 bg-white">
      <?php component('tabs', [
        'id'    => 'programme-stages',
        'label' => 'Learning stages',
        'items' => $tabs,
      ]); ?>
    </div>
    <div class="section-actions flex flex-wrap items-center justify-between gap-4 mt-5 text-sm">
      <p class="section-note flex items-center gap-2">
        <?php svg('dossier-line', 'section-icon size-5 color-positive'); ?>
        Designed for real-world ESG application.
      </p>
      <a class="link font-medium" href="https://esgcpmalaysia.com/3-days-programme" target="_blank" rel="noopener">
        View the full module outline
      </a>
    </div>
  </div>
</section>
