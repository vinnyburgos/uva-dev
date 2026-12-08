<?php
  $groupVacancies = get_field("vagas_na_uva");
  $titleVacancies = $groupVacancies['texto_secao_vaga'];
  $listVagas = $groupVacancies['lista_de_vagas'];

?>
<section class="discount-cta discount-cta--work-us">
  <div>
    <h1 class="discount-cta__text">
      <?php echo $titleVacancies; ?>
    </h1>

    <?php foreach($listVagas as $itemVaga) : ?>
      <?php
        $textBtn = $itemVaga['texto_do_botao'];
        $urlBtn = $itemVaga['url_do_botao'];
      ?>
      <a href="<?php echo $urlBtn; ?>" target="" class="discount-cta__box">
        <?php echo $textBtn; ?>
      </a>
    <?php endforeach; ?>
  </div>
</section>