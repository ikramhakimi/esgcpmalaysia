<?php

$questions = [
  [
    'question' => 'What is the ESGCP programme?',
    'answer'   => 'The ESG Certified Professional programme develops practical knowledge in environmental, social and '
      . 'governance practices. It brings ESG frameworks, Malaysian business context and report planning together '
      . 'in a three-day learning programme, followed by group report preparation.',
  ],
  [
    'question' => 'Do I receive certification after the training?',
    'answer'   => 'The ESG Certified Professional certification is awarded upon passing the ESGCP examination. '
      . 'Completing the training and passing the examination are separate milestones. '
      . 'Ask the organiser to confirm the registration options and package inclusions.',
  ],
  [
    'question' => 'What is the examination format?',
    'answer'   => 'The published format is an in-person, computer-based examination with 60 multiple-choice questions '
      . 'in 90 minutes. The passing score is 70%, or 42 correct answers. The examination paper is bilingual '
      . 'in English and Malay.',
  ],
  [
    'question' => 'Is the programme HRD Corp claimable?',
    'answer'   => 'The programme is advertised as HRD Corp Claimable under programme number 10001752441. '
      . 'Contact the organiser to confirm your organisation’s eligibility, supporting documents and claim procedure.',
  ],
  [
    'question' => 'How do I join the next intake?',
    'answer'   => 'The November 2026 training has concluded. Contact the programme team for the next training dates, '
      . 'availability, current fees and registration instructions. You can also enquire about the published '
      . 'examination sessions.',
  ],
];

$headline = [
  'id'    => 'faq-title',
  'title' => 'Frequently asked questions',
];

?>
<section id="faq" aria-labelledby="faq-title" class="section scroll-mt-24 lg:px-6">
  <div class="container grid items-start gap-8 lg:grid-cols-2">
    <header class="section-header">
      <?php section('faculty/_headline', $headline); ?>
      <a href="https://wa.me/60125496238" aria-controls="enquiry-dialog"
        class="link inline-flex items-center h-11 mt-2 text-sm font-medium js-component-modal-open">
        Contact the Programme Team
      </a>
    </header>
    <div class="faq-items">
      <?php foreach ($questions as $item): ?>
        <details class="faq-item border-b border-tone-200">
          <summary class="faq-question py-4 font-medium color-strong cursor-pointer">
            <?= e($item['question']); ?>
          </summary>
          <p class="faq-answer pb-4 text-sm leading-relaxed"><?= e($item['answer']); ?></p>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
