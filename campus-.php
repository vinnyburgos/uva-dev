<?php
  $idPageHome = get_page(1866);
  $titleSectionCampus = get_field('titulo_secao_campus', $idPageHome);
  $arrTabs = array();
  $arrContent = array();
  $arrTestimony = array(); 
  $arrMedia = array();  
?>
<?php if( have_rows('campus', $idPageHome) ): ?>
<?php while( have_rows('campus', $idPageHome) ): the_row();
    $tabItem = get_sub_field('nome_do_campus');
    $titleCampus = get_sub_field('titulo_do_campus');
    $descriptionCampus = get_sub_field('descricao_do_campus');
    $studentDepoiment = get_sub_field('depoimento_do_aluno');
    $studentName = get_sub_field('nome_do_aluno');
    $studentCourse = get_sub_field('curso_do_aluno');
    $mediaType = get_sub_field('midia');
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
    while( have_rows('fotos_campus') ): the_row();
      $photoCampus1 = get_sub_field('foto_campus_1')['url'];
      $photoCampus2 = get_sub_field('foto_campus_2')['url'];
      array_push($arrPhotoDescriptionCampus, $photoCampus1);
      array_push($arrPhotoDescriptionCampus, $photoCampus2);
    endwhile;
    $contentObjectItem = (object) [
      'titleCampus' => $titleCampus,
      'descriptionCampus' => $descriptionCampus,
      'photosCampus' => $arrPhotoDescriptionCampus
    ];
    array_push($arrTabs, $tabItem);
    array_push($arrContent, $contentObjectItem);
    array_push($arrTestimony, $testimonyObject);
    array_push($arrMedia, $mediaObject);
  ?>
<?php endwhile; ?>
<?php endif; ?>
<section class="campus <?php echo $idPageHome !== get_the_ID() ? 'mt-0' : '';?>">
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
      </div>
    </div>
    <?php $count++; endforeach; ?>
    <div class="campus__find">
      <p class="text">Encontre o seu campi/unidade</p>

      <select name="campus-find">
        <option value="">Selecione um campi/unidade</option>
        <?php
          $argsCampiPolos = array(
            'post_type' => 'campi-polos',
            'posts_per_page' => -1,
            'orderby'=> 'title',
            'order'=> 'ASC'
          );
          $queryCampiPolos = new WP_Query($argsCampiPolos);
          $campiPolos = $queryCampiPolos->get_posts();
        ?>
        <?php foreach($campiPolos as &$campiPolo) : ?>
        <?php
            $campiPoloName = $campiPolo->post_title;
            $campiPoloAdress = get_field('endereco', $campiPolo->ID);
            $campiPoloContactArr = get_field('contato', $campiPolo->ID);
            $numberOfCampiPoloContact = count($campiPoloContactArr);
            $count = 0;
            $strContactCampiPolo = '';
            foreach($campiPoloContactArr as $campiPoloContact) :
              $count++;
              if($count === $numberOfCampiPoloContact) :
                $strContactCampiPolo = $strContactCampiPolo . $campiPoloContact['texto'] . '';
              elseif($count === 3):
                $strContactCampiPolo =  $strContactCampiPolo . $campiPoloContact['texto'] . '';
                break;
              else:
                $strContactCampiPolo =  $strContactCampiPolo . $campiPoloContact['texto'] . ', ';
              endif;
            endforeach;
            $linkGoogleMaps = get_field('link_no_google_maps', $campiPolo->ID);
          ?>
        <option value="<?php echo $campiPolo->ID;?>" data-option-link-maps-campi-polo="<?php echo $linkGoogleMaps;?>"
          data-option-contact-campi-polo="<?php echo $strContactCampiPolo;?>"
          data-option-address-campi-polo="<?php echo $campiPoloAdress;?>"><?php echo $campiPolo->post_title;?></option>
        <?php endforeach; ?>
      </select>

      <p class="address d-none">
        Endereço: <span data-address-option-selected="">Rua Dezenove de Fevereiro,172</span><br />
        Contato: <span data-contact-option-selected="">2574-8888</span>
      </p>

      <a target="_blank" class="d-none" data-link-maps-option-selected="" href="#">Ver no mapa</a>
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
    <div class="campus__link">
      <a href="/sedes">Ver todas as unidades</a>
    </div>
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