<?php
  $groupSimule = get_field("simule_desconto");
  $titleSimule = $groupSimule['titulo_secao'];
  $urlBtnSimule = $groupSimule['url_do_botao'];
  $textBtnSimule = $groupSimule['texto_do_botao'];
  $textoBolsa = $groupSimule['texto_bolsas_convenios'];
  $listBoxes = $groupSimule['lista_bolsas_convenios'];
?>
<section class="discount-cta ">
  <div>
    <h2 class="discount-cta__title">
      <?php echo $titleSimule; ?>
    </h2>

    <a href="<?php echo $urlBtnSimule; ?>" target="" class="discount-cta__button btn btn--pink">
      <?php echo $textBtnSimule; ?>
    </a>
  </div>

  <div>
    <p class="discount-cta__text">
      <?php echo $textoBolsa; ?>
    </p>
    <?php foreach($listBoxes as $itemBoxe) : ?>
      <?php
        $urlBoxes = $itemBoxe['url'];
        $textBoxes = $itemBoxe['texto'];
      ?>
      <a href="<?php echo $urlBoxes; ?>" class="discount-cta__box">
        <?php echo $textBoxes; ?>
      </a>
    <?php endforeach; ?>
  </div>
</section>