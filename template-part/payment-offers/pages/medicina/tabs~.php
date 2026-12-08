<?php
  $idPageHome = get_page(17435);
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
    $video = get_sub_field('video');
    $urlVideo = getYoutubeEmbedUrl(get_sub_field('url_do_video'));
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
      'video' => $video,
      'urlVideo' => $urlVideo,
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
    ?>
    <div class="tabs-video" data-active-tab-video="<?php echo $count;?>">
      <span class="tabs-video__play"></span>
      <?php
        foreach($arrTabs as &$nameCampus) :?>
      <div class="tab">
        <input type="radio" name="campus-tab" id="tab-<?php echo $count;?>"
          <?php echo $count === 0 ? 'checked' : ''; ?> />
        <label for="tab-<?php echo $count;?>" data-number="<?php echo $count;?>"><?php echo $nameCampus;?></label>
      </div>
      <?php $count++; endforeach; ?>
    </div>
    <?php
      $count = 0;
      foreach($arrContent as &$contentItem) :?>
    <div class="campus__content" data-tab-content-video="<?php echo $count;?>">
      <div class="campus__banner" style="max-height: <?php echo sizeof($arrContent) * 79 ?>px;">
      <?php if( $contentItem->video ): ?>
        <?php
          function getYouTubeThumbnailUrl($videoUrl, $thumbnailResolution = 'hqdefault') {
            $videoId = getYouTubeVideoId($videoUrl);
            echo "https://img.youtube.com/vi/{$videoId}/{$thumbnailResolution}.jpg";
        }

        function getYouTubeVideoId($videoUrl) {
            $pattern = '/^(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/(?:embed\/|watch\?v=|v\/)|youtu\.be\/)([^\s&]+)/';
            preg_match($pattern, $videoUrl, $matches);
            echo $matches[1];
        }
        ?>
        <span onclick="
          this.style.display = 'none';
          var element<?php echo $count?> = document.getElementById('video-tab-<?php echo $count?>');
          var currentSrc<?php echo $count?> = element<?php echo $count?>.getAttribute('src');
          var newSrc<?php echo $count?> = currentSrc<?php echo $count?> + '?autoplay=1';
          element<?php echo $count?>.setAttribute('src', newSrc<?php echo $count?>);
        " class="thumbnail thumbnail<?php echo $count?>">
          <img src="<?php echo getYouTubeThumbnailUrl($contentItem->urlVideo);?>" alt="Imagem Aluno" style="max-height: <?php echo sizeof($arrContent) * 79 ?>px;">
        </span>
        <iframe
          id="video-tab-<?php echo $count?>"
          class="thumbnailvideo"
          style="max-height: <?php echo sizeof($arrContent) * 79 ?>px;"
          width="100%"
          height="100%"
          data-src="<?php echo $contentItem->urlVideo; ?>"
          src="<?php echo $contentItem->urlVideo; ?>"
          title="YouTube video player"
          frameborder="0"
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
          allowfullscreen>
        </iframe>
      <?php else: ?>
        <img src="<?php echo $contentItem->photosCampus['0']?>" alt="Imagem Aluno" style="max-height: <?php echo sizeof($arrContent) * 79 ?>px;">
      <?php endif; ?>
      </div>
      <div class="campus__infos">
        <p class="campus__name"><?php echo $contentItem->titleCampus;?></p>
        <p class="campus__description"><?php echo $contentItem->descriptionCampus;?></p>
      </div>
    </div>
    <?php $count++; endforeach; ?>
    <?php
      $descriptionSectionMetodologia = get_field("metodologia_description");
      $durationSectionMetodologia = get_field("duracao");
      $periodoSectionMetodologia = get_field("periodo");
      $proximaTurmaSectionMetodologia = get_field("proxima_turma");
      $modalidadeDeEnsinoSectionMetodologia = get_field("modalidade_de_ensino");
      $habilitacaoSectionMetodologia = get_field("habilitacao");
    ?>
  </div>
  <div class="campus__tabs__footer">
      <div class="campus__tabs__footer__metodologia">
        <h5 class="campus__tabs__footer__title">Metodologia</h5>
        <div class="campus__tabs__footer__metodologia__description">
          <?php echo $descriptionSectionMetodologia ?>
        </div>
      </div>
      <div class="campus__tabs__footer__detalhes">
        <div class="campus__tabs__footer__detalhes__column">
          <h5 class="campus__tabs__footer__title circle-title circle-title--pink">Duração do Curso</h5>
          <div class="campus__tabs__footer__detalhes__data">
            <?php echo $durationSectionMetodologia ?>
          </div>
          <h5 class="campus__tabs__footer__title circle-title circle-title--pink">Coordenação</h5>
          <div class="campus__tabs__footer__detalhes__coordenacao">
          <?php
            if( have_rows('coordenacao', $idPageHome) ):
            while( have_rows('coordenacao', $idPageHome) ): the_row();
            $fotoCoordenador = get_sub_field('foto_coordenador')[url];
            $nome_coordenador = get_sub_field('nome_coordenador');
            $email_coordenador = get_sub_field('email_coordenador');
          ?>
            <div class="campus__tabs__footer__detalhes__coordenacao__item">
              <img src="<?php echo $fotoCoordenador?>" alt="">
              <div>
                <h6><?php echo $nome_coordenador ?></h6>
                <p>
                  <a href="emailto:<?php echo $email_coordenador ?>">
                    <?php echo $email_coordenador ?>
                  </a>
                </p>
              </div>
            </div>
          <?php
            endwhile;
            endif;
          ?>
          </div>
        </div>
        <div class="campus__tabs__footer__detalhes__column">
          <h5 class="campus__tabs__footer__title circle-title circle-title--pink">Período</h5>
          <div class="campus__tabs__footer__detalhes__data">
            <?php echo $periodoSectionMetodologia ?>
          </div>
          <h5 class="campus__tabs__footer__title circle-title circle-title--pink">Próxima Turma</h5>
          <div class="campus__tabs__footer__detalhes__data">
            <?php echo $proximaTurmaSectionMetodologia ?>
          </div>
          <h5 class="campus__tabs__footer__title circle-title circle-title--pink">Modalidade de Ensino</h5>
          <div class="campus__tabs__footer__detalhes__data">
            <?php echo $modalidadeDeEnsinoSectionMetodologia ?>
          </div>
          <h5 class="campus__tabs__footer__title circle-title circle-title--pink">Habilitação</h5>
          <div class="campus__tabs__footer__detalhes__data">
            <?php echo $habilitacaoSectionMetodologia ?>
          </div>
        </div>
      </div>
  </div>
</section>