<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Cursos In Company ?>

<main class="page page--template page--disciplina-maker">
  <?php get_template_part('template-part/template/template', 'cursos-in-company'); ?>
  <?php include 'doubts.php'; ?>

  <?php include 'modais.php'; ?>
</main>

<?php get_footer(); ?>
