<?php
$fieldsCourse = $args['fieldsCourse'];
$fieldsPresential = $args['fieldsModality'];
$typeContentAbout = $fieldsPresential['sobre_o_curso']['tipo_de_conteudo'];
$hasVideo = $fieldsPresential['sobre_o_curso']['video']['link_do_video'];
$hasAudio = $fieldsPresential['sobre_o_curso']['audio']['arquivo_de_audio'];
$hasDescriptionCourse = $fieldsPresential['sobre_o_curso']['textos']['descricao'];
?>
<?php $pathToSrc = get_template_directory_uri() . '/dist/'; ?>
<?php if ($typeContentAbout && $hasVideo || $typeContentAbout && $hasAudio || $typeContentAbout && $hasDescriptionCourse) : ?>
  <div class="course-about read-more
  <?php
  if ($typeContentAbout === 'video' || $typeContentAbout === 'audio'):
    echo '';
  else: echo 'course-about--text-only';
  endif; ?>">
    <h2 class="course-about__title">sobre o curso</h2>

    <?php if ($typeContentAbout === 'video' || $typeContentAbout === 'audio') : ?>
      <div class="course-about__video">
        <div class="course-about__thumbnail">
          <?php if ($typeContentAbout === 'video') : ?>
            <picture overlay>
              <source media="(min-width:900px)"
                srcset="<?php echo $fieldsPresential['sobre_o_curso']['video']['capa_do_video']['url']; ?>">
              <img src="<?php echo $fieldsPresential['sobre_o_curso']['video']['capa_do_video']['url']; ?>" alt="Sobre Banner">
            </picture>
          <?php endif; ?>
          <?php if ($typeContentAbout === 'audio') : ?>
            <picture overlay>
              <source media="(min-width:900px)"

                srcset="<?php echo $fieldsPresential['sobre_o_curso']['audio']['capa_do_audio']['url']; ?>">
              <img src="<?php echo $fieldsPresential['sobre_o_curso']['audio']['capa_do_audio']['url']; ?>" alt="Sobre Banner">
            </picture>
          <?php endif; ?>

          <?php if ($typeContentAbout === 'video') : ?>
            <?php if ($fieldsPresential['sobre_o_curso']['video']['link_do_video']['title']) : ?>
              <p class="course-about__play">
                <?php echo $fieldsPresential['sobre_o_curso']['video']['link_do_video']['title']; ?>
              </p>
            <?php endif; ?>
            <div class="about-course__modal modal-video" data-video-modal="data-video-about-course-presencial">
              <div class="about-course__modal__header modal-video__header">
                <p class="about-course__modal__header__name"></p>
                <button type="button" class="about-course__modal__header__close modal-video__header__close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="about-course__modal__body modal-video__body">
                <iframe class="about-course__modal__video modal-video__body__video"
                  src="<?php echo $fieldsPresential['sobre_o_curso']['video']['link_do_video']['url']; ?>">
                </iframe>
              </div>
            </div>
          <?php elseif ($typeContentAbout === 'audio') : ?>
            <audio class="course-about__audio" controls="controls">
              <source src="<?php echo $fieldsPresential['sobre_o_curso']['audio']['arquivo_de_audio']['url']; ?>"
                type="audio/mp3" />
            </audio>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>

    <p
      class="course-about__text <?php echo strlen($fieldsPresential['sobre_o_curso']['textos']['descricao']) > 120 ? 'course-about__text--fade' : ''; ?>">
      <?php if ($fieldsPresential['sobre_o_curso']['textos']['descricao']) : ?>
        <?php echo $fieldsPresential['sobre_o_curso']['textos']['descricao']; ?>
        <?php if (strlen($fieldsPresential['sobre_o_curso']['textos']['descricao']) > 120) : ?>
          <?php echo ($campos_do_curso['video_sobre_o_curso']) ?>



          <span class='leia_mais_1234'>Leia mais +</span>
        <?php endif; ?>
      <?php endif; ?>
    </p>

    <?php if ($fieldsPresential['sobre_o_curso']['textos']['depoimento']['texto_do_depoimento']) : ?>
      <div class="course-about__testimony">
        <?php if ($fieldsPresential['sobre_o_curso']['textos']['depoimento']['texto_do_depoimento']) : ?>
          <p class="testimony__text">
            <?php echo $fieldsPresential['sobre_o_curso']['textos']['depoimento']['texto_do_depoimento']; ?>
          </p>
        <?php endif; ?>
        <?php if ($fieldsPresential['sobre_o_curso']['textos']['depoimento']['autor'] && $fieldsPresential['sobre_o_curso']['textos']['depoimento']['cargo']) : ?>
          <p class="testimony__author">
            <?php echo $fieldsPresential['sobre_o_curso']['textos']['depoimento']['autor']; ?>
            <span>
              <?php echo $fieldsPresential['sobre_o_curso']['textos']['depoimento']['cargo']; ?>
            </span>
          <p>
          <?php endif; ?>
      </div>
    <?php endif; ?>
    <?php
    $videoDestaques = $fieldsPresential['video_destaque'];

    if (!empty($videoDestaques)) :
    ?>
      <div class="course-about__video-destaque" style="order:3; margin-bottom:30px;">
        <?php foreach ($videoDestaques as $video) :
          $urlVideo = trim($video['video_sobre_o_curso']);
          $textoVideo = trim($video['texto_abaixo_do_video']);

          // Verifica se a URL do vídeo é válida
          if (!empty($urlVideo) && (strpos($urlVideo, 'youtu.be') !== false || strpos($urlVideo, 'youtube.com') !== false)) {
            if (strpos($urlVideo, 'youtu.be') !== false) {
              $video_id = substr(parse_url($urlVideo, PHP_URL_PATH), 1);
            } else {
              parse_str(parse_url($urlVideo, PHP_URL_QUERY), $query_params);
              $video_id = $query_params['v'] ?? '';
            }

            if (!empty($video_id)) {
              $video_embed_url = 'https://www.youtube.com/embed/' . esc_attr($video_id);
              ?>
              <div class="course-about__video">
                <iframe width="100%" height="400" src="<?php echo esc_url($video_embed_url); ?>" frameborder="0" allowfullscreen></iframe>
                <?php if (!empty($textoVideo)) : ?>
                  <p class="video-caption"><?php echo esc_html($textoVideo); ?></p>
                <?php endif; ?>
              </div>
            <?php
            }
          }
        endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- <div class="course-about__video-destaque" style="order:3; margin-bottom:30px;">
      <?php
      $courseFields = get_field('campos_do_curso', $course->ID);

      /* echo '<pre>';
      print_r( $args['fieldsModality']['video_sobre_o_curso'] );
      $courseFields = get_field('campos_do_curso', $course->ID);
      print_r( $courseFields );
      echo '</pre>'; */


      $campos_do_curso_1234 = $args['fieldsModality']['video_sobre_o_curso'];
      if ($campos_do_curso_1234 != "") {
        echo $campos_do_curso_1234;
      }
      ?>
    </div> -->

    <a data-js="talk-coordinator" href="#" class="course-about__link">Fale direto com o coordenador</a>
  </div>

<?php endif; ?>

<style>
  .course-about.read-more {
    display: flex;
    margin-bottom: 40px;
  }
  .course-about__video-destaque {
    height: 100%;
    max-height: max-content;
  }
  .course-about__video-destaque, .course-about__video-destaque iframe {
    width: 100%;
  }

  .course-about__video-destaque iframe {
    height: 580px;
  }
  .course-about__video {
    background-color: #fff;
    margin-bottom: 20px;
  }
</style>