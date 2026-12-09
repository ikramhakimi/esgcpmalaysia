<?php

$exam      = seed('curriculum.exam');
$resources = seed('summit.resources', []);
$handbook  = seed('curriculum.links.handbook');

?>
<section class="summit-section summit-wrap summit-resources" id="exam" aria-labelledby="exam-heading">
  <header class="summit-section-heading summit-section-heading-center">
    <span class="summit-label summit-label-lilac">Exam on day three</span>
    <h2 class="summit-heading" id="exam-heading"><?= e($exam['title']); ?></h2>
  </header>
  <div class="summit-resource-grid">
    <?php foreach ($resources as $resource): ?>
      <a class="summit-resource" href="<?= e($resource['href']); ?>">
        <?php svg($resource['icon']); ?>
        <h3><?= e($resource['title']); ?></h3>
        <p><?= e($resource['description']); ?></p>
      </a>
    <?php endforeach; ?>
  </div>
  <div class="summit-exam" id="exam-details">
    <p><?= e($exam['description']); ?></p>
    <p><?= e($exam['format']); ?></p>
    <dl class="summit-exam-facts">
      <?php foreach ($exam['facts'] as $fact): ?>
        <div>
          <dt><?= e($fact['label']); ?></dt>
          <dd><?= e($fact['value']); ?></dd>
        </div>
      <?php endforeach; ?>
    </dl>
    <a class="summit-cta" href="<?= e($handbook); ?>">
      Exam Handbook <span class="summit-cta-icon"><?php svg('arrow-right-line'); ?></span>
    </a>
  </div>
</section>
