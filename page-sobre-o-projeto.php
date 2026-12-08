<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Sobre o projeto ?>

<main class="page page--template page--sobre-o-projeto">
  <?php get_template_part('template-part/template/template', 'about-the-project'); ?>
  <?php include 'doubts.php'; ?>
   <br/><br/><br/>
  <?php include 'more-library.php'; ?>

  <?php include 'modais.php'; ?>
</main>

<?php get_footer(); ?>
