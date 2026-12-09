<section aria-labelledby="closing-title" class="section lg:px-6">
  <div class="container">
    <div class="section-banner flex flex-wrap items-center justify-between gap-6 p-6 rounded-2xl bg-emerald-50 md:p-8">
      <div class="section-copy">
        <h2 id="closing-title" class="section-title text-3xl font-semibold leading-tight color-strong md:text-4xl">
          Better knowledge. More meaningful change.
        </h2>
        <p class="section-description mt-3">Take the next step in your ESG learning journey.</p>
      </div>
      <?php component('button', [
        'label'         => 'Let’s Talk About ESGCP',
        'href'          => 'https://wa.me/60125496238',
        'color'         => 'primary',
        'aria_controls' => 'enquiry-dialog',
        'js_hook'       => 'js-component-modal-open',
      ]); ?>
    </div>
  </div>
</section>
