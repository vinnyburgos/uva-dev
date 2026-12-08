<?php get_header(); ?>
<?php
  $pathToImages = get_template_directory_uri() . '/dist/images/';
  $fieldsDistance = get_field('campos_modalidade_ead');
  $fieldsPresential = get_field('campos_modalidade_presencial');
  $fieldsSemiPresential = get_field('campos_modalidade_semipresencial');
?>
<?php // Template Name: Curso ?>

<main class="page page--curso">
  <?php include 'course.php'; ?>

  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>