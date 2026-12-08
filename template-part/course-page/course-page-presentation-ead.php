<?php
  $fieldsModality = $args['fieldsModality'];
  $fieldsCourse = $args['fieldsCourse'];
  
  // URL padrão de inscrição (sobrescrita pelo campo link_do_botao_inscricao, se preenchido)
  $linkButtonSubscription = 'https://www7.uva.br/inscricao/Home/IndexLab';
  if (!empty($fieldsCourse['link_do_botao_inscricao'])) {
    $linkButtonSubscription = $fieldsCourse['link_do_botao_inscricao'];
  }

  $textButtonSubscription = $args['textSubscriptionText'];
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
  $subscriptionOpen = $fieldsModality['inscricoes_abertas'];
  $isMestrado = $args['isMestrado'];
  $isDoutorado = $args['isDoutorado'];
?>
<div class="presentation">
  <div class="presentation__infos">
    <?php if($fieldsCourse['habilitacao']) : ?>
    <p class="presentation__info"><span>Habilitação:</span><?php echo $fieldsCourse['habilitacao'];?></p>
    <?php endif;?>
    <?php if($fieldsModality['duracao']) : ?>
    <p class="presentation__info"><span>Duração:</span><?php echo $fieldsModality['duracao'];?></p>
    <?php endif;?>
    <?php if($fieldsModality['proxima_turma']) : ?>
    <p class="presentation__info"><span>Próxima turma:</span><?php echo $fieldsModality['proxima_turma'];?></p>
    <?php endif;?>
  </div>
  <?php if($campiPolos) : ?>
  <div class="presentation__addresses">
    <p class="addresses__title">Conheça todos os polos</p>
    <select data-js="select-polos">
      <option value="">Selecione um polo</option>
      <?php foreach ($campiPolos as $campiPolo) : ?>
      <?php
          // Se 'endereco' for string, mantém; se vier array do ACF, junte como preferir.
          $addressFields = get_field('endereco', $campiPolo->ID);
          if (is_array($addressFields)) {
            // Exemplo simples de composição caso seja array:
            $addressFields = implode(', ', array_filter($addressFields));
          }
        ?>
      <option data-address="<?php echo $addressFields;?>"><?php echo $campiPolo->post_title;?></option>
      <?php endforeach; ?>
    </select>
    <p data-js="address-selected" class="addresses__text">Selecione um polo</p>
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
  <?php endif; ?>
  <div style="display: flex;">
    <div class="presentation__register">
      <?php if($linkButtonSubscription) : ?>
      <a id="btn_inscreva-se_registro-de-curso_ead" href="<?php echo esc_url($linkButtonSubscription); ?>" class="register__button btn btn--pink"><?php echo strlen($textButtonSubscription) > 0 ? $textButtonSubscription : 'Inscrição'; ?></a>
      <?php endif;?>
      <?php if(!$linkButtonSubscription) : ?>
      <a href="<?php echo esc_url($linkButtonSubscription); ?>" class="register__button btn btn--pink"><?php echo strlen($textButtonSubscription) > 0 ? $textButtonSubscription : 'Inscrição'; ?></a>
      <?php endif;?>
      <!--?php if($textSupportToSubscription && $subscriptionOpen) : ?>
        <div>
          <--?php echo strpos($textSupportToSubscription, '<p') === false ? '<p>' . $textSupportToSubscription . '</p>' : $textSupportToSubscription; ?>
        </div>
      <--?php endif;?-->
    </div>

    <div class="presentation__buttons">
      <?php if(!$isMestrado && !$isDoutorado) : ?>
        <a href="/simulador-de-desconto/" target="_blank"
          class="presentation__button btn btn--blue">Simulador<br /> de Desconto</a>
      <?php endif;?>
      <a href="<?php echo $isMestrado || $isDoutorado ? '/formas-de-ingresso/?type=admission-graduate' : '/formas-de-ingresso/' ?>" class="presentation__button btn btn--blue">Formas de<br /> ingresso</a>
    </div>
  </div>
</div>
<style>
  .presentation__buttons, .presentation__register {
    width: auto!important;
  }
  @media (min-width: 900px) {
    .presentation__buttons {
      margin: 30px 0 0!important;
    }
  }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const urlParams = new URLSearchParams(window.location.search);
  const gradType = urlParams.get('gradType');
  console.log('gradType from URL:', gradType); // Debug

  const button = document.getElementById('btn_inscreva-se_registro-de-curso_ead');
  console.log('Button element:', button); // Debug

  if (gradType === 'pos-graduacao') {
    if (button) {
      button.href = 'https://www6.uva.br/inscricao-pos?button_id=pagina_de_cursos_site';
      console.log('Href changed!');
    } else {
      console.warn('Button not found.');
    }
  } else {
    //console.log('gradType is not pos-graduacao');
  }
});
</script>