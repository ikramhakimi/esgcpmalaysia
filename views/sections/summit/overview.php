<?php

$summary = seed('curriculum.programme.summary');
$title   = seed('curriculum.outcomes.title');
$intro   = seed('summit.intro');
$photos  = seed('summit.photos');

?>
<section class="summit-section summit-wrap summit-overview" id="overview" aria-labelledby="overview-heading">
  <div class="summit-overview-copy">
    <div class="summit-overview-intro">
      <p><?= e($summary); ?></p>
      <p><?= e($intro); ?></p>
      <a class="summit-text-link" href="#schedule">
        Explore the Schedule <span><?php svg('arrow-right-line'); ?></span>
      </a>
    </div>
    <div class="summit-overview-title">
      <img
        src="<?= e(asset_url($photos['foundations']['path'])); ?>"
        alt="<?= e($photos['foundations']['alt']); ?>"
        width="1240" height="930" loading="lazy"
      >
      <span class="summit-label summit-label-blue">Practitioner-led</span>
      <h2 class="summit-heading" id="overview-heading"><?= e($title); ?></h2>
    </div>
  </div>
  <img
    class="summit-overview-image"
    src="<?= e(asset_url($photos['group_work']['path'])); ?>"
    alt="<?= e($photos['group_work']['alt']); ?>"
    width="1200" height="900" loading="lazy"
  >
</section>
