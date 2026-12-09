<?php

/**
 * Component: Faculty headline
 * Purpose: Renders a Faculty section title with optional context.
 * Structure: Optional eyebrow, heading, and optional description.
 * Data: id, title, eyebrow, description, description_class, variant (hero, inverse, or screen-reader).
 */
$variant     = $variant ?? '';
$is_hero     = $variant === 'hero';
$is_inverse  = $variant === 'inverse';
$label_class = $is_hero ? 'hero-label' : 'section-label';
$label_color = $is_inverse ? 'color-invert-default' : 'color-positive';
$title_color = $is_inverse ? 'color-invert-strong' : 'color-strong';
$title_class = $variant === 'screen-reader' ? 'sr-only'
  : 'section-title mt-3 text-3xl font-semibold text-balance ' . $title_color . ' md:text-5xl';

?>

<?php if (!empty($eyebrow)): ?>
  <p class="<?= e($label_class); ?> text-xs font-semibold tracking-wide uppercase <?= e($label_color); ?>">
    <?= e($eyebrow); ?>
  </p>
<?php endif; ?>
<?php if ($is_hero): ?>
  <h1 id="<?= e($id); ?>" class="hero-title mt-4 text-3xl font-semibold leading-tight text-balance color-strong
    md:text-5xl">
    <?= e($title); ?>
  </h1>
<?php else: ?>
  <h2 id="<?= e($id); ?>" class="<?= e($title_class); ?>"><?= e($title); ?></h2>
<?php endif; ?>
<?php if (!empty($description)): ?>
  <p class="<?= e($description_class ?? 'section-description mt-4 text-lg'); ?>"><?= e($description); ?></p>
<?php endif; ?>
