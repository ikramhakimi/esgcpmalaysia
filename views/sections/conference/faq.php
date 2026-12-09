<?php

$faq_programme = seed('curriculum.programme', []);
$faq_event     = seed('curriculum.event', []);
$faq_exam      = seed('curriculum.exam', []);
$faq_plans     = seed('curriculum.pricing.plans', []);

// Answers are built from the seed so facts match the rest of the page.
$faq_items = [
  [
    'question' => 'Who is the programme for?',
    'answer'   => $faq_programme['audience'],
  ],
  [
    'question' => 'What is the exam format?',
    'answer'   => sprintf(
      '%s questions in %s, with a pass mark of %s. %s.',
      $faq_exam['facts'][0]['value'],
      $faq_exam['facts'][1]['value'],
      $faq_exam['facts'][2]['value'],
      $faq_exam['format'],
    ),
  ],
  [
    'question' => 'What is the difference between the two passes?',
    'answer'   => sprintf(
      '%s: %s %s: %s',
      $faq_plans[0]['name'],
      $faq_plans[0]['description'],
      $faq_plans[1]['name'],
      $faq_plans[1]['description'],
    ),
  ],
  [
    'question' => 'Is the programme HRD Corp claimable?',
    'answer'   => sprintf(
      'Yes, under programme number %s. Ask your HR team to confirm your eligibility before you register.',
      $faq_programme['hrd_corp']['number'],
    ),
  ],
  [
    'question' => 'Where and when does it start?',
    'answer'   => sprintf(
      '%s, %s. Registration opens at %s on day one.',
      $faq_event['venue_full'],
      $faq_event['address'],
      $faq_event['registration'],
    ),
  ],
];

?>
<section class="faq py-20 bg-tone-100 md:py-30" aria-labelledby="faq-heading">
  <div class="section-container w-full max-w-6xl mx-auto px-6">
    <h2 id="faq-heading" class="section-title font-semibold text-4xl text-center color-strong md:text-5xl">
      Questions before
      <span class="block">you <span class="text-violet-700">register</span></span>
    </h2>
    <div class="faq-body grid gap-6 mt-12 lg:grid-cols-[2fr_3fr] md:mt-16">
      <img
        class="faq-image w-full h-full aspect-4/3 object-cover rounded-lg lg:aspect-auto"
        src="<?= e(asset_url('assets/images/home/faculty-foundations.webp')); ?>"
        alt=""
        loading="lazy"
      >
      <div class="faq-items flex flex-col gap-2">
        <?php foreach ($faq_items as $faq_index => $faq_item): ?>
          <details class="faq-item group rounded-lg bg-white" <?= $faq_index === 0 ? 'open' : ''; ?>>
            <summary
              class="faq-question flex items-center justify-between gap-4 p-5 font-medium color-strong cursor-pointer
                list-none [&::-webkit-details-marker]:hidden"
            >
              <span><?= e($faq_item['question']); ?></span>
              <?php svg('add-line', 'size-5 shrink-0 text-violet-700 transition-transform group-open:rotate-45'); ?>
            </summary>
            <p class="faq-answer px-5 pb-5 text-sm color-default"><?= e($faq_item['answer']); ?></p>
          </details>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
