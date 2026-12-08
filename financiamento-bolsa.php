<?php
/**
 * Template Name: Financiamento e Bolsa
 * Template Post Type: page
 */

get_header();

$pathToImages = get_template_directory_uri() . '/dist/images/';

$groupBanner = get_field('banner') ?: [];
$titleBanner = $groupBanner['titulo_banner'] ?? '';
$imagemDesktopUrl = $groupBanner['banner_desktop']['url'] ?? '';
$imagemDesktopAlt = $groupBanner['banner_desktop']['alt'] ?? '';
$imagemMobileUrl = $groupBanner['banner_mobile']['url'] ?? '';
$imagemMobileAlt = $groupBanner['banner_mobile']['alt'] ?? '';

global $isTestEnvironment;
$lyceymURL = !empty($isTestEnvironment)
  ? "https://homolog-uva-unijorge.lyceum.com.br/processo-seletivo/cadastro"
  : "https://sis.lyceum.com.br/processo-seletivo/cadastro";

/**
 * Renderiza botão/link somente se tiver URL e texto (evita <a> vazio).
 */
function render_acf_button($url, $text, $class = 'payment-offers__button btn btn--pink', $target = '_blank') {
  $url = is_string($url) ? trim($url) : '';
  $text = is_string($text) ? trim($text) : '';

  if ($url === '' || $text === '') {
    return;
  }

  echo '<a href="' . esc_url($url) . '" target="' . esc_attr($target) . '" class="' . esc_attr($class) . '">';
  echo esc_html($text);
  echo '</a>';
}
?>

<section class="payment-offers">
  <div class="banner banner--simple">
    <h1 class="banner__title">
      <?php echo esc_html($titleBanner); ?>
    </h1>

    <?php if (!empty($imagemDesktopUrl)) : ?>
      <img class="banner__image desktop-only" src="<?php echo esc_url($imagemDesktopUrl); ?>" alt="<?php echo esc_attr($imagemDesktopAlt); ?>"/>
    <?php endif; ?>

    <?php if (!empty($imagemMobileUrl)) : ?>
      <img class="banner__image mobile-only" src="<?php echo esc_url($imagemMobileUrl); ?>" alt="<?php echo esc_attr($imagemMobileAlt); ?>"/>
    <?php endif; ?>
  </div>

  <div class="payment-offers__body">
    <?php
      $titlePage = get_field("titulo_pagina");
      $descriptionPage = get_field("descricao_pagina");
    ?>
    <div>
      <h1 class="payment-offers__title">
        <?php echo esc_html($titlePage); ?>
      </h1>

      <p class="payment-offers__paragraph">
        <?php echo wp_kses_post($descriptionPage); ?>
      </p>
    </div>

    <div style="display:none;">
      <form class="payment-offers__form" name="payment_offers" method="POST" action="<?php echo esc_url($lyceymURL); ?>">
        <p class="form__title">Faça aqui sua inscrição</p>
        <input type="hidden" name="et" value="5">
        <input type="hidden" name="codOferta" value="">
        <div>
          <select required name="ingresso">
            <option></option>
            <option value="ENEM">ENEM</option>
            <option value="Vestibular">Vestibular</option>
            <option value="Transferencia">Transferência</option>
            <option value="Portador Diploma">Portador Diploma</option>
          </select>
        </div>

        <div>
          <select required name="modalidade" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div>
          <select required name="campus" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div>
          <select required name="curso" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div>
          <select required name="turno" disabled="disabled">
            <option></option>
          </select>
        </div>
      </form>
    </div>
  </div>

  <div class="payment-offers__box">
    <div class="payment-offers__tabs" data-active-tab="payments-offers-fies">
      <input type="radio" name="payment-offers-finance" id="payments-offers-fies" checked />
      <label class="payment-offers__tab" for="payments-offers-fies">Faça Acontecer – Sicoob</label>

      <!--input type="radio" name="payment-offers-finance" id="payments-offers-pravaler" />
      <label class="payment-offers__tab" for="payments-offers-pravaler">PRAVALER</label-->
    </div>

    <?php
      $groupContent = get_field("fies") ?: [];

      $attentionFies = $groupContent['texto_negrito'] ?? '';
      $btnUrlComunicationFies = $groupContent['url_do_botao_comunicacao_fies'] ?? '';
      $btnTextComunicationFies = $groupContent['texto_do_botao_comunicacao_fies'] ?? '';
      $descriptionFies = $groupContent['descricao_fies'] ?? '';
      $infoFiesCovid = $groupContent['informacoes_fies'] ?? '';
      $documentInfoFies = $groupContent['texto_documentacao'] ?? '';
      $btnDocumentFies = $groupContent['lista_botao'] ?? [];
      $textContactFies = $groupContent['texto_email'] ?? '';
      $btnUrlPassosFies = $groupContent['url_do_botao_passos_fies'] ?? '';
      $btnTextPassosFies = $groupContent['texto_do_botao_passos_fies'] ?? '';
      $infoGraduate = $groupContent['texto_graduacao'] ?? '';

      $imageUrl = $groupContent['imagem_adesao']['url'] ?? '';
      $imageAlt = $groupContent['imagem_adesao']['alt'] ?? '';
    ?>

    <div class="payment-offers__content" data-tab-content="payments-offers-fies">
      <div>
        <p class="payment-offers__paragraph">
          <?php if (trim((string)$attentionFies) !== '') : ?>
            <b><?php echo esc_html($attentionFies); ?></b>
          <?php endif; ?>

          <?php
            // Link de comunicação: só aparece se tiver URL e texto.
            render_acf_button(
              $btnUrlComunicationFies,
              $btnTextComunicationFies,
              'payment-offers__link',
              '_blank'
            );
          ?>

          <?php if (trim((string)$descriptionFies) !== '') : ?>
            <br /><br />
            <?php echo wp_kses_post($descriptionFies); ?>
          <?php endif; ?>
        </p>

        <?php if (trim((string)$infoFiesCovid) !== '') : ?>
          <div class="payment-offers__spotlight">
            <p class="payment-offers__paragraph">
              <?php echo wp_kses_post($infoFiesCovid); ?>
            </p>
          </div>
        <?php endif; ?>

        <?php if (trim((string)$documentInfoFies) !== '') : ?>
          <p class="payment-offers__paragraph">
            <?php echo wp_kses_post($documentInfoFies); ?>
          </p>
        <?php endif; ?>

        <?php
          // Repeater: só renderiza botões válidos (evita <a> vazio).
          if (is_array($btnDocumentFies) && !empty($btnDocumentFies)) :
            foreach ($btnDocumentFies as $btn) :
              $btnUrlFies  = $btn['url_do_botao'] ?? '';
              $btnTextFies = $btn['texto_do_botao'] ?? '';
              render_acf_button($btnUrlFies, $btnTextFies);
            endforeach;
          endif;
        ?>

        <?php if (trim((string)$textContactFies) !== '') : ?>
          <p class="payment-offers__paragraph">
            <?php echo wp_kses_post($textContactFies); ?>
          </p>
        <?php endif; ?>

        <?php
          // Botão "Passos": só renderiza se tiver URL e texto.
          render_acf_button($btnUrlPassosFies, $btnTextPassosFies);
        ?>
      </div>

      <div>
        <?php if (trim((string)$infoGraduate) !== '') : ?>
          <p class="payment-offers__paragraph payment-offers__paragraph--center">
            <?php echo wp_kses_post($infoGraduate); ?>
            <br /><br />
          </p>
        <?php endif; ?>

        <?php if (!empty($imageUrl)) : ?>
          <img class="payment-offers__table"
            src="<?php echo esc_url($imageUrl); ?>" alt="<?php echo esc_attr($imageAlt); ?>">
        <?php endif; ?>
      </div>

      <?php
        // Mantido como estava (não estava sendo exibido no HTML original).
        $groupEbook = get_field("dicas_ebook") ?: [];
        $titleEbook = $groupEbook['titulo_dicas'] ?? '';
        $descriptionEbook = $groupEbook['descricao_dicas'] ?? '';
        $subtitleEbook = $groupEbook['titulo_ebook'] ?? '';
        $btnUrlEbook = $groupEbook['url_do_botao'] ?? '';
        $btnTextEbook = $groupEbook['texto_do_botao'] ?? '';
      ?>
    </div>

    <?php
      $groupPravaler = get_field("pravaler") ?: [];
      $textPravaler = $groupPravaler['descricao_pravaler'] ?? '';
      $btnUrlPravaler = $groupPravaler['url_do_botao'] ?? '';
      $btnTextPravaler = $groupPravaler['texto_do_botao'] ?? '';
    ?>
    <div class="payment-offers__content" data-tab-content="payments-offers-pravaler">
      <?php if (trim((string)$textPravaler) !== '') : ?>
        <p class="payment-offers__paragraph">
          <?php echo wp_kses_post($textPravaler); ?>
        </p>
      <?php endif; ?>

      <?php
        render_acf_button($btnUrlPravaler, $btnTextPravaler);
      ?>
    </div>
  </div>
</section>

<?php get_footer(); ?>