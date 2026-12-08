<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Evento ?>

<main class="page page--template">
  <?php get_template_part('template-part/pages/event/event', 'internal', null); ?>
  <?php get_template_part('events-cta', 'events-cta', null);?>
  <?php include 'events-cta.php'; ?>
  <?php include 'news-cta.php'; ?>
  <?php include 'blog-cta.php'; ?>
  <?php include 'doubts.php'; ?>

  <?php include 'modais.php'; ?>
  </main>
  <?php get_footer(); ?>
