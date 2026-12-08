<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Home 
?>

<div class="main-slider__wrapper">
  <?php include 'slider.php'; ?>
</div>
<?php include 'stats.php'; ?>

<?php include 'template-part/pages/home/most-popular-courses.php'; ?>
<?php include 'template-part/pages/home/medicina.php'; ?>

<?php include 'tradition.php'; ?>
<?php include 'campus.php'; ?>
<?php include 'registration.php'; ?>

<?php include 'template-part/depoimentos.php';  ?>

<?php include 'template-part/pages/home/happens-in-uva.php'; ?>
<?php include 'template-part/pages/home/our-network.php'; ?>

<div style="display: block; width: 100%; text-align: center;">
  <?php
  echo $texto_legal = get_field('texto_legal', 18663); //necessario mudar definição para exibição através do ID da página.
  ?>
</div>

<?php include 'doubts.php'; ?>

<?php include 'modais.php'; ?>

<?php get_footer(); ?>