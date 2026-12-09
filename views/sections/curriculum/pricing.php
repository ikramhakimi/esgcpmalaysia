<?php

$pricing_plans  = seed('curriculum.pricing.plans', []);
$pricing_extras = seed('curriculum.pricing.extras', []);
$pricing_links  = seed('curriculum.links', []);
$pricing_hrd    = seed('curriculum.programme.hrd_corp', []);

?>
<section class="pricing py-30 md:py-40" aria-labelledby="pricing-heading">
  <div class="section-container flex flex-col items-center w-full max-w-6xl mx-auto px-6">
    <a
      href="<?= e($pricing_links['enquiry']); ?>"
      class="pricing-support inline-flex items-center gap-2 font-medium text-violet-700 hover:text-violet-800"
    >
      <?php svg('question-line', 'size-5'); ?>
      <span>Ask About Group Bookings</span>
      <?php svg('arrow-right-s-line', 'size-5'); ?>
    </a>
    <h2 id="pricing-heading" class="pricing-title mt-4 font-semibold text-4xl text-center color-strong md:text-6xl">
      Choose your <span class="block">ESGCP pass</span>
    </h2>

    <div class="pricing-plans grid items-end gap-6 w-full max-w-3xl mt-12 md:grid-cols-2 md:mt-16">
      <?php foreach ($pricing_plans as $pricing_plan): ?>
        <?php
        $plan_frame_class = $pricing_plan['featured'] ? 'bg-violet-700' : 'bg-white';
        $plan_body_class  = $pricing_plan['featured'] ? 'bg-violet-100' : 'bg-tone-300';
        ?>
        <article class="pricing-plan flex flex-col p-2 rounded-xl <?= $plan_frame_class; ?>">
          <?php if ($pricing_plan['featured']): ?>
            <div class="pricing-plan-badge flex items-center gap-2 px-4 pt-1 pb-3 text-sm text-white">
              <?php svg('star-s-fill', 'size-5'); ?>
              <span>Recommended</span>
            </div>
          <?php endif; ?>
          <div class="pricing-plan-body rounded-lg <?= $plan_body_class; ?>">
            <div class="pricing-plan-header p-4">
              <h3 class="pricing-plan-name inline-block px-3 py-1 font-normal text-lg rounded-md bg-white color-strong">
                <?= e($pricing_plan['name']); ?>
              </h3>
              <p class="pricing-plan-description max-w-xs mt-4 text-sm color-default">
                <?= e($pricing_plan['description']); ?>
              </p>
              <p class="pricing-plan-price flex flex-wrap items-baseline gap-3 mt-10">
                <span class="font-display font-semibold text-4xl color-strong md:text-5xl">
                  <?= e($pricing_plan['price']); ?>
                </span>
                <span class="sr-only">, was</span>
                <s class="text-lg color-muted"><?= e($pricing_plan['price_was']); ?></s>
              </p>
              <a
                href="<?= e(asset_url('register') . '?plan=' . urlencode(strtolower($pricing_plan['name']))); ?>"
                class="button button-large button-secondary button-pill w-full mt-6"
              >
                Register
              </a>
            </div>
            <div class="pricing-plan-features p-4 border-t border-tone-400/40">
              <p class="text-xs color-muted">Includes:</p>
              <ul class="flex flex-col gap-1 mt-4 text-sm color-strong">
                <?php foreach ($pricing_plan['features'] as $pricing_feature): ?>
                  <li class="flex items-center gap-3">
                    <?php svg('checkbox-circle-line', 'size-5 shrink-0'); ?>
                    <span><?= e($pricing_feature); ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="pricing-extras mt-16 text-center">
      <p class="text-sm color-muted">Available to all participants:</p>
      <ul class="flex flex-wrap justify-center gap-x-8 gap-y-3 max-w-xl mt-6">
        <?php foreach ($pricing_extras as $pricing_extra): ?>
          <li class="flex items-center gap-3 text-sm color-strong">
            <?php svg($pricing_extra['icon'], 'size-5'); ?>
            <span><?= e($pricing_extra['label']); ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
      <p class="pricing-hrd mt-8 text-sm color-muted">
        <?= e($pricing_hrd['label']); ?> · Programme no. <?= e($pricing_hrd['number']); ?>
      </p>
    </div>
  </div>
</section>
