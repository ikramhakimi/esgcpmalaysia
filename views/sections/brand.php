<?php $brand_tile_size = $brand_tile_size ?? 'size-2.5'; ?>
<a href="#home" aria-label="ESGCP Malaysia home" class="brand inline-flex items-center gap-2 color-strong">
  <span aria-hidden="true" class="brand-mark grid shrink-0 grid-cols-2 gap-0.5">
    <span></span>
    <span class="brand-tile <?= e($brand_tile_size); ?> bg-blue-500"></span>
    <span class="brand-tile <?= e($brand_tile_size); ?> bg-emerald-600"></span>
    <span class="brand-tile <?= e($brand_tile_size); ?> bg-amber-600"></span>
  </span>
  <span class="brand-wordmark">
    <span class="brand-name block text-xl font-semibold leading-tight md:text-2xl">ESGCP<sup>®</sup></span>
    <span class="brand-caption block text-xs color-muted">ESG CERTIFIED PROFESSIONAL</span>
  </span>
</a>
