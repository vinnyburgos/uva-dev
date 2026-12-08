<?php
  $groupHistory = get_field('conheca_nossa_historia');
  $titleHistory = $groupHistory['titulo'];
  $descriptionHistory = $groupHistory['descricao'];
?>

<div class="history">
  <div class="history__wrapper">
    <h2 class="history__title">
      <?php echo $titleHistory; ?>
    </h2>

    <p class="history__text">
      <?php echo $descriptionHistory; ?>
      <span class="history__more">Leia mais +</span>
    </p>
  </div>
</div>