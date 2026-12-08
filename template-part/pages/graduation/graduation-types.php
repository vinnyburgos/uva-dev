<?php
  $pathToImages = get_template_directory_uri() . '/dist/images/';

  function getYoutubeEmbedUrl($url)
  {
     $shortUrlRegex = '/youtu.be\/([a-zA-Z0-9_-]+)\??/i';
     $longUrlRegex = '/youtube.com\/((?:embed)|(?:watch))((?:\?v\=)|(?:\/))([a-zA-Z0-9_-]+)/i';

    if (preg_match($longUrlRegex, $url, $matches)) {
        $youtube_id = $matches[count($matches) - 1];
    }

    if (preg_match($shortUrlRegex, $url, $matches)) {
        $youtube_id = $matches[count($matches) - 1];
    }
    return 'https://www.youtube.com/embed/' . $youtube_id ;
  }

?>

<section class="graduation">

  <div class="graduation__tabs" data-active-tab="graduation-presencial">
    <input type="radio" name="graduation-tab" id="graduation-presencial" checked />
    <label class="graduation__tab" for="graduation-presencial">Graduação<br /> Presencial</label>

    <input type="radio" name="graduation-tab" id="graduation-semi" />
    <label class="graduation__tab" for="graduation-semi">Graduação<br /> Semipresencial</label>

    <input type="radio" name="graduation-tab" id="graduation-distancia" />
    <label class="graduation__tab" for="graduation-distancia">Graduação<br /> a Distância</label>
  </div>

  <div class="graduation__body" data-tab-content="graduation-presencial">
    <?php
      $groupGraduationPresencial = get_field("graduacao_presencial");
      $texto = $groupGraduationPresencial["texto"];
      $professor = $groupGraduationPresencial["professor"];
      $urlVideo1 = getYoutubeEmbedUrl($groupGraduationPresencial["url_do_video"]);
      $imagemVideoUrl = $groupGraduationPresencial["imagem_do_video"]['url'];
      $imagemVideoAlt = $groupGraduationPresencial["imagem_do_video"]['alt'];
    ?>


    <div class="graduation__body__wrapper">
      <h3 href="https://www.uva.br/listagem-de-cursos/" style="text-decoration: none" class="graduation__tab__title"><b><font color="#004b78" size="+3">Graduação Presencial</font></b></h3>

      <div class="graduation__column__container">
        <div class="graduation__column">
          <?php echo $texto ?>
          <div class="graduation__body__professor" style="display:none;">
            Veja mais detalhes no vídeo <span class="graduation__body__professor__desktop">ao lado</span><span class="graduation__body__professor__mobile">a baixo</span> com
            <?php echo $professor ?>:
          </div>
        </div>

        <div class="graduation__column">
          <div style="display:none;" class="graduation__video" overlay>
            <img src="<?php echo $imagemVideoUrl; ?>" alt="<?php echo $imagemVideoAlt; ?>">
            <a href="#video-reitora1" rel="modal:open" class="graduation__play"></a>
          </div>
        </div>
      </div>
    </div>

    <?php
      $vantagens = $groupGraduationPresencial['benefits'];
    ?>
    <div class="graduation__benefits" style="<?php if (!$vantagens) echo 'display: none;' ?>">
      <div class="graduation__benefits__wrapper">
        <div class="section-duvidas__title">
          <h1 class="title title--duvidas">
            VANTAGENS DE ESCOLHER A <br>GRADUAÇÃO PRESENCIAL DA UVA:
          </h1>
        </div>
        <div class="graduation__benefits__content">
          <?php $index = 1; ?>
          <?php foreach($vantagens as $vantagem) : ?>
            <div class="graduation__benefits__content__item">
              <span class="graduation__benefits__content__item__number"><?php echo $index ?></span>
              <p><?php echo $vantagem['texto'] ?></p>
            </div>
            <?php $index++ ?>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <div class="graduation__allcourses">
      <h6>Conheça todos os cursos da <br>graduação presencial</h6>
      <a href="/listagem-de-cursos/?firstCategoryId=10&&firstCategoryParentId=9&&secondCategoryId=16&&secondCategoryParentId=15" class="graduation__button btn btn--pink">Saiba mais</a>
    </div>

  </div>

  <div class="graduation__body" data-tab-content="graduation-semi">
    <?php
      $groupGraduationSemiPresencial = get_field("graduacao_semipresencial");
      $texto = $groupGraduationSemiPresencial["texto"];
      $professor = $groupGraduationSemiPresencial["professor"];
      $urlVideo2 = getYoutubeEmbedUrl($groupGraduationSemiPresencial["url_do_video"]);
      $imagemVideoUrl = $groupGraduationSemiPresencial["imagem_do_video"]['url'];
      $imagemVideoAlt = $groupGraduationSemiPresencial["imagem_do_video"]['alt'];
    ?>


    <div class="graduation__body__wrapper">
      <h3 href="https://www.uva.br/listagem-de-cursos/" style="text-decoration: none" class="graduation__tab__title"><b><font color="#004b78" size="+3">Graduação Semipresencial</font></b></h3>

      <div class="graduation__column__container">
        <div class="graduation__column">
          <?php echo $texto ?>
          <div class="graduation__body__professor">
            Veja mais detalhes no vídeo <span class="graduation__body__professor__desktop">ao lado</span><span class="graduation__body__professor__mobile">a baixo</span> com
            <?php echo $professor ?>:
          </div>
        </div>

        <div class="graduation__column">
          <div class="graduation__video" overlay>
            <img src="<?php echo $imagemVideoUrl; ?>" alt="<?php echo $imagemVideoAlt; ?>">
            <a href="#video-reitora2" rel="modal:open" class="graduation__play"></a>
          </div>
        </div>
      </div>
    </div>

    <?php
      $vantagens = $groupGraduationSemiPresencial['benefits'];
    ?>
    <div class="graduation__benefits" style="<?php if (!$vantagens) echo 'display: none;' ?>">
      <div class="graduation__benefits__wrapper">
        <div class="section-duvidas__title">
          <h1 class="title title--duvidas">
            VANTAGENS DE ESCOLHER A <br>GRADUAÇÃO SEMIPRESENCIAL DA UVA:
          </h1>
        </div>
        <div class="graduation__benefits__content">
          <?php $index = 1; ?>
          <?php foreach($vantagens as $vantagem) : ?>
            <div class="graduation__benefits__content__item">
              <span class="graduation__benefits__content__item__number"><?php echo $index ?></span>
              <p><?php echo $vantagem['texto'] ?></p>
            </div>
            <?php $index++ ?>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <div class="graduation__allcourses">
      <h6>Conheça todos os cursos da <br>graduação semipresencial</h6>
      <a href="/listagem-de-cursos/?firstCategoryId=10&&firstCategoryParentId=9&&secondCategoryId=18&&secondCategoryParentId=15" class="graduation__button btn btn--pink">Saiba mais</a>
    </div>

  </div>

  <div class="graduation__body" data-tab-content="graduation-distancia">
    <?php
      $groupGraduationaDistancia = get_field("graduacao_a_distancia");
      $texto = $groupGraduationaDistancia["texto"];
      $professor = $groupGraduationaDistancia["professor"];
      $urlVideo3 = getYoutubeEmbedUrl($groupGraduationaDistancia["url_do_video"]);
      $imagemVideoUrl = $groupGraduationaDistancia["imagem_do_video"]['url'];
      $imagemVideoAlt = $groupGraduationaDistancia["imagem_do_video"]['alt'];
    ?>


    <div class="graduation__body__wrapper">
      <h3 href="https://www.uva.br/listagem-de-cursos/" style="text-decoration: none" class="graduation__tab__title"><b><font color="#004b78" size="+3">Graduação a Distância</font></b></h3>

      <div class="graduation__column__container">
        <div class="graduation__column">
          <?php echo $texto ?>
          <div class="graduation__body__professor">
            Veja mais detalhes no vídeo <span class="graduation__body__professor__desktop">ao lado</span><span class="graduation__body__professor__mobile">a baixo</span> com
            <?php echo $professor ?>:
          </div>
        </div>

        <div class="graduation__column">
          <div class="graduation__video" overlay>
            <img src="<?php echo $imagemVideoUrl; ?>" alt="<?php echo $imagemVideoAlt; ?>">
            <a href="#video-reitora3" rel="modal:open" class="graduation__play"></a>
          </div>
        </div>
      </div>
    </div>

    <?php
      $vantagens = $groupGraduationaDistancia['benefits'];
    ?>
    <div class="graduation__benefits" style="<?php if (!$vantagens) echo 'display: none;' ?>">
      <div class="graduation__benefits__wrapper">
        <div class="section-duvidas__title">
          <h1 class="title title--duvidas">
            VANTAGENS DE ESCOLHER A <br>GRADUAÇÃO A Distância DA UVA:
          </h1>
        </div>
        <div class="graduation__benefits__content">
          <?php $index = 1; ?>
          <?php foreach($vantagens as $vantagem) : ?>
            <div class="graduation__benefits__content__item">
              <span class="graduation__benefits__content__item__number"><?php echo $index ?></span>
              <p><?php echo $vantagem['texto'] ?></p>
            </div>
            <?php $index++ ?>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <div class="graduation__allcourses">
      <h6>Conheça todos os cursos da <br>graduação à distância</h6>
      <a href="/listagem-de-cursos/?firstCategoryId=10&&firstCategoryParentId=9&&secondCategoryId=17&&secondCategoryParentId=15" class="graduation__button btn btn--pink">Saiba mais</a>
    </div>

  </div>

</section>

<div class="modal-video" id="video-reitora1">
  <div class="modal-video__header">
    &nbsp;
    <a href="#video-reitora1" rel="modal:close" class="modal-video__header__close">
      <span aria-hidden="true">&times;</span>
    </a>
  </div>
  <div class="modal-video__body">
    <iframe
      width="100%"
      height="100%"
      data-src="<?php echo $urlVideo1; ?>"
      src="<?php echo $urlVideo1; ?>"
      title="YouTube video player"
      frameborder="0"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
      allowfullscreen>
    </iframe>
  </div>
</div>
<div class="modal-video" id="video-reitora2">
  <div class="modal-video__header">
    &nbsp;
    <a href="#video-reitora2" rel="modal:close" class="modal-video__header__close">
      <span aria-hidden="true">&times;</span>
    </a>
  </div>
  <div class="modal-video__body">
    <iframe
      width="100%"
      height="100%"
      data-src="<?php echo $urlVideo2; ?>"
      src="<?php echo $urlVideo2; ?>"
      title="YouTube video player"
      frameborder="0"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
      allowfullscreen>
    </iframe>
  </div>
</div>
<div class="modal-video" id="video-reitora3">
  <div class="modal-video__header">
    &nbsp;
    <a href="#video-reitora3" rel="modal:close" class="modal-video__header__close">
      <span aria-hidden="true">&times;</span>
    </a>
  </div>
  <div class="modal-video__body">
    <iframe
      width="100%"
      height="100%"
      data-src="<?php echo $urlVideo3; ?>"
      src="<?php echo $urlVideo3; ?>"
      title="YouTube video player"
      frameborder="0"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
      allowfullscreen>
    </iframe>
  </div>
</div>