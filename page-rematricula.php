<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Rematrícula ?>

<main class="page page--rematricula">
  <?php get_template_part('template-part/template/template', 'rematricula'); ?>

  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>
