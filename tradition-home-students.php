<?php
$titleSection = get_field('titulo_da_secao_sucesso_do_estudante');
$arrTabs = array();
$arrBoxContent = array();
$arrTestimony = array();
$arrMedia = array();
$arrSecondaryPhoto = array();
$arrSlide = array();
?>
<?php if( have_rows('slide_sucesso_do_estudante') ): ?>
<?php while( have_rows('slide_sucesso_do_estudante') ): the_row();

    $titleNavigation = get_sub_field('titulo_da_navegacao');
    $subtitleNavigation = get_sub_field('subtitulo_da_navegacao');

    $tabOject = (object) [
      'titleNavigation' => $titleNavigation,
      'subtitleNavigation' => $subtitleNavigation
    ];
    $mediaType = get_sub_field('midia');
    $mediaObject;
    if($mediaType === 'Vídeo') {
      $thumbnailVideo = get_sub_field('adicionar_capa_do_video')['url'];
      $thumbnailVideoMobile = get_sub_field('adicionar_capa_do_video_mobile')['url'];
      $urlVideo = get_sub_field('url_do_video');
      $callToActionVideo = get_sub_field('frase_de_call_to_action');
      $mediaObject = (object) [
        'mediaType' => 'video',
        'thumbnailVideo' => $thumbnailVideo,
        'thumbnailVideoMobile' => $thumbnailVideoMobile,
        'urlVideo' => $urlVideo,
        'callToActionVideo' => $callToActionVideo,
      ];
    }
    if($mediaType === 'Imagem') {
      $photo = get_sub_field('foto_de_midia')['url'];
      $photoMobile = get_sub_field('foto_de_midia_mobile')['url'];
      $mediaObject = (object) [
        'mediaType' => 'image',
        'photo' => $photo,
        'photoMobile' => $photoMobile
      ];
    }
    $secondaryPhoto = get_sub_field('foto_secundaria')['url'];
    $titleBox = get_sub_field('titulo_box_texto');
    $phraseBox = get_sub_field('frase_box_texto');
    $contentBoxObject = (object) [
      'titleBox' => $titleBox,
      'phraseBox' => $phraseBox,
    ];
    $studentDepoiment = get_sub_field('texto_depoimento');
    $studentName = get_sub_field('nome_do_aluno_depoimento');
    $studentCourse = get_sub_field('curso_do_aluno_do_depoimento');
    $testimonyObject = (object) [
      'studentDepoiment' => $studentDepoiment,
      'studentName' => $studentName,
      'studentCourse'=> $studentCourse,
    ];
    $slideObject = (object) [
      'objectMedia' => $mediaObject,
      'objectContent' => $contentBoxObject,
      'objectTestimony' => $testimonyObject,
      'secondaryPhoto' => $secondaryPhoto
    ];
    array_push($arrTabs, $tabOject);
    array_push($arrBoxContent, $contentBoxObject);
    array_push($arrTestimony, $testimonyObject);
    array_push($arrMedia, $mediaObject);
    array_push($arrSecondaryPhoto, $secondaryPhoto);
    array_push($arrSlide, $slideObject);

  ?>
<?php endwhile; ?>
<?php endif; ?>
<section class="tradition">
  <div class="tradition__title">
    <h1 class="title"><?php echo $titleSection;?></h1>
  </div>
  <div class="wrapper">
    <div class="swiper swiper1" style="display:flex">
      <?php $count = 0; $countSlide = 0; ?>
      <?php
        foreach($arrSlide as &$slideObjectItem) :?>
      <div class="tradition__wrapper swiper-wrapper">
        <div class="container swiper-slide" data-hash="the-producers-club">
          <div class="tradition__video">
            <a overlay class="" href="#" <?php echo $slideObjectItem->objectMedia->mediaType === 'video' ? 'data-thumbnail="'.$countSlide++.'"'
              : '' ; ?>>
              <?php
                if($slideObjectItem->objectMedia->mediaType === 'image'): ?>
              <img class="tradition__video__photo desktop-only" src="<?php echo $slideObjectItem->objectMedia->photo;?>"
                alt="Imagem Video" />
              <img class="tradition__video__photo mobile-only"
                src="<?php echo $slideObjectItem->objectMedia->photoMobile;?>" alt="Imagem Video Mobile" />
              <?php endif; ?>
              <?php
                if($slideObjectItem->objectMedia->mediaType === 'video'): ?>
              <img class="tradition__video__thumbnail-video desktop-only"
                src="<?php echo $slideObjectItem->objectMedia->thumbnailVideo;?>'" alt="Imagem Video" />
              <img class="tradition__video__thumbnail-video mobile-only"
                src="<?php echo $slideObjectItem->objectMedia->thumbnailVideoMobile;?>'" alt="Imagem Video Mobile" />
              <div class="play"><?php echo $slideObjectItem->objectMedia->callToActionVideo;?></div>
              <?php endif; ?>
              <div class="points">
                <div class="left swiper-button-prev swiper-button-prev1"></div>
                <div class="right swiper-button-next swiper-button-next1"></div>
              </div>
            </a>
          </div>
          <div class="tradition__image" overlay>
            <img class="desktop-only" src="<?php echo $slideObjectItem->secondaryPhoto;?>" alt="Imagem">
          </div>
          <div class="infos__content infos__content--green">
            <h3 class="title"><?php echo $slideObjectItem->objectContent->titleBox;?></h3>
            <p class="paragraph">
              <?php echo $slideObjectItem->objectContent->phraseBox;?>
            </p>
          </div>
          <div class="infos__content infos__content--yellow">
            <div class="wrapper-info">
              <h4 class="title"><?php echo $slideObjectItem->objectTestimony->studentDepoiment;?></h4>
              <p class="name"><?php echo $slideObjectItem->objectTestimony->studentName;?></p>
              <p class="description"><?php echo $slideObjectItem->objectTestimony->studentCourse;?></p>
            </div>
          </div>
        </div>
      </div>
      <?php $count++; endforeach; ?>
    </div>
    <?php $count = 0; ?>
    <div class="tradition__tabs">
      <?php
        foreach($arrTabs as &$tabItem) :?>
      <div class="tab <?php echo $count === 0 ? 'active active--yellow' : ''; ?>" data-slide="<?php echo $count;?>">
        <h2 class="title"><?php echo $tabItem->titleNavigation;?></h2>
        <p><?php echo $tabItem->subtitleNavigation;?></p>
      </div>
      <?php $count++; endforeach; ?>
    </div>
  </div>
</section>
<?php
  $count = 0;
  foreach($arrSlide as &$slideObjectItem) :?>
<?php
  if($slideObjectItem->objectMedia->mediaType === 'video'): ?>
<div class="tradition__video__modal modal-video" data-video-modal="data-video-tradition-<?php echo $count++;?>">
  <div class="tradition__video__modal__header modal-video__header">
    <p class="tradition__video__modal__header__name"></p>
    <button type="button" class="tradition__video__modal__header__close modal-video__header__close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
  <div class="tradition__video__modal__body modal-video__body">
    <iframe class="tradition__video__modal__body__video modal-video__body__video"
      src="<?php echo $slideObjectItem->objectMedia->urlVideo;?>">
    </iframe>
  </div>
</div>
<?php endif;?>
<?php endforeach;?>