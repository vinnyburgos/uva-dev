<?php
  

  if (!defined('ABSPATH')) exit;

  $courseId     = get_the_ID();
  $pathToImages = get_template_directory_uri() . '/dist/images/';

  // ACF injetados via $args (mantido do seu template original)
  $fieldsPresencial      = $args['fieldsModalityPresential'] ?? [];
  $fieldsEad             = $args['fieldsModalityEad'] ?? [];
  $fieldsSemiPresential  = $args['fieldsModalitySemiPresential'] ?? [];
  $fieldsCourse          = $args['fieldsCourse'] ?? [];

  // Dados de curso e categoria
  $categories           = get_the_category($courseId);
  $categoryTypeCourseId = get_cat_ID('Tipos de Cursos');
  function filterTypeCourseByName($objectCategory) {
    $categoryTypeCourseId = get_cat_ID('Tipos de Cursos');
    if ($objectCategory->category_parent === $categoryTypeCourseId) {
      return $objectCategory;
    }
    return null;
  }
  $typeCourseObj = array_filter($categories, "filterTypeCourseByName");
  $typeCourse    = $typeCourseObj ? array_shift($typeCourseObj)->name : '';

  $categoryNames = array_map(function ($category) {
    return isset($category->name) ? $category->name : '';
  }, $categories);
  $isGraduationCourse = ($typeCourse === 'Graduação') || in_array('Graduação', $categoryNames, true);
  $introHasCategoryPresential = in_array('Presencial', $categoryNames, true);
  $introHasCategoryEad = in_array('A Distância', $categoryNames, true);
  $introHasCategorySemiPresential = in_array('Semipresencial', $categoryNames, true);

  $courseName    = get_the_title($courseId);
  $phraseSupport = $fieldsCourse['frase_de_apoio'] ?? '';

  
  $isSubscriptionOpenedPresential = !empty($fieldsPresencial['inscricoes_abertas']);
$subscriptionOpenedPresentialTextSupport =
  $fieldsPresencial['texto_legal_preco']
  ?? ($fieldsPresencial['texto_de_apoio_inscricoes_abertas'] ?? '');

$isSubscriptionOpenedEad = !empty($fieldsEad['inscricoes_abertas']);
$subscriptionOpenedEadTextSupport =
  $fieldsEad['texto_legal_preco']
  ?? ($fieldsEad['texto_de_apoio_inscricoes_abertas'] ?? '');

$isSubscriptionOpenedSemiPresential = !empty($fieldsSemiPresential['inscricoes_abertas']);
$subscriptionOpenedSemiPresentialTextSupport =
  $fieldsSemiPresential['texto_legal_preco']
  ?? ($fieldsSemiPresential['texto_de_apoio_inscricoes_abertas'] ?? '');

  $acfPresencial = (array) get_field('campos_modalidade_presencial', $courseId);
$acfEad        = (array) get_field('campos_modalidade_ead', $courseId);
$acfSemi       = (array) get_field('campos_modalidade_semipresencial', $courseId);


$fieldsPresencial     = array_replace($acfPresencial, (array) $fieldsPresencial);
$fieldsEad            = array_replace($acfEad, (array) $fieldsEad);
$fieldsSemiPresential = array_replace($acfSemi, (array) $fieldsSemiPresential);
  
  $bannerDesktop = $fieldsCourse['banner_desktop']['url'] ?? '';
  $bannerMobile  = $fieldsCourse['banner_mobile']['url'] ?? '';

  
  $isMBA = get_field('mba', $courseId);
  $labelPrefix = ($typeCourse === 'Pós-graduação' && $isMBA) ? 'MBA em' : ($typeCourse ? $typeCourse.' em' : '');

  $baseUrl = 'https://www.uva.br/simulador-de-desconto/';
  $queryString = $_SERVER['QUERY_STRING'];
  $ctaSimuladorPresential = $baseUrl . (!empty($queryString) ? '?' . $queryString : '');
  
  $ctaInscricaoPresential     = $fieldsPresencial['link_inscricao']        ?? ($fieldsCourse['link_inscricao'] ?? '#');

  $ctaSimuladorEad            = $fieldsEad['link_simulador']               ?? ($fieldsCourse['link_simulador'] ?? '#');
  $ctaInscricaoEad            = $fieldsEad['link_inscricao']               ?? ($fieldsCourse['link_inscricao'] ?? '#');

  $ctaSimuladorSemiPresential = $fieldsSemiPresential['link_simulador']    ?? ($fieldsCourse['link_simulador'] ?? '#');
  $ctaInscricaoSemiPresential = $fieldsSemiPresential['link_inscricao']    ?? ($fieldsCourse['link_inscricao'] ?? '#');

  
  $hasAnyOpen = $isSubscriptionOpenedPresential || $isSubscriptionOpenedEad || $isSubscriptionOpenedSemiPresential;

    // -------------------------
    // JSON dos menores valores
    // -------------------------
    // URL do JSON
    $jsonUrl = 'https://graduacao.uva.br/forms/admissao/controlFront/proxymenorvalor.php';

    // Carrega o JSON via cURL
    $ch = curl_init($jsonUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $jsonData = curl_exec($ch);
    curl_close($ch);

    $valoresCursos = json_decode($jsonData, true);

    // Função para pegar o menor valor por ID
    function getMenorValorCurso($cursoId, $valoresCursos) {
        if (!is_array($valoresCursos)) return null;

        foreach ($valoresCursos as $v) {
            if ($v['id'] == $cursoId) {
                return $v['menor_valor'];
            }
        }
        return null;
    }

?>
<div class="course-intro course-intro--tabs">
  <div class="course-intro__banner">
    <div class="course-intro__image" aria-hidden="true">
      <picture>
        <source media="(min-width:900px)" srcset="<?php echo $bannerDesktop ?: $pathToImages . 'placeholder-images/1440x363.png'; ?>">
        <img src="<?php echo $bannerMobile ?: $pathToImages . 'placeholder-images/375x326.png'; ?>" alt="Banner do curso <?php echo esc_attr($courseName); ?>">
      </picture>
    </div>

    <div class="course-intro__content">
      <?php if ($hasAnyOpen): ?>
        <p class="course-intro__status course-intro__status--open">Inscrições Abertas</p>
      <?php endif; ?>

      <?php if ($labelPrefix): ?>
        <span id="course-intro__label" class="course-intro__label"><?php echo esc_html($labelPrefix); ?></span>
      <?php endif; ?>

      <?php if ($courseName): ?>
        <h1 class="course-intro__title"><?php echo esc_html($courseName); ?></h1>
      <?php endif; ?>

      <?php if ($phraseSupport): ?>
        <p class="course-intro__subtitle"><?php echo wp_kses_post($phraseSupport); ?></p>
      <?php endif; ?>
    </div>

    <!-- BOX BRANCO COM ABAS -->
    <div id="box-branco-course-tab" class="course-tabs" role="tablist" aria-label="Modalidades do curso">
      <div class="course-tabs__nav">
        <button class="tab-link" role="tab" aria-selected="true" aria-controls="tab-presential" id="tabbtn-presential" data-target="presential">
          Presencial
        </button>
        <button class="tab-link" role="tab" aria-selected="false" aria-controls="tab-ead" id="tabbtn-ead" data-target="ead">
          A Distância
        </button>
        <button class="tab-link" role="tab" aria-selected="false" aria-controls="tab-semipresential" id="tabbtn-semipresential" data-target="semipresential">
          Semipresencial
        </button>
      </div>

      <div class="course-tabs__content">
        <!-- ----------------- -->
        <!-- DIVS COM VALORES -->
        <!-- ----------------- -->
        <?php $camposEad = get_field('campos_modalidade_ead'); 
        $valorEad = getMenorValorCurso($camposEad['id_curso_ead'], $valoresCursos); ?>
        <?php $camposPresencial = get_field('campos_modalidade_presencial'); 
        $valorGP = getMenorValorCurso($camposPresencial['id_curso_presencial'], $valoresCursos); ?>
        <?php $camposSemi = get_field('campos_modalidade_semipresencial'); 
        $valorGSP = getMenorValorCurso($camposSemi['id_curso_semipresencial'], $valoresCursos); ?>

        <?php if($valorEad !== null && $introHasCategoryEad): ?>
            <div id="id-curso-ead-<?php echo $camposEad['id_curso_ead']; ?>" style="display:none;">
                Valor do curso EAD nas demais mensalidades: R$ <?php echo number_format($valorEad, 2, ',', '.'); ?>
            </div>
        <?php endif; ?>
        <?php if($valorGP !== null && $introHasCategoryPresential): ?>
            <div id="id-curso-gp-<?php echo $camposPresencial['id_curso_presencial']; ?>" style="display:none;">
                Valor do curso GP nas demais mensalidades: R$ <?php echo number_format($valorGP, 2, ',', '.'); ?>
            </div>
        <?php endif; ?>
        <?php if($valorGSP !== null && $introHasCategorySemiPresential): ?>
            <div id="id-curso-gsp-<?php echo $camposSemi['id_curso_semipresencial']; ?>" style="display:none;">
                Valor do curso GSP nas demais mensalidades: R$ <?php echo number_format($valorGSP, 2, ',', '.'); ?>
            </div>
        <?php endif; ?>
        <!-- Presencial -->
        <section id="tab-presential" class="tab-content is-active" role="tabpanel" aria-labelledby="tabbtn-presential">
          <?php if ($isSubscriptionOpenedPresential): ?>
            <div class="preco-container">
              <p class="preco-legenda">A partir de</p>
              <div class="preco-linha">
                <p class="preco-parcela preco-valor"></p>
                <p class="preco-valor">R$<?php echo number_format($valorGP, 2, ',', '.'); ?></p>
                <p class="preco-mes">/mês</p>
              </div>
            </div>
            
            <div class="tab-actions">
              <a class="tab-button tab-button--primary" href="<?php echo esc_url($ctaSimuladorPresential); ?>">SIMULE SEU DESCONTO</a>
            </div>
            <?php if ($subscriptionOpenedPresentialTextSupport): ?>
              <div class="tab-price"><?php echo wp_kses_post($subscriptionOpenedPresentialTextSupport); ?></div>
            <?php endif; ?>
          <?php elseif ($isGraduationCourse && $introHasCategoryPresential): ?>
            <div class="course-waitlist" data-course-waitlist="gp">
              <p class="course-waitlist__title">NOVAS TURMAS EM BREVE</p>
              <a href="#informacoes"
                 rel="modal:open"
                 class="tab-button tab-button--primary js-course-waitlist"
                 data-lead-origin="UVA | Site | Avise-me">QUERO SER AVISADO</a>
            </div>
          <?php elseif (!$isGraduationCourse): ?>
            <div class="preco-container">
              <p class="preco-legenda">A partir de</p>
              <div class="preco-linha">
                <p class="preco-valor">R$<?php echo number_format($valorGP, 2, ',', '.'); ?></p>
                <p class="preco-mes">/mês</p>
              </div>
            </div>
            <a class="tab-button tab-button--primary" href="<?php echo esc_url($ctaSimuladorPresential); ?>">SIMULE SEU DESCONTO</a>
            <p class="tab-closed">Inscrições fechadas para esta modalidade.</p>
          <?php endif; ?>
        </section>

        <!-- EAD (idêntico à primeira aba) -->
        <section id="tab-ead" class="tab-content" role="tabpanel" aria-labelledby="tabbtn-ead" hidden>
          <?php if ($isSubscriptionOpenedEad): ?>
            <div class="preco-container">
              <p class="preco-legenda">A partir de</p>
              <div class="preco-linha">
                <p class="preco-valor">R$<?php echo number_format($valorEad, 2, ',', '.'); ?></p>
                <p class="preco-mes">/mês</p>
              </div>
            </div>
            <div class="tab-actions">
              <a class="tab-button tab-button--primary" href="<?php echo esc_url($ctaSimuladorPresential); ?>">SIMULE SEU DESCONTO</a>
            </div>
            <?php if ($subscriptionOpenedEadTextSupport): ?>
              <div class="tab-price"><?php echo wp_kses_post($subscriptionOpenedEadTextSupport); ?></div>
            <?php endif; ?>
          <?php elseif ($isGraduationCourse && $introHasCategoryEad): ?>
            <div class="course-waitlist" data-course-waitlist="ead">
              <p class="course-waitlist__title">NOVAS TURMAS EM BREVE</p>
              <a href="#informacoes"
                 rel="modal:open"
                 class="tab-button tab-button--primary js-course-waitlist"
                 data-lead-origin="UVA | Site | Avise-me">QUERO SER AVISADO</a>
            </div>
          <?php elseif (!$isGraduationCourse): ?>
            <div class="preco-container">
              <p class="preco-legenda">A partir de</p>
              <div class="preco-linha">
                <p class="preco-valor">R$<?php echo number_format($valorEad, 2, ',', '.'); ?></p>
                <p class="preco-mes">/mês</p>
              </div>
            </div>
            <a class="tab-button tab-button--primary" href="<?php echo esc_url($ctaSimuladorPresential); ?>">SIMULE SEU DESCONTO</a>
            <p class="tab-closed">Inscrições fechadas para esta modalidade.</p>
          <?php endif; ?>
        </section>

        <!-- Semipresencial (idêntico à primeira aba) -->
        <section id="tab-semipresential" class="tab-content" role="tabpanel" aria-labelledby="tabbtn-semipresential" hidden>
          <?php if ($isSubscriptionOpenedSemiPresential): ?>
            <div class="preco-container">
              <p class="preco-legenda">A partir de</p>
              <div class="preco-linha">
                <p class="preco-valor">R$<?php echo number_format($valorGSP, 2, ',', '.'); ?></p>
                <p class="preco-mes">/mês</p>
              </div>
            </div>
            <div class="tab-actions">
              <a class="tab-button tab-button--primary" href="<?php echo esc_url($ctaSimuladorPresential); ?>">SIMULE SEU DESCONTO</a>
            </div>
            <?php if ($subscriptionOpenedSemiPresentialTextSupport): ?>
              <div class="tab-price"><?php echo wp_kses_post($subscriptionOpenedSemiPresentialTextSupport); ?></div>
            <?php endif; ?>
          <?php elseif ($isGraduationCourse && $introHasCategorySemiPresential): ?>
            <div class="course-waitlist" data-course-waitlist="gsp">
              <p class="course-waitlist__title">NOVAS TURMAS EM BREVE</p>
              <a href="#informacoes"
                 rel="modal:open"
                 class="tab-button tab-button--primary js-course-waitlist"
                 data-lead-origin="UVA | Site | Avise-me">QUERO SER AVISADO</a>
            </div>
          <?php elseif (!$isGraduationCourse): ?>
            <div class="preco-container">
              <p class="preco-legenda">A partir de</p>
              <div class="preco-linha">
                <p class="preco-valor">R$<?php echo number_format($valorGSP, 2, ',', '.'); ?></p>
                <p class="preco-mes">/mês</p>
              </div>
            </div>
            <a class="tab-button tab-button--primary" href="<?php echo esc_url($ctaSimuladorPresential); ?>">SIMULE SEU DESCONTO</a>
            <p class="tab-closed">Inscrições fechadas para esta modalidade.</p>
          <?php endif; ?>
        </section>
      </div>
    </div>
  </div>

  <?php
    
    get_template_part('template-part/course-page/course-page', 'types');
  ?>
</div>

<style>
/* ====== INTRO TABS (novo layout) ====== */
.course-intro--tabs { position: relative; }
.course-intro__banner { position: relative; }
.course-intro__image img { display: block; width: 100%; height: auto; }

.course-intro__content {
  position: absolute;
  left: 24px;
  bottom: auto;
  color: #fff;
  max-width: min(60vw, 720px);
  top: 20px;
}

.course-intro__label { display: block; font-size: 1rem; opacity: .95; }
.course-intro__title { font-size: clamp(24px, 3.5vw, 48px); line-height: 1.1; margin: 4px 0 6px 0; }
.course-intro__subtitle { font-size: 1rem; opacity: .95; }

/* BOX branco (tabs)  */
.course-tabs {
  position: absolute;
  right: 24px;
  bottom: 13px;
  width: min(440px, 92vw);
  background: #fff;
  border-radius: 16px;
  box-shadow: 0 12px 28px rgba(0,0,0,.14);
  padding: 20px;
  z-index: 5;
}

@media (max-width: 980px) {
  .course-tabs { position: static; margin: 16px auto 0 auto; width: 100%; }
  .course-intro__content { position: static; color: #0f172a; padding: 16px 12px 0; }
}

.course-tabs__nav { display: flex; gap: 8px; margin-bottom: 20px; }
.course-tabs__nav .tab-link {
  flex: 1; background: rgba(162, 205, 255, 0.2); border: 1px solid #294B72; color: #294B72; border-radius: 0;
  padding: 10px 12px; font-weight: 700; font-size: 11px; cursor: pointer; transition: all .2s ease;
}
.course-tabs__nav .tab-link.is-active { background: #294B72; color: #fff; border-color: #294B72; }

.tab-content { display: block; }
.tab-content[hidden] { display: none !important; }

.tab-price {
  font-size: 1rem;
  font-weight: 400;
  color: #0f3b74;
  margin: 8px 0 0 0;
  text-align: center;
}

.tab-price a span {
    color: #219ED3!important;
}

.tab-help { font-size: .9rem; color: #334155; margin-bottom: 14px; }

.tab-actions { display: flex; gap: 10px; flex-wrap: wrap; }

.tab-button {
  display: inline-block; text-decoration: none;
  padding: 10px 96px; border: 1px solid transparent;
  font-family: futura-pt !important; font-size: 17px;
}
.tab-button--primary { 
  background: #e60073; 
  color: #fff;
  font-weight: 500; 
  width: 100%;
  text-align: center;
}
.tab-button--ghost { background: #fff; color: #0f3b74; border-color: #0f3b74; }
.tab-closed { color: #7c8795; font-style: italic; }

.course-waitlist {
  border-top: 1px solid rgba(41, 75, 114, 0.5);
  padding-top: 18px;
  text-align: center;
}
.course-waitlist__title {
  color: #294B72;
  font-family: 'futura-pt';
  font-size: 24px;
  font-weight: 700;
  line-height: 1.15;
  margin: 4px 0 20px;
}

.preco-container {
  text-align: left;
  font-family: Arial, sans-serif;
  border-top: 1px solid rgba(41, 75, 114, 0.5);
  padding-top: 10px;
  display: inline-block;
  width: 398px;
}
.preco-parcela { color: #294B72; font-size: 32px; font-weight: bold; margin: 10px 0 20px; font-family: 'futura-pt'; }
.preco-legenda { color: #294B72; font-size: 14px; margin: 5px 0 -6px 0; font-family: 'futura-pt'; font-weight: 600;}
.preco-linha { display: flex; align-items: flex-end; gap: 4px; }
.preco-valor { color: #294B72; font-size: 32px; font-weight: bold; margin: 10px 0 20px; font-family: 'futura-pt'; }
.preco-mes { color: #35597b; font-size: 16px; margin: 0 0 24px 0; font-family: 'futura-pt'; font-weight: 600;}

.course-intro__image picture::before {
    background: linear-gradient(90deg, rgba(0,0,0,0.8), rgba(0,0,0,0.4));
}
@media (min-width: 900px) {
    .course-intro {
        margin: 0 auto 100px;
    }
}

@media (max-width: 980px) {
    .tab-button{
        padding: 10px 64px;
        width: 100%;
        text-align: center;
    }

    .course-tabs{
        margin-bottom: -89px !important;
    }
    .course-intro__banner {
        padding: 0px 41px;
    }
    .course-types--pills {
        display: none!important;
    }

    .preco-container {
        width: 100%;
    }

    .preco-valor {
        margin-bottom: 10px;
        font-size: 40px;
    }
    .preco-mes {
        margin-bottom: 10px;
        font-size: 22px;
    }
    .preco-legenda {
        margin-top: 10px;
        font-size: 18px;
    }
    .course-tabs {
        padding: 25px 35px;
    }
    .course-intro__status {
        justify-content: center;
    }
}

@media (max-width: 900px) {
    .course__tabs {
        margin-top: 150px;
    }
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const container = document.querySelector('.course-tabs');
  if (!container) return;

  const buttons = container.querySelectorAll('.tab-link');
  const panels  = container.querySelectorAll('.tab-content');

  function activate(target) {
    buttons.forEach(btn => {
      const isActive = btn.dataset.target === target;
      btn.classList.toggle('is-active', isActive);
      btn.setAttribute('aria-selected', String(isActive));
    });

    panels.forEach(panel => {
      const id = panel.id.replace('tab-', '');
      const show = id === target;
      if (show) {
        panel.removeAttribute('hidden');
      } else {
        panel.setAttribute('hidden', 'hidden');
      }
    });
  }

  buttons.forEach(btn => {
    btn.addEventListener('click', () => activate(btn.dataset.target));
  });

  // pega o cat da URL
  const params = new URLSearchParams(window.location.search);
  const cat = params.get('cat');

    // ativa a aba correta conforme o parâmetro cat
    if (cat === '16') {
      activate('presential');
    } else if (cat === '17') {
      activate('ead');
    } else if (cat === '18') {
      activate('semipresential');
    }

});
</script>