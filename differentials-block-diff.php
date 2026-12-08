<div class="differentials-block differentials-block--diff">

  <?php $temImagem = false ?>
  <div class="differentials-block__item">
    <p class="differentials-block__title">Para quem é o curso</p>

    <div class="differentials-block__content">
      <?php if($temImagem) { ?>
        <img class="differentials-block__image <?php echo $alinhamentoDesktop ?> <?php echo $alinhamentoMobile ?>" src="<?php echo $pathToImages . 'course-mock/differentials.png'?>" alt="Diferencial">
      <?php } ?>

      <p class="differentials-block__text">
        Estudantes interessados em arte digital, principalmente arte 3D, animação 2D e 3D e Motion Graphics.

        <span>Leia mais +</span>
      </p>
    </div>
  </div>

  <?php $temImagem = true ?>
  <?php $alinhamentoMobile = 'bottom' ?> <!-- top ou bottom -->
  <?php $alinhamentoDesktop = 'left' ?> <!-- left ou right -->
  <div class="differentials-block__item">
    <p class="differentials-block__title">Você no mercado de trabalho</p>

    <div class="differentials-block__content">
      <?php if($temImagem) { ?>
        <img class="differentials-block__image <?php echo $alinhamentoDesktop ?> <?php echo $alinhamentoMobile ?>" src="<?php echo $pathToImages . 'course-mock/differentials.png'?>" alt="Diferencial">
      <?php } ?>

      <p class="differentials-block__text">
        A indústria criativa é uma área que segue em pleno crescimento e poderá proporcionar novas oportunidades de trabalho nos próximos anos. O Designer Gráfico, mais que um desenhista ou um ilustrador, tem a capacidade de atuar como intermediador no processo de comunicação entre um serviço ou uma marca e seu público, construindo, de forma visual, o discurso de seu cliente em plataformas digitais e impressas. Este profissional poderá atuar em escritórios de design, agências de publicidade, cinema, televisão, quadrinhos, editoras, criação de diversos logotipos, produções audiovisuais.

        <span>Leia mais +</span>
      </p>
    </div>
  </div>

  <?php $temImagem = false ?>
  <div class="differentials-block__item">
    <p class="differentials-block__title">Precauções com a Covid-19</p>

    <div class="differentials-block__content">
      <?php if($temImagem) { ?>
        <img class="differentials-block__image <?php echo $alinhamentoDesktop ?> <?php echo $alinhamentoMobile ?>" src="<?php echo $pathToImages . 'course-mock/differentials.png'?>" alt="Diferencial">
      <?php } ?>

      <p class="differentials-block__text">
        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore Lorem ipsum dolor sit amet,

        <span>Leia mais +</span>
      </p>
    </div>
  </div>
</div>
