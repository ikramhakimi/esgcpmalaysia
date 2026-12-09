<?php

$logo_count     = 30;
$logo_thumbnail = ['type' => 'product', 'size' => '48'];

?>
<section id="supporting-organizations" aria-labelledby="supporting-organizations-title" class="section lg:px-6">
  <div class="container">
    <header class="section-header max-w-2xl mx-auto text-center">
      <p class="section-label text-xs font-semibold tracking-wide uppercase color-positive">Supporting Organization</p>
      <h2 id="supporting-organizations-title"
        class="section-title mt-3 text-3xl font-semibold leading-tight text-pretty color-strong md:text-4xl">
        Stronger ESG Starts with Our Supporting Organizations
      </h2>
      <p class="section-description mt-4 text-pretty">
        Supporting Organizations ("SO") are very important for the development of ESG and the promotion of the
        examinations.
      </p>
    </header>
    <ul aria-hidden="true" class="section-logos grid grid-cols-2 gap-3 mt-8 sm:grid-cols-3 lg:grid-cols-6">
      <?php for ($index = 0; $index < $logo_count; $index++): ?>
        <li class="section-logo flex items-center justify-center px-3 py-4 rounded-lg border border-tone-200 bg-tone-50">
          <?php component('thumbnail', $logo_thumbnail); ?>
        </li>
      <?php endfor; ?>
    </ul>
  </div>
</section>
