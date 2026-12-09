<?php

$organizations = seed('curriculum.organizations', []);
$sprite        = json_decode(
  file_get_contents(__DIR__ . '/../../../assets/images/logos-sprite.json'),
  true,
  512,
  JSON_THROW_ON_ERROR,
);
$logo_offsets = array_intersect_key($sprite['backgroundPositions'], $organizations);
$logo_bands   = array_chunk($logo_offsets, 10, true);
$logo_src     = asset_url('assets/images/' . $sprite['image']);
$cell_width   = $sprite['cellSize']['width'];
$cell_height  = $sprite['cellSize']['height'];

?>
<section class="summit-section summit-wrap summit-supporters" aria-labelledby="supporters-heading">
  <header class="summit-section-heading">
    <span class="summit-label summit-label-blue">Supporting organizations</span>
    <h2 class="summit-heading" id="supporters-heading">Supported by industry and professional bodies</h2>
  </header>
  <div class="summit-logo-bands">
    <?php foreach ($logo_bands as $band_index => $logos): ?>
      <ul class="summit-logo-band" data-color="<?= $band_index % 3; ?>" role="list">
        <?php foreach ($logos as $logo_id => $offset): ?>
          <?php
          [$x, $y]  = sscanf($offset, '%dpx %dpx');
          $view_box = sprintf('%d %d %d %d', -$x, -$y, $cell_width, $cell_height);
          ?>
          <li class="summit-logo">
            <svg
              viewBox="<?= e($view_box); ?>"
              role="img"
              aria-label="<?= e($organizations[$logo_id]); ?>"
            >
              <image
                href="<?= e($logo_src); ?>"
                width="<?= e($sprite['backgroundSize']['width']); ?>"
                height="<?= e($sprite['backgroundSize']['height']); ?>"
              ></image>
            </svg>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endforeach; ?>
  </div>
</section>
