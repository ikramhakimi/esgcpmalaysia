<?php

$page_title       = 'Register · ' . seed('curriculum.programme.name');
$page_current     = 'register';
$page_description = seed('curriculum.programme.summary');

$register_programme = seed('curriculum.programme', []);
$register_event     = seed('curriculum.event', []);
$register_plans     = seed('curriculum.pricing.plans', []);
$register_audience  = $register_programme['audience_list'] ?? [];

// Pre-selects the pass chosen on the pricing section, e.g. register?plan=premium.
$register_plan_names = array_map(fn($plan) => strtolower($plan['name']), $register_plans);
$register_plan_param = strtolower((string) ($_GET['plan'] ?? ''));
$register_plan       = in_array($register_plan_param, $register_plan_names, true)
  ? $register_plan_param
  : ($register_plan_names[0] ?? '');

$register_languages = [
  ['value' => 'english', 'label' => 'English'],
  ['value' => 'malay',   'label' => 'Bahasa Melayu'],
];

$register_payers = [
  ['value' => 'self',     'label' => 'Myself'],
  ['value' => 'employer', 'label' => 'My employer'],
];

$register_sector_options = array_merge(
  [['value' => '', 'label' => 'Select your profession']],
  array_map(fn($audience) => ['value' => $audience, 'label' => $audience], $register_audience)
);

$register_details_fields = [
  [
    'id'           => 'register-name',
    'label'        => 'Full Name',
    'name'         => 'full_name',
    'helper'       => 'As shown on your IC or passport. This name appears on your certificate.',
    'autocomplete' => 'name',
    'required'     => true,
  ],
  [
    'id'       => 'register-nationality',
    'label'    => 'Nationality',
    'type'     => 'select',
    'name'     => 'nationality',
    'value'    => 'malaysian',
    'options'  => [
      ['value' => 'malaysian', 'label' => 'Malaysian'],
      ['value' => 'other',     'label' => 'Other'],
    ],
    'required' => true,
  ],
  [
    'id'       => 'register-identity',
    'label'    => 'IC or Passport Number',
    'name'     => 'identity_number',
    'helper'   => 'Bring the same document on exam day.',
    'required' => true,
  ],
  [
    'id'           => 'register-email',
    'label'        => 'Email',
    'type'         => 'email',
    'name'         => 'email',
    'helper'       => 'We send your confirmation and joining details here.',
    'autocomplete' => 'email',
    'required'     => true,
  ],
];

$register_phone_field = [
  'id'          => 'register-phone',
  'label'       => 'Mobile Number',
  'name'        => 'phone',
  'before'      => '+60',
  'placeholder' => '12 345 6789',
  'inputmode'   => 'tel',
  'required'    => true,
];

$register_work_fields = [
  [
    'id'           => 'register-job-title',
    'label'        => 'Job Title',
    'name'         => 'job_title',
    'autocomplete' => 'organization-title',
    'required'     => true,
  ],
  [
    'id'           => 'register-organisation',
    'label'        => 'Organisation',
    'name'         => 'organisation',
    'helper'       => 'Leave blank if you are a student or registering on your own.',
    'autocomplete' => 'organization',
  ],
  [
    'id'       => 'register-sector',
    'label'    => 'Profession',
    'type'     => 'select',
    'name'     => 'sector',
    'options'  => $register_sector_options,
    'required' => true,
  ],
];

$register_billing_fields = [
  [
    'id'           => 'register-company',
    'label'        => 'Company Name',
    'name'         => 'company_name',
    'autocomplete' => 'organization',
  ],
  [
    'id'    => 'register-company-number',
    'label' => 'Company Registration Number',
    'name'  => 'company_number',
  ],
  [
    'id'    => 'register-billing-address',
    'label' => 'Billing Address',
    'type'  => 'textarea',
    'name'  => 'billing_address',
    'rows'  => 3,
  ],
  [
    'id'    => 'register-billing-name',
    'label' => 'Billing Contact Name',
    'name'  => 'billing_name',
  ],
  [
    'id'     => 'register-billing-email',
    'label'  => 'Billing Contact Email',
    'type'   => 'email',
    'name'   => 'billing_email',
    'helper' => 'We send the invoice to this address.',
  ],
];

$register_extra_fields = [
  [
    'id'      => 'register-dietary',
    'label'   => 'Dietary Requirements',
    'type'    => 'select',
    'name'    => 'dietary',
    'options' => [
      ['value' => 'none',       'label' => 'None'],
      ['value' => 'vegetarian', 'label' => 'Vegetarian'],
      ['value' => 'vegan',      'label' => 'Vegan'],
      ['value' => 'other',      'label' => 'Other (tell us below)'],
    ],
  ],
  [
    'id'     => 'register-notes',
    'label'  => 'Access or Dietary Notes',
    'type'   => 'textarea',
    'name'   => 'notes',
    'helper' => 'Tell us about allergies, mobility needs, or anything else we should prepare for.',
    'rows'   => 2,
  ],
  [
    'id'    => 'register-promo',
    'label' => 'Promo Code',
    'name'  => 'promo_code',
  ],
];

$register_consents = [
  [
    'id'       => 'register-terms',
    'label'    => 'I agree to the terms and conditions and privacy notice.',
    'name'     => 'terms',
    'required' => true,
  ],
  [
    'id'    => 'register-updates',
    'label' => 'Email me about future ESGCP programmes.',
    'name'  => 'updates',
  ],
];

$register_section_class = 'register-section flex flex-col gap-6 pt-8 border-t border-tone-300';
$register_title_class   = 'register-section-title font-semibold text-lg color-strong';

?>
<div class="site-content min-h-[calc(100vh-1.25rem)] m-2.5 rounded-lg bg-tone-200">
  <div class="register w-full max-w-2xl mx-auto px-6 py-12 md:py-20">
    <a href="<?= e(asset_url('home-curriculum')); ?>" class="register-back inline-flex items-center gap-2 text-sm link">
      <?php svg('arrow-left-s-line', 'size-5'); ?>
      <span>Back to Programme</span>
    </a>

    <header class="register-header mt-8">
      <h1 class="register-title font-semibold text-4xl color-strong md:text-5xl">Register for ESGCP</h1>
      <p class="register-description mt-4 text-base color-default">
        <?= e($register_event['dates_label']); ?> · <?= e($register_event['venue_full']); ?>.
        Three days of training, ending with the ESGCP exam.
      </p>
    </header>

    <form action="#" method="post" class="register-form flex flex-col gap-8 mt-10 p-6 rounded-xl bg-white md:p-10">
      <fieldset class="register-section flex flex-col gap-6">
        <legend class="<?= $register_title_class; ?> float-left w-full">Your pass</legend>

        <fieldset class="field">
          <legend class="field-label">Pass</legend>
          <div class="flex flex-col items-start gap-2">
            <?php foreach ($register_plans as $register_plan_item): ?>
              <?php $register_plan_value = strtolower($register_plan_item['name']); ?>
              <?php component('forms/choice', [
                'id'      => 'register-plan-' . $register_plan_value,
                'label'   => $register_plan_item['name'] . ' · ' . $register_plan_item['price'],
                'type'    => 'radio',
                'name'    => 'plan',
                'value'   => $register_plan_value,
                'checked' => $register_plan_value === $register_plan,
              ]); ?>
            <?php endforeach; ?>
          </div>
        </fieldset>

        <fieldset class="field">
          <legend class="field-label">Exam Language</legend>
          <div class="flex flex-wrap gap-x-6 gap-y-3">
            <?php foreach ($register_languages as $register_index => $register_language): ?>
              <?php component('forms/choice', [
                'id'      => 'register-language-' . $register_language['value'],
                'label'   => $register_language['label'],
                'type'    => 'radio',
                'name'    => 'exam_language',
                'value'   => $register_language['value'],
                'checked' => $register_index === 0,
              ]); ?>
            <?php endforeach; ?>
          </div>
        </fieldset>
      </fieldset>

      <fieldset class="<?= $register_section_class; ?>">
        <legend class="<?= $register_title_class; ?> float-left w-full">Your details</legend>
        <?php foreach ($register_details_fields as $register_field): ?>
          <?php component('forms/field', $register_field); ?>
        <?php endforeach; ?>
        <?php component('forms/input-group', $register_phone_field); ?>
        <?php foreach ($register_work_fields as $register_field): ?>
          <?php component('forms/field', $register_field); ?>
        <?php endforeach; ?>
      </fieldset>

      <fieldset class="<?= $register_section_class; ?>">
        <legend class="<?= $register_title_class; ?> float-left w-full">Payment</legend>

        <fieldset class="field">
          <legend class="field-label">Who Is Paying?</legend>
          <div class="flex flex-wrap gap-x-6 gap-y-3">
            <?php foreach ($register_payers as $register_index => $register_payer): ?>
              <?php component('forms/choice', [
                'id'      => 'register-payer-' . $register_payer['value'],
                'label'   => $register_payer['label'],
                'type'    => 'radio',
                'name'    => 'payer',
                'value'   => $register_payer['value'],
                'checked' => $register_index === 0,
              ]); ?>
            <?php endforeach; ?>
          </div>
        </fieldset>

        <div class="register-billing flex flex-col gap-6 p-5 rounded-lg bg-tone-100">
          <div>
            <h2 class="register-billing-title font-medium text-base color-strong">Employer billing</h2>
            <p class="register-billing-description mt-1 text-sm color-default">
              Fill this in only if your employer is paying. We will send an invoice instead of taking payment now.
            </p>
          </div>
          <?php component('forms/choice', [
            'id'    => 'register-hrd-corp',
            'label' => 'We are claiming through ' . $register_programme['hrd_corp']['label']
              . ' (programme no. ' . $register_programme['hrd_corp']['number'] . ').',
            'name'  => 'hrd_corp',
          ]); ?>
          <?php foreach ($register_billing_fields as $register_field): ?>
            <?php component('forms/field', $register_field); ?>
          <?php endforeach; ?>
        </div>
      </fieldset>

      <fieldset class="<?= $register_section_class; ?>">
        <legend class="<?= $register_title_class; ?> float-left w-full">Anything else</legend>
        <?php foreach ($register_extra_fields as $register_field): ?>
          <?php component('forms/field', $register_field); ?>
        <?php endforeach; ?>
      </fieldset>

      <div class="register-actions flex flex-col items-start gap-6 pt-8 border-t border-tone-300">
        <div class="flex flex-col items-start gap-3">
          <?php foreach ($register_consents as $register_consent): ?>
            <?php component('forms/choice', $register_consent); ?>
          <?php endforeach; ?>
        </div>
        <?php component('button', [
          'label'   => 'Continue to Payment',
          'element' => 'button',
          'type'    => 'submit',
          'size'    => 'large',
          'variant' => 'pill',
          'icon'    => '',
          'class'   => 'w-full sm:w-auto',
        ]); ?>
      </div>
    </form>
  </div>
</div>
