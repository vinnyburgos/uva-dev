<?php
/**
 * Template Name: Financiamento e Bolsa
 * Template Post Type: page
 */

/**
 * Este arquivo também é incluído pelo functions.php apenas para registrar os
 * campos do ACF (com $GLOBALS['financiamento_bolsa_acf_only'] = true).
 * Nesse caso o corpo do template abaixo NÃO é executado — só o bloco de ACF
 * que fica no final do arquivo é aproveitado.
 *
 * Usamos uma variável global (e não uma constante) porque o WordPress inclui
 * este mesmo arquivo depois, para renderizar a página — e aí o corpo precisa
 * rodar normalmente.
 */
$financiamentoBolsaAcfOnly = !empty($GLOBALS['financiamento_bolsa_acf_only']);

if (!$financiamentoBolsaAcfOnly) :

get_header();

$pathToImages = get_template_directory_uri() . '/dist/images/';

/* Dados padrão (fallback quando a aba não tem campos próprios) */
$groupBanner = get_field('banner') ?: [];
$titlePage = get_field("titulo_pagina");
$descriptionPage = get_field("descricao_pagina");

/* Repetidor principal: cada linha = 1 aba (botão + banner + título + descrição + conteúdo) */
$repeaterTabs = get_field('abas_financiamento') ?: [];

global $isTestEnvironment;
$lyceymURL = !empty($isTestEnvironment)
  ? "https://homolog-uva-unijorge.lyceum.com.br/processo-seletivo/cadastro"
  : "https://sis.lyceum.com.br/processo-seletivo/cadastro";

/**
 * Renderiza botão/link somente se tiver URL e texto.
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

/**
 * Converte o HTML do WYSIWYG em HTML "inline" (sem <p>).
 *
 * Motivo: o conteúdo do editor já vem embrulhado em <p>...</p>. Ao imprimir
 * esse HTML dentro de <p class="payment-offers__paragraph"> o navegador faz
 * o fechamento automático do parágrafo externo e o texto "escapa" para um
 * <p> sem classe (aparência de frase duplicada). Removemos as tags <p> e
 * trocamos os parágrafos consecutivos por <br /><br />.
 */
function payment_offers_inline_html($html) {
  $html = trim((string) $html);

  if ($html === '') {
    return '';
  }

  // Parágrafos consecutivos -> quebra de linha dupla
  $html = preg_replace('/<\/p>\s*<p[^>]*>/i', '<br /><br />', $html);

  // Remove as tags <p ...> e </p> restantes
  $html = preg_replace('/<\/?p[^>]*>/i', '', $html);

  return trim($html);
}

/**
 * Monta banner/título/descrição de uma aba a partir do grupo ACF dela.
 * Subcampos opcionais: titulo_banner, banner_desktop, banner_mobile,
 * titulo_pagina, descricao_pagina (ou um subgrupo "banner" com os 3 primeiros).
 * Se não existir/estiver vazio, usa o valor padrão da página.
 */
function payment_offers_hero_data($group, $defaultBanner, $defaultTitle, $defaultDescription) {
  $group = is_array($group) ? $group : [];
  $defaultBanner = is_array($defaultBanner) ? $defaultBanner : [];

  $bannerGroup = (isset($group['banner']) && is_array($group['banner'])) ? $group['banner'] : [];

  $value = function ($key) use ($group, $bannerGroup) {
    foreach ([$group, $bannerGroup] as $source) {
      if (isset($source[$key]) && $source[$key] !== '' && $source[$key] !== null) {
        return $source[$key];
      }
    }
    return null;
  };

  $titleBanner = $value('titulo_banner');
  if (!is_string($titleBanner) || trim($titleBanner) === '') {
    $titleBanner = $defaultBanner['titulo_banner'] ?? '';
  }

  $bannerDesktop = $value('banner_desktop');
  $bannerMobile = $value('banner_mobile');
  $bannerDesktop = is_array($bannerDesktop) ? $bannerDesktop : ($defaultBanner['banner_desktop'] ?? []);
  $bannerMobile = is_array($bannerMobile) ? $bannerMobile : ($defaultBanner['banner_mobile'] ?? []);

  $pageTitle = $value('titulo_pagina');
  $pageDescription = $value('descricao_pagina');

  if (!is_string($pageDescription) || trim($pageDescription) === '') {
    $pageDescription = (string) $defaultDescription;
  }

  return [
    'titulo_banner' => $titleBanner,
    'banner_desktop_url' => $bannerDesktop['url'] ?? '',
    'banner_desktop_alt' => $bannerDesktop['alt'] ?? '',
    'banner_mobile_url' => $bannerMobile['url'] ?? '',
    'banner_mobile_alt' => $bannerMobile['alt'] ?? '',
    'titulo_pagina' => (is_string($pageTitle) && trim($pageTitle) !== '') ? $pageTitle : (string) $defaultTitle,
    // Vai dentro de <p class="payment-offers__paragraph">, por isso sem <p>.
    'descricao_pagina' => payment_offers_inline_html($pageDescription),
  ];
}

/**
 * Normaliza o identificador da aba (vai para data-tab-target / data-tab-content).
 * O prefixo "payments-offers-" é sempre aplicado uma única vez.
 */
function payment_offers_tab_id($rawId, $index = 0) {
  $rawId = is_string($rawId) ? sanitize_title($rawId) : '';
  $rawId = str_replace('payments-offers-', '', $rawId);

  if ($rawId === '') {
    $rawId = 'aba-' . ((int) $index + 1);
  }

  return 'payments-offers-' . $rawId;
}

/**
 * Normaliza uma linha do repetidor em uma estrutura única usada no template.
 */
function payment_offers_normalize_tab($row, $index, $defaultBanner, $defaultTitle, $defaultDescription) {
  $row = is_array($row) ? $row : [];

  /* Botões da aba (repetidor "botoes") */
  $buttons = [];

  if (!empty($row['botoes']) && is_array($row['botoes'])) {
    foreach ($row['botoes'] as $btn) {
      $url = trim((string) ($btn['url_do_botao'] ?? ''));
      $text = trim((string) ($btn['texto_do_botao'] ?? ''));

      if ($url === '' || $text === '') {
        continue;
      }

      $style = ($btn['estilo_do_botao'] ?? 'botao');

      $buttons[] = [
        'url' => $url,
        'texto' => $text,
        'classe' => ($style === 'link')
          ? 'payment-offers__link'
          : 'payment-offers__button btn btn--pink',
        'target' => !empty($btn['abrir_em_nova_aba']) ? '_blank' : '_self',
      ];
    }
  }

  $image = is_array($row['imagem_conteudo'] ?? null) ? $row['imagem_conteudo'] : [];

  return [
    'id' => payment_offers_tab_id($row['id_aba'] ?? '', $index),
    'titulo' => trim((string) ($row['titulo_aba'] ?? '')),
    'hero' => payment_offers_hero_data($row, $defaultBanner, $defaultTitle, $defaultDescription),
    'destaque' => (string) ($row['texto_destaque'] ?? ''),
    'descricao' => (string) ($row['descricao_conteudo'] ?? ''),
    'spotlight' => (string) ($row['texto_spotlight'] ?? ''),
    'documentacao' => (string) ($row['texto_documentacao'] ?? ''),
    'email' => (string) ($row['texto_email'] ?? ''),
    'graduacao' => (string) ($row['texto_graduacao'] ?? ''),
    'imagem_url' => $image['url'] ?? '',
    'imagem_alt' => $image['alt'] ?? '',
    'botoes' => $buttons,
  ];
}

/**
 * Renderiza os botões de uma aba.
 * $onlyLinkStyle = true  -> apenas botões de texto (estilo link)
 * $onlyLinkStyle = false -> apenas botões "cheios" (btn btn--pink)
 */
function render_payment_offers_buttons($buttons, $onlyLinkStyle) {
  foreach ((array) $buttons as $btn) {
    $isLinkStyle = (($btn['classe'] ?? '') === 'payment-offers__link');

    if ($onlyLinkStyle !== $isLinkStyle) {
      continue;
    }

    echo '<a href="' . esc_url($btn['url'] ?? '') . '" target="' . esc_attr($btn['target'] ?? '_self') . '" class="' . esc_attr($btn['classe'] ?? '') . '">';
    echo esc_html($btn['texto'] ?? '');
    echo '</a>';
  }
}

/**
 * Diz se existe pelo menos um botão do tipo informado (link ou botão cheio).
 * Usado para não renderizar <p class="payment-offers__paragraph"> vazio.
 */
function payment_offers_has_buttons($buttons, $onlyLinkStyle) {
  foreach ((array) $buttons as $btn) {
    $isLinkStyle = (($btn['classe'] ?? '') === 'payment-offers__link');

    if ($onlyLinkStyle === $isLinkStyle) {
      return true;
    }
  }

  return false;
}

/**
 * Fallback: monta as abas a partir dos grupos antigos (fies / pedemeia),
 * para a página não ficar vazia enquanto o repetidor não for preenchido.
 */
function payment_offers_legacy_tabs($defaultBanner, $defaultTitle, $defaultDescription) {
  $legacy = [
    'payments-offers-fies' => ['group' => get_field("fies") ?: [], 'titulo' => 'Faça Acontecer – Sicoob'],
    'payments-offers-pe-de-meia' => ['group' => get_field("pedemeia") ?: [], 'titulo' => 'Pé de meia'],
  ];

  $tabs = [];

  foreach ($legacy as $tabId => $item) {
    $group = is_array($item['group']) ? $item['group'] : [];

    $buttons = [];

    $legacyButtons = array_merge(
      (array) ($group['lista_botao'] ?? []),
      [
        [
          'url_do_botao' => $group['url_do_botao_comunicacao_fies'] ?? '',
          'texto_do_botao' => $group['texto_do_botao_comunicacao_fies'] ?? '',
          'estilo' => 'link',
        ],
        [
          'url_do_botao' => $group['url_do_botao_passos_fies'] ?? '',
          'texto_do_botao' => $group['texto_do_botao_passos_fies'] ?? '',
          'estilo' => 'botao',
        ],
        [
          'url_do_botao' => $group['url_do_botao'] ?? '',
          'texto_do_botao' => $group['texto_do_botao'] ?? '',
          'estilo' => 'botao',
        ],
      ]
    );

    foreach ($legacyButtons as $btn) {
      $url = trim((string) ($btn['url_do_botao'] ?? ''));
      $text = trim((string) ($btn['texto_do_botao'] ?? ''));

      if ($url === '' || $text === '') {
        continue;
      }

      $buttons[] = [
        'url' => $url,
        'texto' => $text,
        'classe' => (($btn['estilo'] ?? 'botao') === 'link')
          ? 'payment-offers__link'
          : 'payment-offers__button btn btn--pink',
        'target' => '_blank',
      ];
    }

    $tabs[] = [
      'id' => $tabId,
      'titulo' => $item['titulo'],
      'hero' => payment_offers_hero_data($group, $defaultBanner, $defaultTitle, $defaultDescription),
      'destaque' => (string) ($group['texto_negrito'] ?? ''),
      'descricao' => (string) ($group['descricao_fies'] ?? ($group['descricao_pravaler'] ?? '')),
      'spotlight' => (string) ($group['informacoes_fies'] ?? ''),
      'documentacao' => (string) ($group['texto_documentacao'] ?? ''),
      'email' => (string) ($group['texto_email'] ?? ''),
      'graduacao' => (string) ($group['texto_graduacao'] ?? ''),
      'imagem_url' => $group['imagem_adesao']['url'] ?? '',
      'imagem_alt' => $group['imagem_adesao']['alt'] ?? '',
      'botoes' => $buttons,
    ];
  }

  return $tabs;
}

/* Abas: repetidor ACF (preferencial) ou grupos antigos (fallback) */
$paymentOffersTabs = [];

if (!empty($repeaterTabs) && is_array($repeaterTabs)) {
  foreach ($repeaterTabs as $index => $row) {
    $paymentOffersTabs[] = payment_offers_normalize_tab($row, $index, $groupBanner, $titlePage, $descriptionPage);
  }
} else {
  $paymentOffersTabs = payment_offers_legacy_tabs($groupBanner, $titlePage, $descriptionPage);
}

$defaultTab = !empty($paymentOffersTabs) ? $paymentOffersTabs[0]['id'] : 'payments-offers-fies';

/* Chave = id usado em data-tab-target / data-tab-content */
$paymentOffersHeroes = [];

foreach ($paymentOffersTabs as $tab) {
  $paymentOffersHeroes[$tab['id']] = $tab['hero'];
}

/* Dados da aba inicial (fica no HTML; as demais abas só trocam o conteúdo via JS) */
$heroInitial = $paymentOffersHeroes[$defaultTab]
  ?? payment_offers_hero_data([], $groupBanner, $titlePage, $descriptionPage);
?>

<section class="payment-offers">
  <div class="banner banner--simple">
    <h1 class="banner__title">
      <?php echo esc_html($heroInitial['titulo_banner']); ?>
    </h1>

    <img class="banner__image desktop-only"
      src="<?php echo esc_url($heroInitial['banner_desktop_url']); ?>"
      alt="<?php echo esc_attr($heroInitial['banner_desktop_alt']); ?>"
      <?php echo empty($heroInitial['banner_desktop_url']) ? 'style="display:none"' : ''; ?>/>

    <img class="banner__image mobile-only"
      src="<?php echo esc_url($heroInitial['banner_mobile_url']); ?>"
      alt="<?php echo esc_attr($heroInitial['banner_mobile_alt']); ?>"
      <?php echo empty($heroInitial['banner_mobile_url']) ? 'style="display:none"' : ''; ?>/>
  </div>

  <div class="payment-offers__body">
    <div>
      <h1 class="payment-offers__title">
        <?php echo esc_html($heroInitial['titulo_pagina']); ?>
      </h1>

      <p class="payment-offers__paragraph"<?php echo trim((string) $heroInitial['descricao_pagina']) === '' ? ' style="display:none"' : ''; ?>>
        <?php echo wp_kses_post($heroInitial['descricao_pagina']); ?>
      </p>
    </div>
  </div>

  <div class="payment-offers__box">
    <div class="payment-offers__tabs" data-active-tab="<?php echo esc_attr($defaultTab); ?>">
      <?php foreach ($paymentOffersTabs as $index => $tab) : ?>
        <button type="button" class="payment-offers__tab<?php echo $index === 0 ? ' is-active' : ''; ?>"
          data-tab-target="<?php echo esc_attr($tab['id']); ?>">
          <?php echo esc_html($tab['titulo']); ?>
        </button>
      <?php endforeach; ?>
    </div>

    <?php foreach ($paymentOffersTabs as $index => $tab) :
      $hasDestaque = trim($tab['destaque']) !== '';
      $hasDescricao = trim($tab['descricao']) !== '';
      $hasLinkButtons = payment_offers_has_buttons($tab['botoes'], true);
    ?>
      <div class="payment-offers__content<?php echo $index === 0 ? ' is-active' : ''; ?>"
        data-tab-content="<?php echo esc_attr($tab['id']); ?>">
        <div>
          <?php if ($hasDestaque || $hasDescricao || $hasLinkButtons) : ?>
            <p class="payment-offers__paragraph">
              <?php if ($hasDestaque) : ?>
                <b><?php echo esc_html($tab['destaque']); ?></b>
              <?php endif; ?>

              <?php render_payment_offers_buttons($tab['botoes'], true); ?>

              <?php if ($hasDescricao) : ?>
                <?php if ($hasDestaque || $hasLinkButtons) : ?>
                  <br /><br />
                <?php endif; ?>
                <?php echo wp_kses_post(payment_offers_inline_html($tab['descricao'])); ?>
              <?php endif; ?>
            </p>
          <?php endif; ?>

          <?php if (trim($tab['spotlight']) !== '') : ?>
            <div class="payment-offers__spotlight">
              <p class="payment-offers__paragraph">
                <?php echo wp_kses_post(payment_offers_inline_html($tab['spotlight'])); ?>
              </p>
            </div>
          <?php endif; ?>

          <?php if (trim($tab['documentacao']) !== '') : ?>
            <p class="payment-offers__paragraph">
              <?php echo wp_kses_post(payment_offers_inline_html($tab['documentacao'])); ?>
            </p>
          <?php endif; ?>

          <?php render_payment_offers_buttons($tab['botoes'], false); ?>

          <?php if (trim($tab['email']) !== '') : ?>
            <p class="payment-offers__paragraph">
              <?php echo wp_kses_post(payment_offers_inline_html($tab['email'])); ?>
            </p>
          <?php endif; ?>
        </div>

        <div>
          <?php if (trim($tab['graduacao']) !== '') : ?>
            <p class="payment-offers__paragraph payment-offers__paragraph--center">
              <?php echo wp_kses_post(payment_offers_inline_html($tab['graduacao'])); ?>
              <br /><br />
            </p>
          <?php endif; ?>

          <?php if (!empty($tab['imagem_url'])) : ?>
            <img class="payment-offers__table"
              src="<?php echo esc_url($tab['imagem_url']); ?>"
              alt="<?php echo esc_attr($tab['imagem_alt']); ?>">
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php /* Dados de banner/título/descrição de cada aba: o JS troca o conteúdo, sem alterar a estrutura/CSS */ ?>
<script type="application/json" id="payment-offers-heroes">
  <?php echo wp_json_encode($paymentOffersHeroes, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>
</script>

<style>
  .payment-offers__tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 0;
  }

  .payment-offers__tab {
    cursor: pointer;
    border: 0;
    font: inherit;
    text-align: center;
    background: #f1eeee !important;
    color: #005587 !important;
  }

  .payment-offers__tab.is-active {
    background: #005587 !important;
    color: #ffffff !important;
    font-weight: 700;
  }

  .payment-offers__content {
    display: none !important;
  }

  .payment-offers__content.is-active {
    display: grid !important;
  }

  /* Banner com altura fixa (180px) e imagem ajustada ao espaço */
  .payment-offers .banner.banner--simple {
    height: 180px !important;
    min-height: 180px !important;
    max-height: 180px !important;
    overflow: hidden !important;
  }

  .payment-offers .banner.banner--simple .banner__image {
    width: 100% !important;
    height: 180px !important;
    min-height: 180px !important;
    max-height: 180px !important;
    object-fit: cover !important;
    object-position: center center !important;
  }

  /* Texto do banner não estoura a altura fixa */
  .payment-offers .banner.banner--simple .banner__title {
    max-height: 180px !important;
    overflow: hidden !important;
  }
</style>

<script>
(function () {
  // Dados de banner/título/descrição por aba (vindos do ACF)
  var heroes = {};
  var heroesScript = document.getElementById('payment-offers-heroes');

  if (heroesScript) {
    try {
      heroes = JSON.parse(heroesScript.textContent || '{}');
    } catch (error) {
      heroes = {};
    }
  }

  function updateHero(tabId) {
    var hero = heroes[tabId];

    if (!hero) {
      return;
    }

    var bannerTitle = document.querySelector('.payment-offers .banner--simple .banner__title');
    if (bannerTitle) {
      bannerTitle.textContent = hero.titulo_banner || '';
    }

    var desktopImage = document.querySelector('.payment-offers .banner--simple .banner__image.desktop-only');
    if (desktopImage) {
      desktopImage.src = hero.banner_desktop_url || '';
      desktopImage.alt = hero.banner_desktop_alt || '';
      desktopImage.style.display = hero.banner_desktop_url ? '' : 'none';
    }

    var mobileImage = document.querySelector('.payment-offers .banner--simple .banner__image.mobile-only');
    if (mobileImage) {
      mobileImage.src = hero.banner_mobile_url || '';
      mobileImage.alt = hero.banner_mobile_alt || '';
      mobileImage.style.display = hero.banner_mobile_url ? '' : 'none';
    }

    var pageTitle = document.querySelector('.payment-offers__body .payment-offers__title');
    if (pageTitle) {
      pageTitle.textContent = hero.titulo_pagina || '';
    }

    var pageParagraph = document.querySelector('.payment-offers__body .payment-offers__paragraph');
    if (pageParagraph) {
      var pageDescription = hero.descricao_pagina || '';

      // O HTML já vem sem <p> (payment_offers_inline_html), então pode ser
      // injetado dentro de <p class="payment-offers__paragraph"> sem quebrar.
      pageParagraph.innerHTML = pageDescription;
      pageParagraph.style.display = pageDescription.trim() ? '' : 'none';
    }
  }

  function activatePaymentOffersTab(tabId) {
    const tabsWrapper = document.querySelector('.payment-offers__tabs');
    const tabButtons = document.querySelectorAll('.payment-offers__tabs [data-tab-target]');
    const tabContents = document.querySelectorAll('.payment-offers__content[data-tab-content]');

    if (!tabsWrapper || !tabButtons.length || !tabContents.length) {
      return;
    }

    tabsWrapper.setAttribute('data-active-tab', tabId);

    tabButtons.forEach(function (button) {
      const buttonTarget = button.getAttribute('data-tab-target');

      if (buttonTarget === tabId) {
        button.classList.add('is-active');
        button.setAttribute('aria-selected', 'true');
      } else {
        button.classList.remove('is-active');
        button.setAttribute('aria-selected', 'false');
      }
    });

    tabContents.forEach(function (content) {
      const contentTarget = content.getAttribute('data-tab-content');

      if (contentTarget === tabId) {
        content.classList.add('is-active');
        content.style.setProperty('display', 'grid', 'important');
      } else {
        content.classList.remove('is-active');
        content.style.setProperty('display', 'none', 'important');
      }
    });

    // Banner, título e descrição da aba
    updateHero(tabId);
  }

  function initPaymentOffersTabs() {
    const tabsWrapper = document.querySelector('.payment-offers__tabs');

    if (!tabsWrapper) {
      return;
    }

    const tabButtons = tabsWrapper.querySelectorAll('[data-tab-target]');

    if (!tabButtons.length) {
      return;
    }

    tabButtons.forEach(function (button) {
      button.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();

        const tabId = button.getAttribute('data-tab-target');

        if (tabId) {
          activatePaymentOffersTab(tabId);
        }
      });
    });

    activatePaymentOffersTab(tabsWrapper.getAttribute('data-active-tab') || 'payments-offers-fies');
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPaymentOffersTabs);
  } else {
    initPaymentOffersTabs();
  }

  window.addEventListener('load', function () {
    setTimeout(function () {
      const tabsWrapper = document.querySelector('.payment-offers__tabs');
      activatePaymentOffersTab(
        (tabsWrapper && tabsWrapper.getAttribute('data-active-tab')) || 'payments-offers-fies'
      );
    }, 300);
  });
})();
</script>

<?php get_footer(); ?>

<?php endif; /* !$financiamentoBolsaAcfOnly — fim do corpo do template */ ?>

<?php
/**
 * =============================================================================
 * ACF – CAMPOS DA PÁGINA "FINANCIAMENTO E BOLSA"
 * =============================================================================
 *
 * Este bloco registra o grupo de campos via código (acf_add_local_field_group),
 * então não é necessário criar nada manualmente na interface do ACF.
 *
 * ESTRUTURA DO REPETIDOR PRINCIPAL "abas_financiamento"
 *
 * No admin, cada aba é exibida como um BLOCO (layout "block") com 4 abas internas:
 *   1. Geral            -> id_aba, titulo_aba
 *   2. Banner e títulos -> titulo_banner, banner_desktop, banner_mobile,
 *                          titulo_pagina, descricao_pagina
 *   3. Conteúdo         -> texto_destaque, descricao_conteudo, texto_spotlight,
 *                          texto_documentacao, texto_email, texto_graduacao,
 *                          imagem_conteudo
 *   4. Botões           -> repetidor "botoes" em layout "block"
 *                          (cada botão completo dentro do seu próprio bloco)
 *
 *   abas_financiamento (Replicador)  -> 1 linha = 1 aba
 *   ├── id_aba                  (Texto)     -> data-tab-target / data-tab-content
 *   ├── titulo_aba              (Texto)     -> texto do BOTÃO da aba
 *   ├── titulo_banner           (Texto)     -> .banner__title
 *   ├── banner_desktop          (Imagem)    -> .banner__image.desktop-only
 *   ├── banner_mobile           (Imagem)    -> .banner__image.mobile-only
 *   ├── titulo_pagina           (Texto)     -> .payment-offers__title
 *   ├── descricao_pagina        (WYSIWYG)   -> .payment-offers__paragraph (topo)
 *   ├── texto_destaque          (Texto)     -> <b> no primeiro parágrafo do conteúdo
 *   ├── descricao_conteudo      (WYSIWYG)   -> primeiro parágrafo do conteúdo
 *   ├── texto_spotlight         (WYSIWYG)   -> .payment-offers__spotlight
 *   ├── texto_documentacao      (WYSIWYG)   -> parágrafo de documentação
 *   ├── texto_email             (WYSIWYG)   -> parágrafo de contato
 *   ├── texto_graduacao         (WYSIWYG)   -> coluna da direita (centralizado)
 *   ├── imagem_conteudo         (Imagem)    -> .payment-offers__table
 *   └── botoes (Replicador)
 *       ├── texto_do_botao      (Texto)     -> label do botão/link
 *       ├── url_do_botao        (URL)       -> href
 *       ├── estilo_do_botao     (Select)    -> botão cheio (btn btn--pink) ou link de texto
 *       └── abrir_em_nova_aba   (True/False)-> target="_blank" ou "_self"
 *
 * COMO A TROCA DE CONTEÚDO FUNCIONA
 * - Os campos de banner/título/descrição de TODAS as abas são serializados em
 *   um JSON (#payment-offers-heroes) e o JS troca apenas o CONTEÚDO dos
 *   elementos existentes (.banner__title, .banner__image, .payment-offers__title
 *   e .payment-offers__paragraph), sem alterar estrutura nem CSS.
 *
 * FALLBACK
 * - Se o repetidor estiver vazio, o template usa os campos antigos
 *   (banner / titulo_pagina / descricao_pagina e os grupos fies / pedemeia),
 *   para a página não ficar vazia enquanto os campos novos não forem preenchidos.
 * =============================================================================
 */
/**
 * Registra o grupo de campos. Chamada no front-end pelo próprio template e
 * no admin pelo functions.php (que inclui este arquivo em "modo ACF").
 *
 * O guard function_exists() evita "Cannot redeclare" quando o arquivo é
 * incluído mais de uma vez na mesma requisição (functions.php + WordPress).
 */
if (!function_exists('financiamento_bolsa_acf_fields')) {

function financiamento_bolsa_acf_fields() {
  static $registered = false;

  if ($registered || !function_exists('acf_add_local_field_group')) {
    return;
  }

  $registered = true;

  acf_add_local_field_group([
    'key' => 'group_financiamento_bolsa',
    'title' => 'Financiamento e Bolsa – Abas',
    'location' => [
      [
        [
          'param' => 'page_template',
          'operator' => '==',
          'value' => 'financiamento-bolsa.php',
        ],
      ],
    ],
    'menu_order' => 0,
    'position' => 'normal',
    'style' => 'default',
    'label_placement' => 'top',
    'instruction_placement' => 'label',
    'active' => true,
    'fields' => [
      [
        'key' => 'field_abas_financiamento',
        'label' => 'Abas',
        'name' => 'abas_financiamento',
        'type' => 'repeater',
        'required' => 0,
        'layout' => 'block',
        'button_label' => 'Adicionar aba',
        'min' => 1,
        'collapsed' => 'field_aba_titulo',
        'sub_fields' => [
          /* ---- Aba 1: Geral ---- */
          [
            'key' => 'field_aba_tab_geral',
            'label' => 'Geral',
            'type' => 'tab',
            'placement' => 'top',
          ],
          [
            'key' => 'field_aba_id',
            'label' => 'Identificador da aba (id)',
            'name' => 'id_aba',
            'type' => 'text',
            'required' => 0,
            'wrapper' => ['width' => '50'],
          ],
          [
            'key' => 'field_aba_titulo',
            'label' => 'Título do botão da aba',
            'name' => 'titulo_aba',
            'type' => 'text',
            'required' => 1,
            'wrapper' => ['width' => '50'],
          ],

          /* ---- Aba 2: Banner e títulos ---- */
          [
            'key' => 'field_aba_tab_banner',
            'label' => 'Banner e títulos',
            'type' => 'tab',
            'placement' => 'top',
          ],
          [
            'key' => 'field_aba_titulo_banner',
            'label' => 'Título do banner',
            'name' => 'titulo_banner',
            'type' => 'text',
            'required' => 0,
          ],
          [
            'key' => 'field_aba_banner_desktop',
            'label' => 'Banner desktop',
            'name' => 'banner_desktop',
            'type' => 'image',
            'required' => 0,
            'return_format' => 'array',
            'preview_size' => 'medium',
            'library' => 'all',
            'wrapper' => ['width' => '50'],
          ],
          [
            'key' => 'field_aba_banner_mobile',
            'label' => 'Banner mobile',
            'name' => 'banner_mobile',
            'type' => 'image',
            'required' => 0,
            'return_format' => 'array',
            'preview_size' => 'medium',
            'library' => 'all',
            'wrapper' => ['width' => '50'],
          ],
          [
            'key' => 'field_aba_titulo_pagina',
            'label' => 'Título do conteúdo',
            'name' => 'titulo_pagina',
            'type' => 'text',
            'required' => 0,
            'wrapper' => ['width' => '50'],
          ],
          [
            'key' => 'field_aba_descricao_pagina',
            'label' => 'Descrição do conteúdo',
            'name' => 'descricao_pagina',
            'type' => 'wysiwyg',
            'required' => 0,
            'tabs' => 'all',
            'toolbar' => 'full',
            'media_upload' => 0,
          ],

          /* ---- Aba 3: Conteúdo ---- */
          [
            'key' => 'field_aba_tab_conteudo',
            'label' => 'Conteúdo',
            'type' => 'tab',
            'placement' => 'top',
          ],
          [
            'key' => 'field_aba_texto_destaque',
            'label' => 'Texto em destaque (negrito)',
            'name' => 'texto_destaque',
            'type' => 'text',
            'required' => 0,
            'wrapper' => ['width' => '50'],
          ],
          [
            'key' => 'field_aba_descricao_conteudo',
            'label' => 'Descrição do conteúdo da aba',
            'name' => 'descricao_conteudo',
            'type' => 'wysiwyg',
            'required' => 0,
            'tabs' => 'all',
            'toolbar' => 'full',
            'media_upload' => 0,
          ],
          [
            'key' => 'field_aba_texto_spotlight',
            'label' => 'Texto do destaque (spotlight)',
            'name' => 'texto_spotlight',
            'type' => 'wysiwyg',
            'required' => 0,
            'tabs' => 'all',
            'toolbar' => 'basic',
            'media_upload' => 0,
          ],
          [
            'key' => 'field_aba_texto_documentacao',
            'label' => 'Texto de documentação',
            'name' => 'texto_documentacao',
            'type' => 'wysiwyg',
            'required' => 0,
            'tabs' => 'all',
            'toolbar' => 'basic',
            'media_upload' => 0,
          ],
          [
            'key' => 'field_aba_texto_email',
            'label' => 'Texto de contato',
            'name' => 'texto_email',
            'type' => 'wysiwyg',
            'required' => 0,
            'tabs' => 'all',
            'toolbar' => 'basic',
            'media_upload' => 0,
          ],
          [
            'key' => 'field_aba_texto_graduacao',
            'label' => 'Texto da coluna direita (graduação)',
            'name' => 'texto_graduacao',
            'type' => 'wysiwyg',
            'required' => 0,
            'tabs' => 'all',
            'toolbar' => 'basic',
            'media_upload' => 0,
          ],
          [
            'key' => 'field_aba_imagem_conteudo',
            'label' => 'Imagem do conteúdo',
            'name' => 'imagem_conteudo',
            'type' => 'image',
            'required' => 0,
            'return_format' => 'array',
            'preview_size' => 'medium',
            'library' => 'all',
            'wrapper' => ['width' => '50'],
          ],

          /* ---- Aba 4: Botões (cada botão em seu próprio bloco) ---- */
          [
            'key' => 'field_aba_tab_botoes',
            'label' => 'Botões',
            'type' => 'tab',
            'placement' => 'top',
          ],
          [
            'key' => 'field_aba_botoes',
            'label' => 'Botões',
            'name' => 'botoes',
            'type' => 'repeater',
            'required' => 0,
            'layout' => 'block',
            'button_label' => 'Adicionar botão',
            'sub_fields' => [
              [
                'key' => 'field_aba_botao_texto',
                'label' => 'Texto do botão',
                'name' => 'texto_do_botao',
                'type' => 'text',
                'required' => 1,
                'wrapper' => ['width' => '50'],
              ],
              [
                'key' => 'field_aba_botao_url',
                'label' => 'URL do botão',
                'name' => 'url_do_botao',
                'type' => 'url',
                'required' => 1,
                'wrapper' => ['width' => '50'],
              ],
              [
                'key' => 'field_aba_botao_estilo',
                'label' => 'Estilo',
                'name' => 'estilo_do_botao',
                'type' => 'select',
                'choices' => [
                  'botao' => 'Botão',
                  'link' => 'Link de texto',
                ],
                'default_value' => 'botao',
                'required' => 0,
                'wrapper' => ['width' => '50'],
              ],
              [
                'key' => 'field_aba_botao_nova_aba',
                'label' => 'Abrir em nova aba',
                'name' => 'abrir_em_nova_aba',
                'type' => 'true_false',
                'ui' => 1,
                'ui_on_text' => 'Sim',
                'ui_off_text' => 'Não',
                'default_value' => 1,
                'required' => 0,
                'wrapper' => ['width' => '50'],
              ],
            ],
          ],
        ],
      ],
    ],
  ]);
}

} /* fim do guard function_exists('financiamento_bolsa_acf_fields') */

/*
 * Front-end: o template é carregado depois do hook "acf/init", então registra na hora.
 * Admin: o functions.php inclui este arquivo (modo ACF) e chama
 * financiamento_bolsa_acf_fields() dentro do hook "acf/init".
 */
if (!$financiamentoBolsaAcfOnly) {
  if (did_action('acf/init')) {
    financiamento_bolsa_acf_fields();
  } else {
    add_action('acf/init', 'financiamento_bolsa_acf_fields');
  }
}

