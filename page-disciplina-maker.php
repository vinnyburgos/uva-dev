<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Disciplina maker ?>

<main class="page page--template page--disciplina-maker">
  <?php get_template_part('template-part/template/template', 'maker-discipline'); ?>
  <?php include 'doubts.php'; ?>
  <br/><br/><br/>
  <?php include 'more-library.php'; ?>

  <?php include 'modais.php'; ?>
</main>

<?php get_footer(); ?>
