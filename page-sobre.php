<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Sobre ?>

<main class="page page--sobre">
  <?php include 'about-banner.php'; ?>
  <?php include 'about-intro.php'; ?>
  <?php include 'about.php'; ?>
  <?php include 'doubts.php'; ?>
  <?php include 'more-library.php'; ?>
  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>
