<?php
  $fieldsModality = $args['fieldsModality'];
  $fieldsCourse = $args['fieldsCourse'];
  $linkButtonSubscription = 'https://www7.uva.br/inscricao/Home/IndexLab';
  $campiPolos = $fieldsModality['campipolo'];
  
  //Ordenar alfabeticamente pelo título do post (ignorando acentos)
  if (is_array($campiPolos) && !empty($campiPolos)) {
    usort($campiPolos, function($a, $b) {
      $aTitle = function_exists('remove_accents') ? remove_accents($a->post_title) : $a->post_title;
      $bTitle = function_exists('remove_accents') ? remove_accents($b->post_title) : $b->post_title;
      return strnatcasecmp($aTitle, $bTitle);
    });
  }
  $descriptiveSupport = $fieldsModality['descritivos_de_apoio'];
  $textSupportToSubscription = $fieldsModality['texto_de_apoio_inscricoes_abertas'];
  $isMestrado = $args['isMestrado'];
  $isDoutorado = $args['isDoutorado'];
?>
<div class="presentation">
  <div class="presentation__infos">
    <?php if($fieldsCourse['habilitacao']) : ?>
    <p class="presentation__info"><span>Habilitação:</span><?php echo $fieldsCourse['habilitacao'];?></p>
    <?php endif; ?>
    <?php if($fieldsModality['duracao']) : ?>
    <p class="presentation__info"><span>Duração:</span><?php echo $fieldsModality['duracao'];?></p>
    <?php endif; ?>
    <?php if($fieldsModality['proxima_turma']) : ?>
    <p class="presentation__info"><span>Próxima turma:</span><?php echo $fieldsModality['proxima_turma'];?></p>
    <?php endif;?>
  </div>
  <!--?php if($fieldsModality['horarios_campipolo']) : ?>
  <div class="presentation__campus-list">
    <p class="campus-list__title">Campus Disponíveis:</p>
    <-?php
      $campiPolosAndSchedules = $fieldsModality['horarios_campipolo'];
    ?>
    <-?php foreach($campiPolosAndSchedules as $campiPoloAndSchedule) : ?>
    <-?php
      $campiPoloName = $campiPoloAndSchedule['nome_do_polo'];
      $campiPoloSchedule = $campiPoloAndSchedule['horarios'];
    ?>
    <div class="campus-list__item">
      <p class="item__name"><-?php echo $campiPoloName;?></p>
      <p class="item__schedule"><-?php echo $campiPoloSchedule;?></p>
    </div>
    <-?php endforeach; ?>
  </div>
  <-?php endif;?-->
  <?php if($campiPolos) : ?>
  <div class="presentation__addresses">
    <p class="addresses__title">Conheça todas as unidades</p>
    <select data-js="select-polos">
      <option value="">Selecione uma unidade</option>
      <?php foreach ($campiPolos as $campiPolo) : ?>
      <?php
          // Se 'endereco' for string, mantém; se vier array do ACF, junte como preferir.
          $addressFields = get_field('endereco', $campiPolo->ID);
          if (is_array($addressFields)) {
            // Exemplo simples de composição caso seja array:
            $addressFields = implode(', ', array_filter($addressFields));
          }
        ?>
      	<option data-address="<?php echo $addressFields; ?>"><?php echo $campiPolo->post_title; ?></option>
      <?php endforeach; ?>
    </select>
    <p data-js="address-selected" class="addresses__text">Selecione uma unidade</p>
  </div>
  <?php endif;?>
  <?php if($descriptiveSupport) : ?>
  <div class="presentation__features">
    <?php foreach ($descriptiveSupport as $descriptive) : ?>
    <?php
      $descriptiveTitle = $descriptive['titulo'];
      $descriptiveDescription = $descriptive['descricao'];
    ?>
    <div class="presentation__feature">

      <p class="feature__title"><?php echo $descriptiveTitle;?></p>
      <p class="feature__text"><?php echo $descriptiveDescription;?></p>
    </div>
    <?php endforeach;?>
    <p class="features__open">Conheça mais +</p>
  </div>
  <?php endif;?>
  <div style="display: flex;">
    <div class="presentation__register">
      <?php if($linkButtonSubscription) : ?>
      <a id="btn_inscreva-se_registro-de-curso_semipresencial" class="register__button btn btn--pink">Inscrição</a>
      <?php endif;?>
      <?php if(!$linkButtonSubscription) : ?>
      <a href="#inscricao" rel="modal:open" class="register__button btn btn--pink">Inscrição</a>
      <?php endif;?>
      <!--?php if($fieldsModality['texto_de_apoio_inscricoes_abertas'] && $fieldsModality['inscricoes_abertas']) : ?>
        <div>
          <--?php echo $fieldsModality['texto_de_apoio_inscricoes_abertas'];?>
        </div>
      <-?php endif;?-->
    </div>

    <div class="presentation__buttons">
      <?php if(!$isMestrado && !$isDoutorado) : ?>
        <a href="/simulador-de-desconto/" target="_blank"
          class="presentation__button btn btn--blue">Simulador<br /> de Desconto</a>
      <?php endif;?>
      <a href="/formas-de-ingresso/" class="presentation__button btn btn--blue">Formas de<br /> ingresso</a>
    </div>
  </div>
</div>

<style>
  .presentation__buttons, .presentation__register {
    width: auto!important;
  }
	.presentation__addresses select {
        min-width: 300px;
        width: 100%;
        max-width: 415px;
    }

  @media (min-width: 900px) {
    .presentation__buttons {
      margin: 30px 0 0!important;
    }
  }
</style>

<script>
  document.querySelectorAll('[data-js="select-polos"]').forEach(function(s){
  var container = s.closest('.presentation__addresses') || s.parentElement;
  var addressEl = container ? container.querySelector('[data-js="address-selected"]') : null;
  if(!addressEl) return;
  s.addEventListener('change', function(){
    var opt = this.options[this.selectedIndex];
    addressEl.innerText = opt ? (opt.getAttribute('data-address') || '') : '';
  });
});
</script>