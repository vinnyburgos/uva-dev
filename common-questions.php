<?php
  $groupSectionCommonQuestion = get_field('secao_perguntas_frequentes');
  $titleSection = $groupSectionCommonQuestion['titulo'];
  $descriptionSection = $groupSectionCommonQuestion['descricao'];
  $firstButtonText = $groupSectionCommonQuestion['primeiro_botao']['texto'];
  $firstButtonLink = $groupSectionCommonQuestion['primeiro_botao']['link'];
  $secondButtonText = $groupSectionCommonQuestion['segundo_botao']['texto'];
  $secondButtonLink = $groupSectionCommonQuestion['segundo_botao']['link'];
  $commonQuestionsList = $groupSectionCommonQuestion['perguntas_frequentes'];
  $linkCommonQuestion = $groupSectionCommonQuestion['link_perguntas_frequentes'];
?>
<section class="common-questions">
  <div class="common-questions__wrapper">
    <div>
      <h1 class="common-questions__title"><?php echo $titleSection;?></h1>
      <p class="common-questions__text"><?php echo $descriptionSection;?></p>

      <div class="common-questions__buttons">
        <a href="<?php echo $firstButtonLink;?>" target="_blank"
          class="common-questions__button btn btn--pink"><?php echo $firstButtonText;?></a>
        <a href="<?php echo $secondButtonLink;?>" target="_blank"
          class="common-questions__button btn btn--pink"><?php echo $secondButtonText;?></a>
      </div>
    </div>

    <div>
      <?php if($commonQuestionsList) : ?>
      <div class="common-questions__accordion">
        <?php foreach($commonQuestionsList as $commonQuestionItem) : ?>
        <?php
          $question = $commonQuestionItem['pergunta'];
          $answer = $commonQuestionItem['resposta'];
        ?>
        <div class="accordion__item">
          <p class="accordion__title"><?php echo $question;?></p>
          <p class="accordion__text"><?php echo $answer;?></p>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif;?>

      <a href="<?php echo $linkCommonQuestion;?>" class="common-questions__link">Ver todas as
        perguntas</a>
    </div>
  </div>
</section>