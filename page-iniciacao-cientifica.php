<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Iniciação científica ?>

<main class="page page--template page--iniciacao-cientifica">
  <?php get_template_part('template-part/template/template', 'scientific'); ?>
  <?php include 'doubts.php'; ?>
  <br/><br/><br/><br/>
  <?php include 'more-library.php'; ?>

  <?php include 'modais.php'; ?>
</main>

<?php get_footer(); ?>
