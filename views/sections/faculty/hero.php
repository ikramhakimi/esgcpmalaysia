<?php

$gallery_url = 'https://esgcpmalaysia.com/launching-symposium';

$programme_facts = [
  ['label' => 'Training', 'value' => '3 days'],
  ['label' => 'Group work', 'value' => 'Sustainability report'],
  ['label' => 'Assessment', 'value' => 'In-person examination'],
];

$certification_button = [
  'label' => 'See Certification Requirements',
  'href'  => '#certification',
  'color' => 'primary',
  'size'  => 'large',
];

$headline = [
  'id'                => 'faculty-hero-title',
  'title'             => 'Train in ESG. Work towards certification.',
  'eyebrow'           => 'ESG Certified Professional programme',
  'description'       => 'Three days of training in Malaysian ESG practice, followed by a group report. Pass '
    . 'the examination to earn the ESGCP credential.',
  'description_class' => 'hero-intro max-w-2xl mx-auto mt-4 leading-relaxed',
  'variant'           => 'hero',
];

?>

<section class="section lg:px-6" aria-labelledby="faculty-hero-title">
  <div class="container">
    <div class="hero-copy max-w-3xl mx-auto text-center">
      <?php section('faculty/_headline', $headline); ?>
      <div class="hero-actions flex flex-wrap items-center justify-center gap-x-4 gap-y-3 mt-6">
        <?php component('button', $certification_button); ?>
        <a class="link inline-flex items-center h-11 text-sm font-medium" href="#programme">View Curriculum</a>
      </div>
    </div>

    <div class="hero-overview mt-8 rounded-2xl overflow-hidden">
      <figure class="hero-visual relative">
        <img
          class="hero-image w-full min-h-48 aspect-[3/1] object-cover"
          src="<?= e(asset_url('assets/images/home/faculty-event.webp')); ?>"
          alt="ESGCP event attendees gathered for a group photo"
          width="1720" height="968" fetchpriority="high"
        >
        <figcaption class="hero-caption absolute right-4 bottom-4 rounded-lg bg-white">
          <a class="link inline-flex items-center h-11 px-3 text-xs" href="<?= e($gallery_url); ?>">
            From the ESGCP event gallery
          </a>
        </figcaption>
      </figure>
      <dl class="hero-facts grid grid-cols-3 gap-4 p-5 bg-tone-950 text-white">
        <?php foreach ($programme_facts as $fact): ?>
          <div class="hero-fact">
            <dt class="hero-fact-label text-xs"><?= e($fact['label']); ?></dt>
            <dd class="hero-fact-value mt-1 text-sm font-semibold"><?= e($fact['value']); ?></dd>
          </div>
        <?php endforeach; ?>
      </dl>
    </div>
  </div>
</section>
