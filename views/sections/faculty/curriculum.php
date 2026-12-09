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

$stage_media = [
  'foundations' => [
    'src'    => 'assets/images/home/faculty-foundations.webp',
    'alt'    => 'A speaker presents to attendees at an ESGCP event',
    'width'  => 1240,
    'height' => 930,
  ],
  'workshop'    => [
    'src'    => 'assets/images/home/faculty-workshop.webp',
    'alt'    => 'Panellists discuss ESG at a programme event',
    'width'  => 1080,
    'height' => 607,
  ],
  'beyond'      => [
    'src'    => 'assets/images/home/faculty-group-work.webp',
    'alt'    => 'Attendees talk in small groups at an ESGCP event',
    'width'  => 1200,
    'height' => 900,
  ],
];

$headline = [
  'id'                => 'programme-title',
  'title'             => 'From learning the frameworks to writing a report.',
  'eyebrow'           => 'Your learning journey',
  'description'       => 'Apply ESG frameworks to Malaysian business cases. Build skills for a career in '
    . 'sustainability and connect with peers and ESG professionals.',
  'description_class' => 'section-description max-w-2xl mt-3',
];

?>
<section id="programme" aria-labelledby="programme-title" class="section scroll-mt-24 bg-tone-50 lg:px-6">
  <div class="container">
    <header class="section-header max-w-3xl mb-8">
      <?php section('faculty/_headline', $headline); ?>
    </header>
    <div class="programme-curriculum grid gap-12">
      <?php foreach ($stages as $key => $stage): ?>
        <?php
        $media = $stage_media[$key];
        $image_on_left = $key === 'workshop';
        ?>
        <article class="programme-stage grid items-center gap-6 py-6 border-t border-tone-200 lg:grid-cols-2 lg:gap-12"
          aria-labelledby="stage-<?= e($key); ?>-title">
          <div class="programme-stage-copy lg:row-start-1 <?= $image_on_left ? 'lg:col-start-2' : 'lg:col-start-1'; ?>">
            <p class="programme-stage-label text-xs font-semibold tracking-wide uppercase color-positive">
              <?= e($stage['label']); ?>
            </p>
            <h3 id="stage-<?= e($key); ?>-title"
              class="programme-stage-name mt-2 text-xl font-semibold leading-[1.3] text-balance color-strong
                md:text-2xl">
              <?= e($stage['name']); ?>
            </h3>
            <p class="programme-stage-summary mt-1 text-sm color-muted"><?= e($stage['summary']); ?></p>
            <p class="programme-stage-title mt-4 font-semibold color-strong"><?= e($stage['title']); ?></p>
            <p class="programme-description mt-2 text-sm"><?= e($stage['description']); ?></p>
            <ul class="programme-topics grid gap-2 gap-x-6 my-4 pl-5 text-sm list-disc md:grid-cols-2">
              <?php foreach ($stage['topics'] as $topic): ?>
                <li><?= e($topic); ?></li>
              <?php endforeach; ?>
            </ul>
            <ul class="programme-tags flex flex-wrap gap-2">
              <?php foreach ($stage['tags'] as $tag): ?>
                <li class="programme-tag px-3 py-2 text-xs font-medium rounded-full bg-emerald-50 color-positive">
                  <?= e($tag); ?>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
          <img
            class="programme-stage-image w-full aspect-5/3 rounded-xl border-overlay object-cover
              lg:row-start-1 <?= $image_on_left ? 'lg:col-start-1' : 'lg:col-start-2'; ?>"
            src="<?= e(asset_url($media['src'])); ?>"
            alt="<?= e($media['alt']); ?>"
            width="<?= e($media['width']); ?>" height="<?= e($media['height']); ?>" loading="lazy"
          >
        </article>
      <?php endforeach; ?>
    </div>
    <div class="section-actions flex flex-wrap items-center justify-between gap-4 mt-5 text-sm">
      <a class="link" href="https://esgcpmalaysia.com/launching-symposium">Photos from the ESGCP event gallery</a>
      <a class="link font-medium" href="https://esgcpmalaysia.com/3-days-programme" target="_blank" rel="noopener">
        View the full module outline
      </a>
    </div>
  </div>
</section>
