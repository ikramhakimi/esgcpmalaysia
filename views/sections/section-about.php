<?php

$outcomes = [
  'Understand ESG reporting and governance frameworks',
  'Explore climate risk, carbon and stakeholder issues',
  'Practise sustainability report planning with your peers',
  'Develop the leadership skills to guide sustainability work',
  'Promote responsible business practices',
  'Support ESG transformation across industries',
];

$video_id = 'um33ftTbSoA';

?>
<section id="about" aria-labelledby="about-title" class="section scroll-mt-24 lg:px-6">
  <div class="container grid items-center gap-10 lg:grid-cols-2">
    <figure class="section-visual min-w-0">
      <iframe src="https://www.youtube-nocookie.com/embed/<?= e($video_id); ?>"
        title="ESGCP official introduction video"
        width="560" height="315" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen
        class="section-video block h-auto w-full aspect-video rounded-2xl bg-tone-950"></iframe>
      <figcaption class="section-caption mt-3 text-sm">
        <a class="link font-medium" href="https://www.youtube.com/watch?v=<?= e($video_id); ?>">
          Watch the ESGCP introduction on YouTube
        </a>
      </figcaption>
    </figure>
    <div class="section-copy">
      <p class="section-label text-xs font-semibold tracking-wide uppercase color-positive">The ESGCP difference</p>
      <h2 id="about-title" class="section-title mt-3 text-3xl font-semibold leading-tight color-strong md:text-4xl">
        Sustainability needs people who can make it happen.
      </h2>
      <p class="section-description mt-4">
        ESG is becoming part of everyday business. ESGCP connects environmental, social and governance principles
        with the practical decisions professionals make.
      </p>
      <p class="section-description mt-3">
        Build your skills through structured learning in sustainability reporting and apply the frameworks shaping
        Malaysian businesses to real-world scenarios.
      </p>
      <ul class="outcomes grid gap-3 my-5 text-sm">
        <?php foreach ($outcomes as $outcome): ?>
          <li class="outcome flex items-start gap-2">
            <?php svg('checkbox-circle-line', 'outcome-icon size-5 shrink-0 color-positive'); ?>
            <?= e($outcome); ?>
          </li>
        <?php endforeach; ?>
      </ul>
      <a class="link text-sm font-medium" href="#programme">Get to know the programme</a>
    </div>
  </div>
</section>
