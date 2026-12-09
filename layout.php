<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($page_title ?? 'ESGCP Malaysia'); ?></title>
  <?php if (!empty($page_description)): ?>
    <meta name="description" content="<?= e($page_description); ?>">
  <?php endif; ?>
  <?php // Optional SEO tags: pages opt in with $page_canonical, $page_robots, $page_image, $page_schema. ?>
  <?php if (!empty($page_robots)): ?>
    <meta name="robots" content="<?= e($page_robots); ?>">
  <?php endif; ?>
  <?php if (!empty($page_canonical)): ?>
    <link rel="canonical" href="<?= e($page_canonical); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= e($page_canonical); ?>">
    <meta property="og:title" content="<?= e($page_title ?? ''); ?>">
    <?php if (!empty($page_description)): ?>
      <meta property="og:description" content="<?= e($page_description); ?>">
    <?php endif; ?>
  <?php endif; ?>
  <?php if (!empty($page_image)): ?>
    <meta property="og:image" content="<?= e($page_image); ?>">
    <meta name="twitter:card" content="summary_large_image">
  <?php endif; ?>
  <?php if (!empty($page_schema)): ?>
    <script type="application/ld+json"><?= json_encode($page_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?></script>
  <?php endif; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <?php
  $font_url = 'https://fonts.googleapis.com/css2?';
  if (!empty($page_display_font)) {
    $font_url .= 'family=' . rawurlencode($page_display_font) . '&';
  }
  $font_url .= 'family=Stack+Sans+Notch:wght@200..700&family=Stack+Sans+Text:wght@200..700&display=swap';
  ?>
  <link href="<?= e($font_url); ?>" rel="stylesheet">
  <?php $stylesheet = 'assets/build/app.css'; ?>
  <?php if (is_file(__DIR__ . '/' . $stylesheet)): ?>
    <link rel="stylesheet" href="<?= e(asset_url($stylesheet)); ?>?v=<?= filemtime(__DIR__ . '/' . $stylesheet); ?>">
  <?php endif; ?>
  <?php foreach ($page_styles ?? [] as $style_path): ?>
    <link rel="stylesheet" href="<?= e(asset_url($style_path)); ?>?v=<?= filemtime(__DIR__ . '/' . $style_path); ?>">
  <?php endforeach; ?>
  <?php foreach ($page_scripts ?? [] as $script_name): ?>
    <?php $script_path = 'assets/js/' . $script_name . '.js'; ?>
    <script src="<?= e(asset_url($script_path)); ?>?v=<?= filemtime(__DIR__ . '/' . $script_path); ?>" defer></script>
  <?php endforeach; ?>
</head>
<body class="text-base text-pretty color-default">
  <?php if (!empty($page_has_main)): ?>
    <?= $content ?? ''; ?>
  <?php else: ?>
    <main>
      <?= $content ?? ''; ?>
    </main>
  <?php endif; ?>
</body>
</html>
