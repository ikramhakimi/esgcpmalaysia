<?php

$logo_sprite = json_decode(
  file_get_contents(__DIR__ . '/../../../assets/images/logos-sprite.json'),
  true,
  512,
  JSON_THROW_ON_ERROR,
);
$sprite_url   = asset_url('assets/images/' . $logo_sprite['image']);
$sheet_width  = $logo_sprite['backgroundSize']['width'];
$sheet_height = $logo_sprite['backgroundSize']['height'];
$cell_width   = $logo_sprite['cellSize']['width'];
$cell_height  = $logo_sprite['cellSize']['height'];

$organization_names = seed('curriculum.organizations', []);

?>
<section class="partners py-20 md:py-30" aria-labelledby="partners-heading">
  <div class="section-container w-full max-w-6xl mx-auto px-6">
    <div class="section-header flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
      <h2 id="partners-heading" class="section-title font-semibold text-4xl color-strong md:text-5xl">
        Supported by industry
        <span class="block">and <span class="text-violet-700">professional bodies</span></span>
      </h2>
      <a href="<?= e(seed('curriculum.links.enquiry')); ?>" class="button button-medium button-secondary button-pill shrink-0">
        Become a Partner
      </a>
    </div>
    <p class="partners-label mt-10 text-xs font-medium uppercase color-muted">Supporting organizations</p>
    <ul class="partners-logos grid grid-cols-2 gap-1 mt-3 sm:grid-cols-3 md:grid-cols-5 lg:grid-cols-6" role="list">
      <?php foreach ($logo_sprite['backgroundPositions'] as $logo_id => $position): ?>
        <?php
        // Sprite positions are CSS offsets. The viewBox uses positive crop coordinates.
        [$offset_x, $offset_y] = sscanf($position, '%dpx %dpx');
        $view_box = sprintf('%d %d %d %d', -$offset_x, -$offset_y, $cell_width, $cell_height);
        ?>
        <li class="partners-logo flex-center p-5 rounded-md bg-white">
          <svg
            class="partners-logo-image w-full max-w-32 h-auto overflow-hidden"
            width="<?= $cell_width; ?>"
            height="<?= $cell_height; ?>"
            viewBox="<?= $view_box; ?>"
            role="img"
            aria-label="<?= e($organization_names[$logo_id] ?? $logo_id); ?>"
          >
            <image href="<?= e($sprite_url); ?>" width="<?= $sheet_width; ?>" height="<?= $sheet_height; ?>"></image>
          </svg>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
