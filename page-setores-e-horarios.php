<?php  get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Setores e horários ?>

<main class="page page--release">
  <?php include 'sectors-and-times.php'; ?>

  <?php include 'modais.php'; ?>
</main>

<?php get_footer(); ?>