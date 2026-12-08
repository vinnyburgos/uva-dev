<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Calendário acadêmico ?>

<main class="page page--release">
  <?php include 'academic-calendar.php'; ?>

  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>
