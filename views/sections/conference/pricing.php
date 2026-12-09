<?php

/**
 * Component: Conference pricing
 * Purpose:   Pass options shown as ticket cards.
 * Structure: Two ticket cards; a dashed divider with side notches splits the price from the inclusions.
 *            Notches use the section background colour so they read as cut-outs.
 * Data:      seed('curriculum.pricing.plans'): name, description, price, price_was, features[], featured.
 */

$pricing_plans = seed('curriculum.pricing.plans', []);
$pricing_hrd   = seed('curriculum.programme.hrd_corp', []);

?>
<section id="pricing" class="pricing py-20 bg-tone-100 md:py-30" aria-labelledby="pricing-heading">
  <div class="section-container w-full max-w-6xl mx-auto px-6">
    <h2 id="pricing-heading" class="section-title font-semibold text-4xl text-center color-strong md:text-5xl">
      Choose your <span class="text-violet-700">ESGCP</span>
      <span class="block">pass</span>
    </h2>

    <div class="pricing-plans grid gap-6 max-w-3xl mx-auto mt-12 md:grid-cols-2 md:mt-16">
      <?php foreach ($pricing_plans as $pricing_plan): ?>
        <?php
        $is_featured       = $pricing_plan['featured'];
        $plan_class        = $is_featured ? 'bg-violet-700 text-white' : 'bg-white color-strong';
        $plan_muted_class  = $is_featured ? 'text-violet-200' : 'color-muted';
        $plan_badge_class  = $is_featured ? 'bg-white color-strong' : 'bg-tone-800 text-white';
        $plan_border_class = $is_featured ? 'border-white/40' : 'border-tone-300';
        $plan_button_class = $is_featured ? 'button-default' : 'button-secondary';
        ?>
        <article class="pricing-plan relative flex flex-col rounded-xl <?= $plan_class; ?>">
          <div class="pricing-plan-header p-6">
            <div class="flex items-start justify-between gap-4">
              <p class="pricing-plan-price flex flex-col">
                <span class="font-display font-semibold text-4xl"><?= e($pricing_plan['price']); ?></span>
                <span class="sr-only">, was</span>
                <s class="text-base <?= $plan_muted_class; ?>"><?= e($pricing_plan['price_was']); ?></s>
              </p>
              <h3 class="pricing-plan-name shrink-0 px-2.5 py-1 font-sans font-semibold text-xs uppercase rounded-md <?= $plan_badge_class; ?>">
                <?= e($pricing_plan['name']); ?>
              </h3>
            </div>
            <p class="pricing-plan-description max-w-xs mt-3 text-sm <?= $plan_muted_class; ?>">
              <?= e($pricing_plan['description']); ?>
            </p>
          </div>

          <div class="pricing-plan-divider relative mx-6 border-t border-dashed <?= $plan_border_class; ?>" aria-hidden="true">
            <span class="absolute -left-9 -top-3 size-6 rounded-full bg-tone-100"></span>
            <span class="absolute -right-9 -top-3 size-6 rounded-full bg-tone-100"></span>
          </div>

          <div class="pricing-plan-body flex flex-1 flex-col justify-between gap-8 p-6">
            <ul class="pricing-plan-features flex flex-col gap-2 text-sm">
              <?php foreach ($pricing_plan['features'] as $pricing_feature): ?>
                <li class="flex items-center gap-3">
                  <?php svg('checkbox-circle-line', 'size-5 shrink-0'); ?>
                  <span><?= e($pricing_feature); ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
            <a
              href="<?= e(seed('curriculum.links.register')); ?>"
              class="button button-medium <?= $plan_button_class; ?> button-pill self-start"
            >
              Register
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <p class="pricing-hrd mt-10 text-sm text-center color-muted">
      <?= e($pricing_hrd['label']); ?> · Programme no. <?= e($pricing_hrd['number']); ?>
    </p>
  </div>
</section>
