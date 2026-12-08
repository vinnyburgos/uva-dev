<?php
$typeProgramCategoryId = get_category_by_slug('tipos-de-cursos')->term_id;
$fieldsOfCourse = get_field('campos_do_curso');
$filterCategoryModalityId = $args['categoryModality'];
$filterCategoryModalitySlug = '';
$linkButtonAboutCourse = $fieldsOfCourse['link_do_botao_conhecer_o_curso'];

if ($filterCategoryModalityId) {
  $filterCategoryModalitySlug = get_the_category_by_ID($filterCategoryModalityId);
}

$courseId = get_the_ID();
$categoriesCourse = get_the_category();

// Lê campos do curso (ACF)
$fieldsOfCourse = get_field('campos_do_curso', $courseId);

// Link/texto vindos do ACF (para o botão do card)
$acfLinkButtonSubscription = isset($fieldsOfCourse['link_do_botao_inscricao'])
  ? trim((string) $fieldsOfCourse['link_do_botao_inscricao'])
  : '';

$acfTextButtonSubscription = isset($fieldsOfCourse['texto_do_botao_inscricao'])
  ? trim((string) $fieldsOfCourse['texto_do_botao_inscricao'])
  : '';

$hasCategoryPresential = !!array_filter($categoriesCourse, function ($objectModality) {
  return ($objectModality->name === 'Presencial');
});
$hasCategoryEAD = !!array_filter($categoriesCourse, function ($objectModality) {
  return ($objectModality->name === 'A Distância');
});
$hasCategorySemiPresential = !!array_filter($categoriesCourse, function ($objectModality) {
  return ($objectModality->name === 'Semipresencial');
});
$fieldsEad = get_field('campos_modalidade_ead');

// -----------------------------
// AJUSTE 1: definir aba alvo
// -----------------------------
$tab_target = '';
switch (trim($filterCategoryModalitySlug)) {
  case 'Presencial':
    $tab_target = 'presencial';
    break;
  case 'A Distância':
    $tab_target = 'ead';
    break;
  case 'Semipresencial':
    // semipresencial usa a mesma aba de Presencial
    $tab_target = 'presencial';
    break;
  default:
    $tab_target = '';
}

// Montar URL do botão "Conhecer curso"
$about_url = $linkButtonAboutCourse ? $linkButtonAboutCourse : get_permalink();
if (!empty($filterCategoryModalityId)) {
  // Adiciona o parâmetro ?cat=(id da modalidade selecionada)
  $about_url = add_query_arg('cat', $filterCategoryModalityId, $about_url);
}
?>

<?php
// Criação dos parâmetros para cada categoria
$graduacao = array(
  $isgraduacao => "Graduação"
);

$graduacao = array(
  $isposgraduacao => "Pós-graduação"
);

$graduacao = array(
  $isdoutorado => "Doutorado"
);

$graduacao = array(
  $ismestrado => "Mestrado"
);
?>

<?php
$linkButtonSubscription = "https://forms.gle/C9qYsv47v3SGteNq5";

foreach ($categoriesCourse as $category) :
  if ($category->category_parent === $typeProgramCategoryId) :
    if ($category->name === 'Graduação') :
      $background_color = '#004b78';
      if ((string)$courseId === '15953') :
        $linkButtonSubscription = "https://econ.rio.br/uva25-2";
      else :
        $linkButtonSubscription = "https://www7.uva.br/inscricao/Home/IndexLab?origem=UVA%20%7C%20Site%20%7C%20Listagem%20de%20Cursos";
      endif;
    elseif ($category->slug === 'pos-graduacao') :
      $background_color = '#e60073';
      $linkButtonSubscription = "https://www6.uva.br/inscricao-pos?button_id=listagem_de_cursos_site";
    elseif ($category->name === 'Doutorado') :
      $background_color = '#e60073';
      $linkButtonSubscription = "https://forms.gle/C9qYsv47v3SGteNq5";
    elseif ($category->name === 'Mestrado') :
      $background_color = '#e60073';
      $linkButtonSubscription = "https://forms.gle/C9qYsv47v3SGteNq5";
    endif;
  endif;
endforeach;

// Se o ACF estiver preenchido, ele manda (inclusive para Mestrado/Doutorado)
if ($acfLinkButtonSubscription !== '') {
  $linkButtonSubscription = $acfLinkButtonSubscription;
}
?>

<div class="list__course">
  <a href="<?php if ($linkButtonAboutCourse) {
              echo esc_url($linkButtonAboutCourse);
            } else {
              the_permalink();
            } ?>">
    <div class="course__header">
      <p class="course__label" style="background-color:#e60073 <?php echo esc_attr($background_color); ?> !important; border-bottom: 2px solid <?php echo esc_attr($background_color); ?> !important; color: #fff;">
        <?php foreach ($categoriesCourse as $category) : ?>
          <?php if ($category->category_parent === $typeProgramCategoryId) : ?>
            <?php
            if ($category->name === 'Pós-graduação') :
              $isMBA = get_field('mba');
              if ($isMBA) :
                echo 'MBA';
              endif;
              if (!$isMBA) :
                echo esc_html($category->name);
              endif;
            endif;
            ?>
            <?php if ($category->name !== 'Pós-graduação') : ?>
              <?php echo esc_html($category->name); ?>
            <?php endif; ?>
          <?php endif; ?>
        <?php endforeach; ?>
      </p>
      <p class="course__title"><?php str_replace("&nbsp;", "", the_title()); ?></p>
    </div>
  </a>

  <div class="status__content" style="margin-left: 15px;">
    <?php if ($hasCategoryPresential && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Presencial') : ?>
      <?php $fieldsPresential = get_field('campos_modalidade_presencial'); ?>
      <?php if ($fieldsPresential['inscricoes_abertas']) : ?>
        <p class="status__text status__text--open" style="margin-top: 20px; margin-bottom: 20px;"><?php echo $fieldsPresential['texto_de_apoio_inscricoes_abertas']; ?></p>
      <?php endif; ?>
    <?php endif; ?>

    <?php if (!$hasCategoryPresential && $hasCategoryEAD && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'A Distância') : ?>
      <?php $fieldsEad = get_field('campos_modalidade_ead'); ?>
      <?php if ($fieldsEad['inscricoes_abertas']) : ?>
        <p class="status__text status__text--open" style="margin-top: 20px; margin-bottom: 20px;"><?php echo $fieldsEad['texto_de_apoio_inscricoes_abertas']; ?></p>
      <?php endif; ?>
    <?php endif; ?>

    <?php if (!$hasCategoryPresential && !$hasCategoryEAD && $hasCategorySemiPresential && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Semipresencial') : ?>
      <?php $fieldsSemiPresential = get_field('campos_modalidade_semipresencial'); ?>
      <?php if ($fieldsSemiPresential['inscricoes_abertas']) : ?>
        <p class="status__text status__text--open" style="margin-top: 20px; margin-bottom: 20px;"><?php echo $fieldsSemiPresential['texto_de_apoio_inscricoes_abertas']; ?></p>
      <?php endif; ?>
    <?php endif; ?>

    <div class="course__buttons">
      <?php if ($linkButtonAboutCourse) : ?>
        <a href="<?php echo esc_url($about_url); ?>" class="aboutCourse course__button btn btn--blue">Conhecer curso</a>
      <?php endif; ?>

      <?php if (!$linkButtonAboutCourse && $category->name != 'Pós-graduação') : ?>
        <a href="<?php echo esc_url($about_url); ?>" class="aboutCourse course__button btn btn--blue">Conhecer curso</a>
      <?php endif; ?>

      <?php if ($linkButtonSubscription) : ?>
        <a href="<?php echo esc_url($linkButtonSubscription); ?>" target="_blank" class="course__button btn btn--pink">
          <?php echo esc_html($acfTextButtonSubscription !== '' ? $acfTextButtonSubscription : 'Inscreva-se'); ?>
        </a>
      <?php endif; ?>

      <?php if (!$linkButtonSubscription) : ?>
        <a href="#inscricao" rel="modal:open" class="course__button btn btn--pink">Inscreva-se</a>
      <?php endif; ?>
    </div>
  </div>

  <div class="course__padding">
    <?php if ($hasCategoryPresential && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Presencial') : ?>
      <?php $fieldsPresential = get_field('campos_modalidade_presencial'); ?>
      <?php if ($fieldsPresential['validador_de_destaque']) : ?>
        <div class="course__flag">
          <p><?php echo $fieldsPresential['validador_de_destaque']; ?></p>
        </div>
      <?php endif; ?>
    <?php endif; ?>

    <?php if (!$hasCategoryPresential && $hasCategoryEAD || $filterCategoryModalitySlug === 'A Distância') : ?>
      <?php $fieldsEad = get_field('campos_modalidade_ead'); ?>
      <?php if ($fieldsEad['validador_de_destaque']) : ?>
        <div class="course__flag">
          <p><?php echo $fieldsEad['validador_de_destaque']; ?></p>
        </div>
      <?php endif; ?>
    <?php endif; ?>

    <?php if (!$hasCategoryPresential && !$hasCategoryEAD && $hasCategorySemiPresential || $filterCategoryModalitySlug === 'Semipresencial') : ?>
      <?php $fieldsSemiPresential = get_field('campos_modalidade_semipresencial'); ?>
      <?php if ($fieldsSemiPresential['validador_de_destaque']) : ?>
        <div class="course__flag">
          <p><?php echo $fieldsSemiPresential['validador_de_destaque']; ?></p>
        </div>
      <?php endif; ?>
    <?php endif; ?>

    <div class="course__info course__info--description">
      <p class="info__text"><?php echo mb_strimwidth($fieldsOfCourse['descricao'], 0, 200, "..."); ?></p>
    </div>

    <div class="course-card-info">
      <div class="course__infos course__infos--1">
        <div class="course__info">
          <?php if ($hasCategoryPresential && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Presencial') : ?>
            <?php $fieldsPresential = get_field('campos_modalidade_presencial'); ?>
            <?php if ($fieldsPresential['proxima_turma']) : ?>
              <p class="info__title"><img src="https://graduacao.uva.br/dist/svg/site-cursos/Calendario.svg" alt="Imagem SVG" style="margin-right: 5px;">Próxima Turma</p>
              <p class="info__text"><?php echo $fieldsPresential['proxima_turma']; ?></p>
            <?php endif; ?>
          <?php endif; ?>

          <?php if (!$hasCategoryPresential && $hasCategoryEAD && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'A Distância') : ?>
            <?php $fieldsEad = get_field('campos_modalidade_ead'); ?>
            <?php if ($fieldsEad['proxima_turma']) : ?>
              <p class="info__title"><img src="https://graduacao.uva.br/dist/svg/site-cursos/Calendario.svg" alt="Imagem SVG" style="margin-right: 5px;">Próxima Turma</p>
              <p class="info__text"><?php echo $fieldsEad['proxima_turma']; ?></p>
            <?php endif; ?>
          <?php endif; ?>

          <?php if (!$hasCategoryPresential && !$hasCategoryEAD && $hasCategorySemiPresential && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Semipresencial') : ?>
            <?php $fieldsSemiPresential = get_field('campos_modalidade_semipresencial'); ?>
            <?php if ($fieldsSemiPresential['proxima_turma']) : ?>
              <p class="info__title"><img src="https://graduacao.uva.br/dist/svg/site-cursos/Calendario.svg" alt="Imagem SVG" style="margin-right: 5px;">Próxima Turma</p>
              <p class="info__text"><?php echo $fieldsSemiPresential['proxima_turma']; ?></p>
            <?php endif; ?>
          <?php endif; ?>
        </div>

        <div class="course__info course__info--modality">
          <p class="info__title"></p>
          <p class="info__text"><img src="https://graduacao.uva.br/dist/svg/site-cursos/Grupo%207.svg" alt="Imagem SVG" style="margin-top: 2px; margin-right: 5px;">
            <?php
            $categorieModalitiesId = get_category_by_slug('modalidades')->term_id;
            $modalidades_t = '';
            foreach ($categoriesCourse as $index => $category) :
              if ($category->category_parent === $categorieModalitiesId) :
                if (!isset($categoriesCourse[$index + 1])) {
                  $modalidades_t .= $category->name;
                } else {
                  $modalidades_t .= $category->name . ', ';
                }
              endif;
            endforeach;
            echo rtrim($modalidades_t, ', ');
            ?>
          </p>
        </div>
      </div>

      <div class="course__infos course__infos--2">
        <div class="course__info course__info--duration">
          <?php if ($hasCategoryPresential && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Presencial') : ?>
            <?php $fieldsPresential = get_field('campos_modalidade_presencial'); ?>
            <?php if ($fieldsPresential['duracao']) : ?>
              <p class="info__title"></p>
              <p class="info__text"><img src="https://graduacao.uva.br/dist/svg/site-cursos/Grupo%202.svg" alt="Imagem SVG" style="margin-right: 5px; margin-bottom: -6px; margin-top: 4px;"><?php echo $fieldsPresential['duracao']; ?></p>
            <?php endif; ?>
          <?php endif; ?>

          <?php if (!$hasCategoryPresential && $hasCategoryEAD && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'A Distância') : ?>
            <?php $fieldsEad = get_field('campos_modalidade_ead'); ?>
            <?php if ($fieldsEad['duracao']) : ?>
              <p class="info__text"><img src="https://graduacao.uva.br/dist/svg/site-cursos/Grupo%202.svg" alt="Imagem SVG" style="margin-right: 5px; margin-bottom: -4px; margin-top: 16px;"><?php echo $fieldsEad['duracao']; ?></p>
            <?php endif; ?>
          <?php endif; ?>

          <?php if (!$hasCategoryPresential && !$hasCategoryEAD && $hasCategorySemiPresential && !$filterCategoryModalitySlug || $filterCategoryModalitySlug === 'Semipresencial') : ?>
            <?php $fieldsSemiPresential = get_field('campos_modalidade_semipresencial'); ?>
            <?php if ($fieldsSemiPresential['duracao']) : ?>
              <p class="info__text"><img src="https://graduacao.uva.br/dist/svg/site-cursos/Grupo%202.svg" alt="Imagem SVG" style="margin-right: 5px; margin-bottom: -5px; margin-top: 5px;"><?php echo $fieldsSemiPresential['duracao']; ?></p>
            <?php endif; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="course_diferencial01">
    <?php $campos_do_curso = get_field('campos_do_curso');
    echo $campos_do_curso['diferencial_01']; ?>
  </div>
  <div class="course_diferencial02">
    <?php $campos_do_curso = get_field('campos_do_curso');
    echo $campos_do_curso['diferencial_02']; ?>
  </div>
  <div class="course__status"></div>
</div>

<style>
  .course_diferencial01 {
    margin-top: 10px;
    margin-left: 15px;
    color: #004B78;
  }

  .course_diferencial02 {
    margin-left: 15px;
    color: #004B78;
  }

  .courses__list .list__top {
    width: 100%;
  }

  .course__padding {
    padding-left: 10px;
    padding-right: 10px;
  }

  @media (min-width: 900px) {
    .courses__list .list__grid {
      padding: 0;
      width: 100%;
      flex-wrap: wrap;
      gap: 26px;
      display: flex;
      position: relative;
    }

    .courses__list .list__course {
      padding: 0 0 10px;
      display: block;
      width: calc(33% - 20px);
      border-radius: 10px;
    }

    .courses__list .list__course .course__title {
      font-size: 20px;
      line-height: normal;
    }

    @media (max-width: 800px) {
      .courses__list .list__course .course__label {
        padding: 7px 84px 5px;
        margin-left: -87px;
      }
    }

    .courses__list .list__course .course__label {
      font-size: 16px;
      line-height: normal;
      text-align: center;
      width: 110%;
      padding: 5px;
      background-color: #b4d200;
      color: #fff !important;
      border-top-right-radius: 10px;
      border-top-left-radius: 10px;
    }

    .courses__list .list__course .course__header {
      padding-right: 34px;
    }

    .courses__list .list__course .course__info .info__title {
      font-size: 18px;
      line-height: 16px;
      margin: 15px 73px 5px 0;
      font-weight: 500;
    }

    .courses__list .list__course .course__title {
      font-size: 22px;
      padding: 0 15px;
      margin-top: 15px;
    }

    .course__padding {
      padding-left: 15px;
      padding-right: 15px;
    }

    .courses__list .list__course .course__status {
      padding: 10px 15px;
    }

    a.aboutCourse.course__button.btn.btn--blue {
      background-color: transparent;
      color: #004b78;
      border: 2px solid #004b78;
      border-radius: 10px;
      text-transform: uppercase;
      font-weight: 500;
      padding: 0 29px;
    }

    a.aboutCourse.course__button.btn.btn--blue:hover {
      background-color: #004b78;
      color: #fff;
    }

    a.course__button.btn.btn--pink {
      background-color: #e60073;
      color: #fff;
      text-transform: uppercase;
      font-weight: 500;
      border: 2px solid #e60073;
      border-radius: 10px;
      padding: 0 40px;
    }

    a.course__button.btn.btn--pink:hover {
      background-color: transparent;
      color: #e60073;
    }

    .courses__list .list__course .course__button::after {
      display: none;
    }

    button.list__more.btn.btn--pink {
      padding: 15px 25px !important;
      background-color: #004b78;
    }

    .main-class-card {
      width: 405px !important;
      background-color: #f6f6f6 !important;
      border-radius: 10px !important;
      height: 475px !important;
    }

    .program-type-card {
      background-color: #004B78 !important;
      width: 100% !important;
      color: #fff !important;
      padding: 8px 0 !important;
      border-top-left-radius: 10px !important;
      border-top-right-radius: 10px !important;
    }

    .program-type-title {
      margin: 0 !important;
      text-align: center !important;
    }

    .inner-card-content {
      padding: 10px 15px !important;
      color: #515151 !important;
      font-size: 14px !important;
      height: 75% !important;
    }

    .course-card-title {
      color: #004B78 !important;
      font-size: 22px !important;
      font-weight: 600 !important;
    }

    .course-card-info {
      display: flex !important;
      flex-wrap: nowrap;
    }

    .course-card-info-details {
      display: flex !important;
    }

    .course-card-info-text {
      margin: 0 0 0 5px !important;
      margin-top: 3px !important;
    }

    .course-card-buttons {
      padding: 0 15px !important;
    }

    .course-card-button {
      background-color: transparent !important;
      color: #004b78 !important;
      border: 2px solid #004b78 !important;
      border-radius: 10px !important;
      text-transform: uppercase !important;
      font-weight: 500 !important;
      padding: 10px !important;
      width: 185px !important;
    }

    .course-card-button:hover {
      background-color: #004b78 !important;
      color: #fff !important;
    }

    .course-card-button-pink {
      background-color: #e60073 !important;
      color: #fff !important;
      text-transform: uppercase !important;
      font-weight: 500 !important;
      border: 2px solid #e60073 !important;
      border-radius: 10px !important;
      padding: 10px !important;
      width: 185px !important;
    }

    .course-card-button-pink:hover {
      background-color: transparent !important;
      color: #e60073 !important;
    }

    .courses__list .list__course {
      position: relative !important;
      padding-bottom: 85px;
    }

    .courses__list .list__course .course__status .status__content {
      display: block;
      margin-bottom: 100px !important;
    }

    .courses__list .list__course .course__buttons {
      position: absolute !important;
      width: 92% !important;
      bottom: 10px !important;
    }

    .courses__list .list__course .course__info .info__title {
      margin-right: 79px;
      margin-top: 10px;
    }

    .courses__list .list__course .course__info .info__text {
      margin-right: 1px;
    }
  }

  .cor-da-graduacao {
    background-color: #FF0000;
  }

  .cor-da-pos-graduacao {
    background-color: #00FF00;
  }

  .cor-do-doutorado {
    background-color: #0000FF;
  }

  .cor-do-mestrado {
    background-color: #FFFF00;
  }

  .courses__list .list__course .course__status .status__title {
    font-size: 16px !important;
  }
</style>

<!-- AJUSTE 2: ativa a aba na página do curso com base no ?tab= -->
<script>
  document.addEventListener('DOMContentLoaded', function() {
    try {
      var params = new URLSearchParams(window.location.search);
      var tab = (params.get('tab') || '').toLowerCase();

      // Também aceita hash #tab-presencial / #tab-ead
      var hash = (location.hash || '').replace('#', '').toLowerCase();
      if (!tab && (hash === 'tab-presencial' || hash === 'tab-ead')) {
        tab = hash.replace('tab-', '');
      }
      if (!tab) return;

      var labelMap = {
        'presencial': 'ENSINO PRESENCIAL',
        'ead': 'ENSINO À DISTÂNCIA UVA'
      };
      var targetLabel = labelMap[tab];
      if (!targetLabel) return;

      // 1) se existir botão com data-tab
      var btnByData = document.querySelector('[data-tab="' + tab + '"]');
      if (btnByData) {
        btnByData.click();
        return;
      }

      // 2) tenta localizar pelo título da aba (Elementor Tabs ou similar)
      var titles = document.querySelectorAll('.elementor-tab-title, [role="tab"]');
      for (var i = 0; i < titles.length; i++) {
        var t = (titles[i].textContent || '').replace(/\s+/g, ' ').trim().toUpperCase();
        if (t === targetLabel) {
          titles[i].click();
          setTimeout(function(el) {
            try {
              var y = el.getBoundingClientRect().top + window.pageYOffset - 120;
              window.scrollTo({
                top: y,
                behavior: 'smooth'
              });
            } catch (e) {}
          }.bind(null, titles[i]), 150);
          break;
        }
      }
    } catch (e) {}
  });
</script>