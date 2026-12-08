<section class="banner banner--simple">
  <div class="banner__wrapper">
    <ul class="banner__breadcrumb">
      <!-- <li><a href="#">breadcrumbs</a></li> -->
    </ul>
    <h1 class="banner__title">Releases</h1>
  </div>

  <img class="banner__image desktop-only" src="<?php echo $pathToImages . 'releases/releases-banner-desktop.jpg'?>"
    alt="Releases" />
  <img class="banner__image mobile-only" src="<?php echo $pathToImages . 'releases/releases-banner-mobile.jpg'?>"
    alt="Releases" />
</section>

<?php
  $groupAboutReleases = get_field('sobre_releases');
  $titleAboutReleases = $groupAboutReleases['titulo'];
  $descriptionAboutReleases = $groupAboutReleases['descricao'];
?>
<div class="releases__wrapper">
    <section class="releases releases--about">
        <h2 class="releases__title">
          <?php the_title(); ?>
        </h2>
        <p class="releases__description">
          <?php the_content(); ?>
        </p>
    </section>
    <section class="releases releases--list">
    <?php
      $args = array(
          'post_type'      => 'releases',
          'posts_per_page' => -1,
      );
      $loop = new WP_Query($args);
      while ( $loop->have_posts() ) {
        $loop->the_post();
        ?>
        <div class="releases--list__item">
          <h3><?php the_title(); ?></h3>
          <p><?php the_field('release_resumo'); ?></p>
          <a href="<?php the_permalink(); ?>">Ver release completa</a>
        </div>
    <?php } ?>
    </section>

    <?php wp_reset_postdata(); ?>

    
  
  
</div>
