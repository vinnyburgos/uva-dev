<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Inscrição vestibular presencial ?>

<main class="page page--inscricao">
  <?php include 'admission-banner.php'; ?>
  <?php include 'subscription-presential.php'; ?>
  <?php include 'doubts.php'; ?>

  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>
