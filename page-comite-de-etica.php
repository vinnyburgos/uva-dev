<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Comitê de ética ?>

<main class="page page--template page--comite-de-etica">
  <?php get_template_part('template-part/template/template', 'ethics-committee'); ?>
  <?php include 'doubts.php'; ?>
   <br/><br/><br/>
  <?php include 'more-library.php'; ?>

  <?php include 'modais.php'; ?>
</main>

<?php get_footer(); ?>
