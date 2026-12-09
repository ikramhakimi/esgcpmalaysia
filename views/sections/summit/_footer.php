<?php

$navigation = seed('summit.navigation', []);
$programme  = seed('curriculum.programme.name');
$city       = seed('curriculum.event.city');

?>
<footer class="summit-footer">
  <div class="summit-footer-inner">
    <nav class="summit-footer-nav" aria-label="Footer">
      <?php foreach ($navigation as $nav_item): ?>
        <a href="<?= e($nav_item['href']); ?>"><?= e($nav_item['label']); ?></a>
      <?php endforeach; ?>
    </nav>
    <a class="summit-back" href="#top">Back to Top <?php svg('arrow-right-up-line'); ?></a>
    <p class="summit-footer-wordmark"><span>ESGCP</span> <span>Malaysia</span></p>
    <p class="summit-footer-note"><?= e($programme); ?> · <?= e($city); ?></p>
  </div>
</footer>
