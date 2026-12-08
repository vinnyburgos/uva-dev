<?php
  $groupBanner = get_field('banner');
  $titleBanner = $groupBanner['titulo'];
  $bannerImageDesktopUrl = $groupBanner['banner_desktop']['url'];
  $bannerImageDesktopAlt = $groupBanner['banner_desktop']['alt'];
  $bannerImageMobileUrl = $groupBanner['banner_mobile']['url'];
  $bannerImageMobileAlt = $groupBanner['banner_mobile']['alt'];
?>

<section class="banner">
  <div class="banner__wrapper">
    <ul class="banner__breadcrumb">
      <!-- <li><a href="#">breadcrumbs</a></li> -->
    </ul>
    <h1 class="banner__title"><?php echo $titleBanner; ?></h1>
  </div>

  <img class="banner__image desktop-only" src="<?php echo $bannerImageDesktopUrl; ?>" alt="<?php echo $bannerImageDesktopAlt; ?>" />
  <img class="banner__image mobile-only" src="<?php echo $bannerImageMobileUrl; ?>" alt="<?php echo $bannerImageMobileAlt; ?>" />
</section>

<div class="releases__wrapper pb-100">
  <section class="releases releases--about">
      <h2 class="releases__title">
        <?php the_title(); ?>
      </h2>
      <div class="releases__description">
        <?php the_content(); ?>
      </div>
  </section>

  <div class="flex-group flex-group--diff">
    <div class="flex-group__content">

    <?php
    $args = array(
        'post_type' => 'parcerias',
        'order' => 'ASC'
    );

    $loop = new WP_Query($args);
    while ( $loop->have_posts() ) { $loop->the_post();
      $parceria_imagem = get_field('parceria_imagem');
      $parceria_texto = get_field('parceria_texto');
      $parceria_link = get_field('parceria_link');
    ?>
      <div class="flex-group__item">
        <?php if($parceria_imagem) { ?>
          <img class="flex-group__image" src="<?php echo $parceria_imagem['url'] ?>" alt="<?php echo $parceria_imagem['alt'] ?>" />
        <?php } ?>

        <div class="flex-group__text">
          <p class="flex-group__title"><?php the_title();?></p>

          <?php if($parceria_texto) { ?>
            <p class="flex-group__description">
              <?php echo strip_tags($parceria_texto) ?>
            </p>
          <?php } ?>

          <?php if($parceria_link) { ?>
            <a class="btn btn--pink" href="<?php echo $parceria_link ?>">Conferir</a>
          <?php } ?>
        </div>
      </div>
    <?php } ?>
    </div>
  </div>
</div>
