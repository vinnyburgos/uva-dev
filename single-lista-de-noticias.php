<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php
  $currentPost = get_post();
?>
<main class="page page--news-item">
  <section class="banner banner--simple">
    <div class="banner__wrapper">
      <ul class="banner__breadcrumb">
        <li><a href="#">breadcrumbs</a></li>
      </ul>
    </div>
    <img class="banner__image desktop-only" src="<?php echo $pathToImages . 'noticias/noticias-banner-desktop.jpg'?>"
      alt="Noticias" />
    <img class="banner__image mobile-only" src="<?php echo $pathToImages . 'releases/releases-banner-mobile.jpg'?>"
      alt="Noticias" />
  </section>
  <div class="news-item__wrapper">
    <?php while ( have_posts() ) : the_post(); ?>
    <div class="news-item__header">
      <section class="news-item news-item--about">
        <ul class="news-item--about__tags">
          <?php
          $tags = get_the_tags(get_post()->ID);
          if ( $tags ) :
            foreach ( $tags as $tag ) : ?>
          <li><?php echo esc_html( $tag->name ); ?></li>
          <?php endforeach; ?>
          <?php endif; ?>
        </ul>
        <p class="news-item--about__author-name">
          Por <?php the_author(); ?> | <span class="date"><?php the_date( 'd/m/Y' ); ?></span>
        </p>
        <h1 class="news-item__title">
          <?php single_post_title(); ?>
        </h1>
        <div class="news-item__share">

          <div class="news-item__share">
            <p class="news-item__share__text">Compartilhe</p>
            <?php
              $currentUrlPost = get_permalink();
            ?>
            <a href="https://facebook.com/sharer/sharer.php?u=<?php echo urlencode(utf8_encode($currentUrlPost));?>"
              target="_blank" rel="noopener" aria-label="Share on Facebook"><img
                src="<?php echo $pathToImages . '/noticies-mock/facebook-icon.svg'?>" alt=""></a>
            <a href=""><img src="<?php echo $pathToImages . '/noticies-mock/instagram-icon.svg'?>" alt=""></a>
            <a href="https://twitter.com/intent/tweet/?text=<?php echo strtoupper(urlencode($eventName));?>&amp;url=<?php echo urlencode(utf8_encode($currentUrlPost));?>"
              target="_blank" rel="noopener" aria-label="Share on Twitter"><img
                src="<?php echo $pathToImages . '/noticies-mock/twitter-icon.svg'?>" alt=""></a>
            <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode(utf8_encode($currentUrlPost));?>&title=<?php echo strtoupper(urlencode($eventName));?>&summary=<?php echo strtoupper(urlencode($eventName));?>&source=<?php echo urlencode(utf8_encode($currentUrlPost));?>"
              target="_blank" rel="noopener" aria-label="Share on LinkedIn">
              <img src="<?php echo $pathToImages . '/noticies-mock/linkedin-icon.svg'?>" alt=""></a>
          </div>
        </div>
        <p class="news-item--about__resume"><?php the_field('noticia_resumo'); ?></p>
      </section>
      <?php
        $typeMedia = get_field('tipo_de_midia_interna');
      ?>
      <?php if($typeMedia === 'image') : ?>
      <section class="news-item news-item--featured-image">
        <img class="banner__image" src="<?php the_field('noticia_imagem_destaque_interna'); ?>" alt="Imagem destaque" />
        <p><?php the_field('legenda_da_midia'); ?></p>
      </section>
      <?php endif;?>
      <?php if($typeMedia === 'video') : ?>
      <?php
        $thumbnailVideo = get_field('capa_do_video');
        $thumbnailVideoUrl = $thumbnailVideo['url'];
        $thumbnailVideoAlt = $thumbnailVideo['alt'];
        $phraseVideo = get_field('frase_do_video');
      ?>
      <section class="news-item news-item--featured-video">
        <div class="news-item--featured-video__thumbnail">
          <img class="banner__image" src="<?php echo $thumbnailVideoUrl; ?>" alt="<?php echo $thumbnailVideoAlt;?>" />
          <div class="news-item--featured-video__call-to-video">
            <img src="<?php echo $pathToImages . 'news-mock/play-icon.svg';?>" alt="Player Ícone">
            <span class="projects-uva__call-to-video__text"><?php echo $phraseVideo;?></span>
          </div>
        </div>
        <p class="news-item--featured-video__caption"><?php the_field('legenda_da_midia'); ?></p>
      </section>
      <?php endif;?>
    </div>
    <section class="news-item news-item--content">
      <?php echo get_field('conteudo'); ?>
      <?php
          $galleryImagesList = get_field('noticia_galeria_de_imagens', get_post()->ID);
        ?>
      <?php if($galleryImagesList) : ?>
      <div class="news-item__gallery">
        <?php
          $numberOfSliders = count($galleryImagesList);
        ?>
        <div
          class="news-item__gallery__sliders <?php echo $numberOfSliders >= 5 ? 'news-item__gallery__sliders--fade' : ''?> <?php echo wp_is_mobile() ? '' : 'swiper';?>">
          <ul class="news-item__gallery__sliders__list swiper-wrapper">
            <?php foreach($galleryImagesList as $galleryImageItem) : ?>
            <li class=" news-item__gallery__sliders__item swiper-slide">
              <img src="<?php echo $galleryImageItem['url'];?>" alt="<? echo $galleryImageItem['alt'];?>"
                class="news-item__gallery__sliders__image">
            </li>
            <?php endforeach; ?>
          </ul>
          <div class="news-item__gallery__sliders__button news-item__gallery__sliders__button__next swiper-button-next">
          </div>
          <div class="news-item__gallery__sliders__button news-item__gallery__sliders__button__prev swiper-button-prev">
          </div>
        </div>
      </div>
      <?php endif;?>
      <a class="news-item--content__goback" href="javascript:history.go(-1)">Voltar para notícias</a>
    </section>
    <?php endwhile; ?>
  </div>
  <section class="newsletter news--newsletter" data-fase="1">
    <div class="newsletter__wrapper">
      <div class="area-1">
        <p class="newsletter__title">Receba todo o conteúdo<br class="desktop-only" /> UVA<br class="mobile-only" /> em seu e-mail</p>
        <p class="newsletter__subtitle">Receba a programação completa da UVA, novidades, ofertas<br
            class="desktop-only" /> e informações exclusivas.</p>
      </div>

      <div class="area-2">
        <div class="newsletter__register">
          <input class="newsletter__input" type="text" placeholder="Nome" name="newsletter-name" />
          <input class="newsletter__input" type="email" placeholder="E-mail" name="newsletter-email" />

          <label for="newsletter-checkbox" class="newsletter__check">
            <input type="checkbox" id="newsletter-checkbox" />
            Eu concordo em receber comunicações da UVA
          </label>

          <button class="btn btn--pink newsletter__button">Quero ser avisado</button>
        </div>

        <p class="newsletter__success">
          <span>Obrigado por ser cadastrar na UVA</span>
          Agora você vai ficar mais perto da gente!
        </p>

        <!--<div class="newsletter__question">
          <p>Caso deseje, também podemos<br /> entrar em contato você!</p>
          <a href="#">Quero que entrem em contato comigo</a>
        </div>

        <div class="newsletter__contact">
          <p class="text">Caso deseje, também podemos<br class="mobile-only" /> entrar em contato você!</p>

          <form>
            <input class="newsletter__input" type="text" placeholder="Nome" name="nome" />
            <input class="newsletter__input" type="email" placeholder="E-mail" name="email" />
            <input class="newsletter__input" type="text" placeholder="Área de interesse" name="interesse" />
          </form>

          <button class="btn btn--pink">Quero que a UVA entre em contato</button>
        </div>-->
      </div>
    </div>
  </section>
  <?php if($typeMedia === 'video') : ?>
  <?php
    $urlVideo = get_field('url_do_video');
  ?>
  <div class="news-item__video__modal modal-video" data-video-modal="data-video-news-item">
    <div class="news-item__video__modal__header modal-video__header">
      <p class="news-item__video__modal__header__name"></p>
      <button type="button" class="news-item__video__modal__header__close modal-video__header__close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    <div class="news-item__video__modal__body modal-video__body">
      <iframe class="news-item__video__modal__video modal-video__body__video" src="<?php echo $urlVideo;?>">
      </iframe>
    </div>
  </div>
  <?php endif;?>
  <div class="news-item__wrapper">
    <?php include 'news-component.php';?>
  </div>
  <?php
    $relatedEvents = get_field('eventos_relacionados', $currentPost->ID);
  ?>
  <?php get_template_part('events', 'cta', array('relatedEvents' => $relatedEvents));?>
  <?php
    $relatedNews = get_field('noticias_relacionadas', $currentPost->ID);
  ?>
  <?php get_template_part('components/news', 'cta', array('relatedNews' => $relatedNews));?>
  <?php
    $listCourseSuggestions = get_field('cursos_relacionados', $currentPost->ID);
  ?>
<?php get_template_part('template-part/projects-uva/projects-uva-course-suggestions', 'course-suggestions', array('listCourse' => $listCourseSuggestions)); ?>

  <?php include 'modais.php'; ?>
</main>

<?php get_footer(); ?>