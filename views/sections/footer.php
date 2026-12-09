<?php

$footer_groups = [
  [
    'heading' => 'Explore ESGCP',
    'links'   => [
      ['label' => 'About the programme', 'href' => '#about'],
      ['label' => 'Learning & curriculum', 'href' => '#programme'],
      ['label' => 'Who should join', 'href' => '#audience'],
      ['label' => 'Programme fee', 'href' => '#investment'],
    ],
  ],
  [
    'heading' => 'Useful information',
    'links'   => [
      ['label' => 'Examination schedule', 'href' => '#examination'],
      ['label' => 'Examination handbook', 'href' => 'https://esgcpmalaysia.com/examination-handbook'],
      ['label' => 'Events & gallery', 'href' => 'https://esgcpmalaysia.com/launching-symposium'],
      ['label' => 'Frequently asked questions', 'href' => '#faq'],
    ],
  ],
  [
    'heading' => 'Let’s connect',
    'links'   => [
      ['label' => 'WhatsApp the team', 'href' => 'https://wa.me/60125496238'],
      ['label' => 'Contact information', 'href' => 'https://esgcpmalaysia.com/launching-symposium'],
    ],
  ],
];

?>
<footer class="footer py-10 border-t border-tone-200 bg-tone-50 lg:px-6">
  <div class="container">
    <div class="footer-inner grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
      <div class="footer-brand">
        <?php section('brand'); ?>
        <p class="footer-description mt-4 text-sm">Building the next generation of ESG professionals in Malaysia.</p>
      </div>
      <?php foreach ($footer_groups as $group): ?>
        <div class="footer-group">
          <h2 class="footer-heading mb-3 text-sm font-semibold color-strong"><?= e($group['heading']); ?></h2>
          <ul class="footer-links grid gap-2 text-sm">
            <?php foreach ($group['links'] as $link): ?>
              <li><a class="link link-subtle" href="<?= e($link['href']); ?>"><?= e($link['label']); ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="footer-meta flex flex-wrap justify-between gap-2 mt-8 pt-5 text-xs border-t border-tone-200">
      <p class="footer-copyright">© 2026 ESGCP Malaysia. All rights reserved.</p>
      <p class="footer-note">Programme details subject to organiser confirmation.</p>
    </div>
  </div>
  <a href="#home" aria-label="Back to top" hidden
    class="footer-top fixed right-5 bottom-5 z-20 inline-flex-center size-11 rounded-full border border-tone-200
      bg-white color-strong shadow-sm hover:bg-tone-100 js-component-home-top">
    <?php svg('arrow-up-s-line', 'footer-icon size-5'); ?>
  </a>
</footer>
