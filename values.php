<?php
  $groupValues = get_field('missao_visao_valores');
  $titleValues = $groupValues['titulo'];
  $listaValues = $groupValues['listagem_de_valores'];
  ?>
<div class="values">
  <h2 class="values__title">
    <?php echo $titleValues; ?>
  </h2>

  <?php foreach($listaValues as $item) : ?>
    <?php
      $title = $item['titulo_objetivo'];
      $description = $item['descricao_objetivo'];
    ?>
    <div class="values__item">
      <p class="item__title">
        <?php echo $title; ?>
      </p>
      <p class="item__text">
        <?php echo $description; ?>
      </p>
    </div>
  <?php endforeach; ?>
</div>