<?php
  $groupQuestions = get_field('perguntas_frequentes');
  $titleQuestions = $groupQuestions['titulo'];
  $listQuestions = $groupQuestions['lista_de_perguntas'];
?>
<div class="questions">
  <div class="questions__wrapper">
    <h1 class="questions__title">
      <?php echo $titleQuestions; ?>
    </h1>

    <div class="questions__list">
      <?php foreach($listQuestions as $questionsItem) : ?>
        <?php
          $question = $questionsItem['pergunta'];
          $response = $questionsItem['resposta'];
        ?>
        <div class="questions__item">
          <p class="item__title">
            <?php echo $question; ?>
          </p>

          <p class="item__text">
            <?php echo $response; ?>
          </p>
        </div>
      <?php endforeach; ?>
      <span class="questions__more">Leia +</span>
    </div>
  </div>
</div>
