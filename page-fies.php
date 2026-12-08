<?php include 'header-students.php'; ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Fies ?>

<main class="page page--fies">
  <?php get_template_part('template-part/payment-offers/payment-offers', 'finance-fies'); ?>
  <?php include 'discount-cta.php'; ?>
  <?php include 'admission-forms.php'; ?>

  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>
