<?php

$exam_facts = [
  ['label' => 'Questions', 'value' => '60'],
  ['label' => 'Duration', 'value' => '90 min'],
  ['label' => 'Pass mark', 'value' => '70%'],
];

$headline = [
  'id'                => 'certification-title',
  'title'             => 'Earn the ESGCP credential.',
  'eyebrow'           => 'Professional certification',
  'description'       => 'Participants earn the credential by passing the ESGCP examination.',
  'description_class' => 'section-description mt-4',
];

?>
<section id="certification" class="section scroll-mt-24 lg:px-6" aria-labelledby="certification-title">
  <div class="container grid items-start gap-8 lg:grid-cols-2">
    <header class="section-header">
      <?php section('faculty/_headline', $headline); ?>
      <a class="link inline-flex items-center h-11 mt-2 text-sm font-medium"
        href="https://esgcpmalaysia.com/examination-handbook">
        Read the Exam Handbook
      </a>
    </header>
    <div class="exam-overview p-5 rounded-xl border border-tone-200 bg-tone-50 sm:p-6">
      <dl class="exam-facts grid grid-cols-3 gap-3">
        <?php foreach ($exam_facts as $fact): ?>
          <div class="exam-fact flex flex-col">
            <dt class="exam-fact-label text-xs"><?= e($fact['label']); ?></dt>
            <dd class="exam-fact-value text-xl font-semibold leading-[1.3] color-strong
              md:text-2xl"><?= e($fact['value']); ?></dd>
          </div>
        <?php endforeach; ?>
      </dl>
      <p class="exam-format mt-4 text-sm">In-person, computer-based · English &amp; Malay</p>
      <details class="exam-topics mt-4 border-t border-tone-200">
        <summary class="exam-topics-label py-3 text-sm font-medium color-strong cursor-pointer">
          What does the exam cover?
        </summary>
        <p class="exam-topics-detail text-sm">
          The exam covers eight topics, including social KPIs and human rights (17%) and climate risk,
          carbon tax and greenhouse gas emissions (16%).
        </p>
      </details>
    </div>
  </div>
  <ol class="camp-modules container grid md:grid-cols-2 divide-y divide-tone-300 gap-x-10">
      <li class="py-2">Introduction: evolution of ESG in Malaysia and globally</li>
      <li class="py-2">ESG in the Malaysian business context</li>
      <li class="py-2">Regulatory and reporting frameworks, 2025/2026</li>
      <li class="py-2">ESG governance: board accountability and integration</li>
      <li class="py-2">Materiality assessment and stakeholder engagement</li>
      <li class="py-2">ESG governance structures in Malaysian corporations</li>
      <li class="py-2">Climate risk, carbon reporting and transition strategies</li>
      <li class="py-2">ESG reporting, assurance and compliance frameworks</li>
      <li class="py-2">Framework comparison and sectoral examples</li>
  </ol>
</section>
