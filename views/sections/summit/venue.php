<?php

$event = seed('curriculum.event');

$map_src    = 'https://maps.google.com/maps?output=embed&z=16&q=' . rawurlencode($event['venue_full']);
$directions = [
  'label' => 'Get Directions',
  'href'  => $event['directions'],
  'color' => 'default',
  'icon'  => 'arrow-right-up-line',
];

?>
<section class="summit-wrap summit-venue" id="venue" aria-labelledby="venue-heading">
  <h2 class="summit-venue-heading" id="venue-heading">Directions</h2>
  <div class="summit-venue-layout">
    <iframe
      class="summit-map"
      title="Map of <?= e($event['venue_full']); ?>"
      src="<?= e($map_src); ?>"
      loading="lazy"
    ></iframe>
    <div class="summit-venue-details">
      <div>
        <p class="summit-kicker">Programme venue</p>
        <h3><?= e($event['venue_full']); ?></h3>
        <address><?= e($event['address']); ?></address>
      </div>
      <ul class="summit-venue-notes" role="list">
        <?php foreach ($event['venue_notes'] as $note): ?>
          <li><?= e($note); ?></li>
        <?php endforeach; ?>
      </ul>
      <?php component('button', $directions); ?>
    </div>
  </div>
</section>
