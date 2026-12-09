<?php

$photo = seed('summit.photos.workshop');

?>
<section
  class="summit-wrap summit-spotlight"
  id="programme-in-practice"
  aria-labelledby="programme-in-practice-heading"
>
  <img
    src="<?= e(asset_url($photo['path'])); ?>"
    alt="<?= e($photo['alt']); ?>"
    width="1080" height="607" loading="lazy"
  >
  <div class="summit-spotlight-copy">
    <h2 id="programme-in-practice-heading">Apply ESG to Malaysian business cases</h2>
    <a class="summit-cta" href="#exam">
      Explore the Exam <span class="summit-cta-icon"><?php svg('arrow-right-line'); ?></span>
    </a>
  </div>
</section>
