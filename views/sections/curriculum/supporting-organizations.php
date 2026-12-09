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
<section class="section supporting-organizations" aria-labelledby="supporting-organizations-heading">
  <div class="section-container w-full max-w-5xl mx-auto px-6">
    <div class="section-header text-center">
      <p class="section-label text-base color-muted">Supporting organizations</p>
      <h2
        id="supporting-organizations-heading"
        class="section-title mt-2 font-semibold text-2xl text-balance color-strong md:text-3xl"
      >
        Supported by industry and professional bodies
      </h2>
      <p class="section-description max-w-md mx-auto mt-3 text-base color-default">
        Our supporting organizations help build ESG expertise and promote the ESGCP exam.
      </p>
    </div>
    <ul class="organization-logos flex flex-wrap justify-center mt-8 gap-1" role="list">
      <?php foreach ($logo_sprite['backgroundPositions'] as $logo_id => $position): ?>
        <?php
        // Sprite positions are CSS offsets. The viewBox uses positive crop coordinates.
        [$offset_x, $offset_y] = sscanf($position, '%dpx %dpx');
        $view_box = sprintf('%d %d %d %d', -$offset_x, -$offset_y, $cell_width, $cell_height);
        ?>
        <li class="organization-logo w-1/2 max-w-40 p-5 bg-white rounded-lg">
          <svg
            class="organization-logo-image w-full h-auto overflow-hidden"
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
