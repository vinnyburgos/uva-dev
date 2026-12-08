<?php
/**
 * About Accordion (ACF) - Acessível (semântica + ARIA)
 * Cole este bloco no seu template (onde estava o HTML do accordion).
 *
 * Requisitos:
 * - ACF com o campo "lista_de_diferenciais" (group)
 * - Subcampos conforme seu código
 */

$groupAccordion    = get_field('lista_de_diferenciais');
$titleAccordion    = $groupAccordion['titulo'] ?? '';
$listItemAccordion = $groupAccordion['item_diferenciais'] ?? [];

$accordion_id = 'about-accordion-' . wp_unique_id();
?>

<div class="about-accordion" id="<?php echo esc_attr($accordion_id); ?>">

  <?php if ($titleAccordion) : ?>
    <h2 class="about-accordion__title">
      <?php echo esc_html($titleAccordion); ?>
    </h2>
  <?php endif; ?>

  <?php if (!empty($listItemAccordion)) : ?>
    <?php foreach ($listItemAccordion as $index => $item) : ?>
      <?php
        $titleItemAccordion = $item['titulo_diferencial'] ?? '';
        $description        = $item['descricao'] ?? '';
        $typeContent        = $item['tipo_de_conteudo'] ?? '';

        $listagemProgramas  = $item['listagem_de_programas'] ?? [];

        $btnAccordion       = $item['botao_diferenciais'] ?? '';
        $btnAccordionUrl    = $item['botao_diferenciais_url'] ?? '';

        // IDs ARIA
        $btn_id   = $accordion_id . '-btn-' . $index;
        $panel_id = $accordion_id . '-panel-' . $index;

        // estado inicial (se quiser abrir o primeiro, troque para: ($index === 0)
        $is_open = false;
      ?>

      <div class="about-accordion__item">
        <h3 class="item__header">
          <button
            type="button"
            class="about-accordion__trigger"
            id="<?php echo esc_attr($btn_id); ?>"
            aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>"
            aria-controls="<?php echo esc_attr($panel_id); ?>"
          >
            <span class="about-accordion__trigger-text">
              <?php echo esc_html($titleItemAccordion); ?>
            </span>
            <span class="about-accordion__icon" aria-hidden="true"></span>
          </button>
        </h3>

        <div
          class="item__content"
          id="<?php echo esc_attr($panel_id); ?>"
          role="region"
          aria-labelledby="<?php echo esc_attr($btn_id); ?>"
          <?php echo $is_open ? '' : 'hidden'; ?>
        >
          <?php if ($description) : ?>
            <p class="about-accordion__text">
              <?php echo wp_kses_post($description); ?>
            </p>
          <?php endif; ?>

          <?php if (!empty($listagemProgramas)) : ?>
            <?php foreach ($listagemProgramas as $lista) : ?>

              <?php if ($typeContent === 'image') : ?>
                <?php $programs = $lista['programas_de_estagio'] ?? []; ?>

                <?php if (!empty($programs)) : ?>
                  <div class="about-accordion__grid">
                    <?php foreach ($programs as $itemProgram) : ?>
                      <?php
                        $img     = $itemProgram['imagem'] ?? null;
                        $img_url = is_array($img) ? ($img['url'] ?? '') : '';
                        $img_alt = is_array($img) ? ($img['alt'] ?? '') : '';

                        $titlePrograms       = $itemProgram['titulo_do_programa'] ?? '';
                        $descriptionPrograms = $itemProgram['descricao_do_programa'] ?? '';
                        $btnPrograms         = $itemProgram['botao_programas_estagio'] ?? '';
                        $btnProgramsUrl      = $itemProgram['botao_programas_estagio_url'] ?? '';
                      ?>

                      <article class="grid__item">
                        <?php if ($img_url) : ?>
                          <img
                            class="grid__image"
                            src="<?php echo esc_url($img_url); ?>"
                            alt="<?php echo esc_attr($img_alt); ?>"
                            loading="lazy"
                            decoding="async"
                          >
                        <?php endif; ?>

                        <div class="grid__content">
                          <?php if ($titlePrograms) : ?>
                            <h4 class="grid__title">
                              <?php echo esc_html($titlePrograms); ?>
                            </h4>
                          <?php endif; ?>

                          <?php if ($descriptionPrograms) : ?>
                            <p class="about-accordion__text">
                              <?php echo wp_kses_post($descriptionPrograms); ?>
                            </p>
                          <?php endif; ?>

                          <?php if ($btnProgramsUrl && $btnPrograms) : ?>
                            <a
                              href="<?php echo esc_url($btnProgramsUrl); ?>"
                              target="_blank"
                              rel="noopener noreferrer"
                              class="about-accordion__link"
                            >
                              <?php echo esc_html($btnPrograms); ?>
                            </a>
                          <?php endif; ?>
                        </div>
                      </article>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
              <?php endif; ?>

              <?php if ($typeContent === 'titulo_texto') : ?>
                <?php
                  $titleOtherPrograms       = $lista['titulo_outros_programas'] ?? '';
                  $descriptionOtherPrograms = $lista['descricao_outros_programas'] ?? '';
                ?>

                <?php if ($titleOtherPrograms) : ?>
                  <h4 class="about-accordion__subtitle">
                    <?php echo esc_html($titleOtherPrograms); ?>
                  </h4>
                <?php endif; ?>

                <?php if ($descriptionOtherPrograms) : ?>
                  <p class="about-accordion__text">
                    <?php echo wp_kses_post($descriptionOtherPrograms); ?>
                  </p>
                <?php endif; ?>
              <?php endif; ?>

              <?php if ($typeContent === 'texto') : ?>
                <?php
                  // Se existir algum campo específico para texto puro, coloque aqui.
                  // Exemplo:
                  // $texto = $lista['texto'] ?? '';
                  // if ($texto) echo '<p class="about-accordion__text">' . wp_kses_post($texto) . '</p>';
                ?>
              <?php endif; ?>

            <?php endforeach; ?>
          <?php endif; ?>

          <?php if ($btnAccordionUrl && $btnAccordion && strpos($btnAccordionUrl, 'maker') === false) : ?>
            <a href="<?php echo esc_url($btnAccordionUrl); ?>" class="about-accordion__link">
              <?php echo esc_html($btnAccordion); ?>
            </a>
          <?php endif; ?>
        </div>
      </div>

    <?php endforeach; ?>
  <?php endif; ?>
</div>

<script>
/**
 * Accordion acessível:
 * - Botão com aria-expanded + aria-controls
 * - Painel com role="region" + aria-labelledby
 * - Alterna atributo hidden (bom para leitores de tela)
 * - Enter/Espaço já funcionam por ser <button>
 */
document.addEventListener('click', function (e) {
  const btn = e.target.closest('.about-accordion__trigger');
  if (!btn) return;

  const panelId = btn.getAttribute('aria-controls');
  const panel = document.getElementById(panelId);
  if (!panel) return;

  const isExpanded = btn.getAttribute('aria-expanded') === 'true';
  btn.setAttribute('aria-expanded', String(!isExpanded));

  if (isExpanded) {
    panel.setAttribute('hidden', '');
  } else {
    panel.removeAttribute('hidden');
  }
});
</script>

<style>
/* Opcional: remove visual padrão do botão sem perder acessibilidade */
.about-accordion__trigger{
  all: unset;
  display: flex;
  width: 100%;
  cursor: pointer;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}
.about-accordion__trigger:focus-visible{
  outline: 2px solid currentColor;
  outline-offset: 4px;
}
</style>