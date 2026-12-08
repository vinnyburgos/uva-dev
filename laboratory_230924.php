<?php
$titleSection = get_field('slide_estrutura_do_laboratorio');
$arrTabs = array();
$arrBoxContent = array();
$arrTestimony = array();
$arrMedia = array();
$arrSecondaryPhoto = array();
$arrSlide = array();
global $isTestEnvironment;
$lyceymURL = $isTestEnvironment ? "https://homolog-uva-unijorge.lyceum.com.br/processo-seletivo/cadastro" : "https://sis.lyceum.com.br/processo-seletivo/cadastro";
?>
<?php if( have_rows('slide_estrutura_do_laboratorio') ): ?>
<?php while( have_rows('slide_estrutura_do_laboratorio') ): the_row();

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

<section class="banner banner--simple">
  <div class="banner__wrapper">
    <ul class="banner__breadcrumb">
      <!-- <li><a href="#">breadcrumbs</a></li> -->
    </ul>
    <h1 class="banner__title">Laboratórios UVA</h1>
  </div>

  <img class="banner__image desktop-only" src="<?php echo $pathToImages . 'laboratory/laboratory-banner-desktop.jpg'?>"
    alt="Laboratory" />
  <img class="banner__image mobile-only" src="<?php echo $pathToImages . 'laboratory/laboratory-banner-mobile.jpg'?>"
    alt="Laboratory" />
</section>

<?php
  $groupAboutLaboratory = get_field('sobre_o_laboratorio');
  $titleAboutLaboratory = $groupAboutLaboratory['titulo'];
  $descriptionAboutLaboratory = $groupAboutLaboratory['descricao'];
?>
<section class="laboratory laboratory--about">
  <div class="laboratory__wrapper">
    <h2 class="laboratory__title">
      <?php echo $titleAboutLaboratory;?>
    </h2>
    <div class="laboratory__content">
      <p class="laboratory__description">
        <?php echo $descriptionAboutLaboratory;?>
      </p>
      <div class="laboratory__depoiment">
        <?php include 'components/testimony.php';?>
      </div>
    </div>
  </div>
</section>

<?php include 'courses-laboratory.php'; ?>

<section class="laboratory laboratory--structure">

  <div class="wrapper">
     <div class="swiper swiper1" style="display:flex">
      <?php $count = 0; $countSlide = 0; ?>
      <?php
        foreach($arrSlide as &$slideObjectItem) :?>
      <div class="laboratory--structure__wrapper swiper-wrapper">
        <div class="container swiper-slide" data-hash="the-producers-club">
          <div class="infos__content infos__content--green">
            <h1 class="title"><?php echo $slideObjectItem->objectContent->titleBox;?></h1>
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
          <div class="tradition__image">
            <img class="desktop-only" src="<?php echo $slideObjectItem->secondaryPhoto;?>" alt="Imagem">
          </div>
          <div class="points">
            <div class="left swiper-button-prev swiper-button-prev1"></div>
            <div class="right swiper-button-next swiper-button-next1"></div>
          </div>
          <div class="laboratory--structure__video">
            <div class="" <?php echo $slideObjectItem->objectMedia->mediaType === 'video' ? 'data-thumbnail="'.$countSlide++.'"'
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
            </div>
          </div>
          <img class="mobile-only" src="<?php echo $slideObjectItem->secondaryPhoto;?>" alt="Imagem">
        </div>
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

<section class="section-faca-sua-inscricao">
  <div class="wrapper section-faca-sua-inscricao__wrapper">
    <div class="section-faca-sua-inscricao__title">
      <h1 class="title title--duvidas">Venha fazer parte dessa transformação.</h1>
    </div>

    <div class="section-faca-sua-inscricao__form">
      <h3 class="form-title">Faça sua inscrição:</h3>
      <form name="tile_registration" method="POST" action="<?php echo $lyceymURL; ?>">
        <input type="hidden" name="et" value="5">
        <input type="hidden" name="codOferta" value="">
        <div class="virtual-form default-form">
          <div class="select__wrapper">
            <select required name="ingresso">
              <option></option>
              <option value="ENEM">ENEM</option>
              <option value="Vestibular">Vestibular</option>
              <option value="Transferencia">Transferência</option>
              <option value="Portador Diploma">Portador Diploma</option>
            </select>
          </div>

          <div class="select__wrapper">
            <select required name="modalidade" disabled="disabled">
              <option></option>
            </select>
          </div>

          <div class="select__wrapper">
            <select required name="campus" disabled="disabled">
              <option></option>
            </select>
          </div>

          <div class="select__wrapper">
            <select required name="curso" disabled="disabled">
              <option></option>
            </select>
          </div>

          <div class="select__wrapper">
            <select required name="turno" disabled="disabled">
              <option></option>
            </select>
          </div>
        </div>

        <div class="button-w">
          <button class="btn btn--pink" name="inscri-submit" type="button" disabled>Continuar inscrição</button>
          <a href="/listagem-de-cursos" class="section-faca-sua-inscricao__btn btn btn--pink">Mais informações dos programas</a>
        </div>
      </form>
    </div>
  </div>
</section>

<?php include 'more-library.php';?>
