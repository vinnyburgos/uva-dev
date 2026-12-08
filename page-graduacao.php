<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Graduação ?>

<main class="page page--graduacao">

  <?php get_template_part('template-part/pages/graduation/graduation', 'introduction'); ?>
  <?php get_template_part('template-part/pages/graduation/graduation', 'types'); ?>
  <?php get_template_part('template-part/pages/graduation/graduation', 'benefits'); ?>

  <?php include 'doubts.php'; ?>
  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>
