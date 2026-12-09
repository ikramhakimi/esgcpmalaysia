<?php

$ticket_programme = seed('curriculum.programme', []);
$ticket_event     = seed('curriculum.event', []);

?>
<section class="site-ticket hidden fixed left-0 top-0 flex-col w-106 h-full lg:flex">
  <div class="ticket flex-1 flex flex-col justify-between bg-violet-700 text-violet-300 rounded-lg m-2.5 overflow-hidden">
    <div class="flex-1 p-6 flex flex-col justify-between">
      <div class=" text-xs flex justify-between items-center">
        <div><?= e($ticket_programme['organiser']); ?></div>
        <div><?= e($ticket_event['year']); ?></div>
      </div>
      <div>
        <h3 class="text-white text-2xl font-medium">
          <span class="text-4xl block"><?= e($ticket_programme['name_lines'][0]); ?></span>
          <?= e($ticket_programme['name_lines'][1]); ?>
        </h3>
        <div class="mt-2"><?= e($ticket_programme['summary']); ?></div>
        <div class="mt-4 flex items-center gap-3">
          <div class="flex items-center">
            <div class="size-6 rounded-full ring ring-white/50 bg-tone-800"></div>
            <div class="size-6 rounded-full ring ring-white/50 bg-tone-800 -ml-1"></div>
            <div class="size-6 rounded-full ring ring-white/50 bg-tone-800 -ml-1"></div>
          </div>
          <div class="text-sm text-white">
            <?= e($ticket_programme['proof']); ?>
          </div>
        </div>

      </div>
      <div>
        <div class="flex items-center justify-start text-sm gap-4 mb-3">
          <div class="flex items-center gap-1.5">
            <?php svg('calendar-line', 'size-4 shrink-0'); ?>
            <div><?= e($ticket_event['dates_label']); ?></div>
          </div>

          <div class="flex items-center gap-1.5">
            <?php svg('map-pin-2-line', 'size-4 shrink-0'); ?>
            <div><?= e($ticket_event['venue']); ?></div>
          </div>
        </div>
        <div class="aspect-video bg-tone-900 rounded-md"></div>
      </div>
    </div>
    <a
      href="<?= e(seed('curriculum.links.register')); ?>"
      class="bg-tone-900 p-8 border-t border-dashed border-white relative font-display text-4xl text-white"
    >
      <span class="bg-white absolute rounded-full size-6 left-0 top-0 -m-3"></span>
      <span class="bg-white absolute rounded-full size-6 right-0 top-0 -m-3"></span>
      <span class="flex items-center justify-between">
        <span>Register</span>
        <?php svg('arrow-right-up-line', 'size-10 shrink-0 stroke-1'); ?>
      </span>
    </a>
  </div>
</section>
