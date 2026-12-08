<script>
  $(document).ready(function() {
    function getParameterByName(name, url) {
      if (!url) url = window.location.href;
      name = name.replace(/[\[\]]/g, '\\$&');
      var regex = new RegExp('[?&]' + name + '(=([^&#]*)|&|#|$)'),
        results = regex.exec(url);
      if (!results) return null;
      if (!results[2]) return '';
      return decodeURIComponent(results[2].replace(/\+/g, ' '));
    }

    var url = '?9=9';
    if (getParameterByName('utm_source')) url = url + '&utm_source=' + getParameterByName('utm_source');
    if (getParameterByName('utm_medium')) url = url + '&utm_medium=' + getParameterByName('utm_medium');
    if (getParameterByName('utm_campaign')) url = url + '&utm_campaign=' + getParameterByName('utm_campaign');
    if (getParameterByName('utm_content')) url = url + '&utm_content=' + getParameterByName('utm_content') + '&fonte=' + getParameterByName('utm_content');

    document.querySelectorAll('a[href^="/simulador-de-desconto/"]').forEach(function(e) {
      e.href = e.href + ((e.href.search(/\?/) < 0) ? '?' : '') + url;
    });

  });

  var getUrlParameter = function getUrlParameter(sParam) {
    var sPageURL = window.location.search.substring(1),
      sURLVariables = sPageURL.split('&'),
      sParameterName,
      i;

    for (i = 0; i < sURLVariables.length; i++) {
      sParameterName = sURLVariables[i].split('=');

      if (sParameterName[0] === sParam) {
        return sParameterName[1] === undefined ? true : decodeURIComponent(sParameterName[1]);
      }
    }
    return false;
  };

  $(document).ready(function() {

    var TypeGrad = getUrlParameter('gradType');
    if (TypeGrad == 'pos-graduacao') {
      var isPgead = 1;

      if (isPgead == 1) {
        //console.log("é pós");
        $('body > main > section > div.tab-content > div.course__tabs > div:nth-child(4)').hide();
        $('body > main > section > div.tab-content > div.course__tabs > div:nth-child(5)').hide();
        $('body > main > section > div.tab-content > div.course__tabs > div:nth-child(3)').hide();
        $('body > main > section > div.tab-content > div:nth-child(2) > div.presentation > div.presentation__buttons').hide();
        $('body > main > section > div.tab-content > div:nth-child(2) > div.course-about.read-more.course-about--text-only > a').hide();
        $('body > main > section > div.tab-content > div:nth-child(2) > div.enroll.mt-1').hide();
        $('body > main > section > div.tab-content > div:nth-child(2) > section.section-duvidas.mt-0').hide();
      }
    }
  });
  $(document).ready(function() {
    if ($('#course-intro__label').html() === 'Pós-graduação em' && window.location.href.startsWith('https://www.uva.br/cursos/')) {
      let url = new URL(window.location.href);
      if (url.searchParams.get('gradType') !== 'pos-graduacao') {
        url.searchParams.set('gradType', 'pos-graduacao');
        window.location.href = url.toString();
      }
    }
    if ($('#course-intro__label').html() == ' MBA em' && window.location.href.startsWith('https://www.uva.br/cursos/')) {
      let url = new URL(window.location.href);
      if (url.searchParams.get('gradType') !== 'pos-graduacao') {
        url.searchParams.set('gradType', 'pos-graduacao');
        window.location.href = url.toString();
      }
    }
    if ($('#course-intro__label').html() == 'MBA em' && window.location.href.startsWith('https://www.uva.br/cursos/')) {
      let url = new URL(window.location.href);
      if (url.searchParams.get('gradType') !== 'pos-graduacao') {
        url.searchParams.set('gradType', 'pos-graduacao');
        window.location.href = url.toString();
      }
    }
  });

  // Lógica para manter a aba ativa via URL (ex: ?tab=ead-planos)
  (function() {
    function ready(fn) {
      if (document.readyState !== "loading") fn();
      else document.addEventListener("DOMContentLoaded", fn);
    }

    function isPresentationTab(tabId) {
      // regra: a aba padrão é sempre "*-apresentacao"
      return typeof tabId === "string" && tabId.endsWith("-apresentacao");
    }

    function setUrlParamTab(tabId) {
      const url = new URL(window.location.href);

      // Não queremos parâmetro na aba padrão
      if (!tabId || isPresentationTab(tabId)) {
        url.searchParams.delete("tab");
      } else {
        url.searchParams.set("tab", tabId);
      }

      // Mantém UTMs e qualquer outro parâmetro que já exista
      window.history.replaceState({}, "", url.toString());
    }

    function showOnlyModalityContainerFromTab(tabId) {
      // Opcional: garante que, se alguém compartilhar ?tab=ead-..., a modalidade "ead" fique visível.
      // (Sem depender de reload / server-side)
      const modality = tabId.split("-")[0]; // presencial | ead | semipresencial
      const containers = document.querySelectorAll('div.tab-content[data-tab-content]');

      containers.forEach((el) => {
        const key = el.getAttribute("data-tab-content"); // presencial | ead | semipresencial
        if (!key) return;
        el.style.display = key === modality ? "block" : "none";
      });
    }

    function activateCourseTab(tabId, {
      updateUrl = false,
      scroll = false
    } = {}) {
      if (!tabId) return;

      const input = document.getElementById(tabId);
      if (!input) return;

      // Garante modalidade visível (opcional, mas ajuda no compartilhamento)
      showOnlyModalityContainerFromTab(tabId);

      // Marca o radio
      input.checked = true;

      // Se existir lógica CSS/JS que usa data-active-tab, atualiza também
      const tabsWrapper = input.closest(".course__tabs");
      if (tabsWrapper) {
        tabsWrapper.setAttribute("data-active-tab", tabId);
      }

      if (updateUrl) setUrlParamTab(tabId);

      if (scroll) {
        const anchor = tabsWrapper || input;
        anchor.scrollIntoView({
          behavior: "smooth",
          block: "start"
        });
      }
    }

    ready(function() {
      const url = new URL(window.location.href);
      const requestedTab = url.searchParams.get("tab");

      // 1) Se veio ?tab=..., ativa ao carregar
      if (requestedTab) {
        activateCourseTab(requestedTab, {
          updateUrl: true,
          scroll: true
        });
      }

      // 2) Ao trocar de aba (clique no label/radio), atualiza URL
      document.querySelectorAll(".course__tabs input[type='radio'][id]").forEach((input) => {
        input.addEventListener("change", function() {
          activateCourseTab(this.id, {
            updateUrl: true,
            scroll: false
          });
        });
      });

      // 3) Se alguém clicar em “Apresentação”, remove o parâmetro
      document.querySelectorAll(".course__tabs label[for]").forEach((label) => {
        label.addEventListener("click", function() {
          const id = this.getAttribute("for");
          if (isPresentationTab(id)) setUrlParamTab(id);
        });
      });
    });
  })();
</script>
<?php
function array_search_modality_is_exists(array $array, callable $comparitor)
{
  return array_filter(
    $array,
    function ($element) use ($comparitor) {
      if ($comparitor($element)) {
        return $element;
      }
    }
  );
}
function filterSudyAreaCategoryName($objectCategory)
{
  $parentCategoryStudysAreaId = get_cat_ID('Áreas de Estudo');
  if ($objectCategory->category_parent === $parentCategoryStudysAreaId) {
    return $objectCategory;
  }
}
$courseId = get_the_ID();
$fieldsDistance = get_field('campos_modalidade_ead');
$fieldsPresential = get_field('campos_modalidade_presencial');
$fieldsSemiPresential = get_field('campos_modalidade_semipresencial');
$fieldsCourse = get_field('campos_do_curso');
$linkButtonSubscription = $fieldsCourse['link_do_botao_inscricao'] ?? '';
$textButtonSubscription = $fieldsCourse['texto_do_botao_inscricao'] ?? '';
$categoriesCourse = get_the_category($courseId);
$hasCategoryPresentialInCourse = !!array_search_modality_is_exists($categoriesCourse, function ($o) {
  return $o->name === 'Presencial';
});
$hasCategoryEADInCourse = !!array_search_modality_is_exists($categoriesCourse, function ($o) {
  return $o->name === 'A Distância';
});
$hasCategorySemiPresentialInCourse = !!array_search_modality_is_exists($categoriesCourse, function ($o) {
  return $o->name === 'Semipresencial';
});
$isMestrado = !!array_search_modality_is_exists($categoriesCourse, function ($o) {
  return $o->name === 'Mestrado';
});
$isDoutorado = !!array_search_modality_is_exists($categoriesCourse, function ($o) {
  return $o->name === 'Doutorado';
});
$isStricto = !!array_search_modality_is_exists($categoriesCourse, function ($o) {
  return (stripos($o->name, 'Stricto') !== false) || (stripos($o->slug, 'stricto') !== false);
});
if (isset($_GET['cat'])) {
  $cat = $_GET['cat'];
}
?>

<section class="course">
  <?php
  get_template_part(
    'template-part/course-page/course-page',
    'intro',
    array(
      'fieldsCourse' => $fieldsCourse,
      'fieldsModalityPresential' => $fieldsPresential,
      'fieldsModalityEad' => $fieldsDistance,
      'fieldsModalitySemiPresential' => $fieldsSemiPresential,
      'hasCategoryPresentialInCourse' => $hasCategoryPresentialInCourse,
      'hasCategoryEADInCourse' => $hasCategoryEADInCourse,
      'hasCategorySemiPresentialInCourse' => $hasCategorySemiPresentialInCourse
    )
  );
  ?>
  <?php if ($hasCategoryPresentialInCourse) : ?>
    <div data-tab-content="presencial" class="tab-content" style="<?php if ($cat === '16') {
                                                                    echo 'display: block !important;';
                                                                  } elseif ($cat) {
                                                                    echo 'display: none !important;';
                                                                  } ?>">
      <div class="course__tabs" data-active-tab="presencial-apresentacao">
        <div class="course__tab">
          <input type="radio" name="presencial-tab" id="presencial-apresentacao" checked />
          <label for="presencial-apresentacao">Apresentação</label>
        </div>

        <div class="course__tab">
          <input type="radio" name="presencial-tab" id="presencial-planos" />
          <label for="presencial-planos">Plano de estudos</label>
        </div>
        <?php if ($fieldsPresential['investimento']['ocultar_tab'] != 1) : ?>
          <div class="course__tab">
            <input type="radio" name="presencial-tab" id="presencial-investimento" />
            <label for="presencial-investimento">Admissão e<br /> investimento</label>
          </div>
        <?php endif; ?>
        <div class="course__tab">
          <input type="radio" name="presencial-tab" id="presencial-diferenciais" />
          <label for="presencial-diferenciais">Diferenciais e<br> mercado de <br />trabalho</label>
        </div>

        <div class="course__tab">
          <input type="radio" name="presencial-tab" id="presencial-coordenadores" />
          <label for="presencial-coordenadores">Coordenadores</label>
        </div>
      </div>
      <div data-tab-content="presencial-apresentacao">
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'presentation-presential',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential, 'linkSubscriptionText' => $linkButtonSubscription, 'textSubscriptionText' => $textButtonSubscription, 'isMestrado' => $isMestrado, 'isDoutorado' => $isDoutorado, 'isStricto' => $isStricto)
        );
        ?>
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'about',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential)
        );
        ?>
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'who-course',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential)
        );
        ?>
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'differentials',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential)
        );
        ?>
        <?php include 'cta-collab.php'; ?>
        <?php get_template_part('enroll', null, array(
          'fieldsModality' => $fieldsPresential,
        )); ?>
        <?php // include 'enroll.php'; 
        ?>
        <?php if ($fieldsCourse['secoes_adicionais']['secao_depoimentos']) : ?>
          <?php include 'template-part/depoimentos.php'; ?>
        <?php endif; ?>
        <?php if ($fieldsCourse['secoes_adicionais']['secao_metodologia']) : ?>
          <?php include 'course-methodology.php'; ?>
        <?php endif; ?>
        <?php if ($fieldsCourse['secoes_adicionais']['secao_laboratorios']) : ?>
          <?php include 'modern.php'; ?>
        <?php endif; ?>
        <?php if ($fieldsCourse['secoes_adicionais']['secao_intercambio']) : ?>
          <?php include 'course-exchange.php'; ?>
        <?php endif; ?>

        <?php if ($fieldsCourse['secoes_adicionais']['secao_formas_de_ingresso']) : ?>
          <?php
          get_template_part(
            'course-entry',
            '',
            array('isMestrado' => $isMestrado, 'isDoutorado' => $isDoutorado)
          );
          ?>
        <?php endif; ?>
        <?php include 'doubts.php'; ?>
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'course-suggestions',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential, 'courseID' => $courseId)
        );
        ?>

      </div>

      <div data-tab-content="presencial-planos">
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'plans',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential)
        );
        ?>
        <?php include 'doubts.php'; ?>
      </div>

      <?php if ($fieldsPresential['investimento']['ocultar_tab'] != 1) : ?>
        <div data-tab-content="presencial-investimento">
          <?php
          get_template_part(
            'template-part/course-page/course-page',
            'investment',
            array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential, 'isMestrado' => $isMestrado, 'isDoutorado' => $isDoutorado)
          );
          ?>
          <?php
          get_template_part(
            'template-part/course-page/course-page',
            'course-steps',
            array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential)
          );
          ?>
          <?php include 'doubts.php'; ?>
        </div>
      <?php endif; ?>

      <div data-tab-content="presencial-diferenciais">
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'who-course-different',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential)
        );
        ?>
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'differentials-different',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential)
        );
        ?>
        <?php get_template_part('enroll-different', null, array(
          'fieldsModality' => $fieldsPresential,
          'linkSubscriptionText' => $linkButtonSubscription,
          'textSubscriptionText' => $textButtonSubscription
        )); ?>
        <?php include 'doubts.php'; ?>
      </div>

      <div data-tab-content="presencial-coordenadores">
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'coordinators',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsPresential)
        );
        ?>
        <?php include 'doubts.php'; ?>
      </div>
    </div>
  <?php endif; ?>
  <?php if ($hasCategoryEADInCourse) : ?>
    <div data-tab-content="ead" class="tab-content" style="<?php if ($cat === '17') {
                                                              echo 'display: block !important;';
                                                            } elseif ($cat) {
                                                              echo 'display: none !important;';
                                                            } ?>">
      <div class="course__tabs" data-active-tab="ead-apresentacao">
        <div class="course__tab">
          <input type="radio" name="ead-tab" id="ead-apresentacao" checked />
          <label for="ead-apresentacao">Apresentação</label>
        </div>

        <div class="course__tab">
          <input type="radio" name="ead-tab" id="ead-planos" />
          <label for="ead-planos">Plano de estudos</label>
        </div>
        <?php if ($fieldsDistance['investimento']['ocultar_tab'] != 1) : ?>
          <div class="course__tab">
            <input type="radio" name="ead-tab" id="ead-investimento" />
            <label for="ead-investimento">Admissão e<br /> investimento</label>
          </div>
        <?php endif; ?>

        <div class="course__tab">
          <input type="radio" name="ead-tab" id="ead-diferenciais" />
          <label for="ead-diferenciais">Diferenciais e<br> mercado de <br />trabalho</label>
        </div>

        <div class="course__tab">
          <input type="radio" name="ead-tab" id="ead-coordenadores" />
          <label for="ead-coordenadores">Coordenadores</label>
        </div>
      </div>

      <div data-tab-content="ead-apresentacao">
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'presentation-ead',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance, 'linkSubscriptionText' => $linkButtonSubscription, 'textSubscriptionText' => $textButtonSubscription, 'isMestrado' => $isMestrado, 'isDoutorado' => $isDoutorado)
        );
        ?>
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'about',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance)
        );
        ?>
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'who-course',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential)
        );
        ?>
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'differentials',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance)
        );
        ?>

        <?php include 'cta-collab.php'; ?>
        <?php get_template_part('enroll', null, array(
          'fieldsModality' => $fieldsDistance
        )); ?>
        <?php if ($fieldsCourse['secoes_adicionais']['secao_depoimentos']) : ?>
          <?php include 'template-part/depoimentos.php'; ?>
        <?php endif; ?>
        <?php if ($fieldsCourse['secoes_adicionais']['secao_metodologia']) : ?>
          <?php include 'course-methodology.php'; ?>
        <?php endif; ?>
        <?php if ($fieldsCourse['secoes_adicionais']['secao_laboratorios']) : ?>
          <?php include 'modern.php'; ?>
        <?php endif; ?>
        <?php if ($fieldsCourse['secoes_adicionais']['secao_intercambio']) : ?>
          <?php include 'course-exchange.php'; ?>
        <?php endif; ?>
        <?php if ($fieldsCourse['secoes_adicionais']['secao_campus']) : ?>
          <?php include 'campus.php'; ?>
        <?php endif; ?>
        <?php if ($fieldsCourse['secoes_adicionais']['secao_formas_de_ingresso']) : ?>
          <?php
          get_template_part(
            'course-entry',
            '',
            array('isMestrado' => $isMestrado, 'isDoutorado' => $isDoutorado)
          );
          ?>
        <?php endif; ?>
        <?php include 'doubts.php'; ?>
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'course-suggestions',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance, 'courseID' => $courseId)
        );
        ?>

      </div>

      <div data-tab-content="ead-planos">
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'plans',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance)
        );
        ?>
        <?php include 'doubts.php'; ?>
      </div>

      <?php if ($fieldsDistance['investimento']['ocultar_tab'] != 1) : ?>
        <div data-tab-content="ead-investimento">
          <?php
          get_template_part(
            'template-part/course-page/course-page',
            'investment',
            array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance, 'isMestrado' => $isMestrado, 'isDoutorado' => $isDoutorado)
          );
          ?>
          <?php
          get_template_part(
            'template-part/course-page/course-page',
            'course-steps',
            array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance)
          );
          ?>
          <?php include 'doubts.php'; ?>
        </div>
      <?php endif; ?>

      <div data-tab-content="ead-diferenciais">
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'who-course-different',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance)
        );
        ?>
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'differentials-different',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance)
        );
        ?>
        <?php get_template_part('enroll-different', null, array(
          'fieldsModality' => $fieldsDistance,
          'linkSubscriptionText' => $linkButtonSubscription,
          'textSubscriptionText' => $textButtonSubscription
        )); ?>
        <?php include 'doubts.php'; ?>
      </div>

      <div data-tab-content="ead-coordenadores">
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'coordinators',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsDistance)
        );
        ?>
        <?php include 'doubts.php'; ?>
      </div>
    </div>
  <?php endif; ?>
  <?php if ($hasCategorySemiPresentialInCourse) : ?>
    <div data-tab-content="semipresencial" class="tab-content" style="<?php if ($cat === '18') {
                                                                        echo 'display: block !important;';
                                                                      } elseif ($cat) {
                                                                        echo 'display: none !important;';
                                                                      } ?>">
      <div class="course__tabs" data-active-tab="semipresencial-apresentacao">
        <div class="course__tab">
          <input type="radio" name="semipresencial-tab" id="semipresencial-apresentacao" checked />
          <label for="semipresencial-apresentacao">Apresentação</label>
        </div>

        <div class="course__tab">
          <input type="radio" name="semipresencial-tab" id="semipresencial-planos" />
          <label for="semipresencial-planos">Plano de estudos</label>
        </div>

        <?php if ($fieldsSemiPresential['investimento']['ocultar_tab'] != 1) : ?>
          <div class="course__tab">
            <input type="radio" name="semipresencial-tab" id="semipresencial-investimento" />
            <label for="semipresencial-investimento">Admissão e<br /> investimento</label>
          </div>
        <?php endif; ?>

        <div class="course__tab">
          <input type="radio" name="semipresencial-tab" id="semipresencial-diferenciais" />
          <label for="semipresencial-diferenciais">Diferenciais e<br> mercado de <br />trabalho</label>
        </div>

        <div class="course__tab">
          <input type="radio" name="semipresencial-tab" id="semipresencial-coordenadores" />
          <label for="semipresencial-coordenadores">Coordenadores</label>
        </div>
      </div>

      <div data-tab-content="semipresencial-apresentacao">
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'presentation-semi',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential, 'linkSubscriptionText' => $linkButtonSubscription, 'isMestrado' => $isMestrado, 'isDoutorado' => $isDoutorado)
        );
        ?>
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'about',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential)
        );
        ?>
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'who-course',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential)
        );
        ?>
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'differentials',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential)
        );
        ?>
        <?php include 'cta-collab.php'; ?>
        <?php get_template_part('enroll', null, array(
          'fieldsModality' => $fieldsSemiPresential
        )); ?>
        <?php if ($fieldsCourse['secoes_adicionais']['secao_depoimentos']) : ?>
          <?php include 'template-part/depoimentos.php'; ?>
        <?php endif; ?>
        <?php if ($fieldsCourse['secoes_adicionais']['secao_metodologia']) : ?>
          <?php include 'course-methodology.php'; ?>
        <?php endif; ?>
        <?php if ($fieldsCourse['secoes_adicionais']['secao_laboratorios']) : ?>
          <?php include 'modern.php'; ?>
        <?php endif; ?>
        <?php if ($fieldsCourse['secoes_adicionais']['secao_intercambio']) : ?>
          <?php include 'course-exchange.php'; ?>
        <?php endif; ?>
        <?php if ($fieldsCourse['secoes_adicionais']['secao_campus']) : ?>
          <?php include 'campus.php'; ?>
        <?php endif; ?>
        <?php if ($fieldsCourse['secoes_adicionais']['secao_formas_de_ingresso']) : ?>
          <?php
          get_template_part(
            'course-entry',
            '',
            array('isMestrado' => $isMestrado, 'isDoutorado' => $isDoutorado)
          );
          ?>
        <?php endif; ?>
        <?php include 'doubts.php'; ?>
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'course-suggestions',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential, 'courseID' => $courseId)
        );
        ?>
      </div>

      <div data-tab-content="semipresencial-planos">
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'plans',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential)
        );
        ?>
        <?php include 'doubts.php'; ?>
      </div>

      <?php if ($fieldsSemiPresential['investimento']['ocultar_tab'] != 1) : ?>
        <div data-tab-content="semipresencial-investimento">
          <?php
          get_template_part(
            'template-part/course-page/course-page',
            'investment',
            array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential, 'isMestrado' => $isMestrado, 'isDoutorado' => $isDoutorado)
          );
          ?>
          <?php
          get_template_part(
            'template-part/course-page/course-page',
            'course-steps',
            array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential)
          );
          ?>
          <?php include 'doubts.php'; ?>
        </div>
      <?php endif; ?>

      <div data-tab-content="semipresencial-diferenciais">
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'who-course-different',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential)
        );
        ?>
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'differentials-different',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential)
        );
        ?>
        <?php get_template_part('enroll-different', null, array(
          'fieldsModality' => $fieldsSemiPresential,
          'linkSubscriptionText' => $linkButtonSubscription,
          'textSubscriptionText' => $textButtonSubscription
        )); ?>
        <?php include 'doubts.php'; ?>
      </div>

      <div data-tab-content="semipresencial-coordenadores">
        <?php
        get_template_part(
          'template-part/course-page/course-page',
          'coordinators',
          array('fieldsCourse' => $fieldsCourse, 'fieldsModality' => $fieldsSemiPresential)
        );
        ?>
        <?php include 'doubts.php'; ?>
      </div>
    </div>
  <?php endif; ?>
</section>