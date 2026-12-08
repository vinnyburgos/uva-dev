<?php
  $fieldPresential = $args['fieldsModality'];
  $texts = $args['fieldsModality']['texto_sobre_diferenciais_e_mercado_de_trabalho'];
?>
<?php if($texts) : ?>
<div class="differentials-block differentials-block--diff">
  <?php foreach ($texts as $text) : ?>
  <div class="differentials-block__item">
    <p class="differentials-block__title"><?php echo $text['titulo'];?></p>
    <div class="differentials-block__content">
      <?php if($text['possui_iconeimagem']) : ?>
      <img
        class="differentials-block__image <?php echo $text['alinhado_a'] === 'direita' ? 'right bottom' : 'left top';?>"
        src="<?php echo $text['imagem']['url'];?>" alt="Diferencial">
      <?php endif; ?>

      <p
        class="differentials-block__text <?php echo strlen($text['descricao']) >= 220 ? 'differentials-block__text--fade' : '';?>">
        <?php echo $text['descricao'];?>
        <?php if(strlen($text['descricao']) >= 220) : ?>
        <span>Leia mais +</span>
        <?php endif;?>
      </p>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif;?>