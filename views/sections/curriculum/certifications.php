<?php

$exam         = seed('curriculum.exam', []);
$exam_facts   = $exam['facts'] ?? [];
$exam_modules = $exam['modules'] ?? [];

?>
<section class="certifications pt-30 md:pt-40" aria-labelledby="certifications-heading">
  <div class="section-container w-full max-w-6xl mx-auto px-6">
    <div class="section-header pb-6 border-b border-tone-300">
      <h2 id="certifications-heading" class="section-title font-normal text-base color-strong">
        Professional certification
      </h2>
    </div>
    <div class="certifications-body grid gap-10 py-8 md:grid-cols-2 md:gap-16 md:py-12">
      <div class="certifications-intro">
        <h3 class="certifications-title font-semibold text-2xl color-strong md:text-3xl">
          <?= e($exam['title']); ?>
        </h3>
        <p class="certifications-description max-w-md mt-2 text-base color-default">
          <?= e($exam['description']); ?>
        </p>
        <dl class="exam-facts grid grid-cols-3 gap-3 mt-8">
          <?php foreach ($exam_facts as $exam_fact): ?>
            <div class="exam-fact flex flex-col">
              <dt class="exam-fact-label text-xs color-muted"><?= e($exam_fact['label']); ?></dt>
              <dd class="exam-fact-value font-semibold text-2xl color-strong md:text-3xl"><?= e($exam_fact['value']); ?></dd>
            </div>
          <?php endforeach; ?>
        </dl>
        <p class="exam-format mt-6 text-sm color-default"><?= e($exam['format']); ?></p>
        <a
          class="link inline-flex items-center h-11 mt-2 text-sm font-medium"
          href="<?= e(seed('curriculum.links.handbook')); ?>"
        >
          Read the Exam Handbook
        </a>
      </div>
      <div class="exam-modules">
        <h3 class="exam-modules-title text-sm color-muted">What the exam covers</h3>
        <ol class="exam-modules-list mt-3 divide-y divide-tone-300">
          <?php foreach ($exam_modules as $exam_module): ?>
            <li class="exam-module flex items-start gap-3 py-3 text-base color-strong">
              <?php svg('checkbox-circle-line', 'exam-module-icon size-5 shrink-0 mt-0.5 text-violet-700'); ?>
              <span class="exam-module-text"><?= e($exam_module); ?></span>
            </li>
          <?php endforeach; ?>
        </ol>
      </div>
    </div>
  </div>
</section>
