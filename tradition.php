<?php


$titleSection = get_field('titulo_da_secao_qualidade_e_ensino');

$arrTabs            = array();
$arrBoxContent      = array();
$arrTestimony       = array();
$arrMedia           = array();
$arrSecondaryPhoto  = array();
$arrSlide           = array();

/**
 * Helper para extrair o ID do YouTube de vários formatos de URL.
 * Exemplos aceitos:
 *  - https://www.youtube.com/watch?v=VIDEOID
 *  - https://youtu.be/VIDEOID
 *  - https://www.youtube.com/embed/VIDEOID
 *  - https://www.youtube.com/shorts/VIDEOID
 */
if (!function_exists('uva_get_youtube_id')) {
  function uva_get_youtube_id($url) {
    if (empty($url)) return '';
    $patterns = [
      '/(?:youtube\.com\/watch\?v=|youtube\.com\/embed\/|youtu\.be\/|youtube\.com\/shorts\/)([a-zA-Z0-9_-]{6,})/i',
      '/[?&]v=([a-zA-Z0-9_-]{6,})/i',
    ];
    foreach ($patterns as $p) {
      if (preg_match($p, $url, $m)) {
        return $m[1];
      }
    }
    // Último recurso: tenta capturar 11 chars válidos ao fim
    if (preg_match('/([a-zA-Z0-9_-]{11})$/', $url, $m)) {
      return $m[1];
    }
    return '';
  }
}
?>

<?php if (have_rows('slide_qualidade_e_ensino')): ?>
  <?php while (have_rows('slide_qualidade_e_ensino')): the_row();

    $titleNavigation    = get_sub_field('titulo_da_navegacao');
    $subtitleNavigation = get_sub_field('subtitulo_da_navegacao');

    $tabOject = (object) [
      'titleNavigation'    => $titleNavigation,
      'subtitleNavigation' => $subtitleNavigation
    ];

    $mediaType   = get_sub_field('midia');
    $mediaObject = null;

    if ($mediaType === 'Vídeo') {
      $thumbnailVideo        = get_sub_field('adicionar_capa_do_video')['url'] ?? '';
      $thumbnailVideoMobile  = get_sub_field('adicionar_capa_do_video_mobile')['url'] ?? '';
      $urlVideo              = get_sub_field('url_do_video');
      $callToActionVideo     = get_sub_field('frase_de_call_to_action');

      $mediaObject = (object) [
        'mediaType'            => 'video',
        'thumbnailVideo'       => $thumbnailVideo,
        'thumbnailVideoMobile' => $thumbnailVideoMobile,
        'urlVideo'             => $urlVideo,
        'callToActionVideo'    => $callToActionVideo,
      ];
    }

    if ($mediaType === 'Imagem') {
      $photo       = get_sub_field('foto_de_midia')['url'] ?? '';
      $photoMobile = get_sub_field('foto_de_midia_mobile')['url'] ?? '';
      $mediaObject = (object) [
        'mediaType'  => 'image',
        'photo'      => $photo,
        'photoMobile'=> $photoMobile
      ];
    }

    $secondaryPhoto = get_sub_field('foto_secundaria')['url'] ?? '';

    $titleBox   = get_sub_field('titulo_box_texto');
    $phraseBox  = get_sub_field('frase_box_texto');
    $legalText  = get_sub_field('texto_legal');

    $contentBoxObject = (object) [
      'titleBox'  => $titleBox,
      'phraseBox' => $phraseBox,
      'legalText' => $legalText
    ];

    $studentDepoiment = get_sub_field('texto_depoimento');
    $studentName      = get_sub_field('nome_do_aluno_depoimento');
    $studentCourse    = get_sub_field('curso_do_aluno_do_depoimento');

    $testimonyObject = (object) [
      'studentDepoiment' => $studentDepoiment,
      'studentName'      => $studentName,
      'studentCourse'    => $studentCourse,
    ];

    $slideObject = (object) [
      'objectMedia'      => $mediaObject,
      'objectContent'    => $contentBoxObject,
      'objectTestimony'  => $testimonyObject,
      'secondaryPhoto'   => $secondaryPhoto
    ];

    array_push($arrTabs, $tabOject);
    array_push($arrBoxContent, $contentBoxObject);
    array_push($arrTestimony, $testimonyObject);
    array_push($arrMedia, $mediaObject);
    array_push($arrSecondaryPhoto, $secondaryPhoto);
    array_push($arrSlide, $slideObject);

  endwhile; ?>
<?php endif; ?>

<section class="tradition">
  <div class="tradition__title">
    <h1 class="title"><?php echo esc_html($titleSection); ?></h1>
  </div>

  <div class="wrapper">
    <div class="swiper swiper1" style="display:flex">
      <?php
      $count      = 0; // índice de tab/slide
      $countSlide = 0; // índice geral de slides
      $videoIndex = 0; // índice apenas dos vídeos (para casar com os modais)
      ?>

      <?php foreach ($arrSlide as $slideObjectItem) : ?>
        <div class="tradition__wrapper swiper-wrapper">
          <div class="container swiper-slide" data-hash="the-producers-club">
            <div class="tradition__video">
              <a overlay class="" href="#"
                 <?php echo ($slideObjectItem->objectMedia && $slideObjectItem->objectMedia->mediaType === 'video')
                      ? 'data-thumbnail="' . esc_attr($countSlide) . '"'
                      : ''; ?>>

                <?php if ($slideObjectItem->objectMedia && $slideObjectItem->objectMedia->mediaType === 'image'): ?>
                  <img class="tradition__video__photo desktop-only lazyload"
                       src="<?php echo esc_url($slideObjectItem->objectMedia->photo); ?>"
                       alt="Imagem Video" />
                  <img class="tradition__video__photo mobile-only lazyload"
                       src="<?php echo esc_url($slideObjectItem->objectMedia->photoMobile); ?>"
                       alt="Imagem Video Mobile" />
                <?php endif; ?>

                <?php if ($slideObjectItem->objectMedia && $slideObjectItem->objectMedia->mediaType === 'video'): ?>
                  <img class="tradition__video__thumbnail-video desktop-only lazyload"
                       src="<?php echo esc_url($slideObjectItem->objectMedia->thumbnailVideo); ?>"
                       alt="Imagem Video" />
                  <img class="tradition__video__thumbnail-video mobile-only lazyload"
                       src="<?php echo esc_url($slideObjectItem->objectMedia->thumbnailVideoMobile); ?>"
                       alt="Imagem Video Mobile" />

                  <?php
                  $videoURL = $slideObjectItem->objectMedia->urlVideo;
                  $videoId  = uva_get_youtube_id($videoURL);
                  // Define o alvo do modal apenas para vídeos
                  $modalTarget = 'data-video-tradition-' . $videoIndex;
                  ?>
                  <div class="play open-video-modal"
                       data-video-id="<?php echo esc_attr($videoId); ?>"
                       data-modal-target="<?php echo esc_attr($modalTarget); ?>">
                    <?php echo wp_kses_post($slideObjectItem->objectMedia->callToActionVideo); ?>
                  </div>

                  <?php $videoIndex++; ?>
                <?php endif; ?>

                <div class="points">
                  <div class="left swiper-button-prev swiper-button-prev1"></div>
                  <div class="right swiper-button-next swiper-button-next1"></div>
                </div>
              </a>
            </div>

            <div class="tradition__image" overlay>
              <img class="desktop-only lazyload"
                   src="<?php echo esc_url($slideObjectItem->secondaryPhoto); ?>"
                   alt="Imagem">
            </div>

            <div class="infos__content infos__content--green">
              <h3 class="title"><?php echo esc_html($slideObjectItem->objectContent->titleBox); ?></h3>
              <p class="paragraph">
                <?php echo wp_kses_post($slideObjectItem->objectContent->phraseBox); ?>
              </p>
              <?php if (!empty($slideObjectItem->objectContent->legalText)) : ?>
                <p class="paragraph legal">
                  <?php echo wp_kses_post($slideObjectItem->objectContent->legalText); ?>
                </p>
              <?php endif; ?>
            </div>

            <div class="infos__content infos__content--yellow">
              <div class="wrapper-info">
                <h4 class="title"><?php echo esc_html($slideObjectItem->objectTestimony->studentDepoiment); ?></h4>
                <p class="name"><?php echo esc_html($slideObjectItem->objectTestimony->studentName); ?></p>
                <p class="description"><?php echo esc_html($slideObjectItem->objectTestimony->studentCourse); ?></p>
              </div>
            </div>
          </div>
        </div>
        <?php $count++; $countSlide++; ?>
      <?php endforeach; ?>
    </div>

    <?php $count = 0; ?>
    <div class="tradition__tabs">
      <?php foreach ($arrTabs as $tabItem) : ?>
        <div class="tab <?php echo ($count === 0) ? 'active active--yellow' : ''; ?>"
             data-slide="<?php echo esc_attr($count); ?>">
          <h2 class="title"><?php echo esc_html($tabItem->titleNavigation); ?></h2>
          <p><?php echo wp_kses_post($tabItem->subtitleNavigation); ?></p>
        </div>
        <?php $count++; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php
// ========================================
// Modais de vídeo — um para cada slide VÍDEO
// O índice deve seguir a ordem dos vídeos
// ========================================
$videoModalIndex = 0;
foreach ($arrSlide as $slideObjectItem) :
  if ($slideObjectItem->objectMedia && $slideObjectItem->objectMedia->mediaType === 'video'): ?>
    <div class="tradition__video__modal modal-video"
         data-video-modal="<?php echo esc_attr('data-video-tradition-' . $videoModalIndex); ?>">
      <div class="tradition__video__modal__header modal-video__header">
        <p class="tradition__video__modal__header__name"></p>
        <button type="button" class="tradition__video__modal__header__close modal-video__header__close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="tradition__video__modal__body modal-video__body"><!-- container do vídeo --></div>
    </div>
    <?php
    $videoModalIndex++;
  endif;
endforeach;
?>

<style>
  .tradition__title .title{
    text-align: center;
    font-size: 52px;
  }
  .video-placeholder {
    position: relative;
    cursor: pointer;
    display: inline-block;
  }
  .video-placeholder img { display: block; height: auto; }
  .video-placeholder,
  .video-placeholder img,
  .video-placeholder iframe {
    max-width: 1280px;
    width: 100%;
    max-height: 450px;
    height: 100%;
  }
  .play-button {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 68px;
    height: 48px;
    background: url('https://img.icons8.com/ios-filled/100/ffffff/play-button-circled.png') no-repeat center center;
    background-size: contain;
  }
  /* Opcional: classe para exibir o modal (ajuste conforme seu CSS) */
  .modal-video { display: none; }
  .modal-video.modal-video--active { display: block; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
  // Abrir modal de vídeo correto via delegação
  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.open-video-modal');
    if (!btn) return;

    e.preventDefault();

    const videoId = btn.getAttribute('data-video-id');
    const target  = btn.getAttribute('data-modal-target'); // ex: data-video-tradition-0
    if (!videoId || !target) return;

    // Acha o modal correspondente
    const modal = document.querySelector(`.modal-video[data-video-modal="${target}"]`);
    if (!modal) return;

    const modalContainer = modal.querySelector('.modal-video__body');
    if (!modalContainer) return;

    // Monta thumbnail clicável
    const thumb = document.createElement('div');
    thumb.classList.add('video-placeholder');
    thumb.setAttribute('data-video-id', videoId);
    thumb.innerHTML = `
      <img src="https://img.youtube.com/vi/${videoId}/hqdefault.jpg"
           alt="Prévia do vídeo" class="lazyload" loading="lazy" width="560" height="315">
      <div class="play-button"></div>
    `;

    // Limpa e insere
    modalContainer.innerHTML = '';
    modalContainer.appendChild(thumb);

    // Abre modal
    modal.classList.add('modal-video--active');

    // Click na thumbnail -> iframe com autoplay
    thumb.addEventListener('click', function () {
      const iframe = document.createElement('iframe');
      iframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0`;
      iframe.setAttribute('frameborder', '0');
      iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share');
      iframe.setAttribute('allowfullscreen', '');
      iframe.width = '560';
      iframe.height = '315';
      this.innerHTML = '';
      this.appendChild(iframe);
    });
  });

  // Fechar qualquer modal
  document.addEventListener('click', function (e) {
    const closeBtn = e.target.closest('.modal-video__header__close');
    if (!closeBtn) return;

    const modal = closeBtn.closest('.modal-video');
    if (!modal) return;

    const modalContainer = modal.querySelector('.modal-video__body');
    modal.classList.remove('modal-video--active');
    if (modalContainer) modalContainer.innerHTML = '';
  });
});
</script>


<style>
  .tradition .infos__content--green{
    margin-top: -20px;
  }
  .tradition .infos__content--yellow {
    margin-top: -21px;
  }
  
.video-placeholder, .video-placeholder img, .video-placeholder iframe {
    max-width: 1298px !important;
    width: 101%;
    max-height: 599px !important;
    height: 120%;
}
</style>