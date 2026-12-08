<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Convênios ?>

<main class="page page--convenios">
  <?php get_template_part('template-part/payment-offers/payment-offers', 'covenants'); ?>
  <?php include 'discount-cta-diff.php'; ?>
  <?php include 'admission-forms.php'; ?>
  <?php include 'doubts.php'; ?>
 
  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>
