<!-- <?php
  $fieldsModality = $args['fieldsModality'];
  $hasFinancing = $fieldsModality['investimento']['possui_financiamento'];
  $formsFinancinsList = $fieldsModality['investimento']['financiamentos'];
  $hasBag = $fieldsModality['investimento']['possui_bolsa'];
  $formsBags = $fieldsModality['investimento']['bolsas'];
  $waysForms = $fieldsModality['investimento']['formas_de_ingresso'];
?>
<div class="course-steps">
  <div class="course-steps__wrapper">
    <p class="course-steps__title">Como começar? A gente explica</p>
    <p class="course-steps__subtitle">Iniciar seus estudos na UVA é fácil.<br> Siga o passo a passo:</p>

    <div class="course-steps__step">
      <p class="step__title">
        <span class="step__number">1</span>
        Inscreva-se
      </p>

      <p class="step__text">Escolha a melhor forma de ingresso para o seu caso. Conheça cada uma delas:
      </p>

      <div class="step__list">
        <?php if($hasFinancing) : ?>
        <?php if($formsFinancinsList) : ?>
        <?php foreach($formsFinancinsList as $formFinancing) : ?>
        <p><?php echo $formFinancing->post_title;?></p>
        <?php endforeach; ?>
        <?php endif;?>
        <?php endif;?>
        <?php if($hasBag) : ?>
        <?php if($formsBags) : ?>
        <?php foreach($formsBags as $formBag) : ?>
        <p><?php echo $formBag->post_title;?></p>
        <?php endforeach; ?>
        <?php endif;?>
        <?php endif;?>
        <?php if($waysForms) : ?>
        <?php if($waysForms) : ?>
        <?php foreach($waysForms as $wayForm) : ?>
        <p><?php echo $wayForm->post_title;?></p>
        <?php endforeach; ?>
        <?php endif;?>
        <?php endif; ?>
      </div>

      <a href="#inscricao" rel="modal:open" class="step__button btn btn--pink">Inscrição</a>
    </div>

    <div class="course-steps__step">
      <p class="step__title">
        <span class="step__number">2</span>
        Matricule-se
      </p>

      <p class="course-steps__subtitle">Você pode fazer sua matrícula 100% online.</p>

      <p class="step__text">
      1. Clique no botão abaixo e entre no sistema acadêmico com seu login (CPF) e senha (criada no momento da inscrição).<br>

2. Após efetuar login no sistema, você deverá clicar em “Matricule-se”.<br>

3. Selecione a forma de pagamento.<br>

4. Leia e dê aceite eletrônico no contrato (o contrato contém o valor, número de parcelas e os percentuais de desconto).<br>

5. Efetue o pagamento da 1ª mensalidade.
      </p>

      <a href="https://sis.lyceum.com.br/processo-seletivo/r/historico" target="_blank" class="step__button btn btn--pink">Conclua sua matrícula</a>

      <p class="step__text">
        Se preferir, você também pode levar sua documentação até a Central de Admissão do campus e fazer sua matrícula no local.
      </p>

      <a href="#documentos" rel="modal:open" class="step__button btn btn--pink">Confira a documentação necessária</a>
      <p class="course-steps__subtitle" style="margin-top:25px;margin-bottom:0;">DISPENSA DE DISCIPLINAS JÁ CURSADAS</p><br>
      <p class="step__text" style="margin-top:0;margin-bottom:0;">Se você está solicitando transferência de outra universidade ou já possui um diploma de graduação superior, você pode solicitar a dispensa das disciplinas já cursadas por você.
</p><br><br>
<a style="margin-top:0;margin-bottom:0;color:#004b78;" target="_blank" href="https://servicosbpm.zeev.it/2.0/anonymous?c=wQe5GpFOPNX62b8cw0PVMer9PsiS8OvpO4f0shW2bgdfE3I%2BAKOssRfPnyTkodO7uF8%2Bo8MjVY%2BRr8uYzQSukSWTzpzSbTiMwG251T7t0bE%3D" class="step__text">Você precisará realizar o upload de toda a documentação solicitada aqui.</a>
    </div>
  </div>
</div>
 -->