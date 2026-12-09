<?php

$hero_facts = [
  ['icon' => 'calendar-line', 'title' => '3-day learning programme',
    'description' => 'Foundations, frameworks & practical workshops'],
  ['icon' => 'dossier-line', 'title' => 'Practical ESG knowledge',
    'description' => 'International standards. Malaysian context.'],
  ['icon' => 'shield-check-line', 'title' => 'Professional certification',
    'description' => 'Awarded upon passing the ESGCP examination'],
];

?>
<section aria-labelledby="hero-title" class="section bg-emerald-50 lg:px-6">
  <div class="container">
    <div class="hero-grid grid items-center gap-10 lg:grid-cols-2">
      <div class="hero-copy">
        <p class="hero-label text-xs font-semibold tracking-wide uppercase color-positive">
          ESG Certified Professional · Malaysia
        </p>
        <h1 id="hero-title" class="hero-title mt-4  -semibold leading-tight color-strong md:text-5xl">
          Build the expertise.<br>
          <span class="color-positive">Lead the change.</span>
        </h1>
        <p class="hero-intro max-w-md mt-4 leading-relaxed">
          Turn sustainability ambition into practical action. Develop the knowledge and reporting skills to move
          your organisation forward with ESGCP.
        </p>
        <div class="hero-actions flex flex-wrap items-center gap-4 mt-6">
          <?php component('button', [
            'label' => 'Explore the Programme',
            'href'  => '#programme',
            'color' => 'primary',
            'size'  => 'large',
          ]); ?>
          <a href="https://wa.me/60125496238" aria-controls="enquiry-dialog"
            class="link text-sm font-medium js-component-modal-open">Enquire About the Next Intake</a>
        </div>
        <p class="hero-credential flex items-center gap-2 mt-6 text-xs">
          <?php svg('shield-check-line', 'hero-icon size-5 shrink-0 color-positive'); ?>
          Malaysia-focused learning. Real-world ESG application.
        </p>
      </div>
      <figure class="hero-visual relative flex min-h-84 items-end rounded-2xl bg-tone-950 overflow-hidden">
        <img src="<?= e(asset_url('assets/images/home/office-towers.jpg')); ?>"
          alt="Modern office towers reaching towards the sky" fetchpriority="high"
          class="hero-image absolute inset-0 size-full object-cover">
        <div class="hero-badge absolute top-4 right-4">
          <?php component('badge', [
            'label' => 'Knowledge for a better tomorrow',
            'tone'  => 'positive',
            'icon'  => 'leaf-line',
          ]); ?>
        </div>
        <figcaption class="hero-caption relative w-full px-6 py-5 bg-tone-950 text-white">
          <p class="hero-caption-label text-xs tracking-wide uppercase">People. Business. Planet.</p>
          <p class="hero-caption-title mt-2 text-xl font-medium leading-[1.3]
            md:text-2xl">A stronger future starts with what we know.</p>
        </figcaption>
      </figure>
    </div>
    <ul class="hero-facts grid gap-6 mt-10 pt-6 border-t border-tone-200 md:grid-cols-3">
      <?php foreach ($hero_facts as $fact): ?>
        <li class="hero-fact flex items-start gap-3">
          <?php svg($fact['icon'], 'hero-icon size-6 shrink-0 color-positive'); ?>
          <div class="hero-fact-copy">
            <p class="hero-fact-title text-sm font-semibold color-strong"><?= e($fact['title']); ?></p>
            <p class="hero-fact-description text-xs"><?= e($fact['description']); ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
