<?php
$fotoSectionKnow = get_field("imagem")['url'];
$subtituloSectionKnow = get_field("subtitulo");
$descricaoSectionKnow = get_field("descricao");
$tituloVideoSectionKnow = get_field("titulo_do_video");
$videoUrlSectionKnow = getYoutubeEmbedUrl(get_field('url_do_video'));
$capaVideo = get_field('capa_do_video');
$imagem_do_video = get_field('imagem_do_video');


// Check rows existexists.
if (have_rows('depoimentos_med')):

?>
  <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
  <div class="swiper-padding">
    <p class="titulo_dep">CONSTRUINDO HISTÓRIAS JUNTO COM NOSSOS ALUNOS</p>
    <div class="swiper234">
      <!-- Additional required wrapper -->
      <div class="swiper-wrapper">
        <?php

        // Loop through rows.
        $pag = true;
        $numeroSlides = 0;
        $styleFoto1 = '';
        while (have_rows('depoimentos_med')) : the_row();

          /*if( $numeroSlides == 0 ){
                  $styleFoto1 = 'margin-top: -178px;';
                }else{
                  $styleFoto1 = '';
                }*/

          if ($numeroSlides >= 1) {
            $sVideoD1 = 'padding-left: 61px;';
          } else {
            $sVideoD1 = '';
          }

          $numeroSlides++;

          if ($pag == true) {
            $nr = '';
            $aspas = '';
          } else {
            $nr = '-2';
            $aspas = '-VERDE';
          }

          $nome = get_sub_field('nome_aluno');
          $titulo = get_sub_field('titulo_aluno');
          $depoimento = get_sub_field('depoimento_aluno');
          $foto = get_sub_field('foto_depoimento');
          $video = get_sub_field('video_depoimento');

        ?>

          <!-- Slides -->
          <div class="swiper-slide">
            <div class="carousel-cell depoimentos-item<?= $nr ?>">
              <div class="depoimentos-item-text">
                <div class="depoimentos-item-content">
                  <img class="depoimentos-aspas-cima" src="https://recursoslab.com/teste-depoimentos/images/ASPAS<?= $aspas ?>-CIMA.png">
                  <p class="depoimentos-item-text-content<?= $nr ?>"><?= $depoimento ?></p>
                </div>
                <div class="depoimentos-item-aluno">
                  <div class="depoimentos-item-user">
                    <img class="depoimentos-item-user-content-1" src="https://recursoslab.com/teste-depoimentos/images/bola.png">
                    <!--img class="depoimentos-item-user-content-2" src="https://recursoslab.com/teste-depoimentos/images/person_icon.png"-->
                  </div>
                  <p class="depoimentos-item-aluno-nome<?= $nr ?>"><?= $nome ?></p>
                </div>
                <div class="depoimentos-item-curso">
                  <p class="depoimentos-item-aluno-curso<?= $nr ?>"><?= $titulo ?></p>
                </div>
                <?php if ($video != '') { ?>
                  <div onclick="window.open('<?= $video ?>');" style="<?= $sVideoD1 ?>" class="depoimentos-item-aluno">
                    <div class="depoimentos-item-user">
                      <img class="depoimentos-item-user-content<?= $nr ?>" src="https://recursoslab.com/teste-depoimentos/images/video.png">
                    </div>
                    <p class="depoimentos-item-aluno-video<?= $nr ?>">Veja o vídeo</p>
                  </div>
                <?php } ?>
              </div>
              <?php if ($numeroSlides == 1) { ?>
                <script>
                  (function() {
                    if ($(window).width() >= 1450) {
                      $('#img_lala_1').css({
                        marginTop: '-43px'
                      });
                    }
                  }());
                </script>
              <?php
              } else {
                $styleFoto1 = '';
              }
              ?>
              <div class="depoimentos-item-picture" id="img_lala_<?= $numeroSlides ?>">
                <img style="<?= $styleFoto1 ?>" src="<?= $foto ?>" class="depoimentos-picture">
              </div>
            </div>
          </div>

        <?php $pag = !$pag;
        endwhile; ?>

      </div>
      <!-- If we need pagination -->
      <div class="swiper-pagination234"></div>

      <!-- If we need navigation buttons -->
      <div class="swiper-button-prev-234"><</div>
      <div class="swiper-button-next-234">></div>

    </div>
  </div>
<?php endif; ?>


<script>
  console.log(window.screen.width);
  if (window.screen.width > 1450) {
    var pages = 2;
    console.log('2---------------');
  } else {
    var pages = 1;
    console.log('1---------------');
  }
  const swiper234 = new Swiper('.swiper234', {
    // Optional parameters
    slidesPerGroup: pages,
    slidesPerView: pages,
    direction: 'horizontal',
    loop: false,
    breakpointsBase: 'container',

    // If we need pagination
    pagination: {
      el: '.swiper-pagination234',
      clickable: true
    },

    // Navigation arrows
    navigation: {
      nextEl: '.swiper-button-next-234',
      prevEl: '.swiper-button-prev-234',
    },

    paginationClickable: true,

  });

  if ($(window).width() >= 1450) {
    $('.carousel-cell').css({
      "width": ($(window).width() / 2) - 155
    });
  }

  (function() {
    if ($(window).width() >= 1450) {
      $('#img_lala_1').css({
        marginTop: '-43px'
      });
    }
  }());
</script>

<style>
  .titulo_dep {
    font-size: 18pt;
    line-height: 1.1;
    font-weight: 600;
    color: #004B78;
    margin-bottom: 80px;
  }

  .swiper-padding {
    padding: 0 5%;
  }

  .swiper-padding .swiper234 {
    width: 100%;
    height: 300px;
  }

  .swiper-padding .swiper-horizontal>.swiper-scrollbar,
  .swiper-padding .swiper-scrollbar.swiper-scrollbar-horizontal {
    display: none !important;
  }

  .swiper-pagination234.swiper-pagination-clickable.swiper-pagination-bullets.swiper-pagination-horizontal {
    margin: 0 auto;
    text-align: center;
  }

  .swiper-padding span.swiper-pagination-bullet.swiper-pagination-bullet-active {
    background-color: #E60073 !important;
  }

  .swiper-padding .swiper-pagination-bullet {
    background-color: #004B78 !important;
    opacity: 1;
    width: 15px;
    height: 15px;
  }

  div.swiper-padding > div > div.swiper-button-next-234:after, div.swiper-padding > div > div.swiper-button-prev-234:after {
    font-size: 18pt!important;
    font-weight: 600!important;
  }

  div.swiper-padding > div > div.swiper-button-next-234, div.swiper-padding > div > div.swiper-button-prev-234 {
      background-color: #e60073!important;
      color: #fff!important;
      padding: 20px 16px!important;
      border-radius: 75px!important;
      line-height: 5pt;
      font-size: 23pt;
      font-weight: 600;
  }

  .swiper-button-prev-234 {
      /*left: 25px;*/
      position: absolute;
      transform: translateY(-200px);
      z-index: 99999;
  }

  .swiper-button-next-234 {
      right: 0;
      position: absolute;
      transform: translateY(-200px);
      z-index: 99999;
  }

  .depoimentos-section {
    width: 100% !important;
    min-height: 300px;
    background-color: #c3c3c3;
    font-family: 'futura pt';
    padding: 1% 5%;
    display: inline-flex;
    margin: 0 auto;
  }

  .depoimentos-itens {
    display: inline-flex;
  }

  .depoimentos-item {
    /*width: 48%;*/
    margin: 15px 1.5%;
    height: 250px;
    background-color: #8CD5BE;
    margin-left: 4%;
    width: 660px;
    margin-left: 11%;
  }

  .depoimentos-item-2 {
    /*width: 48%;*/
    margin: 15px 1.5%;
    height: 250px;
    background-color: #004B78;
    width: 660px;
    margin-left: 11%;
  }

  .depoimentos-item-text {
    min-height: 80%;
    width: 600px;
    padding-left: 210px;
  }

  .depoimentos-item-content {
    padding-top: 20px;
    display: inline-flex;
  }

  .depoimentos-aspas-cima {
    width: 35px;
    height: 31px;
    margin-right: 6px;
    margin-top: 4px;
  }

  .depoimentos-item-user-content-1 {
    width: 25px;
  }

  .depoimentos-item-text-content {
    font-size: 18pt;
    line-height: 1.1;
    font-weight: 600;
    color: #fff;
    margin-bottom: 0;
  }

  .depoimentos-item-text-content::after {
    content: '';
    width: 19px;
    height: 16px;
    background-image: url(https://recursoslab.com/teste-depoimentos/images/ASPAS.png);
    display: inline-flex;
    margin-left: 5px;
    background-size: cover;
    background-repeat: no-repeat;
  }

  .depoimentos-item-text-content-2 {
    font-size: 18pt;
    line-height: 1.1;
    font-weight: 600;
    color: #fff;
    margin-bottom: 0;
  }

  .depoimentos-item-text-content-2::after {
    content: '';
    width: 19px;
    height: 16px;
    background-image: url(https://recursoslab.com/teste-depoimentos/images/ASPAS-VERDE.png);
    display: inline-flex;
    margin-left: 5px;
    background-size: cover;
    background-repeat: no-repeat;
  }

  .depoimentos-item-aluno {
    display: inline-flex;
    margin-top: 15px;
    padding-left: 41px;
  }

  .depoimentos-item-user {
    display: flex;
    margin-right: 7px;
  }

  .depoimentos-item-user-content {
    width: 20px;
    height: 20px;
  }

  .depoimentos-item-user-content-2 {
    width: 14px;
    height: 14px;
    margin-top: 2px;
    margin-left: -19px;
    margin-right: 5px;
  }

  .depoimentos-item-aluno-nome {
    color: #004B78;
    font-weight: 600;
    margin-bottom: 0;
    line-height: 1.1;
    font-size: 14pt;
    margin-top: 3px;
  }

  .depoimentos-item-aluno-video {
    color: #004B78;
    margin-bottom: 0;
    line-height: 1.1;
    font-size: 12pt;
    text-decoration: underline;
  }

  .depoimentos-item-aluno-nome-2 {
    color: #8CD5BE;
    font-weight: 600;
    margin-bottom: 0;
    line-height: 1.1;
    font-size: 14pt;
    margin-top: 3px;
  }

  .depoimentos-item-aluno-video {
    color: #004b78;
    margin-bottom: 0;
    line-height: 1.1;
    font-size: 12pt;
    text-decoration: underline;
  }

  .depoimentos-item-aluno-video-2 {
    color: #8CD5BE;
    margin-bottom: 0;
    line-height: 1.1;
    font-size: 12pt;
    text-decoration: underline;
  }

  .depoimentos-item-aluno-curso {
    color: #004B78;
    margin-bottom: 0;
    line-height: 1.1;
    font-size: 14pt;
    padding-left: 64px;
  }

  .depoimentos-item-aluno-curso-2 {
    color: #8CD5BE;
    margin-bottom: 0;
    line-height: 1.1;
    font-size: 14pt;
    padding-left: 64px;
  }

  .depoimentos-picture {
    /*width: 200px;*/
    position: absolute;
    top: -15px;
    height: 250px;
    margin-left: -60px;
  }

  .depoimentos-arrows-button {
    background-color: transparent;
    border: none;
    margin-top: 100px;
    position: absolute;
  }

  .depoimentos-minimap {
    display: flex;
    position: absolute;
    left: 48%;
    margin-top: 290px;
  }

  .depoimentos-minimap-first {
    width: 18px;
    height: 18px;
    border-radius: 18px;
    border: none;
    background-color: #004B78;
    margin: 0 10px;
  }

  .depoimentos-minimap-active {
    background-color: #E60073 !important;
  }

  .depoimentos-minimap-second {
    width: 18px;
    height: 18px;
    border-radius: 18px;
    border: none;
    background-color: #004B78;
    margin: 0 10px;
  }

  @font-face {
    font-family: 'futura pt';
    src: url(../FuturaPTMedium.otf);
  }

  @font-face {
    font-family: 'futura pt bold';
    src: url(../FuturaPTBold.otf);
  }

  @media (max-width: 1450px) {

    .depoimentos-item {
      width: auto;
    }

    .depoimentos-item-2 {
      width: auto;
    }

    .depoimentos-item-text {
      width: 95%;
    }

  }

  @media (min-width: 1450px) {

    .swiper-padding {
      margin-top: 150px;
    }

  }

  .swiper-padding {
    max-width: 1700px !important;
    margin: 0 auto !important;
    padding: 10px !important;
    margin-top: 200px !important;
  }

  .swiper234 {
    position: relative !important;
  }


  .swiper-padding:after {
    content: "&nbsp;";
    height: 300px;
    width: 4.6%;
    display: block;
    position: absolute;
    right: 0;
    transform: translateY(-315px);
    background: #FFFFFF;
    color: #FFFFFF;
    z-index: 9999;
  }

  @media (max-width: 781px) {
    .depoimentos-picture {
      width: 150px;
      height: 150px;
      margin-left: -32px;
      top: 130px;
    }

    .depoimentos-item-text-content {
      font-size: 13pt;
      line-height: 1.05;
      font-weight: 600;
      color: #fff;
      margin-bottom: 0;
      width: 100%;
    }

    .depoimentos-item-text-content-2 {
      font-size: 13pt;
      line-height: 1.05;
      font-weight: 600;
      color: #fff;
      margin-bottom: 0;
      width: 100%;
    }

    .depoimentos-aspas-cima {
      width: 25px;
      height: 21px;
      margin-right: 6px;
      margin-top: 4px;
    }

    .depoimentos-item-text-content::after {
      content: '';
      width: 14px;
      height: 12px;
      background-image: url(https://recursoslab.com/teste-depoimentos/images/ASPAS.png);
      display: inline-flex;
      margin-left: 5px;
      background-size: cover;
      background-repeat: no-repeat;
    }

    .depoimentos-item-text-content-2::after {
      content: '';
      width: 14px;
      height: 12px;
      background-image: url(https://recursoslab.com/teste-depoimentos/images/ASPAS-VERDE.png);
      display: inline-flex;
      margin-left: 5px;
      background-size: cover;
      background-repeat: no-repeat;
    }

    .depoimentos-item-text {
      width: 100%;
      padding-left: 94px;
    }

    .depoimentos-item-text-2 {
      width: 100%;
      padding-left: 94px;
    }

    .depoimentos-picture {
      width: 150px;
      height: 150px;
      margin-left: -32px;
    }
    
    div.swiper-padding > div > div.swiper-button-next-234, div.swiper-padding > div > div.swiper-button-prev-234 {
        display: none;
    }
  }
</style>