<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Atendimento ?>

<main class="page page--atendimento">
  <?php get_template_part('template-part/attendance/attendance', 'attendance'); ?>
  <br/><br/><br/>
  <?php include 'more-library.php'; ?>

  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>
