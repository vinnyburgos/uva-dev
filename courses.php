<section class="courses">
  <div class="courses__top">
    <div class="top__wrapper">
      <div class="courses__tabs" data-active-tab="courses-1">
        <div class="courses__tab">
          <input type="radio" name="courses-tab" data-category-id="" id="tab-courses-1" checked />
          <label for="tab-courses-1">Todas as<br /> áreas</label>
        </div>
        <?php
        $studyAreas = $wpdb->get_results('SELECT DISTINCT StudyAreaCategoryId, StudyAreaCategory FROM ' . $wpdb->prefix . 'uva_courses_filter_cache');
        $count = 2;
        foreach ($studyAreas as $category) {
        ?>
          <div class="courses__tab">
            <input type="radio" name="courses-tab" data-category-parent-id="2" data-category-id="<?php echo $category->StudyAreaCategoryId; ?>" id="tab-courses-<?php echo $count; ?>" />
            <?php
            // ajuste o 'category' se sua taxonomia for outra
            $term = get_term((int) $category->StudyAreaCategoryId, 'category');
            $label = ($term && ! is_wp_error($term) && ! empty($term->name))
              ? $term->name
              : $category->StudyAreaCategory; // fallback pro cache
            ?>
            <label for="tab-courses-<?php echo $count; ?>">
              <?php echo esc_html($label); ?>
            </label>
          </div>
        <?php
          $count++;
        }
        ?>
      </div>

      <div class="courses__filters">
        <?php
        /*
         * Monta o relacionamento entre os filtros a partir da tabela de cache:
         * Tipo de programa -> Campi/Polos -> Modalidades
         */
        $filterCombos = $wpdb->get_results(
          'SELECT DISTINCT TypeProgramCategoryId, CampiPoloId, ModalityCategoryId FROM ' . $wpdb->prefix . 'uva_courses_filter_cache'
        );

        $campiByTypeProgram = array();
        $modalitiesByCampi  = array();

        foreach ($filterCombos as $combo) {
          $typeProgramId = (string) $combo->TypeProgramCategoryId;
          $campiPoloId   = (string) $combo->CampiPoloId;
          $modalityId    = (string) $combo->ModalityCategoryId;

          if ($typeProgramId !== '' && $campiPoloId !== '') {
            if (! isset($campiByTypeProgram[$typeProgramId])) {
              $campiByTypeProgram[$typeProgramId] = array();
            }
            if (! in_array($campiPoloId, $campiByTypeProgram[$typeProgramId], true)) {
              $campiByTypeProgram[$typeProgramId][] = $campiPoloId;
            }
          }

          if ($campiPoloId !== '' && $modalityId !== '') {
            if (! isset($modalitiesByCampi[$campiPoloId])) {
              $modalitiesByCampi[$campiPoloId] = array();
            }
            if (! in_array($modalityId, $modalitiesByCampi[$campiPoloId], true)) {
              $modalitiesByCampi[$campiPoloId][] = $modalityId;
            }
          }
        }
        ?>

        <div class="courses__filter courses__filter--search">
          <div class="filter__input filter__input--search">
            <input type="text" id="courses-search" placeholder="Buscando o curso que deseja" />
            <div class="filter__button filter__button--search active"></div>
            <div class="filter__button filter__button--clear"></div>
          </div>
        </div>

        <div class="courses__filter">
          <p class="filter__text">Tipo de programa</p>

          <div class="filter__input">
            <select name="type-program" class="filter__input__type-program">
              <option value="" class="mobile-only">Tipo de programa</option>
              <option value="" class="desktop-only">Qualquer</option>
              <?php
              $categoriesTypePrograms = $wpdb->get_results('SELECT DISTINCT TypeProgramCategoryId, TypeProgramCategory FROM ' . $wpdb->prefix . 'uva_courses_filter_cache');
              //echo 'SELECT DISTINCT TypeProgramCategoryId, TypeProgramCategory FROM ' . $wpdb->prefix . 'uva_courses_filter_cache';
              ?>
              <?php foreach ($categoriesTypePrograms as &$category) : ?>
                <option data-category-parent-id="9" data-category-id="<?php echo $category->TypeProgramCategoryId; ?>" value="<?php echo $category->TypeProgramCategoryId; ?>" class="dynamic">
                  <?php echo $category->TypeProgramCategory; ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="courses__filter">
          <p class="filter__text">Campi/Unidades</p>

          <div class="filter__input">
            <?php
            $campiPolos = $wpdb->get_results('SELECT DISTINCT CampiPoloId, CampiPolo FROM ' . $wpdb->prefix . 'uva_courses_filter_cache');
            //echo 'SELECT DISTINCT CampiPoloId, CampiPolo FROM ' . $wpdb->prefix . 'uva_courses_filter_cache';
            ?>
            <select name="campi-polo" class="filter__input__campi-polo">
              <option value="" class="mobile-only">Campi/Unidades</option>
              <option value="" class="desktop-only">Qualquer</option>
              <?php foreach ($campiPolos as &$campi) : ?>
                <option value="<?php echo $campi->CampiPoloId; ?>" class="dynamic"><?php echo $campi->CampiPolo; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="courses__filter">
          <p class="filter__text">Modalidade do curso</p>
          <?php
          $categoriesModalities = $wpdb->get_results('SELECT DISTINCT ModalityCategoryId, ModalityCategory FROM ' . $wpdb->prefix . 'uva_courses_filter_cache');
          ?>
          <div class="filter__input">
            <select name="modality" class="filter__input__modality">
              <option value="" class="mobile-only">Modalidade</option>
              <option value="" class="desktop-only">Qualquer</option>
              <?php foreach ($categoriesModalities as &$category) : ?>
                <option data-category-parent-id="15" data-category-id="<?php echo $category->ModalityCategoryId; ?>" value="<?php echo $category->ModalityCategoryId; ?>" class="dynamic">
                  <?php echo $category->ModalityCategory; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="courses__filter desktop-only">
          <p class="filter__text">Ordenar por</p>

          <div class="filter__input">
            <select class="filter__input__order">
              <option value="">Qualquer</option>
              <option value="alphabetic">Ordem Alfabética</option>
            </select>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="courses__list">
    <div class="courses__list__loader loader loader--hide"></div>
    <div class="list__grid">
    </div>

  </div>

  <script>
    window.uvaCoursesFilterDeps = {
      campiByTypeProgram: <?php echo wp_json_encode($campiByTypeProgram); ?>,
      modalitiesByCampi: <?php echo wp_json_encode($modalitiesByCampi); ?>
    };
  </script>

  <script>
    (function () {
      var deps = window.uvaCoursesFilterDeps || {};
      var campiByTypeProgram = deps.campiByTypeProgram || {};
      var modalitiesByCampi = deps.modalitiesByCampi || {};

      var typeProgramSelect = document.querySelector('.filter__input__type-program');
      var campiPoloSelect = document.querySelector('.filter__input__campi-polo');
      var modalitySelect = document.querySelector('.filter__input__modality');

      if (!typeProgramSelect || !campiPoloSelect || !modalitySelect) {
        return;
      }

      /**
       * Guarda o HTML original de cada option (para poder remontar os selects)
       * e a ordem original dos itens.
       */
      function snapshot(select) {
        var placeholders = [];
        var options = [];
        var map = {};

        Array.prototype.forEach.call(select.options, function (option) {
          if (option.value === '') {
            placeholders.push(option.outerHTML);
            return;
          }

          options.push({ id: option.value, html: option.outerHTML });
          map[option.value] = option.outerHTML;
        });

        return {
          select: select,
          placeholders: placeholders,
          options: options,
          map: map
        };
      }

      /**
       * Repopula o select. Se `ids` for null, mantém todas as opções originais.
       */
      function applyOptions(selectSnapshot, ids) {
        var select = selectSnapshot.select;
        var currentValue = select.value;
        var allowed = {};

        var html = selectSnapshot.placeholders.join('');

        if (ids === null) {
          selectSnapshot.options.forEach(function (item) {
            allowed[item.id] = true;
            html += item.html;
          });
        } else {
          ids.forEach(function (id) {
            id = String(id);
            if (selectSnapshot.map[id]) {
              allowed[id] = true;
            }
          });

          // Preserva a ordem original das opções
          selectSnapshot.options.forEach(function (item) {
            if (allowed[item.id]) {
              html += item.html;
            }
          });
        }

        select.innerHTML = html;
        select.value = allowed[currentValue] ? currentValue : '';

        return select.value !== currentValue;
      }

      var campiSnapshot = snapshot(campiPoloSelect);
      var modalitySnapshot = snapshot(modalitySelect);

      function refreshModalities() {
        var campiValue = campiPoloSelect.value;
        var ids = campiValue && modalitiesByCampi[campiValue] ? modalitiesByCampi[campiValue] : null;

        var changed = applyOptions(modalitySnapshot, ids);

        if (changed) {
          modalitySelect.dispatchEvent(new Event('change', { bubbles: true }));
        }
      }

      function refreshCampi() {
        var typeValue = typeProgramSelect.value;
        var ids = typeValue && campiByTypeProgram[typeValue] ? campiByTypeProgram[typeValue] : null;

        applyOptions(campiSnapshot, ids);
        refreshModalities();
      }

      typeProgramSelect.addEventListener('change', refreshCampi);
      campiPoloSelect.addEventListener('change', refreshModalities);

      // Estado inicial (ex.: filtros vindos da URL)
      refreshCampi();
    })();
  </script>

</section>