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
  <section class="releases releases--about releases--pressroom">
    <div>
      <h2 class="releases__title">
        <?php the_title(); ?>
      </h2>

      <div class="releases__description">
        <?php the_content(); ?>
      </div>
    </div>

    <?php
      $cargo = get_field('sala-de-imprensa-cargo');
      $nome = get_field('sala-de-imprensa-nome');
      $telefone = get_field('sala-de-imprensa-telefone');
    ?>

    <div class="pressroom__contact">
      <p class="contact__title">Contato:</p>

      <?php if($cargo) { ?>
        <p class="contact__subtitle"><?php echo strip_tags($cargo); ?>:</p>
      <?php } ?>

      <?php if($nome) { ?>
        <p class="contact__infos">Para mais informações, entrar em contato com: <strong><?php echo strip_tags($nome); ?></strong>
      <?php } ?>

      <?php if( have_rows('sala-de-imprensa-emails') ): ?>
        <div class="contact__links">
          <?php while( have_rows('sala-de-imprensa-emails') ) : the_row();
          $link = get_sub_field('sala-de-imprensa-email');
          ?>
            <a href="mailto:<?php echo $link; ?>"><?php echo $link; ?></a>
          <?php endwhile; ?>
        </div>
      <?php endif; ?>

      <?php if($telefone) { ?>
        <p class="contact__phone"><?php echo strip_tags($telefone); ?></p>
      <?php } ?>
    </div>
  </section>
  <?php
    $argsReleases = array(
      'post_type' => 'releases',
      'posts_per_page' => 3,
    );
    $releases = get_posts($argsReleases);
    $numberReleases = count($releases);
    $showReleases = $numberReleases > 0;
    wp_reset_postdata();
  ?>
  <?php if($showReleases) : ?>
  <div class="pressroom__section">
    <p class="section__title">Releases</p>

    <div class="section__grid">
      <?php
        $args = array(
            'post_type'      => 'releases',
            'posts_per_page' => 3,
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
    </div>

    <a href="/releases" class="btn btn--pink">Ver todas os releases</a>
  </div>
  <?php wp_reset_postdata(); ?>
  <?php endif;?>
  <?php
    $argsClippings = array(
      'post_type' => 'clippings',
      'posts_per_page' => 3,
    );
    $clippings = get_posts($argsClippings);
    $numberClippings = count($clippings);
    $showClippings = $numberClippings > 0;
    wp_reset_postdata();
  ?>
  <?php if($showClippings) : ?>
  <div class="pressroom__section">
    <p class="section__title">clippings</p>

    <div class="section__grid">
      <?php
        $args = array(
            'post_type'      => 'clippings',
            'posts_per_page' => 3,
        );
        $loop = new WP_Query($args);
        while ( $loop->have_posts() ) {
          $loop->the_post();
          ?>
          <div class="releases--list__item clipping">
            <h3><?php the_title(); ?></h3>
            <a href="<?php the_permalink(); ?>">Ver clipping completo</a>
          </div>
      <?php } ?>
    </div>

    <a href="/clippings" class="btn btn--pink">Ver todas os clippings</a>
  </div>
  <?php wp_reset_postdata(); ?>
  <?php endif;?>

</div>

