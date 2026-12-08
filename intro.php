<?php
$slides = get_field('slides');
$idPageHome = 17;
?>
<section class="intro">
  <div class="intro__wrapper">
    <div class="swiper">
      <div class="swiper-wrapper">

        <?php while (have_rows('slides')) : the_row(); ?>
          <?php
          $typeSlide = get_sub_field('tipo_de_slide');
          $titleSlide = get_sub_field('titulo_do_slide');
          $descriptionSlide = get_sub_field('descricao_do_slide');
          $textButtonSlide = get_sub_field('texto_do_botao_do_slide');
          $linkButtonSlide = get_sub_field('link_do_botao_do_slide');
          $linkSlide = get_sub_field('link_do_slide');
          ?>
          <div class="swiper-slide">
            <?php if ($typeSlide === 'Editavel') : ?>
              <div class="intro__content">
                <h1 class="intro__title"><?php echo $titleSlide; ?></h1>
                <p class="intro__subtitle"><?php echo $descriptionSlide; ?></p>
                <?php if ($linkButtonSlide && $textButtonSlide) : ?>
                  <a target="_blank" href="<?php echo $linkButtonSlide; ?>"
                    class="intro__button btn btn--blue"><?php echo $textButtonSlide; ?></a>
                <?php endif; ?>
              </div>
            <?php endif; ?>
            <div class="graduation__introduction__text">
              <?php echo $graduationIntroductionText; ?>
            </div>

            <?php if ($typeSlide === 'Imagem') : ?>
              <?php
              $imageSlideDesktop = get_sub_field('imagem_do_slide_desktop')['url'];
              $imageSlideMobile = get_sub_field('imagem_do_slide_desktop')['url'];
              ?>
              <a target="_blank" href="<?php echo $linkSlide; ?>" class="intro__image">
                <picture>
                  <source media="(min-width:900px)" srcset="<?php echo $imageSlideDesktop; ?>">
                  <img src="<?php echo $imageSlideMobile; ?>">
                </picture>
              </a>
            <?php endif; ?>
          </div>
        <?php endwhile; ?>
      </div>

      <div class="swiper-pagination"></div>
    </div>



    <div class="intro__banner">
      <img src="<?php echo get_field('banner_topo')['url']; ?>" alt="UVA">
    </div>
  </div>




  <?php
  $graduationIntroductionText = get_field("introduction_text");

  $groupGraduacaoPresencial = get_field('resumo_graduacao_presencial');
  $imagemUrlGraduacaoPresencial = $groupGraduacaoPresencial['imagem'];
  $tituloGraduacaoPresencial = $groupGraduacaoPresencial['titulo'];
  $resumoGraduacaoPresencial = $groupGraduacaoPresencial['resumo'];
  $textoiGraduacaoADistancia = $groupGraduacaoADistancia['textoi'];

  $groupGraduacaoSemiPresencial = get_field('resumo_graduacao_semipresencial');
  $imagemUrlGraduacaoSemiPresencial = $groupGraduacaoSemiPresencial['imagem'];
  $tituloGraduacaoSemiPresencial = $groupGraduacaoSemiPresencial['titulo'];
  $resumoGraduacaoSemiPresencial = $groupGraduacaoSemiPresencial['resumo'];
  $textoiGraduacaoADistancia = $groupGraduacaoADistancia['textoi'];

  $groupGraduacaoADistancia = get_field('resumo_graduacao_a_destancia');
  $imagemUrlGraduacaoADistancia = $groupGraduacaoADistancia['imagem'];
  $tituloGraduacaoADistancia = $groupGraduacaoADistancia['titulo'];
  $resumoGraduacaoADistancia = $groupGraduacaoADistancia['resumo'];
  $textoiGraduacaoADistancia = $groupGraduacaoADistancia['textoi'];
  ?>

  <section class="section-duvidas graduation__introduction">


    <div class="graduation__introduction__text">
      <?php echo $graduationIntroductionText; ?>
    </div>

    <div class="graduation__introduction__resumo">
      <div class="column">
        <div class="graduation__title__introduction">
          <img src="<?php echo $imagemUrlGraduacaoPresencial; ?>" alt="imagem_graduacao_presencial">
          <h5><?php echo $tituloGraduacaoPresencial; ?>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Ícone com Hover</title>
            <div class="icon-container" style="position: absolute!important;display: inline-block !important;margin: -2px 0 0 10px;">
              <div class="icon" id="icon" style="border: 1px solid #004b78; padding: 0 8px; border-radius: 50px; font-size: 11pt; scale: 0.9;">i</div>
              <div class="text" id="text-gp"><?php echo $textoiGraduacaoADistancia; ?></div>
            </div>
          </h5>
        </div>
        <p>
          <?php echo $resumoGraduacaoPresencial; ?>
        </p>
      </div>

      <div class="column">
        <div class="graduation__title__introduction">
          <img src="<?php echo $imagemUrlGraduacaoSemiPresencial; ?>" alt="imagem_semipresencial">
          <h5><?php echo $tituloGraduacaoSemiPresencial; ?>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">

            <title>Ícone com Hover</title>
            <div class="icon-container" style="position: absolute!important;display: inline-block !important;margin: -2px 0 0 10px;">
              <div class="icon" id="icon" style="border: 1px solid #004b78; padding: 0 8px; border-radius: 50px; font-size: 11pt; scale: 0.9;">i</div>
              <div class="text" id="text-gsp"><?php echo $textoiGraduacaoADistancia; ?></div>
            </div>
          </h5>
        </div>
        <p>
          <?php echo $resumoGraduacaoSemiPresencial; ?>
        </p>
      </div>
      <div class="column">
        <div class="graduation__title__introduction">
          <img src="<?php echo $imagemUrlGraduacaoADistancia; ?>" alt="imagemadistancia">
          <h5><?php echo $tituloGraduacaoADistancia; ?>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Ícone com Hover</title>
            <div class="icon-container" style="position: absolute!important;display: inline-block !important;margin: -2px 0 0 10px;">
              <div class="icon" id="icon" style="border: 1px solid #004b78; padding: 0 8px; border-radius: 50px; font-size: 11pt; scale: 0.9;">i</div>
              <div class="text" id="text-gead"><?php echo $textoiGraduacaoADistancia; ?></div>
            </div>
          </h5>
        </div>
        <p>
          <?php echo $resumoGraduacaoADistancia; ?>
        </p>
      </div>
    </div>
    </div>
  </section>

  <script>

  </script>
  <style>
    .graduation__introduction__resumo .column h5 {
      text-align: inherit;
    }
    @media (max-width: 700px) {
      .graduation__introduction__resumo .column p {
        line-height: 17px;
        font-size: 15px;
        text-align: inherit;
        z-index: 999;
      }

      .graduation__introduction__resumo .column img {
        height: 30px;
        z-index: 9999;
      }

      .graduation__introduction__resumo .column h5 {
        font-size: 18px;
        z-index: 9999;
      }

      .intro__content {
        padding: 15px 25px 400px 10px;
        height: 724px;
      }

    }
    .icon-container {
      position: relative !important;
      display: inline-block !important;
    }

    .text {
      display: none !important;
      position: absolute !important;
      top: 20px !important;
      left: -250px !important;
      background-color: #f9f9f9 !important;
      padding: 10px !important;
      border: 1px solid #ccc !important;
      border-radius: 5px !important;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1) !important;
      width: 500px;
      color: #004b78;
      font-size: 16px;
      font-weight: 500;
    }

    .icon:hover+.text {
      display: block !important;
    }

    .courses {
      background: #fff;
    }
  </style>