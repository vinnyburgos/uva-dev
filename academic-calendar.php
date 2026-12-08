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
      <div class="releases__description releases__description--section">
        <?php if( have_rows('links-adicionais-url-links') ): ?>
          <div class="additional-links">
            <?php while( have_rows('links-adicionais-url-links') ) : the_row();

            $link = get_sub_field('links-adicionais-url-link');
            $link_text = get_sub_field('links-adicionais-url-texto');
            ?>
              <a class="additional-link" href="<?php echo $link; ?>"><?php echo $link_text; ?></a>
            <?php endwhile; ?>
          </div>
        <?php endif; ?>

        <?php the_content(); ?>
      </div>
  </section>

  <?php include 'academic-life-slider.php'; ?>
</div>