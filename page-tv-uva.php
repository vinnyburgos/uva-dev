<?php
// Template Name: TV UVA
$pathToImages = get_template_directory_uri() . '/dist/images/';
?>
<?php get_header(); ?>
<?php
  $groupBanner = get_field('banner');
  $titleBanner = $groupBanner['titulo'];
  $bannerImageDesktopUrl = $groupBanner['banner_desktop']['url'];
  $bannerImageDesktopAlt = $groupBanner['banner_desktop']['alt'];
  $bannerImageMobileUrl = $groupBanner['banner_mobile']['url'];
  $bannerImageMobileAlt = $groupBanner['banner_mobile']['alt'];
?>
<section class="intro-banner">
  <h1 class="intro-banner__title">
    <?php echo $titleBanner; ?>
  </h1>
  <img class="intro-banner__image desktop-only" src="<?php echo $bannerImageDesktopUrl?>"
    alt="<?php echo $bannerImageDesktopAlt;?>" />
  <img class="intro-banner__image mobile-only" src="<?php echo $bannerImageMobileUrl;?>"
    alt="<?php echo $bannerImageMobileAlt;?>" />
</section>
<?php
  $groupAboutTVUVA = get_field('sobre_a_tv_uva');
  $titleAboutTVUVA = $groupAboutTVUVA['titulo'];
  $descriptionAboutTVUVA = $groupAboutTVUVA['descricao'];
?>
<section class="about-tv-uva">
  <div class="about-tv-uva__container">
    <h1 class="about-tv-uva__title">
      <?php echo $titleBanner;?>
    </h1>
    <p class="about-tv-uva__description">
      <?php echo $descriptionAboutTVUVA; ?>
    </p>
  </div>
</section>
<?php
  $groupEditorials = get_field('editoriais');
  $editorialList = $groupEditorials['editorial'];
  $count = 0;
  $countSlider = 0;
?>
<?php if($editorialList) : ?>

<section class="editorials-tv-uva">
  <div class="editorials-tv-uva__container">
    <h2 class="editorials-tv-uva__subtitle">Editoriais da TV UVA</h2>
    <?php foreach($editorialList as $editorial) : ?>
    <?php
      $editorialName = $editorial['nome_do_editorial'];
      $editorialDescription = $editorial['descricao_do_editorial'];
      $editorialVideoList = $editorial['videos'];
    ?>
    <div class="editorials-tv-uva__editorial">
      <h3 class="editorials-tv-uva__editorial__title">
        <?php echo $editorialName;?>
      </h3>
      <p class="editorials-tv-uva__editorial__description">
        <?php echo $editorialDescription; ?>
      </p>
      <?php
        $numberOfSliders = count($editorialVideoList);
      ?>
      <div class="editorials__slide">
        <div id="editorial__slide-<?php echo $countSlider;?>"
          class="editorials__slider <?php echo $numberOfSliders >= 5 ? 'editorials__slider--fade' : ''?> swiper">
          <ul class="editorials-tv-uva__editorial__list swiper-wrapper">
            <?php foreach($editorialVideoList as $editorialVideoItem) : ?>
            <?php
            $editorialVideoThumbnailUrl = $editorialVideoItem['thumbnail']['url'];
            $editorialVideoThumbnailAlt = $editorialVideoItem['thumbnail']['alt'];
          ?>
            <li class="editorials-tv-uva__editorial__item swiper-slide">
              <img src="<?php echo $editorialVideoThumbnailUrl;?>" data-video-number="<?php echo $count++;?>"
                alt="<?php echo $editorialVideoThumbnailAlt;?>" class="editorials-tv-uva__editorial__thumbnail">
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div
          class="editorials__slider__button editorials__slider__button-<?php echo $countSlider;?>  editorials__slider__button__next swiper-button-next">
        </div>
        <div
          class="editorials__slider__button editorials__slider__button-<?php echo $countSlider++;?> editorials__slider__button__prev swiper-button-prev">
        </div>
      </div>
    </div>
    <?php endforeach;?>
  </div>
</section>
<?php endif; ?>

<?php include 'more-library.php'; ?>
<?php // include 'doubts.php'; ?>

<?php
  $count = 0;
  if($editorialList) :
  foreach($editorialList as $editorial) :
    $editorialName = $editorial['nome_do_editorial'];
    $editorialDescription = $editorial['descricao_do_editorial'];
    $editorialVideoList = $editorial['videos'];
    if($editorialList) :
      foreach($editorialVideoList as $editorialVideoItem) :
        $editorialVideoUrl = $editorialVideoItem['url_do_video'];
      ?>
<div class="tv-uva__video__modal modal-video" data-video-modal="data-video-tv-uva-<?php echo $count++;?>">
  <div class="tv-uva__video__modal__header modal-video__header">
    <p class="tv-uva__video__modal__header__name"></p>
    <button type="button" class="tv-uva__video__modal__header__close modal-video__header__close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
  <div class="tv-uva__video__modal__body modal-video__body">
    <iframe class="tv-uva__video__modal__body__video modal-video__body__video" src="<?php echo $editorialVideoUrl;?>">
    </iframe>
  </div>
</div>
<?php
    endforeach;
  endif;
  endforeach;
  endif;
?>




<?php get_footer(); ?>
