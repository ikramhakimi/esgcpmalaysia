<?php

$inclusions = [
  'Three days of structured ESG learning',
  'Case study workshops & report planning',
  'Post-training group report preparation',
];

$past_intake_speakers = [
  [
    'name'     => 'Ioannes Tang Yu Hoe',
    'role'     => 'Trainer',
    'portrait' => 'assets/images/home/ioannes-tang.webp',
  ],
  [
    'name'     => 'Wendy Gan Siew Wei',
    'role'     => 'Trainer',
    'portrait' => 'assets/images/home/wendy-gan.webp',
  ],
  [
    'name'     => 'Kelsey Chen',
    'role'     => 'Invited speaker',
    'portrait' => 'assets/images/home/kelsey-chen.webp',
  ],
];

?>
<section id="investment" aria-labelledby="investment-title" class="section scroll-mt-24 lg:px-6">
  <div class="container grid items-center gap-10 lg:grid-cols-2">
    <div class="section-copy">
      <p class="section-label text-xs font-semibold tracking-wide uppercase color-positive">Invest in your expertise</p>
      <h2 id="investment-title" class="section-title mt-3 text-3xl font-semibold leading-tight color-strong
        md:text-4xl">
        A practical investment. A longer-term perspective.
      </h2>
      <p class="section-description mt-4">
        Develop the knowledge to contribute to ESG discussions, reporting and implementation in your organisation.
      </p>
      <p class="section-description mt-3">
        Ask our team about the next training intake, programme inclusions and the registration process
        for individuals or corporate teams.
      </p>
      <div class="claim mt-5">
        <?php component('badge', ['label' => 'Published as HRD Corp Claimable', 'tone' => 'positive']); ?>
        <p class="claim-detail mt-2 text-sm">
          Programme no. 10001752441. Confirm claim eligibility and process with the organiser.
        </p>
      </div>
    </div>
    <div class="fee-card p-6 rounded-xl border border-tone-200 bg-emerald-50">
      <h3 class="fee-card-label text um color-strong">Published programme fee</h3>
      <p class="fee-card-price mt-2 text-4xl font-semibold leading-tight color-strong md:text-5xl">RM 4,500</p>
      <p class="fee-card-description mt-2 text-sm">Reference fee for the November 2026 programme</p>
      <ul class="fee-card-inclusions grid gap-3 my-5 pt-5 text-sm border-t border-tone-200">
        <?php foreach ($inclusions as $inclusion): ?>
          <li class="fee-card-item flex items-start gap-2">
            <?php svg('checkbox-circle-line', 'fee-card-icon size-5 shrink-0 color-positive'); ?>
            <?= e($inclusion); ?>
          </li>
        <?php endforeach; ?>
      </ul>
      <?php component('button', [
        'label'         => 'Enquire About the Next Intake',
        'href'          => 'https://wa.me/60125496238',
        'color'         => 'primary',
        'aria_controls' => 'enquiry-dialog',
        'js_hook'       => 'js-component-modal-open',
      ]); ?>
      <p class="fee-card-note mt-4 text-xs">
        The 23–25 November 2026 training has concluded. Confirm the next intake’s dates, fee and package inclusions
        before registering.
      </p>
    </div>
    <section id="past-intake" aria-labelledby="past-intake-title"
      class="past-intake pt-6 scroll-mt-24 border-t border-tone-200 lg:col-span-2">
      <header class="past-intake-header">
        <p class="past-intake-label text-xs font-semibold tracking-wide uppercase color-positive">
          November 2026 intake
        </p>
        <h3 id="past-intake-title" class="past-intake-title mt-2 text-xl font-semibold leading-[1.3] color-strong
          md:text-2xl">
          Trainers and invited speaker
        </h3>
      </header>
      <ul class="past-intake-speakers grid gap-3 mt-5 lg:grid-cols-3">
        <?php foreach ($past_intake_speakers as $speaker): ?>
          <li class="past-intake-speaker flex items-center gap-4 min-w-0 p-5 rounded-xl border border-tone-200 bg-tone-50">
            <?php component('thumbnail', [
              'type'  => 'avatar',
              'size'  => '64',
              'src'   => $speaker['portrait'],
              'class' => 'shrink-0',
            ]); ?>
            <div class="past-intake-copy min-w-0">
              <p class="past-intake-name font-semibold text-pretty color-strong"><?= e($speaker['name']); ?></p>
              <p class="past-intake-role mt-1 text-sm color-muted"><?= e($speaker['role']); ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>
  </div>
</section>
