<?php
  $fotoSectionKnow = get_field("imagem")[url];
  $subtituloSectionKnow = get_field("subtitulo");
  $descricaoSectionKnow = get_field("descricao");
  $tituloVideoSectionKnow = get_field("titulo_do_video");
  $videoUrlSectionKnow = getYoutubeEmbedUrl(get_field("url_do_video"));
?>
<section class="know">
  <div class="know__content">
    <h5 class="know__content__title">Você também precisa conhecer</h5>
    <img src="<?php echo $fotoSectionKnow?>" alt="">
    <div class="know__content__wrapper">
      <div class="know__content__column">
        <h5 class="know__content__subtitle"><?php echo $subtituloSectionKnow ?></h5>
        <div class="know__content__description">
          <?php echo $descricaoSectionKnow ?>
        </div>
      </div>
      <div class="know__content__column">
        <h5 class="know__content__subtitle"><?php echo $tituloVideoSectionKnow ?></h5>
        <iframe
          width="100%"
          height="100%"
          data-src="<?php echo $videoUrlSectionKnow; ?>"
          src="<?php echo $videoUrlSectionKnow; ?>"
          title="YouTube video player"
          frameborder="0"
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
          allowfullscreen>
        </iframe>
      </div>
    </div>
  </div>
</section>
