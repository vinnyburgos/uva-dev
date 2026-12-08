<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php
    // Template Name: Clipping Item
    // Template Post Type: clippings
?>

<main class="page page--release">
  <section class="banner banner--simple">
    <div class="banner__wrapper">
      <ul class="banner__breadcrumb">
        <!-- <li><a href="#">breadcrumbs</a></li> -->
      </ul>
      <h1 class="banner__title">Clippings</h1>
    </div>

    <img class="banner__image desktop-only" src="<?php echo $pathToImages . 'clipping-mock/banner.png'?>"
      alt="" />
    <img class="banner__image mobile-only" src="<?php echo $pathToImages . 'clipping-mock/banner-mobile.png'?>"
      alt="" />
  </section>

  <div class="release__wrapper">
      <?php while ( have_posts() ) : the_post(); ?>
          <section class="release release--about">
              <a class="release__goback" href="javascript:history.go(-1)">Voltar</a>
              <h2 class="release__title">
                  <?php single_post_title(); ?>
              </h2>
              <h3 class="release__subtitle">
                  <?php the_field('clipping_subtitulo'); ?>
              </h3>
          </section>
          <section class="release release--content">
              <?php the_content(); ?>
          </section>
      <?php endwhile; ?>
      
      <!-- <?php include 'news-list.php';?> -->
  </div>

  <?php include 'modais.php'; ?>
</main>
<?php get_footer(); ?>
