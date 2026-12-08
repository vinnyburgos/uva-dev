<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Pós-Graduação e MBA ?>

<main class="page page--template page--disciplina-maker">
<style>
    .template__paragraph > img {
      max-width: 100%;
      width: auto;
    }
  </style>
  <?php get_template_part('template-part/template/template', 'pos-graduacao-e-mba'); ?>
  <!-- <?php include 'doubts.php'; ?> -->

  <?php include 'modais.php'; ?>
</main>

<?php get_footer(); ?>