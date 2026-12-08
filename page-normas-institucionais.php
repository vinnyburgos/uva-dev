<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Normas Institucionais ?>

<main class="page page--template page--normas-institucionais">
  <?php get_template_part('template-part/template/template', 'institutional-norms'); ?>
  <?php include 'doubts.php'; ?>
  <br/><br/><br/>
  <?php include 'more-library.php'; ?>

  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>
