<?php
global $isTestEnvironment;
// $lyceymURL = $isTestEnvironment ? "https://ambiente-hep3.lyceum.com.br/processo-seletivo/cadastro" : "https://sis.lyceum.com.br/processo-seletivo/cadastro"
?>

<section class="registration">
  <div class="registration__wrapper">
    <h2 class="registration__title">Escolha o curso que combina com você.
      São diversas opções em formatos flexíveis</h2>

    <div class="registration__search">
      <div class="registration__input">
        <form>
          <input data-search-course="" type="text" placeholder="O que você vai estudar?" />
          <button></button>
        </form>
      </div>

      <p class="registration__text">Você pode encontrar seu curso através:</p>

      <div class="tabs" data-active-tab="field">
        <div class="tab">
          <input type="radio" name="registration-tab" id="tab-field" checked />
          <label for="tab-field">Área de<br class="mobile-only" /> estudo</label>
        </div>

        <div class="tab">
          <input type="radio" name="registration-tab" id="tab-type" />
          <label for="tab-type">Tipos de<br class="mobile-only" /> cursos</label>
        </div>

        <div class="tab">
          <input type="radio" name="registration-tab" id="tab-modality" />
          <label for="tab-modality">Modalidade</label>
        </div>
      </div>

      <div class="tab-content" data-tab-content="field">
        <div class="registration__courses">
          <?php
          $studyAreasCategoryId = get_category_by_slug('areas-de-estudo')->term_id;
          $argsSubCategoriesStudyAreas = array('child_of' => $studyAreasCategoryId);
          $subCategoriesStudyAreas = get_categories($argsSubCategoriesStudyAreas);
          ?>
          <?php foreach ($subCategoriesStudyAreas as $subCategorieStudyArea) : ?>
            <?php
            //print_r($subCategorieStudyArea);
            $categoryName = $subCategorieStudyArea->name;
            $numberCoursesCategory = $subCategorieStudyArea->count;
            $categoryId = $subCategorieStudyArea->term_id;
            $categoryParentStudyAreaId = get_category($subCategorieStudyArea->parent)->term_id;

            // Create a query for the category to determine the number of posts
            $cat_query = new WP_Query(
              array(
                'post_type' => 'cursos',
                'post_status' => 'publish',
                'posts_per_page' => -1,
                'meta_query' => array(
                  array(
                    'key'      => 'campos_do_curso_curso_ativo',
                    'value'    => '1'
                  )
                ),
                'cat' => $categoryId
              )
            );
            $count = $cat_query->found_posts;

            // Print each category with it's count as a list item
            //echo " --- ". $count;

            ?>
            <a data-category-parent-id="<?php echo $categoryParentStudyAreaId; ?>"
              data-filter-sub-category-id="<?php echo $categoryId; ?>" href="#" class="item">
              <p class="item__text"><?php echo $categoryName; ?></p>
              <p class="item__number">
                <?php echo $count; //echo $numberCoursesCategory;
                ?>
                cursos
              </p>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="tab-content" data-tab-content="type">
        <div class="registration__courses">
          <?php
          $typeProgramsCategoryId = get_category_by_slug('tipos-de-cursos')->term_id;
          $argsSubCategoriesTypePrograms = array('child_of' => $typeProgramsCategoryId);
          $subCategoriesTypePrograms = get_categories($argsSubCategoriesTypePrograms);
          ?>
          <?php foreach ($subCategoriesTypePrograms as $subCategorieTypeProgram) : ?>
            <?php
            $categoryName = $subCategorieTypeProgram->name;
            $numberCoursesCategory = $subCategorieTypeProgram->count;
            $categoryId = $subCategorieTypeProgram->term_id;
            $categoryParentTypeProgramId = get_category($subCategorieTypeProgram->parent)->term_id;

            // Create a query for the category to determine the number of posts
            $cat_query = new WP_Query(
              array(
                'post_type' => 'cursos',
                'posts_per_page' => -1,
                'meta_query' => array(
                  array(
                    'key'      => 'campos_do_curso_curso_ativo',
                    'value'    => '1'
                  )
                ),
                'cat' => $categoryId
              )
            );
            $count = $cat_query->found_posts;

            if ($categoryId != 13) {
            ?>
              <a data-category-parent-id="<?php echo $categoryParentTypeProgramId; ?>"
                data-filter-sub-category-id="<?php echo $categoryId; ?>" href="#" class="item">
                <p class="item__text"><?php echo $categoryName; ?></p>
                <p class="item__number"><?php echo $count; //echo $numberCoursesCategory;
                                        ?> cursos</p>
              </a>
          <?php }
          endforeach; ?>
        </div>
      </div>

      <div class="tab-content" data-tab-content="modality">
        <div class="registration__courses">
          <?php
          $modalitiesCategoryId = get_category_by_slug('modalidades')->term_id;
          $argsSubCategoriesModalities = array('child_of' => $modalitiesCategoryId);
          $argsSubCategoriesModalities = get_categories($argsSubCategoriesModalities);
          $titleSecaocampus = get_field('titulo_secao_campus');
          ?>
          <?php foreach ($argsSubCategoriesModalities as $subCategorieModality) : ?>
            <?php
            $categoryName = $subCategorieModality->name;
            $numberCoursesCategory = $subCategorieModality->count;
            $categoryId = $subCategorieModality->term_id;
            $categoryParentModalityId = get_category($subCategorieModality->parent)->term_id;

            // Create a query for the category to determine the number of posts
            $cat_query = new WP_Query(
              array(
                'post_type' => 'cursos',
                'posts_per_page' => -1,
                'meta_query' => array(
                  array(
                    'key'      => 'campos_do_curso_curso_ativo',
                    'value'    => '1'
                  )
                ),
                'cat' => $categoryId
              )
            );
            $count = $cat_query->found_posts;
            ?>

            <a data-category-parent-id="<?php echo $categoryParentModalityId; ?>"
              data-filter-sub-category-id="<?php echo $categoryId; ?>" href="#" class="item">
              <p class="item__text"><?php echo $categoryName; ?></p>
              <p class="item__number"><?php echo $count; //echo $numberCoursesCategory;
                                      ?> cursos</p>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="registration__doubt">
        <p class="doubt__title">AINDA EM DÚVIDA?</p>

        <div class="doubt__links">
          <a href="https://landinguva.com.br/teste-vocacional-uva/" target="_blank">Teste vocacional</a>
        </div>
      </div>
    </div>

    <div class="registration__form">
      <p class="form__title"></p>

      <div class="form__buttons">
        <button class="btn btn--pink" style="margin-bottom:20px;" type="button"><a href="https://www7.uva.br/inscricao/Home/IndexLab" style="color:#fff" id="btn-inscreva-se_home_registration" aria-label="Clique para se registrar em Graduação">Graduação</a></button>
        <button class="btn btn--pink" style="margin-bottom:20px;" type="button"><a href="https://uva.econrio.com.br/modulo/login/src/view/action/LoginIniciaAction.php " style="color:#fff" id="btn-inscreva-se_home_registration_med" aria-label="Clique para se registrar em Medicina">Medicina</a></button>
        <button class="btn btn--pink" style="margin-bottom:20px;" type="button"><a href="https://www.uva.br/pos-graduacao-e-mba/" style="color:#fff" id="btn-inscreva-se_home_registration_pos" aria-label="Clique para se registrar em Pós Graduação">Pós-graduação</a></button><br>
        <button class="btn btn--pink" style="margin-bottom:20px;">Mais informações dos programas<a href="#informacoes" rel="modal:open" aria-label="Clique para saber mais informações"></a></button>
      </div>
    </div>
  </div>
</section> 