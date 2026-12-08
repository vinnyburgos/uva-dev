<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: FAQ - Home ?>

<main class="page page--template">
  <?php get_template_part('template-part/pages/questions/questions', 'aluno', null); ?>

  <?php include 'modais.php'; ?>
</div>
<?php get_footer(); ?>