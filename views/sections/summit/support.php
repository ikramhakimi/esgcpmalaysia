<?php

$photos       = seed('summit.photos');
$photo_fan    = ['workshop', 'group_work', 'event', 'foundations', 'workshop'];
$contact_url  = seed('summit.contact_url');
$message      = 'Hello, I’d like to ask about the ESGCP programme.';
$support_url  = $contact_url . '?text=' . rawurlencode($message);

?>
<section class="summit-support" aria-labelledby="support-heading">
  <header class="summit-section-heading summit-section-heading-center summit-wrap">
    <span class="summit-label summit-label-lilac">Programme support</span>
    <h2 class="summit-heading" id="support-heading">Talk to our programme team</h2>
    <a class="summit-text-link" href="<?= e($support_url); ?>">
      Ask a Question <span><?php svg('arrow-right-line'); ?></span>
    </a>
  </header>
  <div class="summit-fan" aria-hidden="true">
    <?php foreach ($photo_fan as $photo_key): ?>
      <img src="<?= e(asset_url($photos[$photo_key]['path'])); ?>" alt="" loading="lazy">
    <?php endforeach; ?>
  </div>
</section>
