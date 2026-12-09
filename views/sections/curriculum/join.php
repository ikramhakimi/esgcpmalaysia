<?php

$join_event     = seed('curriculum.event', []);
$join_programme = seed('curriculum.programme', []);
$join_plan      = seed('curriculum.pricing.plans.0', []);
$join_links     = seed('curriculum.links', []);

$join_ticket_details = [
  ['label' => 'Dates',    'value' => $join_event['dates_label']],
  ['label' => 'Location', 'value' => $join_event['city']],
];

$join_ticket_meta = [
  ['label' => 'Ticket number', 'value' => '#ESG-0842'],
  ['label' => 'Purchase date', 'value' => '08.08.2027 13:54'],
];

?>
<section class="join overflow-hidden pt-30 pb-16 md:pt-40 md:pb-30"aria-labelledby="join-heading">
  <div class="section-container flex flex-col items-center w-full max-w-6xl mx-auto px-6 text-center">
    <h2 id="join-heading" class="join-title font-semibold text-4xl color-strong md:text-6xl">
      Ready to get <span class="block">ESGCP certified?</span>
    </h2>
    <p class="join-description max-w-md mt-4 text-base color-default">
      Three days of modules, workshops and case studies, ending with the ESGCP exam.
    </p>
    <div class="join-actions flex flex-wrap justify-center gap-3 mt-8">
      <a href="<?= e($join_links['register']); ?>" class="button button-large button-secondary button-pill">Register</a>
      <a href="<?= e($join_links['agenda']); ?>" class="button button-large button-default button-pill">View Agenda</a>
    </div>

    <?php // Decorative ticket preview; it repeats details already shown on the page. ?>
    <div
      class="join-ticket grid w-full max-w-4xl mt-12 p-2 text-left rounded-2xl bg-white shadow-xl rotate-0
        md:grid-cols-[10rem_1fr_9rem] md:mt-16 md:-rotate-6"
      aria-hidden="true"
    >
      <div
        class="join-ticket-info flex flex-col justify-between gap-6 p-6 rounded-t-xl bg-amber-300 text-tone-900
          md:rounded-l-xl md:rounded-tr-none md:border-r md:border-tone-900/15"
      >
        <dl class="flex flex-col gap-3 text-xs">
          <?php foreach ($join_ticket_details as $join_ticket_detail): ?>
            <div>
              <dt class="opacity-60"><?= e($join_ticket_detail['label']); ?></dt>
              <dd class="font-medium"><?= e($join_ticket_detail['value']); ?></dd>
            </div>
          <?php endforeach; ?>
        </dl>
        <div>
          <div class="text-xs opacity-60"><?= e($join_plan['name']); ?> pass</div>
          <div class="font-display font-semibold text-2xl"><?= e($join_plan['price']); ?></div>
        </div>
      </div>
      <div class="join-ticket-main flex flex-col justify-between gap-8 p-6 bg-amber-300 text-tone-900">
        <div>
          <div class="font-display font-semibold text-3xl leading-tight md:text-4xl">
            <?= e($join_programme['name_lines'][0]); ?>
            <span class="block"><?= e($join_programme['name_lines'][1]); ?></span>
          </div>
          <p class="max-w-xs mt-2 text-xs">
            <?= e($join_programme['summary']); ?>
          </p>
        </div>
        <div class="flex items-center gap-3 text-xs">
          <span class="flex-center size-9 rounded-md bg-tone-900/10">
            <?php svg('leaf-line', 'size-5'); ?>
          </span>
          <span class="font-medium">ESGCP <span class="block">Malaysia</span></span>
        </div>
      </div>
      <div
        class="join-ticket-stub flex flex-row items-end gap-6 p-6 rounded-b-xl border-t border-dashed border-tone-900/30
          bg-amber-300 text-tone-900
          md:flex-col md:items-start md:justify-between md:rounded-r-xl md:rounded-bl-none md:border-t-0 md:border-l"
      >
        <svg
          class="join-ticket-code h-12 w-20 shrink-0 fill-current md:w-24"
          viewBox="0 0 96 48"
          preserveAspectRatio="none"
          aria-hidden="true"
          focusable="false"
        >
          <path d="M0 0h2v48H0z M4 0h4v48H4z M10 0h1v48h-1z M13 0h3v48h-3z M19 0h2v48h-2z
            M23 0h5v48h-5z M30 0h2v48h-2z M34 0h1v48h-1z M38 0h4v48h-4z M44 0h2v48h-2z
            M48 0h6v48h-6z M57 0h1v48h-1z M60 0h3v48h-3z M65 0h2v48h-2z M69 0h4v48h-4z
            M76 0h1v48h-1z M79 0h5v48h-5z M86 0h2v48h-2z M90 0h3v48h-3z M95 0h1v48h-1z"/>
        </svg>
        <dl class="flex flex-col gap-3 text-xs">
          <?php foreach ($join_ticket_meta as $join_ticket_meta_item): ?>
            <div>
              <dt class="opacity-60"><?= e($join_ticket_meta_item['label']); ?></dt>
              <dd class="font-medium"><?= e($join_ticket_meta_item['value']); ?></dd>
            </div>
          <?php endforeach; ?>
        </dl>
      </div>
    </div>
  </div>
</section>
