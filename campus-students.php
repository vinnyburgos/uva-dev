<?php
  $idPageHomeStudent = get_page(1600);
  $titleSectionCampus = get_field('titulo_secao_questao_e_problemas', $idPageHomeStudent);
  $arrTabs = array();
  $arrContent = array();
  $arrTestimony = array();
  $arrMedia = array();
?>
<?php if( have_rows('campus_estudantes', $idPageHomeStudent) ): ?>
<?php while( have_rows('campus_estudantes', $idPageHomeStudent) ): the_row();
    $tabItem = get_sub_field('nome_da_navegacao');
    $titleCampus = get_sub_field('titulo_do_conteudo');
    $descriptionCampus = get_sub_field('descricao_da_navegacao');
    $studentDepoiment = get_sub_field('depoimento_do_aluno');
    $studentName = get_sub_field('nome_do_aluno');
    $studentCourse = get_sub_field('curso_do_aluno');
    $mediaType = get_sub_field('midia');
    $textLinkNavigation = get_sub_field('texto_do_link');
    $linkNavigation = get_sub_field('link');
    $mediaObject;
    if($mediaType === 'Vídeo') {
      $thumbnailVideo = get_sub_field('capa_do_video')['url'];
      $thumbnailVideoMobile = get_sub_field('capa_do_video_mobile')['url'];
      $urlVideo = get_sub_field('url_video');
      $callToActionVideo = get_sub_field('frase_do_video');
      $mediaObject = (object) [
        'mediaType' => 'video',
        'thumbnailVideo' => $thumbnailVideo,
        'thumbnailVideoMobile' => $thumbnailVideoMobile,
        'urlVideo' => $urlVideo,
        'callToActionVideo' => $callToActionVideo,
      ];
    }
    if($mediaType === 'Imagem') {
      $photo = get_sub_field('foto')['url'];
      $photoMobile = get_sub_field('foto_mobile')['url'];
      $mediaObject = (object) [
        'mediaType' => 'image',
        'photo' => $photo,
        'photoMobile' => $photoMobile
      ];
    }
    $testimonyObject = (object) [
      'studentDepoiment' => $studentDepoiment,
      'studentName' => $studentName,
      'studentCourse'=> $studentCourse,
    ];
    $arrPhotoDescriptionCampus = array();
    while( have_rows('fotos_da_navegacao') ): the_row();
      $photoCampus1 = get_sub_field('foto_campus_1')['url'];
      $photoCampus2 = get_sub_field('foto_campus_2')['url'];
      array_push($arrPhotoDescriptionCampus, $photoCampus1);
      array_push($arrPhotoDescriptionCampus, $photoCampus2);
    endwhile;
    $contentObjectItem = (object) [
      'titleCampus' => $titleCampus,
      'descriptionCampus' => $descriptionCampus,
      'photosCampus' => $arrPhotoDescriptionCampus,
      'linkNavigation' => $linkNavigation,
      'textLinkNavigation' => $textLinkNavigation
    ];
    array_push($arrTabs, $tabItem);
    array_push($arrContent, $contentObjectItem);
    array_push($arrTestimony, $testimonyObject);
    array_push($arrMedia, $mediaObject);
  ?>
<?php endwhile; ?>
<?php endif; ?>
<section class="campus campus--students">
  <div class="campus__wrapper">
    <p class="campus__title"><?php echo $titleSectionCampus;?></p>
    <?php
      $count = 0;
      $countSlide = 0;
      foreach($arrMedia as &$mediaItem) :?>
    <a href="#" <?php echo $mediaItem->mediaType === 'video'
      ? 'data-thumbnail="'.$countSlide++.'"' : '' ; ?>
      class="campus__<?php echo $mediaItem->mediaType === 'video' ? 'video' : 'image'; ?>"
      data-tab-content-video="<?php echo $count;?>">
      <?php
          if($mediaItem->mediaType === 'image'): ?>
      <div class="campus__image__photo desktop-only" overlay-linear>
        <img src="<?php echo $mediaItem->photo;?>" alt="Imagem Video">
      </div>

      <div class="campus__image__photo mobile-only" overlay-linear>
        <img src="<?php echo $mediaItem->photoMobile;?>" alt="Imagem Video">
      </div>
      <?php endif; ?>
      <?php
          if($mediaItem->mediaType === 'video'): ?>
      <div class="campus__video__thumbnail-video desktop-only" overlay-linear>
        <img src="<?php echo $mediaItem->thumbnailVideo;?>'" alt="Imagem Video">
      </div>

      <div class="campus__video__thumbnail-video mobile-only" overlay-linear>
        <img src="<?php echo $mediaItem->thumbnailVideoMobile;?>'" alt="Imagem Video">
      </div>
      <div class="campus__video__play"><?php echo $mediaItem->callToActionVideo;?></div>
      <?php endif; ?>
    </a>
    <?php $count++; endforeach; ?>
    <?php
      $count = 0;
    ?>
    <div class="tabs-video" data-active-tab-video="<?php echo $count;?>">
      <?php
        foreach($arrTabs as &$nameCampus) :?>
      <div class="tab">
        <input type="radio" name="campus-tab" id="tab-<?php echo $count;?>"
          <?php echo $count === 0 ? 'checked' : ''; ?> />
        <label for="tab-<?php echo $count;?>"><?php echo $nameCampus;?></label>
      </div>
      <?php $count++; endforeach; ?>
    </div>
    <?php
      $count = 0;
      foreach($arrContent as &$contentItem) :?>
    <div class="campus__content" data-tab-content-video="<?php echo $count;?>">
      <div class="campus__banner">
        <img src="<?php echo $contentItem->photosCampus['0']?>" alt="Imagem Aluno">
        <img src="<?php echo $contentItem->photosCampus['1']?>" alt="Imagem Aluno">
      </div>
      <div class="campus__infos">
        <p class="campus__name"><?php echo $contentItem->titleCampus;?></p>
        <p class="campus__description"><?php echo $contentItem->descriptionCampus;?></p>

        <a href="<?php echo $contentItem->linkNavigation;?>"><?php echo $contentItem->textLinkNavigation;?></a>
      </div>
    </div>
    <?php $count++; endforeach; ?>
    <?php
      $groupAcademicCalendar = get_field('calendario_academico');
      $titleCalendar = $groupAcademicCalendar['titulo_do_calendario'];
      $eventsCalander = $groupAcademicCalendar['calendario_evento'];
    ?>
    <div class="campus__calendar">
      <p class="calendar__title">
        <?php echo $titleCalendar;?>
      </p>
      <?php if($eventsCalander) : ?>
      <?php foreach($eventsCalander as $event) : ?>
      <?php
        $day = substr($event['data'], 0, 2);
        $month = substr($event['data'], 3, 2);
        $objectMonth = (object) [
          '01' => 'janeiro',
          '02' => 'fevereiro',
          '03' => 'março',
          '04' => 'abril',
          '05' => 'maio',
          '06' => 'junho',
          '07' => 'julho',
          '08' => 'agosto',
          '09' => 'setembro',
          '10' => 'outubro',
          '11' => 'novembro',
          '12' => 'dezembro'
        ];
        $monthName = $objectMonth->$month;
        $textCalendar = $groupAcademicCalendar['texto_do_calendario'];
        $linkCalendar = $groupAcademicCalendar['link_do_calendario'];
      ?>
      <div class="calendar__item">
        <p class="calendar__date"><?php echo $day;?>/<?php echo $monthName;?></p>
        <p class="calendar__text"><?php echo $event['descricao'];?></p>
      </div>
      <?php endforeach;?>
      <?php endif;?>
      <a href="<?php echo $linkCalendar;?>" class="calendar__link"><?php echo $textCalendar;?></a>
    </div>
    <?php $count = 0;
      foreach($arrTestimony as &$testimonyItem):
    ?>
    <div class="campus__testimony" data-tab-content-video="<?php echo $count;?>">
      <p class="text"><?php echo $testimonyItem->studentDepoiment; ?></p>
      <p class="author">
        <?php echo $testimonyItem->studentName;?><br />
        <span><?php echo $testimonyItem->studentCourse;?></span>
      </p>
    </div>
    <?php $count++; endforeach; ?>
  </div>
</section>
<?php
  $count = 0;
  foreach($arrMedia as &$mediaItem) :?>
<?php
  if($mediaItem->mediaType === 'video'): ?>
<div class="campus__video__modal modal-video" data-video-modal="data-video-campus-<?php echo $count++;?>">
  <div class="campus__video__modal__header modal-video__header">
    <p class="campus__video__modal__header__name"></p>
    <button type="button" class="campus__video__modal__header__close modal-video__header__close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
  <div class="campus__video__modal__body modal-video__body">
    <iframe class="campus__video__modal__video modal-video__body__video" src="<?php echo $mediaItem->urlVideo;?>">
    </iframe>
  </div>
</div>
<?php endif;?>
<?php endforeach;?>