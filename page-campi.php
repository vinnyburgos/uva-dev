<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Campi ?>

<main class="page page--campi">
  <?php get_template_part('template-part/pages/campi/campi', 'campis-polos'); ?>
  <?php include 'template-part/sections/sections-facilities-2.php'; ?>
   <br/><br/><br/>
  <?php include 'more-library.php'; ?>

  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>

