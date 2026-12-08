<?php
  $groupBenefits = get_field('tab_de_beneficios');
  $titleBenefits = $groupBenefits['titulo'];
  $subtitleBenefits = $groupBenefits['subtitulo'];
  $descriptionBenefits = $groupBenefits['descricao'];

?>
<div class="benefits">
  <h1 class="benefits__title">
    <?php echo $titleBenefits; ?>
  </h1>

  <p class="benefits__subtitle">
    <?php echo $subtitleBenefits; ?>
  </p>

  <p class="benefits__text">
    <?php echo $descriptionBenefits; ?>
  </p>

  <?php
    $groupBenefit = get_field('beneficio');
    $titleBenefit = $groupBenefit['titulo_do_beneficio'];
    $subtitleBenefit = $groupBenefit['subtitulo_do_beneficio'];
    $descriptionBenefit = $groupBenefit['descricao_do_beneficio'];
    $textBenefit = $groupBenefit['texto_do_beneficio'];
    $btnTextBenefit = $groupBenefit['texto_do_botao_de_beneficio'];
    $btnUrlBenefit = $groupBenefit['url_do_botao_de_beneficio'];
    $imageBenefitUrl = $groupBenefit['imagem_do_beneficio']['url'];
    $imageBenefitAlt = $groupBenefit['imagem_do_beneficio']['alt'];

  ?>

  <div class="benefits__plan">
    <img class="plan__image" src="<?php echo $imageBenefitUrl; ?>" alt="<?php echo $imageBenefitAlt; ?>">

    <div class="plan__content">
      <p class="plan__title">
        <?php echo $titleBenefit; ?>
      </p>

      <p class="plan__subtitle">
        <?php echo $subtitleBenefit; ?>
      </p>

      <p class="plan__text">
        <?php echo $descriptionBenefit; ?>
      </p>

      <p class="plan__paragraph">
        <?php echo $textBenefit; ?>
      </p>

      <a href="<?php echo $btnUrlBenefit; ?>" target="_blank" class="plan__button">
        <?php echo $btnTextBenefit; ?>
      </a>
    </div>
  </div>
</div>
