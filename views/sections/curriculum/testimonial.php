<?php

// Carousel controls are not wired yet, so only the first testimonial renders.
$testimonial = seed('curriculum.testimonials.0', []);

?>
<section class="testimonial pt-30 md:pt-40" aria-labelledby="testimonial-heading">
  <div class="section-container w-full max-w-6xl mx-auto px-6">
    <div class="section-header flex items-center justify-between gap-4 pb-6 border-b border-tone-300">
      <h2 id="testimonial-heading" class="section-title font-normal text-base color-strong">What participants say</h2>
      <?php // Demo controls only; carousel behaviour is not wired yet. ?>
      <div class="testimonial-controls flex items-center gap-2">
        <button
          type="button"
          class="flex-center size-10 rounded-full color-strong hover:bg-tone-300"
          aria-label="Previous testimonial"
        >
          <?php svg('arrow-left-line', 'size-6'); ?>
        </button>
        <button
          type="button"
          class="flex-center size-10 rounded-full color-strong hover:bg-tone-300"
          aria-label="Next testimonial"
        >
          <?php svg('arrow-right-line', 'size-6'); ?>
        </button>
      </div>
    </div>
    <figure class="testimonial-card grid mt-8 overflow-hidden rounded-xl bg-tone-300 md:grid-cols-[1fr_minmax(0,40%)]">
      <div class="testimonial-content flex flex-col justify-between gap-10 p-6 sm:p-10 md:p-12">
        <blockquote class="testimonial-quote font-display font-semibold text-2xl leading-tight color-strong md:text-4xl">
          “<?= e($testimonial['quote']); ?>”
        </blockquote>
        <figcaption class="testimonial-author">
          <div class="testimonial-name text-lg color-strong"><?= e($testimonial['name']); ?></div>
          <div class="testimonial-role text-base color-muted"><?= e($testimonial['role']); ?></div>
        </figcaption>
      </div>
      <img
        class="testimonial-image order-first w-full h-full aspect-4/3 object-cover md:order-none md:aspect-auto"
        src="<?= e(asset_url($testimonial['image'])); ?>"
        alt="Portrait of <?= e($testimonial['name']); ?>"
        loading="lazy"
      >
    </figure>
  </div>
</section>
