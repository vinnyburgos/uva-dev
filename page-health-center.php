<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Centro de Saúde ?>

<main class="page page--health">
  <?php include 'health-center.php'; ?>

  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>
