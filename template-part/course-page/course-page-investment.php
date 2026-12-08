<?php
  $fieldsCourse = $args['fieldsCourse'];
  $fieldsModality = $args['fieldsModality'];
  $hasSubscriptionOpen = $fieldsModality['inscricoes_abertas'];
  $textSupporttToSubscriptionOpen = $fieldsModality['texto_de_apoio_inscricoes_abertas'];
  $hasFinancingsCourse = $fieldsModality['investimento']['possui_financiamento'];
  $financingsForms = $fieldsModality['investimento']['financiamentos'];
  $hasBagsCourses = $fieldsModality['investimento']['possui_bolsa'];
  $bagsForms = $fieldsModality['investimento']['bolsas'];
  $entranceWays = $fieldsModality['investimento']['formas_de_ingresso'];
  $isMestrado = $args['isMestrado'];
  $isDoutorado = $args['isDoutorado'];
?>
<div class="course-investment">
  <?php if($textSupporttToSubscriptionOpen) : ?>
  <div class="course-investment__discount">
    <?php echo strpos($textSupporttToSubscriptionOpen, '<p') === false ? '<p>' . $textSupporttToSubscriptionOpen . '</p>' : $textSupporttToSubscriptionOpen; ?>
  </div>
  <?php endif;?>


  <div class="course-investment__header">
    <?php if ($fieldsModality['investimento']['titulo']) : ?>
      <p class="course-investment__title"><?php echo $fieldsModality['investimento']['titulo']; ?></p>
      <p class="course-investment__subtitle"><?php echo $fieldsModality['investimento']['subtitulo']; ?></p>
      <p class="course-investment__text"><?php echo $fieldsModality['investimento']['conteudo']; ?></p>
	<?php else :?>
      <p class="course-investment__title">Ficou fácil começar</p>
      <p class="course-investment__subtitle">A UVA pensa em tudo pra te dar uma ajuda extra.</p>
      <p class="course-investment__text">São várias opções de descontos, financiamentos e bolsas pra você não passar nenhum aperto com as mensalidades.</p>
  <?php endif ?>

	<?php if(!$isMestrado && !$isDoutorado) : ?>
		<a href="/simulador-de-desconto/" target="_blank"
		  class="course-investment__button btn btn--pink">Simulador de Desconto</a>
	<?php endif;?>
  </div>
  <?php if($hasFinancingsCourse) : ?>
  <div class="course-investment__boxes">
    <p class="boxes__title">Financiamentos</p>
    <div class="boxes__grid">
      <?php if($financingsForms) : ?>
      <?php foreach($financingsForms as $financingForm) : ?>
      <a href="/financiamento/?financingForm=payments-offers-<?php echo strtolower($financingForm->post_title); ?>" class="boxes__item">
        <p class="item__title"><?php echo $financingForm->post_title;?></p>
        <p class="item__link"><span>Conferir</span></p>
      </a>
      <?php endforeach; ?>
      <?php endif;?>
    </div>
  </div>
  <?php endif; ?>
  <?php if($hasFinancingsCourse) : ?>
  <div class="course-investment__boxes">
    <p class="boxes__title">Bolsas</p>

    <div class="boxes__grid">
      <?php if($bagsForms) : ?>
      <?php foreach($bagsForms as $bagForm) : ?>
      <a href="/bolsas-de-estudo/?bagStudy=payments-offers-<?php echo strtolower($bagForm->post_title);?>" class="boxes__item">
        <p class="item__title"><?php echo $bagForm->post_title;?></p>
        <p class="item__link"><span>Conferir</span></p>
      </a>
      <?php endforeach; ?>
      <?php endif;?>
      <?php if($entranceWays) : ?>
      <?php foreach($entranceWays as $entranceWay) : ?>
      <a href="/formas-de-ingresso/?type=admission-<?php echo strtolower($entranceWay->post_title); ?>" class="boxes__item">
        <p class="item__title"><?php echo $entranceWay->post_title;?></p>
        <p class="item__link"><span>Conferir</span></p>
      </a>
      <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
  <?php endif; ?>
</div>

<style>
  .course-investment__discount {
    display: none;
  }
</style>
<script>
  if($('#course-intro__label').text() === 'Pós-Graduação Stricto Sensu em'  || $('#course-intro__label').text() === 'Doutorado em Pós-Graduação Stricto Sensu em') {
    $('body > main > section > div.tab-content > div:nth-child(4) > div.course-investment > div.course-investment__header > a').attr('href', 'https://forms.gle/C9qYsv47v3SGteNq5');
    $('body > main > section > div.tab-content > div:nth-child(4) > div.course-investment > div.course-investment__header > a').text('Inscreva-se');
    $('body > main > section > div.tab-content > div:nth-child(4) > div.course-steps').hide();
  }
</script>