<?php 
// ==========================
// 1) Montagem do $arrSlides
// ==========================
$arrSlides = [];
$videoCount = 0;

if (have_rows('slide')):
  while (have_rows('slide')): the_row();
    $typeOfSlide = get_sub_field('tipo_de_slide');
    $slideObject = null;

    if ($typeOfSlide === 'Imagem') {
      $banner        = get_sub_field('banner');
      $bannerDesktop = (is_array($banner) && isset($banner['url'])) ? $banner['url'] : '';
      $bannerMobile  = get_sub_field('banner_mobile')['url'] ?? '';
      $linkBanner    = get_sub_field('link_do_banner') ?: '';

      $slideObject = (object)[
        'typeOfSlide'   => 'Imagem',
        'bannerDesktop' => $bannerDesktop,
        'bannerMobile'  => $bannerMobile,
        'linkBanner'    => $linkBanner,
      ];
    }

    if ($typeOfSlide === 'Editavel') {
      $titleSlide  = get_sub_field('titulo_do_slide') ?: '';
      $description = get_sub_field('descricao_do_slide') ?: '';
      $textButton  = get_sub_field('texto_do_botao') ?: '';
      $linkButton  = get_sub_field('link_do_botao') ?: '';
      $typeMedia   = get_sub_field('midia');

      $slideContent = (object)[
        'titleSlide'       => $titleSlide,
        'descriptionSlide' => $description,
        'textButton'       => $textButton,
        'linkButton'       => $linkButton,
      ];

      if ($typeMedia === 'Imagem') {
        $fotoMidia    = get_sub_field('foto_de_midia') ?: '';
        $photoMidia   = (is_array($fotoMidia) && isset($fotoMidia['url'])) ? $fotoMidia['url'] : '';
        $slideBg      = get_sub_field('cor_do_fundo') ?: '';
        $seloData     = get_sub_field('selo_nota_do_enem');
        $slideSeloBg  = (is_array($seloData) && isset($seloData['url'])) ? $seloData['url'] : '';
        $slideSeloBgX = get_sub_field('posicao_x_do_selo') ?: '';
        $slideSeloBgY = get_sub_field('posicao_y_do_selo') ?: '';

        $slideObject = (object)[
          'typeOfSlide' => 'Editavel',
          'slideContent'=> $slideContent,
          'typeMedia'   => 'Imagem',
          'photoMedia'  => $photoMidia,
          'slideBg'     => $slideBg,
          'slideSeloBg' => $slideSeloBg,
          'slideSeloBgX'=> $slideSeloBgX,
          'slideSeloBgY'=> $slideSeloBgY,
        ];
      }

      if ($typeMedia === 'Vídeo') {
        $thumbnailVideo  = get_sub_field('foto_de_capa_do_video')['url'] ?? '';
        $urlVideo        = get_sub_field('url_do_video') ?: '';
        $callToAction    = get_sub_field('frase_de_call_to_action_do_video') ?: '';
        $slideBg         = get_sub_field('cor_do_fundo') ?: '';
        $seloData        = get_sub_field('selo_nota_do_enem');
        $slideSeloBg     = (is_array($seloData) && isset($seloData['url'])) ? $seloData['url'] : '';
        $slideSeloBgX    = get_sub_field('posicao_x_do_selo') ?: '';
        $slideSeloBgY    = get_sub_field('posicao_y_do_selo') ?: '';
        $videoId         = 'data-video-slider-' . $videoCount++; // ID estável

        $slideObject = (object)[
          'typeOfSlide'      => 'Editavel',
          'slideContent'     => $slideContent,
          'typeMedia'        => 'Vídeo',
          'thumbnailVideo'   => $thumbnailVideo,
          'urlVideo'         => $urlVideo,
          'callToActionVideo'=> $callToAction,
          'slideBg'          => $slideBg,
          'slideSeloBg'      => $slideSeloBg,
          'slideSeloBgX'     => $slideSeloBgX,
          'slideSeloBgY'     => $slideSeloBgY,
          'videoId'          => $videoId,
        ];
      }
    }

    if ($slideObject) $arrSlides[] = $slideObject;
  endwhile;
endif;
?>

<section class="sliders swiper swiper2">
  <div class="sliders__slide swiper-wrapper">
    <?php
      $counter = 0;
      foreach ($arrSlides as $slideItem) :
    ?>
    <div class="slide__item swiper-slide" data-hash="<?php echo 'slide' . $counter; ?>" style="
      <?php if (isset($slideItem->slideBg)) : ?>
        --bg-slide-<?php echo $counter ?>:<?php echo $slideItem->slideBg ?>;
      <?php endif; ?>
      --slide-selo-bg-<?php echo $counter ?>:url('<?php echo $slideItem->slideSeloBg ?? '' ?>');
      --slide-selo-bgx-<?php echo $counter ?>:<?php echo $slideItem->slideSeloBgX ?? '' ?>%;
      --slide-selo-bgy-<?php echo $counter ?>:<?php echo $slideItem->slideSeloBgY ?? '' ?>%;
    ">
      <div class="slide__item__wrapper">
        <?php if ($slideItem->typeOfSlide === 'Imagem') : ?>
          <a class="slide__item__slide__banner" href="<?php echo esc_url($slideItem->linkBanner); ?>">
            <img class="slide__item__slide__banner__desktop desktop-only lazyload"
                 src="<?php echo esc_url($slideItem->bannerDesktop); ?>"
                 alt="Imagem Banner" <?php echo $counter === 0 ? 'fetchpriority="high"' : ''; ?>>
            <img class="slide__item__slide__banner__mobile mobile-only lazyload"
                 src="<?php echo esc_url($slideItem->bannerMobile); ?>"
                 alt="Imagem Banner Mobile" <?php echo $counter === 0 ? 'fetchpriority="high"' : ''; ?>>
          </a>
        <?php endif; ?>

        <?php if ($slideItem->typeOfSlide === 'Editavel') : ?>
          <div class="sliders__slide__content">
            <h2 class="sliders__slide__content__title">
              <?php echo wp_kses_post ($slideItem->slideContent->titleSlide ?? ''); ?>
            </h2>
            <p class="sliders__slide__content__description">
              <?php echo wp_kses_post ($slideItem->slideContent->descriptionSlide ?? ''); ?>
            </p>
            <?php if (!empty($slideItem->slideContent->linkButton)) : ?>
              <a class="sliders__slide__content__link btn btn--pink"
                 href="<?php echo esc_url($slideItem->slideContent->linkButton); ?>">
                <?php echo wp_kses_post ($slideItem->slideContent->textButton ?? ''); ?>
              </a>
            <?php endif; ?>
          </div>

          <?php
            // ==========================
            // Bloco de mídia do slide
            // ==========================
            // Para vídeo: adiciona data-video-id e data-video-url no MESMO wrapper.
            $mediaAttrs = '';
            if (($slideItem->typeMedia ?? '') === 'Vídeo') {
              $mediaAttrs = ' data-video-id="' . esc_attr($slideItem->videoId) . '"'
                          . ' data-video-url="' . esc_url($slideItem->urlVideo) . '"';
            }
          ?>
          <div class="sliders__slide__media"<?php echo $mediaAttrs; ?>>

            <?php if (($slideItem->typeMedia ?? '') === 'Imagem'): ?>
              <img class="desktop-only lazyload"
                   src="<?php echo esc_url($slideItem->photoMedia); ?>"
                   alt="Imagem Mídia" <?php echo $counter === 0 ? 'fetchpriority="high"' : ''; ?>>
              <img class="media-mobile mobile-only lazyload"
                   src="<?php echo esc_url($slideItem->photoMedia); ?>"
                   alt="Imagem Mídia Mobile" <?php echo $counter === 0 ? 'fetchpriority="high"' : ''; ?>>
            <?php endif; ?>

            <?php if (($slideItem->typeMedia ?? '') === 'Vídeo'): ?>
              <img class="sliders__slide__media__thumbnail-video desktop-only lazyload"
                   src="<?php echo esc_url($slideItem->thumbnailVideo); ?>"
                   alt="Imagem Vídeo" <?php echo $counter === 0 ? 'fetchpriority="high"' : ''; ?>>
              <img class="media-mobile mobile-only lazyload"
                   src="<?php echo esc_url($slideItem->thumbnailVideo); ?>"
                   alt="Imagem Vídeo Mobile" <?php echo $counter === 0 ? 'fetchpriority="high"' : ''; ?>>

              <div class="sliders__slide__media__description">
                <img class="sliders__slide__media__description__image"
                     src="<?php echo esc_url($pathToImages . 'player-icon.svg'); ?>" alt="Player">
                <span class="sliders__slide__media__description__text">
                  <?php echo wp_kses_post ($slideItem->callToActionVideo); ?>
                </span>
              </div>
            <?php endif; ?>

          </div>
        <?php endif; ?>
      </div>
    </div>
    <?php
      $counter++;
      endforeach;
    ?>
  </div>
  <div class="swiper-pagination swiper-pagination2"></div>
</section>

<?php
// ==========================
// 3) Modais de vídeo
// ==========================
foreach ($arrSlides as $slideItem):
  if (($slideItem->typeMedia ?? '') === 'Vídeo'):
?>
  <div class="slider__video__modal modal-video"
       data-video-modal="<?php echo esc_attr($slideItem->videoId); ?>">
    <div class="slider__video__modal__header modal-video__header">
      <p class="slider__video__modal__header__name"></p>
      <button type="button" class="modal-video__header__close" aria-label="Fechar">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    <div class="slider__video__modal__body modal-video__body"></div>
  </div>
<?php
  endif;
endforeach;
?>

<script>
 function openModal(modal, url) {
  // garante que o modal não fica preso dentro de containers do tema
  if (modal.parentElement !== document.body) {
    document.body.appendChild(modal);              // <- move para o body
  }

  var body = modal.querySelector('.modal-video__body');
  var src = toEmbed(url);
  body.innerHTML =
    '<iframe src="'+src+'" frameborder="0" ' +
    'allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen ' +
    'style="width:100%;aspect-ratio:16/9;"></iframe>';

  modal.classList.add('is-open');
  modal.style.display = 'block';
  document.documentElement.style.overflow = 'hidden'; // trava scroll do fundo
}


(function () {
  function toEmbed(url) {
    try {
      var u = new URL(url);
      if (/(youtube\.com|youtu\.be)/.test(u.hostname)) {
        var id = '';
        if (u.hostname.includes('youtu.be')) {
          id = u.pathname.slice(1);
        } else if (u.searchParams.get('v')) {
          id = u.searchParams.get('v');
        } else if (u.pathname.startsWith('/embed/')) {
          id = u.pathname.split('/').pop();
        }
        if (id) return 'https://www.youtube.com/embed/' + id + '?autoplay=1&rel=0';
      }
      // Vimeo/Outros: retorna como vier
      return url;
    } catch (e) {
      return url;
    }
  }

  function openModal(modal, url) {
    var body = modal.querySelector('.modal-video__body');
    var src = toEmbed(url);
    body.innerHTML =
      '<iframe src="' + src + '" ' +
      'frameborder="0" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen ' +
      'style="width:100%;aspect-ratio:16/9;"></iframe>';
    modal.classList.add('is-open');
    modal.style.display = 'block';
    // opcional: travar scroll do body
    document.documentElement.style.overflow = 'hidden';
  }

  function closeModal(modal) {
    modal.classList.remove('is-open');
    modal.style.display = 'none';
    var body = modal.querySelector('.modal-video__body');
    if (body) body.innerHTML = '';
    // opcional: liberar scroll do body
    document.documentElement.style.overflow = '';
  }

  document.addEventListener('click', function (e) {
    // abrir
    var trigger = e.target.closest('.sliders__slide__media[data-video-id]');
    if (trigger) {
      var id  = trigger.getAttribute('data-video-id');
      var url = trigger.getAttribute('data-video-url');
      if (!url) return;
      var modal = document.querySelector('.modal-video[data-video-modal="' + id + '"]');
      if (modal) openModal(modal, url);
    }

    // fechar (no X)
    if (e.target.closest('.modal-video__header__close')) {
      var m = e.target.closest('.modal-video');
      if (m) closeModal(m);
    }

    // fechar clicando fora do player (opcional):
    var openM = e.target.classList.contains('modal-video') && e.target.classList.contains('is-open');
    if (openM) {
      closeModal(e.target);
    }
  });

  // ESC fecha
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      document.querySelectorAll('.modal-video.is-open').forEach(closeModal);
    }
  });
})();
</script>

<style>
/* CSS mínimo do modal (se já tiver no tema, pode remover) */
.modal-video {
  display:none; position:fixed; inset:0; z-index:9999;
  background:rgba(0,0,0,.65); padding:4vw;
}
.modal-video__header, .modal-video__body {
  max-width:1042px; margin:0 auto;
}
.modal-video__header {
  display:flex; justify-content:flex-end; align-items:center; margin-bottom:12px; margin-left:60px !important;
}
.modal-video__header__close {
  background:none; border:0; font-size:32px; line-height:1; color:#fff; cursor:pointer;
}
.modal-video.is-open { display:block; }


/* backdrop do modal cobrindo a tela toda */
.modal-video{
  position: fixed !important;
  left: 0; top: 0; right: 0; bottom: 0;
  width: 100vw; height: 100vh;
  background: rgba(0,0,0,.75); /* preto translúcido */
  display: none;
  z-index: 2147483647; /* acima de barras/header do tema */
  padding: clamp(12px,4vw,48px);
}

/* conteúdo central do modal */
.modal-video__header, .modal-video__body{
  max-width: min(960px, 92vw);
  margin: 0 auto;
}
.modal-video__header{
  display: flex; justify-content: flex-end; align-items: center;
  margin-bottom: 12px;
}
.modal-video__header__close{
  background: none; border: 0; font-size: 32px; line-height: 1;
  color: #fff; cursor: pointer;
}

.modal-video.is-open{ display: block; }

</style>


<!-- trocar direcionamento de /sedes para /campus VIN -->
<script>
document.querySelectorAll('a').forEach(function (sedes) {
    var links = sedes.matches('[href]') ? [sedes] : sedes.querySelectorAll('[href]');

    links.forEach(function (link) {
        var href = link.getAttribute('href') || '';

        if (href.indexOf('/sedes') !== -1) {
            link.setAttribute('href', 'https://uva.br/campus/');
        }
    });
});
</script>