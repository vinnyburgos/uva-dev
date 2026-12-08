<?php
  $groupMaker = get_field('metodologia_maker');
  $titleMaker = $groupMaker['titulo_metodologia'];
  $descriptionMaker = $groupMaker['descricao_metodologia'];
  $imageMakerUrl = $groupMaker['imagem_metodologia']['url'];
  $imageMakerAlt = $groupMaker['imagem_metodologia']['alt'];
  $textMakerCertification = $groupMaker['texto_descritivo_do_certificado'];
  $imageMakerCertificationUrl = $groupMaker['imagem_certificado']['url'];
  $imageMakerCertificationAlt = $groupMaker['imagem_certificado']['alt'];
  $textApresentation = $groupMaker['texto_de_apresentacao'];
  $typeContent = $groupMaker['tipo_de_conteudo'];
  $imageFundoUrl = $groupMaker['imagem_de_fundo']['url'];
  $imageFundoAlt = $groupMaker['imagem_de_fundo']['alt'];
  $arquivoAudio = $groupMaker['arquivo_de_audio']['url'];
  $textoVideo = $groupMaker['texto_do_video'];
  $urlVideo = $groupMaker['url_do_video'];
  $textTestimony = $groupMaker['texto_da_testemunha'];
  $authorTestimony = $groupMaker['autor_testemunha'];
  $courseTestimony = $groupMaker['curso_da_testemunha'];
?>

<div class="maker">
  <h1 class="maker__title">
    <?php echo $titleMaker; ?>
  </h1>

  <p class="maker__text">
    <?php echo $descriptionMaker; ?>
    <img src="<?php echo $imageMakerUrl; ?>" alt="<?php echo $imageMakerAlt; ?>">
  </p>

  <div class="maker__certification">
    <p class="certification__text">
      <?php echo $textMakerCertification; ?>
    </p>

    <img class="certification__image" src="<?php echo $imageMakerCertificationUrl; ?>" alt="<?php echo $imageMakerCertificationAlt; ?>">
  </div>

  <div class="maker__presentation">
    <div class="presentation__banner">
      <?php if ($typeContent === "video") { ?>
        <a href="#presentation" rel="modal:open">
          <div class="presentation__thumbnail" overlay>
            <img src="<?php echo $imageFundoUrl; ?>" alt="<?php echo $imageFundoAlt;?>">

            <p class="presentation__play">
              <?php echo $textoVideo; ?>
            </p>
          </div>
        </a>
        <div class="modal-video" id="presentation">
          <div class="modal-video__header">
            &nbsp;
            <a href="#presentation" rel="modal:close" class="modal-video__header__close">
              <span aria-hidden="true">&times;</span>
            </a>
          </div>
          <div class="modal-video__body">
            <iframe class="modal-video__body__video" src="<?php echo $urlVideo; ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
          </div>
        </div>

      <?php } else if ($typeContent === "audio") { ?>
        <div class="presentation__thumbnail" overlay>
          <img src="<?php echo $imageFundoUrl; ?>" alt="<?php echo $imageFundoAlt;?>">

          <audio class="course-about__audio" controls="controls">
            <source src="<?php echo $arquivoAudio; ?>" type="audio/mp3" />
          </audio>
        </div>
      <?php } else if ($typeContent === "image") {?>
        <div class="presentation__thumbnail presentation__thumbnail--image" overlay>
          <img src="<?php echo $imageFundoUrl; ?>" alt="<?php echo $imageFundoAlt;?>">
        </div>
      <?php } ?>
    </div>

    <div class="presentation__content">
      <p class="presentation__text">
        <?php echo $textApresentation; ?>
        <span class="presentation__more">Leia +</span>
      </p>
    </div>

    <div class="presentation__testimony">
      <p class="testimony__text">
        <?php echo $textTestimony; ?>
      </p>
      <p class="testimony__author">
        <?php echo $authorTestimony; ?>
        <span><?php echo $courseTestimony; ?></span>
      </p>
    </div>
  </div>
</div>
