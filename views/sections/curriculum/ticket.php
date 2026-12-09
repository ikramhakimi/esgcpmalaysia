<?php

$ticket_programme = seed('curriculum.programme', []);
$ticket_event     = seed('curriculum.event', []);
$video_id         = 'um33ftTbSoA';
$video_url        = 'https://www.youtube.com/watch?v=' . $video_id;
$play_button      = [
  'label'         => 'Play ESGCP Introduction',
  'href'          => $video_url,
  'class'         => 'ticket-video-play relative',
  'color'         => 'default',
  'size'          => 'large',
  'variant'       => 'icon-only',
  'icon'          => 'play-fill',
  'aria_controls' => 'ticket-video-dialog',
  'js_hook'       => 'js-component-modal-open',
];
$close_button     = [
  'label'   => 'Close Video',
  'element' => 'button',
  'class'   => 'text-white hover:bg-white/10 hover:text-white',
  'color'   => 'ghost',
  'variant' => 'icon-only',
  'icon'    => 'close-line',
  'js_hook' => 'js-component-modal-close',
];
$youtube_button   = [
  'label'   => 'Watch on YouTube',
  'href'    => $video_url,
  'color'   => 'secondary',
  'variant' => 'pill',
  'icon'    => '',
];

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
        <div class="ticket-video relative grid place-items-center aspect-video rounded-md bg-tone-900 overflow-hidden">
          <img
            class="ticket-video-thumbnail absolute inset-0 size-full object-cover"
            src="https://i.ytimg.com/vi/<?= e($video_id); ?>/maxresdefault.jpg"
            alt="" width="1280" height="720" loading="lazy"
          >
          <?php component('button', $play_button); ?>
        </div>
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
<dialog id="ticket-video-dialog" aria-labelledby="ticket-video-title"
  class="ticket-video-dialog w-full max-w-3xl mx-auto my-6 bg-transparent
    js-component-modal js-component-ticket-video">
  <div class="ticket-video-backdrop fixed inset-0 bg-tone-950 opacity-60 pointer-events-none" aria-hidden="true"></div>
  <header class="ticket-video-header relative flex items-center justify-between gap-3 mb-3">
    <h2 id="ticket-video-title" class="ticket-video-title text-2xl font-semibold text-white">ESGCP introduction</h2>
    <?php component('button', $close_button); ?>
  </header>
  <iframe
    class="ticket-video-player relative block w-full h-auto aspect-video rounded-md bg-tone-950"
    data-src="https://www.youtube-nocookie.com/embed/<?= e($video_id); ?>?autoplay=1"
    title="ESGCP official introduction video"
    width="560" height="315" referrerpolicy="strict-origin-when-cross-origin" allow="autoplay" allowfullscreen
  ></iframe>
  <div class="ticket-video-fallback relative flex justify-center mt-3">
    <?php component('button', $youtube_button); ?>
  </div>
</dialog>
