<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Financiamento ?>

<main class="page page--financiamento">
  <?php get_template_part('template-part/payment-offers/payment-offers', 'finance'); ?>
  <?php include 'discount-cta.php'; ?>
  <?php include 'admission-forms.php'; ?>
  <?php include 'doubts.php'; ?>

  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>
