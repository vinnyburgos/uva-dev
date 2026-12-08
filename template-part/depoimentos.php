<?php

// Check rows existexists.
if (have_rows('depoimentos_med')):

?>
  <div class="swiper-padding">
    <?php $titulo_sec_234 = get_field('titulo_do_campo_med'); ?>
    <?php if (!empty($titulo_sec_234)): ?>
      <h2 class="titulo_dep"><?= esc_html($titulo_sec_234); ?></h2>
    <?php endif; ?>

    <div class="swiper234">
      <!-- Additional required wrapper -->
      <div class="swiper-wrapper">
        <?php

        // Loop through rows.
        $pag = true;
        $numeroSlides234 = 0;
        $styleFoto1 = '';
        while (have_rows('depoimentos_med')) : the_row();

          /*if( $numeroSlides == 0 ){
                  $styleFoto1 = 'margin-top: -178px;';
                }else{
                  $styleFoto1 = '';
                }*/

          $numeroSlides++;

          if ($pag == true) {
            $nr = '';
            $aspas234 = '';
          } else {
            $nr = '-2';
            $aspas234 = '-VERDE';
            //$nr = '';
            //$aspas234 = '';
          }
          if ($numeroSlides234 == 1) {
            $styleFoto1 = 'transform: translateY(-90px);';
          } else {
            $styleFoto1 = '';
          }
          $nome234 = get_sub_field('nome_aluno') ?: '';
          $titulo234 = get_sub_field('titulo_aluno') ?: '';
          $depoimento234 = get_sub_field('depoimento_aluno') ?: '';
          $foto234 = get_sub_field('foto_depoimento') ?: '';
          $video234 = get_sub_field('video_depoimento') ?: '';
          $cor234 = get_sub_field('cor_de_fundo_med') ?: '';

          if (get_sub_field('destaque_depoimento') == 1 ||  get_sub_field('destaque_depoimento') == '') {
            $nr = '';
            $aspas234 = '';
          } else {
            $nr = '-2';
            $aspas234 = '-VERDE';
          }

        ?>

          <!-- Slides -->
          <div class="swiper-slide">
            <div class="carousel-cell depoimentos depoimentos-item<?= $nr ?>" style="background-color: <?= $cor234 ?> !important">
              <div class="depoimentos-item-picture">
                <img style="<?= $styleFoto1 ?>" src="<?= $foto234 ?>" class="depoimentos-picture lazyload" loading="lazy" alt="Foto Depoimento">
              </div>
              <div class="depoimentos-item-text">
                <div class="depoimentos-item-content">
                  <h3 class="depoimentos-item-text-content<?= $nr ?>"><?= $depoimento234 ?></h3>
                </div>
                <div class="depoimentos-item-aluno">
                  <div class="depoimentos-item-user">
                    <img style="width:25px;" class="depoimentos-item-user-content-1 lazyload" loading="lazy" src="<?php echo esc_url(home_url() . '/conteudo/bola.webp'); ?>" alt="Foto Aluno">
                  </div>
                  <h3 class="depoimentos-item-aluno-nome<?= $nr ?>"><?= $nome234 ?></h3>
                </div>
                <div class="depoimentos-item-curso">
                  <h3 class="depoimentos-item-aluno-curso<?= $nr ?>"><?= $titulo234 ?></h3>
                </div>
                <?php if ($video234 != '') { ?>
                  <div onclick="window.open('<?= $video234 ?>');" class="depoimentos-item-aluno">
                    <div class="depoimentos-item-user">
                      <img class="depoimentos-item-user-content-1 lazyload" loading="lazy" src="<?php echo esc_url(home_url() . '/conteudo/video.webp'); ?>" alt="Vídeo Depoimento">
                    </div>
                    <h3 class="depoimentos-item-aluno-video<?= $nr ?>">Veja o vídeo</h3>
                  </div>
                <?php } ?>
              </div>
            </div>
          </div>

        <?php $pag = !$pag;
        endwhile; ?>

      </div>
      <!-- If we need pagination -->
      <div class="swiper-pagination234"></div>

      <!-- If we need navigation buttons -->
      <div class="swiper-button-prev234">&lt;</div>
      <div class="swiper-button-next234">&gt;</div>
    </div>
  </div>
<?php endif; ?>

<script>
  (function() {
    function initDepoimentosSwiper() {
      // 1) precisa do Swiper carregado
      if (typeof window.Swiper === 'undefined') return false;

      // 2) precisa do container existir
      var container = document.querySelector('.swiper234');
      if (!container) return true;

      // 3) evita reinicializar
      if (container.swiper) return true;

      // mantém sua regra de 2 cards acima de 1300
      var pages = (window.innerWidth > 1300) ? 2 : 1;

      new Swiper('.swiper234', {
        slidesPerView: pages,
        slidesPerGroup: pages,
        direction: 'horizontal',
        loop: false,
        breakpointsBase: 'container',

        pagination: {
          el: '.swiper-pagination234',
          clickable: true
        },

        navigation: {
          nextEl: '.swiper-button-next234',
          prevEl: '.swiper-button-prev234'
        }
      });

      return true;
    }

    function tryInitWithRetries() {
      var tries = 0;
      var timer = setInterval(function() {
        tries++;
        var ok = initDepoimentosSwiper();
        if (ok || tries >= 40) clearInterval(timer); // ~8s (40 * 200ms)
      }, 200);
    }

    // DOM pronto (pode ainda não ter Swiper por causa do Delay JS)
    document.addEventListener('DOMContentLoaded', tryInitWithRetries);

    // Evento do WP Rocket quando terminou de carregar scripts atrasados
    window.addEventListener('rocket-allScriptsLoaded', function() {
      initDepoimentosSwiper();
    });

    // Fallback: primeira interação do usuário (caso o Rocket só libere aí)
    ['click', 'touchstart', 'scroll', 'mousemove', 'keydown'].forEach(function(evt) {
      window.addEventListener(evt, function() {
        initDepoimentosSwiper();
      }, {
        once: true,
        passive: true
      });
    });
  })();
</script>

<style>
  .titulo_dep {
    font-size: 25pt;
    line-height: 1.1;
    font-weight: 600;
    color: #004B78;
    margin-bottom: 30px;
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

  .swiper-padding .swiper-button-prev,
  .swiper-padding .swiper-rtl .swiper-button-next {
    background-color: #e60073 !important;
    color: #fff !important;
    padding: 23px !important;
    border-radius: 65px !important;
  }

  .swiper-padding .swiper-button-next:after,
  .swiper-padding .swiper-button-prev:after {
    font-size: 18pt !important;
    font-weight: 600 !important;
  }

  .swiper-padding .swiper-button-next,
  .swiper-padding .swiper-rtl .swiper-button-prev {
    background-color: #e60073 !important;
    color: #fff !important;
    padding: 23px !important;
    border-radius: 65px !important;
  }

  .depoimentos-section {
    width: 100% !important;
    min-height: 300px;
    background-color: #c3c3c3;
    font-family: 'futura-pt';
    padding: 1% 5%;
    display: inline-flex;
    margin: 0 auto;
  }

  .depoimentos-itens {
    display: inline-flex;
  }

  .carousel-cell.depoimentos {
    margin: 15px;
    max-width: 660px;
  }

  .depoimentos-item {
    height: 250px;
    background-color: #8CD5BE;
  }

  .depoimentos-item-2 {
    height: 250px;
    background-color: #004B78;
  }

  .depoimentos-item-text {
    padding-left: 190px;
  }

  .depoimentos-item-content {
    padding: 10px 5px;
    display: flex;
    width: 100%;
  }

  .depoimentos-aspas-cima {
    width: 18px;
    height: 16px;
    margin-right: 6px;
    margin-top: 4px;
  }

  .depoimentos-item-text-content {
    font-size: 15pt;
    line-height: 1;
    font-weight: 600;
    color: #fff;
    margin-bottom: 0;
    display: -webkit-box;
    -webkit-line-clamp: 5;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .depoimentos-item-text-content::before {
    content: '';
    width: 17px;
    height: 14px;
    background-image: url('/conteudo/ASPAS-CIMA.webp');
    display: inline-flex;
    margin-right: 5px;
    background-size: cover;
    background-repeat: no-repeat;
  }

  .depoimentos-item-text-content::after {
    content: '';
    width: 17px;
    height: 14px;
    background-image: url('/conteudo/ASPAS.webp');
    display: inline-flex;
    margin-left: 5px;
    background-size: cover;
    background-repeat: no-repeat;
  }

  .depoimentos-item-text-content-2 {
    font-size: 15pt;
    line-height: 1;
    font-weight: 600;
    color: #fff;
    margin-bottom: 0;
    display: -webkit-box;
    -webkit-line-clamp: 5;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .depoimentos-item-text-content-2::before {
    content: '';
    width: 17px;
    height: 14px;
    background-image: url('/conteudo/ASPAS-VERDE-CIMA.webp');
    display: inline-flex;
    margin-right: 5px;
    background-size: cover;
    background-repeat: no-repeat;
  }

  .depoimentos-item-text-content-2::after {
    content: '';
    width: 17px;
    height: 14px;
    background-image: url('/conteudo/ASPAS-VERDE.webp');
    display: inline-flex;
    margin-left: 5px;
    background-size: cover;
    background-repeat: no-repeat;
  }

  .depoimentos-item-aluno {
    display: inline-flex;
    margin-top: 10px;
    /* padding-left: 41px; */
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
    font-size: 12pt;
    margin-top: 3px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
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
    font-size: 12pt;
    margin-top: 3px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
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
    font-size: 13pt;
    padding-left: 34px;
  }

  .depoimentos-item-aluno-curso-2 {
    color: #8CD5BE;
    margin-bottom: 0;
    line-height: 1.1;
    font-size: 13pt;
    padding-left: 34px;
  }

  .depoimentos-picture {
    width: 200px;
    height: auto;
    position: absolute;
    left: 0;
    top: 0;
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

  @import url('https://use.typekit.net/fma2duu.css');

  @media (max-width: 1250px) {

    .depoimentos-item {
      width: auto;
    }

    .depoimentos-item-2 {
      width: auto;
    }

  }

  @media (min-width: 1250px) {

    .swiper-padding {
      margin-top: 150px;
      margin-bottom: 200px;
    }

  }

  .swiper-padding {
    margin-top: 150px;
    margin-bottom: 200px;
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

  div.swiper-padding>div>div.swiper-button-next234:after,
  div.swiper-padding>div>div.swiper-button-prev234:after {
    font-size: 18pt !important;
    font-weight: 600 !important;
  }

  div.swiper-padding>div>div.swiper-button-next234,
  div.swiper-padding>div>div.swiper-button-prev234 {
    background-color: #e60073 !important;
    color: #fff !important;
    padding: 20px 16px !important;
    border-radius: 75px !important;
    line-height: 5pt;
    font-size: 23pt;
    font-weight: 600;
    margin-right: 110px;
    cursor: pointer;
  }

  .swiper-button-prev234 {
    /*left: 25px;*/
    position: absolute;
    transform: translateY(-200px);
    z-index: 99999;
  }

  .swiper-button-next234 {
    right: 0;
    position: absolute;
    transform: translateY(-200px);
    z-index: 99999;
  }

  @media (max-width: 781px) {

    div.swiper-padding>div>div.swiper-button-next234,
    div.swiper-padding>div>div.swiper-button-prev234 {
      display: none;
    }
  }

  .swiper-button-next234 {
    background-color: #e60073 !important;
    color: #fff !important;
    padding: 20px 16px !important;
    border-radius: 75px !important;
    line-height: 5pt;
    font-size: 23pt;
    font-weight: 600;
  }
</style>