<?php

$whatsapp_url = 'https://wa.me/60125496238';
$topics       = [
  ['value' => 'next training intake', 'label' => 'The next training intake'],
  ['value' => 'examination', 'label' => 'An examination session'],
  ['value' => 'corporate team registration', 'label' => 'Corporate team registration'],
  ['value' => 'HRD Corp claim process', 'label' => 'HRD Corp claims'],
];
$default_message = 'Hello, I’d like to enquire about the ESGCP next training intake. '
  . 'Could you share the details and registration process?';

$close_button = [
  'label'    => 'Close Enquiry',
  'element'  => 'button',
  'color'    => 'ghost',
  'variant'  => 'icon-only',
  'icon'     => 'close-line',
  'js_hook'  => 'js-component-modal-close',
];
$continue_button = [
  'label'   => 'Continue on WhatsApp',
  'href'    => $whatsapp_url . '?text=' . rawurlencode($default_message),
  'color'   => 'primary',
  'icon'    => 'whatsapp-line',
  'js_hook' => 'js-component-home-whatsapp',
];
?>
<dialog id="enquiry-dialog" aria-labelledby="enquiry-title" aria-describedby="enquiry-description"
  class="enquiry-dialog w-full max-w-md mx-auto my-6 p-5 rounded-xl border border-tone-200 bg-white shadow-sm
    sm:p-6 js-component-modal">
  <header class="enquiry-header flex items-start justify-between gap-3">
    <h2 id="enquiry-title" class="enquiry-title text-2xl font-semibold leading-tight text-balance color-strong">
      Let’s find the right way forward.
    </h2>
    <?php component('button', $close_button); ?>
  </header>
  <p id="enquiry-description" class="enquiry-description mt-3 text-sm color-default">
    Speak to the ESGCP programme team about training, examinations or registering your organisation’s team.
  </p>
  <div class="enquiry-content mt-5">
    <?php component('forms/field', [
      'id'      => 'enquiry-topic',
      'type'    => 'select',
      'label'   => 'I’d Like to Know About',
      'options' => $topics,
      'value'   => $topics[0]['value'],
    ]); ?>
    <p class="enquiry-hint mt-3 text-xs color-muted">
      Opens WhatsApp with a draft enquiry. You can review the message before sending it.
    </p>
  </div>
  <div class="enquiry-action mt-5"><?php component('button', $continue_button); ?></div>
</dialog>
