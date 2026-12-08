<?php
  $fieldPresential = $args['fieldsModality'];
  $differentialsList = $fieldPresential['diferenciais_do_curso'];
?>
<?php if($differentialsList) : ?>
<div class="differentials differentials--different read-more">
  <div class="differentials__wrapper read-more__content close">
    <h3 class="differentials__title">conheça os diferenciais do curso</h1>

    <ul class="list read-more__text">
      <?php $count = 0; ?>
      <?php if($differentialsList) : ?>
      <?php foreach($differentialsList as $differentialItem) : ?>
      <li class="list__item">
        <div class="list__circle">
          <span class="list__number"><?php echo ++$count;?></span>
        </div>
        <p class="list__text"><?php echo $differentialItem['texto_do_diferencial'];?></p>
      </li>
      <?php endforeach; ?>
      <?php endif; ?>
    </ul>

    <p class="read-more read-more__btn">
      <span class="close">Veja + diferenciais</span>
      <span class="open">Veja - diferenciais</span>
    </p>
  </div>
</div>
<?php endif;?>
