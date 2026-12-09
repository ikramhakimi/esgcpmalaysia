<?php

$page_title       = seed('curriculum.meta.title');
$page_current     = 'home-curriculum';
$page_description = seed('curriculum.meta.description');
$page_scripts     = ['site-header', 'marquee', 'hero-chips', 'topic-tags', 'modal', 'curriculum-ticket'];

?>
<?php section('curriculum/ticket'); ?>
<div class="site-content min-h-[calc(100vh-1.25rem)] m-2.5 rounded-lg bg-tone-200 lg:ml-106">
<?php section('curriculum/_header'); ?>
<?php section('curriculum/hero'); ?>
<?php section('curriculum/highlights'); ?>
<?php section('curriculum/timer'); ?>
<?php section('curriculum/expect'); ?>
<?php section('curriculum/certifications'); ?>
<?php section('curriculum/agenda'); ?>
<?php section('curriculum/speakers'); ?>
<?php section('curriculum/topics'); ?>
<?php section('curriculum/highlights'); ?>
<?php section('curriculum/join'); ?>
<?php section('curriculum/testimonial'); ?>
<?php section('curriculum/venue'); ?>
<?php section('curriculum/pricing'); ?>
<?php section('curriculum/supporting-organizations'); ?>
<?php section('curriculum/cta'); ?>
<?php section('curriculum/_footer'); ?>
</div>
<?php component('partials/presentation-switcher', ['current_page' => $page_current]); ?>
<?php // Fixed frame masks content at the viewport edges so the panel keeps rounded corners while scrolling. ?>
<div class="site-frame pointer-events-none fixed inset-0 z-10" aria-hidden="true">
  <div class="site-frame-bar absolute inset-x-0 top-0 h-2.5 bg-white"></div>
  <div class="site-frame-bar absolute inset-x-0 bottom-0 h-2.5 bg-white"></div>
  <div
    class="site-frame-corner absolute top-2.5 left-2.5 size-2 lg:left-106
      bg-[radial-gradient(circle_at_100%_100%,transparent_0.5rem,white_calc(0.5rem+0.5px))]"
  ></div>
  <div
    class="site-frame-corner absolute top-2.5 right-2.5 size-2
      bg-[radial-gradient(circle_at_0_100%,transparent_0.5rem,white_calc(0.5rem+0.5px))]"
  ></div>
  <div
    class="site-frame-corner absolute bottom-2.5 left-2.5 size-2 lg:left-106
      bg-[radial-gradient(circle_at_100%_0,transparent_0.5rem,white_calc(0.5rem+0.5px))]"
  ></div>
  <div
    class="site-frame-corner absolute right-2.5 bottom-2.5 size-2
      bg-[radial-gradient(circle_at_0_0,transparent_0.5rem,white_calc(0.5rem+0.5px))]"
  ></div>
</div>
