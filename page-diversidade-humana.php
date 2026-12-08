<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Diversidade humana ?>

<main class="page page--template page--diversidade-humana">
  <?php get_template_part('template-part/template/template', 'human-diversity'); ?>
  <?php include 'doubts.php'; ?>
  <br/><br/><br/>
  <?php include 'more-library.php'; ?>

  <?php include 'modais.php'; ?>
</main>

<?php get_footer(); ?>

