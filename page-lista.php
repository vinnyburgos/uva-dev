<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Lista ?>

<script>
  $( document ).ready(function() {
    setTimeout ( function(){
      $('body > main > section.courses > div.courses__top > div > div.courses__filters > div.courses__filter.courses__filter--search > div > div.filter__button.filter__button--search.active').click();
    }, 300);
  });
</script>

<main class="page page--lista">
  <?php include 'intro.php'; ?>
  <?php include 'courses.php'; ?>
  <?php include 'cta-tests.php'; ?>
  <!-- ?php include 'cta-collab.php'; ? -->
  <?php include 'facilities.php'; ?>
  <?php include 'campus-diff.php'; ?>
  <?php get_template_part('template-part/sections/sections', 'depoiments'); ?>
  <?php include 'doubts.php'; ?>

  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>