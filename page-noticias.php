<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Notícias ?>

<main class="page page--release page--noticias">
  <?php include 'news-list.php'; ?>

  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>
