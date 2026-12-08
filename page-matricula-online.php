<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Matrícula Online ?>

<main class="page page--matricula-online">
  <?php include 'admission-banner-online.php'; ?>
  <?php include 'subscription-online-diff.php'; ?>
  <?php include 'doubts.php'; ?>

  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>



