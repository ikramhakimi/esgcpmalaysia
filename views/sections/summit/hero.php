<?php

$programme  = seed('curriculum.programme');
$event      = seed('curriculum.event');
$navigation = seed('summit.navigation', []);
$photo      = seed('summit.photos.group_work');

?>
<header class="summit-masthead" aria-labelledby="summit-title">
  <div class="summit-hero">
    <div class="summit-bar">
      <a class="summit-brand" href="#top" aria-label="<?= e($programme['organiser']); ?> home">
        <?= e($programme['brand']); ?>
      </a>
      <nav class="summit-nav" aria-label="Programme">
        <?php foreach ($navigation as $nav_item): ?>
          <a href="<?= e($nav_item['href']); ?>"><?= e($nav_item['label']); ?></a>
        <?php endforeach; ?>
      </nav>
      <a class="summit-cta" href="#pricing">
        View Passes <span class="summit-cta-icon"><?php svg('arrow-right-line'); ?></span>
      </a>
    </div>

    <div class="summit-poster">
      <img class="summit-cutout" src="<?= e(asset_url($photo['path'])); ?>" alt="">
      <div class="summit-poster-copy">
        <p class="summit-kicker"><?= e($programme['organiser']); ?> · <?= e($event['year']); ?> Intake</p>
        <h1 class="summit-title" id="summit-title">
          <span>ESG Certified</span>
          <span>Professional</span>
          <span>Programme</span>
        </h1>
      </div>
      <span class="summit-sticker summit-sticker-city">
        <?php svg('map-pin-2-line'); ?> <?= e($event['city']); ?>
      </span>
      <span class="summit-sticker summit-sticker-claim"><?= e($programme['hrd_corp']['label']); ?></span>
      <span class="summit-sticker summit-sticker-date"><?= e($event['dates_label']); ?></span>
      <a class="summit-seal" href="#overview" aria-label="Explore the programme">
        <span>Explore</span>
        <?php svg('arrow-right-line'); ?>
      </a>
    </div>
  </div>

  <div class="summit-rail">
    <dl class="summit-tiles">
      <div class="summit-tile summit-tile-date">
        <dt>When?</dt>
        <dd><?= e($event['dates_label']); ?></dd>
      </div>
      <div class="summit-tile summit-tile-venue">
        <dt>Where?</dt>
        <dd><?= e($event['venue']); ?></dd>
      </div>
      <div class="summit-tile summit-tile-audience">
        <dt>For whom?</dt>
        <dd>Business and ESG professionals</dd>
      </div>
    </dl>
    <a class="summit-tile summit-tile-pass" href="#pricing">
      Compare Passes <?php svg('arrow-right-line'); ?>
    </a>
  </div>
</header>
