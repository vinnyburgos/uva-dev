<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Bolsa de Estudos ?>

<main class="page page--bolsa-de-estudos">
  <?php get_template_part('template-part/payment-offers/payment-offers', 'scholarship'); ?>
  <?php include 'discount-cta.php'; ?>
  <?php include 'admission-forms.php'; ?>
  <?php include 'doubts.php'; ?>

  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>
