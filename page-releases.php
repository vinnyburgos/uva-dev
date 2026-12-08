<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Releases ?>

<main class="page page--release">
  <?php include 'releases-list.php'; ?>
  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>
