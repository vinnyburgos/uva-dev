<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Confirmação de ingresso ?>

<main class="page page--confirmacao">
  <?php include 'admission-banner.php'; ?>
  <?php include 'confirmation.php'; ?>
  <?php include 'doubts.php'; ?>

  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>
