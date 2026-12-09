<?php

$audiences = [
  ['icon' => 'dossier-line', 'label' => 'Business leaders & executives'],
  ['icon' => 'leaf-line', 'label' => 'ESG & sustainability professionals'],
  ['icon' => 'user-line', 'label' => 'Consultants & corporate teams'],
  ['icon' => 'dashboard-line', 'label' => 'Finance & investment professionals'],
  ['icon' => 'compasses-2-line', 'label' => 'Property & construction professionals',
    'detail' => 'Developers, contractors, engineers and architects'],
  ['icon' => 'stack-line', 'label' => 'Academics, students & graduates',
    'detail' => 'Including researchers and those starting an ESG career'],
  ['icon' => 'user-line', 'label' => 'Human resources professionals'],
  ['icon' => 'shield-check-line', 'label' => 'Compliance & risk officers'],
  ['icon' => 'dossier-line', 'label' => 'Government officers'],
];

?>
<section id="audience" aria-labelledby="audience-title" class="section scroll-mt-24 lg:px-6">
  <div class="container grid items-start gap-8 lg:grid-cols-2">
    <header class="section-header">
      <p class="section-label text-xs font-semibold tracking-wide uppercase color-positive">Who it’s for</p>
      <h2 id="audience-title" class="section-title mt-3 text-3xl font-semibold leading-tight color-strong md:text-4xl">
        For the people moving business forward.
      </h2>
      <p class="section-description max-w-md mt-4">
        The programme and examination are for people building ESG expertise or bringing a sustainability
        perspective to their work.
      </p>
    </header>
    <ul class="audience grid gap-x-6 sm:grid-cols-2">
      <?php foreach ($audiences as $audience): ?>
        <li class="audience-item flex items-center gap-3 py-4 text-sm border-b border-tone-200">
          <?php svg($audience['icon'], 'audience-icon size-5 shrink-0 color-positive'); ?>
          <div class="audience-copy">
            <?= e($audience['label']); ?>
            <?php if (isset($audience['detail'])): ?>
              <p class="audience-detail mt-1 text-xs color-muted"><?= e($audience['detail']); ?></p>
            <?php endif; ?>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
