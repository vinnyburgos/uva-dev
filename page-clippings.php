<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Clippings ?>

<main class="page page--release">
  <?php include 'clippings-list.php'; ?>

  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>
