<?php
  if (!defined('ABSPATH')) exit;

  // Garante o post atual
  $courseId = isset($courseId) ? $courseId : get_the_ID();

  // Campos das modalidades (ACF)
  $fieldsDistance       = get_field('campos_modalidade_ead');
  $fieldsPresential     = get_field('campos_modalidade_presencial');
  $fieldsSemiPresential = get_field('campos_modalidade_semipresencial');

  // Define rótulos apenas se houver conteúdo
  $labelPresential     = (!empty($fieldsPresential) && count((array)$fieldsPresential) > 0) ? 'presencial'      : '';
  $labelSemiPresential = (!empty($fieldsSemiPresential) && count((array)$fieldsSemiPresential) > 0) ? 'semipresencial' : '';
  $labelDistance       = (!empty($fieldsDistance) && count((array)$fieldsDistance) > 0) ? 'ead'                : '';

  // Categorias do curso (para saber quais abas exibir)
  $categoriesCourse = get_the_category($courseId);

  // Suas funções utilitárias existentes
  $hasCategoryPresentialInCourse     = !!array_search_modality_is_exists($categoriesCourse, function ($o) { return $o->name === 'Presencial'; });
  $hasCategoryEADInCourse            = !!array_search_modality_is_exists($categoriesCourse, function ($o) { return $o->name === 'A Distância'; });
  $hasCategorySemiPresentialInCourse = !!array_search_modality_is_exists($categoriesCourse, function ($o) { return $o->name === 'Semipresencial'; });

  // Primeira aba ativa
  $firstLabelActive = $hasCategoryPresentialInCourse ? $labelPresential : ($hasCategoryEADInCourse ? $labelDistance : $labelSemiPresential);

  // Query param cat (16 = Presencial, 17 = EAD, 18 = Semi)
  $cat = isset($_GET['cat']) ? sanitize_text_field($_GET['cat']) : '';

?>
<script>
  // Remove estilos inline de blocos quando troca de aba
  function limparEstilo(seletor) {
    var elements = document.querySelectorAll(seletor);
    for (var i = 0; i < elements.length; i++) {
      elements[i].removeAttribute('style');
    }
  }

  function setCatParam(catValue) {
    const currentURL = window.location.href;
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('cat')) urlParams.delete('cat');
    urlParams.set('cat', String(catValue));
    const modifiedURL = currentURL.split('?')[0] + '?' + urlParams.toString();
    window.history.replaceState({}, document.title, modifiedURL);
  }

  function changeParamPres(){ setCatParam(16); }
  function changeParamEAD(){ setCatParam(17); }
  function changeParamGSP(){ setCatParam(18); }
</script>

<div class="course-types course-types--pills" data-active-tab="<?php echo esc_attr($firstLabelActive); ?>">

  <?php if ($hasCategoryPresentialInCourse): ?>
    <input
      type="radio"
      name="course-types"
      id="presencial"
      <?php
        if ($cat === '16') {
          echo 'checked';
        } elseif (!$cat) {
          echo ($firstLabelActive === 'presencial') ? 'checked' : '';
        }
      ?>
    />
    <label id="tab-label-presencial" for="presencial" class="pill"
      onclick="limparEstilo('.tab-content');changeParamPres();">
      Presencial
    </label>
  <?php endif; ?>

  <?php if ($hasCategoryEADInCourse): ?>
    <input
      type="radio"
      name="course-types"
      id="ead"
      <?php
        if ($cat === '17') {
          echo 'checked';
        } elseif (!$cat) {
          echo ($firstLabelActive === 'ead') ? 'checked' : '';
        }
      ?>
    />
    <label id="tab-label-ead" for="ead" class="pill"
      onclick="limparEstilo('.tab-content');changeParamEAD();">
      A Distância
    </label>
  <?php endif; ?>

  <?php if ($hasCategorySemiPresentialInCourse): ?>
    <input
      type="radio"
      name="course-types"
      id="semipresencial"
      <?php
        if ($cat === '18') {
          echo 'checked';
        } elseif (!$cat) {
          echo ($firstLabelActive === 'semipresencial') ? 'checked' : '';
        }
      ?>
    />
    <label id="tab-label-semipresencial" for="semipresencial" class="pill"
      onclick="limparEstilo('.tab-content');changeParamGSP();">
      Semipresencial
    </label>
  <?php endif; ?>

</div>

<style>
  /* ===== Pills (novo layout) ===== */
  .course-types--pills {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
    margin-bottom: 0;
  }

  /* Esconde os radios nativos */
  .course-types--pills input[type="radio"] {
    position: absolute;
    opacity: 0;
    pointer-events: none;
  }

  /* Botões em formato pílula */
  .course-types--pills .pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 22px !important;    border-radius: 0 !important;
    border: 2px solid #294B72 !important;
    background: rgba(162, 205, 255, 0.2) !important; 
    color: #294B72;
    font-weight: 600;
    line-height: 1;
    cursor: pointer;
    transition: all .18s ease-in-out;
    text-transform: none;
    user-select: none;
    backdrop-filter: saturate(120%) blur(0.5px);
  }

  /* Hover */
  .course-types--pills .pill:hover {
    border-color: #ffffff;
  }

  /* Estado ativo (quando o radio anterior está checked) */
  .course-types--pills input[type="radio"]:checked + .pill {
    background: #294B72 !important;
    color: #fff;
    border-color: #294B72;
    box-shadow: 0 6px 18px rgba(0,0,0,0.12);
  }

  /* ===== Remoção dos estilos antigos que faziam as "caixas" ===== */
  .course-types label {
    border: none !important;
    background: transparent !important;
    padding: 0 !important;
  }

  .course-types {
    bottom: -30px;
  }

    @media (max-width: 450px) {
  .course-intro__banner {
        padding: 0px 32px !important;
    }
    .course-tabs__nav {
        overflow-x: scroll
    }
    .course-tabs {
        padding: 25px 16px !important;
    }
    .tab-button {
        padding: 10px 30px !important;
    }
    .preco-valor {
        font-size: 34px !important;
    }
  p.course-intro__status {
      top: 8px;
    }
  span.course-intro__label {
      line-height: 6px;
  }
</style>

<script>
(function() {
  // Prefixes for each course type
  const coursePrefixes = {
    gp: "id-curso-gp-",
    ead: "id-curso-ead-",
    gsp: "id-curso-gsp-"
  };

  // Button selectors
  const buttons = {
    gp: document.querySelector('#tabbtn-presential'),
    ead: document.querySelector('#tabbtn-ead'),
    gsp: document.querySelector('#tabbtn-semipresential')
  };

  // Label selectors
  const labels = {
    gp: document.querySelector('#tab-label-presencial'),
    ead: document.querySelector('#tab-label-ead'),
    gsp: document.querySelector('#tab-label-semipresencial')
  };

  // Map between cat values and tab keys
  const catToKey = { '16': 'gp', '17': 'ead', '18': 'gsp' };
  const keyToCat = { gp: '16', ead: '17', gsp: '18' };

  // Utility: check if an element exists whose ID starts with the prefix
  function elementExistsWithPrefix(prefix) {
    return !!document.querySelector(`[id^="${prefix}"]`);
  }

  function modalityExists(key, prefix) {
    const hasPrice = elementExistsWithPrefix(prefix);
    const hasWaitlist = !!document.querySelector(`[data-course-waitlist="${key}"]`);
    return hasPrice || hasWaitlist;
  }

  // Hide buttons for missing course types
  for (const [key, prefix] of Object.entries(coursePrefixes)) {
    const exists = modalityExists(key, prefix);
    const btn = buttons[key];
    if (!exists && btn) {
      btn.style.display = 'none';
      btn.classList.remove('is-active');
      btn.setAttribute('aria-selected', 'false');
    }
  }

  // Hide box if no course divs exist
  const hasAnyCourse =
    modalityExists('gp', coursePrefixes.gp) ||
    modalityExists('ead', coursePrefixes.ead) ||
    modalityExists('gsp', coursePrefixes.gsp);

  if (!hasAnyCourse) {
    const box = document.getElementById('box-branco-course-tab');
    if (box) box.style.display = 'none';
  }

  // --- ACTIVATE TAB FUNCTION ---
  function activateTabByKey(key, updateUrl = false, triggerLabel = false) {
    if (!key) return false; // <— important fix
    const btn = buttons[key];
    if (!btn || btn.style.display === 'none') return false;

    // Remove actives
    document.querySelectorAll('.tab-link').forEach(el => {
      el.classList.remove('is-active');
      el.setAttribute('aria-selected', 'false');
    });

    // Activate selected
    btn.classList.add('is-active');
    btn.setAttribute('aria-selected', 'true');

    // Show related tab panel (if exists)
    const targetId = btn.dataset.target;
    if (targetId) {
      document.querySelectorAll('[role="tabpanel"]').forEach(tab => tab.style.display = 'none');
      const activeTab = document.querySelector(`#tab-${targetId}`);
      if (activeTab) activeTab.style.display = 'block';
    }

    // Update URL without reload
    if (updateUrl) {
      const catValue = keyToCat[key];
      const url = new URL(window.location);
      url.searchParams.set('cat', catValue);
      window.history.replaceState({}, '', url);
    }

    // Trigger label click if needed
    if (triggerLabel && labels[key]) {
      labels[key].click();
    }

    return true;
  }

// --- INITIAL LOAD ---
const params = new URLSearchParams(window.location.search);
const cat = params.get('cat');
const keyFromUrl = catToKey[cat] || null;
let activated = false;

// Se existe cat válido → ativa
if (cat && keyFromUrl) {
  activated = activateTabByKey(keyFromUrl, false, true);
}

// Caso não tenha ?cat e a presencial não exista, ativa a primeira disponível
if (!activated) {
  const presentialExists = modalityExists('gp', coursePrefixes.gp);
  const eadExists = modalityExists('ead', coursePrefixes.ead);
  const gspExists = modalityExists('gsp', coursePrefixes.gsp);

  if (!presentialExists) {
    // Prioriza EAD, senão GSP
    if (eadExists) {
      activateTabByKey('ead', true, true);
      activated = true;
    } else if (gspExists) {
      activateTabByKey('gsp', true, true);
      activated = true;
    }
  }
}

// Fallback final (nenhum ativado ainda)
if (!activated) {
  const visibleBtn = document.querySelector('.tab-link:not([style*="display: none"])');
  if (visibleBtn) {
    visibleBtn.classList.add('is-active');
    visibleBtn.setAttribute('aria-selected', 'true');
    const targetId = visibleBtn.dataset.target;
    if (targetId) {
      document.querySelectorAll('[role="tabpanel"]').forEach(tab => tab.style.display = 'none');
      const activeTab = document.querySelector(`#tab-${targetId}`);
      if (activeTab) activeTab.style.display = 'block';
    }
  }
}


  // --- TAB BUTTON CLICKS ---
  Object.entries(buttons).forEach(([key, btn]) => {
    if (!btn) return;
    btn.addEventListener('click', function() {
      activateTabByKey(key, true, true);
    });
  });

  // --- LABEL CLICKS (reverse trigger) ---
  Object.entries(labels).forEach(([key, label]) => {
    if (!label) return;
    label.addEventListener('click', function() {
      const btn = buttons[key];
      if (btn) btn.click(); // trigger respective tab click
    });
  });
})();
window.addEventListener('load', function () {
  if (catModal === '17') {
    const params = new URLSearchParams(window.location.search);
    const catModal = params.get('catModal');
    const labelEADCat = document.querySelector('#tab-label-ead');
    if (labelEADCat) labelEADCat.click();
  }
  if (catModal === '18') {
    const params = new URLSearchParams(window.location.search);
    const catModal = params.get('catModal');
    const labelGSPCat = document.querySelector('#tab-label-semipresencial');
    if (labelGSPCat) labelGSPCat.click();
  }
});

// --- FUNÇÃO DE AJUSTE PROMOCIONAL EAD (PREÇO + BOTÃO + LINK COM PARAMS) ---
(function() {
    let tentativas = 0;
    const maxTentativas = 25; 
    
    // Pega todos os parâmetros da URL atual (ex: ?utm_source=google&cat=17)
    const urlParamsAtuais = window.location.search;
    const linkBasePos = "https://www6.uva.br/inscricao-pos";
    
    // Monta o link final: se houver parâmetros, anexa-os ao link da UVA
    const linkFinal = urlParamsAtuais ? (linkBasePos + urlParamsAtuais) : linkBasePos;

    function ajustarElementosEAD() {
        const promoPrefix = "id-curso-ead-01-";
        
        // 1. GATILHO: Só executa se o prefixo promocional EAD existir no DOM
        const promoElement = document.querySelector(`[id^="${promoPrefix}"]`);
        
        if (!promoElement) {
            tentativas++;
            if (tentativas >= maxTentativas) clearInterval(checkExist);
            return; 
        }

        // --- SE O PREFIXO EXISTE, APLICA AS MUDANÇAS NA ABA EAD ---
        const tabEAD = document.querySelector('#tab-ead');
        if (tabEAD) {
            const containerP = tabEAD.querySelector('.preco-container > p');
            const precoValor = tabEAD.querySelector('.preco-valor');
            const precoMes   = tabEAD.querySelector('.preco-mes');
            const btnEAD     = tabEAD.querySelector('.tab-actions > a');

            // 1. Alterar frase do topo do preço
            if (containerP && containerP.innerHTML !== "R$49 no 1° mês e") {
                containerP.innerHTML = "R$49 no 1° mês e";
            }

            // 2. Adicionar o "15 X" ao valor principal
            if (precoValor && !precoValor.innerText.includes("15 X")) {
                precoValor.innerText = "15 X " + precoValor.innerText;
            }

            // 3. Alterar o sufixo "/mês"
            if (precoMes && precoMes.innerText.includes("/mês")) {
                precoMes.innerText = precoMes.innerText.replace("/mês", "nos demais");
            }

            // 4. Alterar Texto E Link (mantendo parâmetros da URL)
            if (btnEAD) {
                if (btnEAD.innerText !== "INSCREVA-SE") {
                    btnEAD.innerText = "INSCREVA-SE";
                }
                // Só atualiza se o link for diferente do link final calculado
                if (btnEAD.href !== linkFinal) {
                    btnEAD.href = linkFinal;
                }
            }

            // Se tudo foi ajustado, paramos o intervalo
            if (containerP && precoValor && btnEAD && btnEAD.href === linkFinal) {
                clearInterval(checkExist);
            }
        }

        tentativas++;
        if (tentativas >= maxTentativas) clearInterval(checkExist);
    }

    const checkExist = setInterval(ajustarElementosEAD, 200);
})();
</script>