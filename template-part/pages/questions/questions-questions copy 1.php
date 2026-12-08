<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>

<section class="page-questions template">
  <?php
    $camposPerguntasFrequentes = get_field('campos_perguntas_frequentes');

    $bannerDesktop = $camposPerguntasFrequentes['banner_desktop'];
    $bannerMobile = $camposPerguntasFrequentes['banner_mobile'];

    if($bannerDesktop['url'] && $bannerMobile['url']) {?>
      <div class="banner banner--simple">
        <div class="banner__wrapper">
          <h1 class="banner__title">Perguntas Frequentes</h1>
        </div>

        <?php 
          if($bannerDesktop):?>
            <img class="banner__image desktop-only" src="<?php echo $bannerDesktop['url'];?>">
          <?php endif;

          if($bannerMobile): ?>
            <img class="banner__image mobile-only" src="<?php echo $bannerMobile['url'];?>">
        <?php endif;?>
      </div>
    <?php }
  ?>

  <div class="page-questions__body">
    <div class="page-questions__accordion">
      <?php
      $assuntos = $camposPerguntasFrequentes['assuntos'];
      foreach ($assuntos as $assunto):
        $titulo = $assunto['titulo'];
        $perguntasERespostas = $assunto['perguntas_e_respostas']; ?>
        <p class="flex-group__title"><?php echo $titulo;?></p>

        <?php
        foreach ($perguntasERespostas as $perguntaResposta): 
          $pergunta = $perguntaResposta['pergunta'];
          $resposta = $perguntaResposta['resposta'];
        ?>
            <div class="accordion__item">
              <p class="accordion__title"><?php echo $pergunta;?></p>
              <p class="accordion__text"><?php echo $resposta;?></p>
            </div>
        <?php endforeach;
        endforeach;
      ?>
    </div>
  </div>
</section>
