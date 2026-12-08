<?php
  $groupCarrer = get_field("carreira");
  $titleCarrer = $groupCarrer['titulo_da_secao'];
  $subtitleCarrer = $groupCarrer['subtitulo_da_secao'];
  $listDescription = $groupCarrer['lista_de_descricao_carreiras'];
?>
<div class="employability">
  <h1 class="employability__title">
    <?php echo $titleCarrer;?>
  </h1>

  <p class="employability__subtitle">
    <?php echo $subtitleCarrer;?>
  </p>

  <p class="employability__text" data-hide-text>
    <?php foreach($listDescription as $item) : ?>
      <?php
        $titleDescription = $item['titulo_da_descricao'];
        $description = $item['descricao'];
      ?>
      <strong>
        <?php echo $titleDescription; ?>
      </strong>
      <br/><br/>

      <?php echo $description; ?>
      <br><br>
    <?php endforeach;?>

    <span class="employability__more" data-show-text>Leia +</span>
  </p>
</div>
