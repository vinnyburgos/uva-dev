<?php
$subtituloSectionKnow = get_field("subtitulo");
$descricaoSectionKnow = get_field("descricao");
$tituloVideoSectionKnow = get_field("titulo_do_video");
$videoUrlSectionKnow = getYoutubeEmbedUrl(get_field('url_do_video'));

$imagemDoVideo = get_field('imagem_do_video');
$imagemDoVideoUrl = '';
$imagemDoVideoAlt = '';

if (is_array($imagemDoVideo)) {
    $imagemDoVideoUrl = isset($imagemDoVideo['url']) ? $imagemDoVideo['url'] : '';
    $imagemDoVideoAlt = isset($imagemDoVideo['alt']) ? $imagemDoVideo['alt'] : '';
} elseif (is_numeric($imagemDoVideo)) {
    $imagemDoVideoUrl = wp_get_attachment_image_url($imagemDoVideo, 'large');
    $imagemDoVideoAlt = get_post_meta($imagemDoVideo, '_wp_attachment_image_alt', true);
} elseif (is_string($imagemDoVideo)) {
    $imagemDoVideoUrl = $imagemDoVideo;
}
?>

<section class="know">
  <div class="know__content">
    <h5 class="know__content__title">Você também precisa conhecer</h5>
    <div class="know__content__wrapper">
      <div class="know__content__column">
        <h5 class="know__content__subtitle"><?php echo $subtituloSectionKnow ?></h5>
        <div class="know__content__description">
          <?php echo $descricaoSectionKnow ?>
        </div>
      </div>
      <div class="know__content__column">
        <h5 class="know__content__subtitle"><?php echo $tituloVideoSectionKnow ?></h5>
        <div class="video-container">
          <div class="video-embed">
            <iframe
              title="YouTube video player"
              src="<?php echo esc_url($videoUrlSectionKnow); ?>"
              data-src="<?php echo esc_url($videoUrlSectionKnow); ?>"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              allowfullscreen>
            </iframe>

            <?php if ($imagemDoVideoUrl) : ?>
              <button type="button" id="video-cover" class="video-cover" aria-label="Reproduzir vídeo">
                <img
                  class="video-cover__image"
                  src="<?php echo esc_url($imagemDoVideoUrl); ?>"
                  alt="<?php echo esc_attr($imagemDoVideoAlt); ?>">
                <img
                  class="page-medicina-btn-icon"
                  src="https://hmlsite.uva.br/wp-content/themes/uva-theme/dist/images/player-icon.svg"
                  alt="">
              </button>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
  .know .video-container {
    width: 100%;
  }

  .know .video-embed {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 9;
    overflow: hidden;
    background: #000;
  }

  .know .video-embed iframe,
  .know .video-embed .rll-youtube-player {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    margin: 0;
    padding: 0 !important;
    border: 0;
  }

  .know .video-cover {
    position: absolute;
    inset: 0;
    z-index: 2;
    display: block;
    width: 100%;
    height: 100%;
    margin: 0;
    padding: 0;
    border: 0;
    background: #000;
    cursor: pointer;
  }

  .know .video-cover__image,
  .page-medicina .know__content .video-cover__image {
    position: absolute;
    inset: 0;
    display: block;
    width: 100%;
    height: 100%;
    min-height: 0 !important;
    max-height: none;
    object-fit: cover !important;
    object-position: center center;
  }

  .know .page-medicina-btn-icon,
  .page-medicina .know__content .page-medicina-btn-icon {
    position: absolute;
    left: 50%;
    top: 50%;
    width: 40px !important;
    height: 40px !important;
    min-height: 40px !important;
    margin: 0;
    object-fit: contain !important;
    transform: translate(-50%, -50%);
    pointer-events: none;
  }

  .know .video-embed {
    min-height: 380px;
  }
  @media (min-width: 900px) {
    .page-medicina .know__content__title {
      margin-top: 130px !important;
      margin-bottom: 8px;
    }
  }
</style>

<script>
document.addEventListener('click', function (event) {
  var cover = event.target.closest('#video-cover');
  if (!cover) return;

  var frame = cover.parentElement.querySelector('iframe');
  var rocketPlayer = cover.parentElement.querySelector('.rll-youtube-player');

  if (frame) {
    var src = frame.getAttribute('data-src') || frame.getAttribute('src') || '';
    if (src && src.indexOf('autoplay=1') === -1) {
      src += (src.indexOf('?') >= 0 ? '&' : '?') + 'autoplay=1';
      frame.setAttribute('src', src);
    }
  }

  cover.style.display = 'none';

  if (rocketPlayer) {
    rocketPlayer.click();
  }
});
</script>