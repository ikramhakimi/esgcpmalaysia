<?php

$plans       = seed('curriculum.pricing.plans', []);
$hrd_corp    = seed('curriculum.programme.hrd_corp');
$dates_label = seed('curriculum.event.dates_label');
$intro       = seed('summit.pass_intro');
$contact_url = seed('summit.contact_url');

?>
<section class="summit-section summit-pricing" id="pricing" aria-labelledby="pricing-heading">
  <div class="summit-wrap summit-pricing-layout">
    <header class="summit-section-heading">
      <span class="summit-label summit-label-blue"><?= e($hrd_corp['label']); ?></span>
      <h2 class="summit-heading" id="pricing-heading">Choose your ESGCP pass</h2>
      <p><?= e($intro); ?></p>
      <p class="summit-pricing-claim">HRD Corp programme no. <?= e($hrd_corp['number']); ?></p>
    </header>
    <div class="summit-pass-list">
      <h3>Compare programme passes</h3>
      <?php foreach ($plans as $plan_index => $plan): ?>
        <?php
        $pass_message = 'Hello, I’d like to ask about the ' . $plan['name'] . ' pass for the ESGCP programme on '
          . $dates_label . '. Could you share the registration details?';
        $pass_url     = $contact_url . '?text=' . rawurlencode($pass_message);
        ?>
        <details class="summit-pass" name="summit-passes"<?= $plan_index === 0 ? ' open' : ''; ?>>
          <summary class="summit-pass-summary">
            <span><?= e($plan['name']); ?></span>
            <span class="summit-pass-price"><?= e($plan['price']); ?></span>
            <?php svg('arrow-down-s-line'); ?>
          </summary>
          <div class="summit-pass-details">
            <p>Previous price <s><?= e($plan['price_was']); ?></s></p>
            <ul>
              <?php foreach ($plan['features'] as $feature): ?>
                <li><?php svg('check-line'); ?> <?= e($feature); ?></li>
              <?php endforeach; ?>
            </ul>
            <a class="summit-cta" href="<?= e($pass_url); ?>">
              Enquire on WhatsApp <span class="summit-cta-icon"><?php svg('arrow-right-line'); ?></span>
            </a>
          </div>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
