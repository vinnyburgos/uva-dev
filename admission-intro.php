<?php
  $groupIntro = get_field("introducao");
  $titleIntro = $groupIntro['titulo_introducao'];
  $desciptionIntro = $groupIntro['descricao_introducao'];
?>
<div class="admission-intro">
  <div class="admission-intro__wrapper">
    <h1 class="admission-intro__title">
      <?php echo $titleIntro; ?>
    </h1>
    <p class="admission-intro__text">
      <?php echo $desciptionIntro; ?>
    </p>
  </div>
</div>
