<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Ingresso ?>

<main class="page page--ingresso">
  <?php include 'admission.php'; ?>
  <?php include 'doubts.php'; ?>

  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>
