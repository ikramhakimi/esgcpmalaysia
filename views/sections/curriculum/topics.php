<?php

// Topic tags scattered around the headline, each tied to the bottom centre by a line.
// assets/js/topic-tags.js eases tags toward the cursor and redraws the lines.
// `x` / `y` are the tag centre as a percentage of the stage. `mobile` => false hides the tag below md
// so tags stay clear of the headline on small screens.
$topic_labels   = seed('curriculum.topics', []);
$topic_tag_base = 'px-2.5 py-1 text-sm font-medium whitespace-nowrap rounded-md';
$topic_tags     = [
  ['label' => $topic_labels['climate-risk'],       'x' => 14, 'y' => 10, 'mobile' => true,  'class' => 'bg-amber-400 color-strong'],
  ['label' => $topic_labels['nsrf'],               'x' => 82, 'y' => 18, 'mobile' => true,  'class' => 'bg-green-600 color-invert-strong'],
  ['label' => $topic_labels['governance'],         'x' => 16, 'y' => 56, 'mobile' => false, 'class' => 'bg-green-600 color-invert-strong'],
  ['label' => $topic_labels['ghg-accounting'],     'x' => 80, 'y' => 52, 'mobile' => false, 'class' => 'bg-blue-500 color-invert-strong'],
  ['label' => $topic_labels['ifrs-s1-s2'],         'x' => 88, 'y' => 66, 'mobile' => true,  'class' => 'bg-amber-400 color-strong'],
  ['label' => $topic_labels['materiality'],        'x' => 47, 'y' => 78, 'mobile' => true,  'class' => 'bg-orange-600 color-invert-strong'],
  ['label' => $topic_labels['gri'],                'x' => 12, 'y' => 88, 'mobile' => true,  'class' => 'bg-blue-500 color-invert-strong'],
  ['label' => $topic_labels['bursa-srg'],          'x' => 84, 'y' => 92, 'mobile' => false, 'class' => 'bg-violet-700 color-invert-strong'],
];

?>
<section class="topics pt-30 md:pt-40" aria-labelledby="topics-heading">
  <div class="topics-stage relative h-144 overflow-hidden md:h-176 js-topic-tags">
    <svg class="topics-lines absolute inset-0 size-full stroke-tone-300" aria-hidden="true" focusable="false">
      <?php foreach ($topic_tags as $topic_tag): ?>
        <line
          class="topics-line <?= $topic_tag['mobile'] ? '' : 'hidden md:inline'; ?> js-topic-line"
          x1="<?= e($topic_tag['x']); ?>%"
          y1="<?= e($topic_tag['y']); ?>%"
          x2="50%"
          y2="100%"
          stroke-width="1"
        />
      <?php endforeach; ?>
    </svg>
    <div class="topics-header absolute inset-x-0 top-1/2 z-10 px-6 text-center -translate-y-1/2">
      <a
        href="<?= e(seed('curriculum.links.speakers')); ?>"
        class="topics-link inline-flex items-center gap-1.5 text-sm font-medium text-violet-700
          hover:text-violet-800"
      >
        <?php svg('chat-history-line', 'size-4 shrink-0'); ?>
        <span>Meet the Trainers</span>
        <?php svg('arrow-right-s-line', 'size-4 shrink-0'); ?>
      </a>
      <h2 id="topics-heading" class="topics-title max-w-md mx-auto mt-3 font-display font-semibold text-5xl color-strong md:text-6xl">
        Topics that shape ESG reporting
      </h2>
    </div>
    <ul class="topics-list" aria-label="Programme topics">
      <?php foreach ($topic_tags as $topic_tag): ?>
        <li
          class="topic-tag absolute <?= $topic_tag['mobile'] ? 'block' : 'hidden md:block'; ?>
            <?= $topic_tag_base; ?> <?= e($topic_tag['class']); ?> -translate-1/2
            js-topic-tag"
          style="left: <?= e($topic_tag['x']); ?>%; top: <?= e($topic_tag['y']); ?>%;"
        >
          <?= e($topic_tag['label']); ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
