<?php
// Args vindos do include
$fieldsModality = $args['fieldsModality'] ?? [];
$fieldsCourse   = $args['fieldsCourse']   ?? [];
$campiPolos     = $fieldsModality['campipolo'] ?? null;
$descriptiveSupport = $fieldsModality['descritivos_de_apoio'] ?? null;
$textSupportToSubscription = $fieldsModality['texto_de_apoio_inscricoes_abertas'] ?? null;

// Flags garantidas como boolean
$isMestrado   = !empty($args['isMestrado']);
$isDoutorado  = !empty($args['isDoutorado']);

// Garante o post_id correto para fallback de get_field, se necessário
$post_id = $args['course_post_id'] ?? get_the_ID();

// 1) Tenta pegar do array já passado (mais confiável no seu fluxo)
$acf_link_from_array = isset($fieldsCourse['link_do_botao_inscricao']) ? trim((string)$fieldsCourse['link_do_botao_inscricao']) : '';

// 2) Plano B: lê direto do ACF no post (caso o array não traga o campo)
$acf_link_from_acf   = trim((string) get_field('link_do_botao_inscricao', $post_id));

// Escolhe o primeiro válido
$acf_link = $acf_link_from_array !== '' ? $acf_link_from_array : $acf_link_from_acf;

// Texto do botão (também priorizando o array)
$acf_text_from_array = isset($fieldsCourse['texto_do_botao_inscricao']) ? trim((string)$fieldsCourse['texto_do_botao_inscricao']) : '';
$acf_text_from_acf   = trim((string) get_field('texto_do_botao_inscricao', $post_id));
$btn_text            = $acf_text_from_array !== '' ? $acf_text_from_array : ($acf_text_from_acf !== '' ? $acf_text_from_acf : 'Inscrição');

// Fallback só será usado se (e somente se) o ACF estiver vazio
$fallback  = '/formas-de-ingresso/';
$final_url = $acf_link !== '' ? $acf_link : $fallback;

$isStricto = !empty($args['isStricto']) || $isMestrado || $isDoutorado;
$has_custom_link = (!empty($acf_link) && $isStricto);
$href = $has_custom_link ? $final_url : '#';
?>
<div class="presentation">
  <div class="presentation__infos">
    <?php if (!empty($fieldsCourse['habilitacao'])) : ?>
      <p class="presentation__info"><span>Habilitação:</span><?php echo esc_html($fieldsCourse['habilitacao']); ?></p>
    <?php endif; ?>
    <?php if (!empty($fieldsModality['duracao'])) : ?>
      <p class="presentation__info"><span>Duração:</span><?php echo esc_html($fieldsModality['duracao']); ?></p>
    <?php endif; ?>
    <?php if (!empty($fieldsModality['proxima_turma'])) : ?>
      <p class="presentation__info"><span>Próxima turma:</span><?php echo esc_html($fieldsModality['proxima_turma']); ?></p>
    <?php endif; ?>
  </div>

  <?php if (!empty($fieldsModality['horarios_campipolo'])) : ?>
    <div class="presentation__campus-list">
      <p class="campus-list__title">Campus Disponíveis:</p>
      <?php
      $campiPolosAndSchedules = $fieldsModality['horarios_campipolo'];
      foreach ($campiPolosAndSchedules as $campiPoloAndSchedule) :
        $campiPoloName     = $campiPoloAndSchedule['nome_do_polo'] ?? '';
        $campiPoloSchedule = $campiPoloAndSchedule['horarios'] ?? '';
      ?>
        <div class="campus-list__item">
          <p class="item__name"><?php echo esc_html($campiPoloName); ?></p>
          <p class="item__schedule"><?php echo esc_html($campiPoloSchedule); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <?php if (!empty($descriptiveSupport)) : ?>
    <div class="presentation__features">
      <?php foreach ($descriptiveSupport as $descriptive) :
        $descriptiveTitle       = $descriptive['titulo'] ?? '';
        $descriptiveDescription = $descriptive['descricao'] ?? '';
      ?>
        <div class="presentation__feature">
          <p class="feature__title"><?php echo esc_html($descriptiveTitle); ?></p>
          <p class="feature__text"><?php echo esc_html($descriptiveDescription); ?></p>
        </div>
      <?php endforeach; ?>
      <p class="features__open">Conheça mais +</p>
    </div>
  <?php endif; ?>
  <div style="display: flex;">
    <div class="presentation__register">
      <a
        id="btn_inscreva-se_registro-de-curso_presencial"
        href="<?php echo esc_url($href); ?>"
        class="register__button btn btn--pink"
        role="button"
        <?php if ($has_custom_link) : ?>target="_blank" rel="noopener"<?php endif; ?>
      >
        <?php echo esc_html($btn_text); ?>
      </a>
    </div>

    <div class="presentation__buttons">
      <?php if (!$isMestrado && !$isDoutorado) : ?>
        <a href="/simulador-de-desconto/" target="_blank"
          class="presentation__button btn btn--blue">Simulador<br /> de Desconto</a>
      <?php endif; ?>
      <a id="presentation_gp_fdi" href="/formas-de-ingresso/" class="presentation__button btn btn--blue">Formas de<br /> ingresso</a>
    </div>
  </div>
</div>

<style>
  .presentation__buttons,
  .presentation__register {
    width: auto !important;
  }

  @media (min-width: 900px) {
    .presentation__buttons {
      margin: 30px 0 0 !important;
    }
  }
</style>
<script>
  (() => {
    const label = document.querySelector("#course-intro__label");
    const button = document.querySelector("#presentation_gp_fdi");

    if (!label || !button) return;

    const text = label.textContent.trim().toUpperCase();

    if (text === "MESTRADO EM" || text === "DOUTORADO EM" || text === "Pós-Graduação Stricto Sensu em") {
      button.style.display = "none";
    }
    if ($('#course-intro__label').text() === 'Pós-Graduação Stricto Sensu em' || $('#course-intro__label').text() === 'Doutorado em Pós-Graduação Stricto Sensu em') {
      $('body > main > section > div.tab-content > div:nth-child(2) > div.presentation > div:nth-child(3) > div.presentation__buttons > a:nth-child(1)').hide();
    }
  })();
</script>