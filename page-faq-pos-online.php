<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: FAQ - Pós Online?>

<main class="page page--template">
  <?php get_template_part('template-part/pages/questions/questions', 'pos', null); ?>

  <?php include 'modais.php'; ?>
</div>
<?php get_footer(); ?>