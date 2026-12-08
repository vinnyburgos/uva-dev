<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Simulador de Desconto ?>

<main class="page page--simulator">
  <?php include 'simulator.php'; ?>

  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>
