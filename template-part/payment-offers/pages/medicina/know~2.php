<?php
  $fotoSectionKnow = get_field("imagem")[url];
  $subtituloSectionKnow = get_field("subtitulo");
  $descricaoSectionKnow = get_field("descricao");
  $tituloVideoSectionKnow = get_field("titulo_do_video");
  $videoUrlSectionKnow = getYoutubeEmbedUrl(get_field('url_do_video'));
  $capaVideo = get_field('capa_do_video');
  $imagem_do_video = get_field('imagem_do_video');
?>


<!-- Verifica se a capa do vídeo existe e exibe-a -->





<section class="know">
  <div class="know__content">
    <h5 class="know__content__title"><?php echo $titulo_principal = get_field('titulo_principal');?></h5>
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
        <div class="video-container">
  <?php if ($imagem_do_video) : ?>
    <div id="video-cover" class="video-cover">
    <img src="<?php echo $imagem_do_video['url']; ?>" alt="<?php echo $imagem_do_video['alt']; ?>" style="width:100%;" onclick="document.getElementById('video-cover').style.display = 'none';">
    <img src="https://hmlsite.uva.br/wp-content/themes/uva-theme/dist/images/player-icon.svg" class="page-medicina-btn-icon" alt="" onclick="document.getElementById('video-cover').style.display = 'none';">
   </div>
    <?php endif; ?>
    <?php if ($url_do_video) : ?>
      <div class="video-embed">
    <iframe width="560" height="315" src="<?php echo $url_do_video; ?>" frameborder="0" allowfullscreen></iframe>
     </div>
<?php endif; ?>
    </div>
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

<style>
  /* Estilos para o container do vídeo */
.video-container {
    position: relative;
}

/* Estilos para a capa do vídeo */
.video-cover {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    transition: 0.4s ease-out;
}

/* Estilos para o vídeo incorporado */
.video-embed {
    position: relative;
    width: 100%;
    padding-bottom: 56.25%; /* proporção 16:9 (exemplo de proporção para vídeos do YouTube) */
}
.video-embed iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

.page-medicina .know__content img:hover {
  cursor: pointer;
}

.page-medicina-btn-icon {
  content: '';
    width: 40px!important;
    min-height: 40px!important;
    height: 40px;
    position: absolute;
    left: 50%;
    top: 0;
    margin-top: 33%;
    -webkit-transform: translate(-50%,-50%);
    -ms-transform: translate(-50%,-50%);
    transform: translate(-50%,-50%);
    background-image: url(../images/player-icon.svg)
}

.page-medicina-btn-icon:hover {
  cursor: pointer;
}
 
@media (min-width: 900px) {
.page-medicina .know__content img {
  min-height: 380px;
}
}
</style>