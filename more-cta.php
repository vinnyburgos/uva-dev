<?php
  $groupMoreUva = get_field('saiba_mais_uva');
  $titleMore = $groupMoreUva['titulo'];
  $listaMore = $groupMoreUva['lista_saiba_mais'];
?>
<div class="more-cta">
  <h2 class="more-cta__title">
    <?php echo $titleMore; ?>
  </h2>

  <?php foreach($listaMore as $item) : ?>
    <?php
      $btnMoreText = $item['botao'];
      $btnMoreUrl = $item['botao_url'];
    ?>
    <a href="<?php echo $btnMoreUrl; ?>" class="more-cta__box"><?php echo $btnMoreText; ?></a>
  <?php endforeach; ?>
</div>