<?php

$trainers = seed('curriculum.trainers', []);

?>
<section class="summit-section summit-wrap summit-trainers" id="trainers" aria-labelledby="trainers-heading">
  <header class="summit-section-heading">
    <span class="summit-label summit-label-peach">ESGCP Faculty</span>
    <h2 class="summit-heading" id="trainers-heading">Meet the people behind the programme</h2>
  </header>
  <ul class="summit-trainer-grid" role="list">
    <?php foreach ($trainers as $trainer): ?>
      <li class="summit-trainer">
        <img src="<?= e(asset_url($trainer['portrait'])); ?>" alt="" width="512" height="512" loading="lazy">
        <div class="summit-trainer-caption">
          <h3><?= e($trainer['name']); ?></h3>
          <p><?= e($trainer['role']); ?> · <?= e($trainer['company']); ?></p>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
</section>
