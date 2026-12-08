<div class="internships-list">
  <div class="internships-list__tabs" data-active-tab="internships-list-0">
      <input type="radio" name="internships-list" id="internships-list-0" checked/>
      <label for="internships-list-0">Todos</label>

    <?php
      $studyAreasCategoryId = get_category_by_slug('areas-de-estudo')->term_id;
      $argsSubCategoriesStudyAreas = array('child_of' => $studyAreasCategoryId);
      $subCategoriesStudyAreas = get_categories($argsSubCategoriesStudyAreas);
      $counter = 1;
    ?>
    <?php foreach($subCategoriesStudyAreas as $subCategorieStudyArea) : ?>
      <?php
        $categoryName = $subCategorieStudyArea->name;
      ?>
      <input type="radio" name="internships-list" id="internships-list-<?php echo $counter; ?>" />
      <label for="internships-list-<?php echo $counter; ?>"><?php echo $categoryName; ?></label>

      <?php $counter++ ?>
    <?php endforeach; ?>
  </div>

  <!-- Todos -->
  <div class="internships-list__content" data-tab-content="internships-list-0">
    <?php
    $args = array(
        'post_type' => 'estagios',
        'order' => 'ASC'
    );

    $loop = new WP_Query($args);

    $counter_modal = 0;

    while ( $loop->have_posts() ) { $loop->the_post();

      $estagio_curso_array = get_field('estagio-curso');
      $estagio_curso = $estagio_curso_array[0];
      $estagio_empresa = get_field('estagio-empresa');
      $estagio_requisitos = get_field('estagio-requisitos');
      $estagio_atividades = get_field('estagio-atividades');
      $estagio_beneficios = get_field('estagio-beneficios');
      $estagio_horario = get_field('estagio-horario');
      $estagio_forma_de_contato = get_field('estagio-forma-de-contato');
    ?>
      <div class="internships-list__item">
        <?php if($estagio_curso) { ?>
          <p class="item__category"><?php echo $estagio_curso->post_title; ?></p>
        <?php } ?>

        <div class="item__title"><?php the_title();?></div>

        <?php if($estagio_empresa) { ?>
          <p class="item__paragraph">Empresa: <?php echo strip_tags($estagio_empresa); ?></p>
        <?php } ?>

        <?php if($estagio_requisitos) { ?>
          <p class="item__paragraph">
            <span>Requisitos</span>
            <?php echo strip_tags($estagio_requisitos); ?>
          </p>
        <?php } ?>

        <div class="item__bottom">
          <a href="#internship-<?php echo $counter_modal; ?>" rel="modal:open" class="item__link">Ver vaga completa</a>
          <p class="item__date">Data de publicação: <?php echo get_the_date('d/m/Y'); ?></p>
        </div>
      </div>

      <div id="internship-<?php echo $counter_modal; ?>" class="modal modal--internship">
        <div class="internships-list__item-opened">
          <?php if($estagio_curso) { ?>
            <p class="item__category"><?php echo $estagio_curso->post_title; ?></p>
          <?php } ?>

          <div class="item__header">
            <div class="item__title"><?php the_title();?></div>
            <p class="item__date">Data de publicação: <?php echo get_the_date('d/m/Y'); ?></p>
          </div>

          <?php if($estagio_empresa) { ?>
            <p class="item__company">Empresa: <?php echo strip_tags($estagio_empresa); ?></p>
          <?php } ?>

          <div class="item__infos">
            <?php if($estagio_requisitos) { ?>
              <p class="item__info">
                <span>Requisitos</span>
                <?php echo strip_tags($estagio_requisitos); ?>
              </p>
            <?php } ?>

            <?php if($estagio_atividades) { ?>
              <p class="item__info">
                <span>Atividades</span>

                <?php echo strip_tags($estagio_atividades, '<br>'); ?>
              </p>
            <?php } ?>

            <?php if($estagio_beneficios) { ?>
              <p class="item__info">
                <span>Benefícios</span>

                <?php echo strip_tags($estagio_beneficios, '<br>'); ?>
              </p>
            <?php } ?>

            <?php if($estagio_horario) { ?>
              <p class="item__info">
                <span>Horário</span>

                <?php echo strip_tags($estagio_horario, '<br>'); ?>
              </p>
            <?php } ?>
          </div>

          <?php if($estagio_forma_de_contato) { ?>
            <p class="item__bottom">
              <span>Forma de contato com e empresa:</span>
              <?php echo strip_tags($estagio_forma_de_contato); ?>
            </p>
          <?php } ?>

          <a href="#" rel="modal:close" class="item__close">Voltar</a>
        </div>
      </div>

      <?php $counter_modal++;?>
    <?php } ?>
  </div>

  <?php
    $allCategories = get_categories();

    function filterCategoryClippings($category) {
      $categoryClippings = get_category_by_slug('areas-de-estudo');
      $categoryClippingsId = $categoryClippings->term_id;
      return $category->category_parent === $categoryClippingsId;
    }

    $allChildrensClippings = array_filter($allCategories, "filterCategoryClippings");
    $counter = 1;
  ?>

  <?php foreach ( $allChildrensClippings as $category ) { ?>
    <div class="internships-list__content" data-tab-content="internships-list-<?php echo $counter; ?>">
    <?php
    $args = array(
        'post_type'      => 'estagios',
        'cat' => $category->term_id,
        'order' => 'ASC'
    );

    $loop = new WP_Query($args);

    while ( $loop->have_posts() ) { $loop->the_post(); ?>
    <?php
      $estagio_curso_array = get_field('estagio-curso');
      $estagio_curso = $estagio_curso_array[0];
      $estagio_empresa = get_field('estagio-empresa');
      $estagio_requisitos = get_field('estagio-requisitos');
      $estagio_atividades = get_field('estagio-atividades');
      $estagio_beneficios = get_field('estagio-beneficios');
      $estagio_horario = get_field('estagio-horario');
      $estagio_forma_de_contato = get_field('estagio-forma-de-contato');
    ?>
      <div class="internships-list__item">
        <?php if($estagio_curso) { ?>
          <p class="item__category"><?php echo $estagio_curso->post_title; ?></p>
        <?php } ?>

        <div class="item__title"><?php the_title();?></div>

        <?php if($estagio_empresa) { ?>
          <p class="item__paragraph">Empresa: <?php echo strip_tags($estagio_empresa); ?></p>
        <?php } ?>

        <?php if($estagio_requisitos) { ?>
          <p class="item__paragraph">
            <span>Requisitos</span>
            <?php echo strip_tags($estagio_requisitos); ?>
          </p>
        <?php } ?>

        <div class="item__bottom">
          <a href="#internship-<?php echo $counter_modal; ?>" rel="modal:open" class="item__link">Ver vaga completa</a>
          <p class="item__date">Data de publicação: <?php echo get_the_date('d/m/Y'); ?></p>
        </div>
      </div>

      <div id="internship-<?php echo $counter_modal; ?>" class="modal modal--internship">
        <div class="internships-list__item-opened">
          <?php if($estagio_curso) { ?>
            <p class="item__category"><?php echo $estagio_curso->post_title; ?></p>
          <?php } ?>

          <div class="item__header">
            <div class="item__title"><?php the_title();?></div>
            <p class="item__date">Data de publicação: <?php echo get_the_date('d/m/Y'); ?></p>
          </div>

          <?php if($estagio_empresa) { ?>
            <p class="item__company">Empresa: <?php echo strip_tags($estagio_empresa); ?></p>
          <?php } ?>

          <div class="item__infos">
            <?php if($estagio_requisitos) { ?>
              <p class="item__info">
                <span>Requisitos</span>
                <?php echo strip_tags($estagio_requisitos); ?>
              </p>
            <?php } ?>

            <?php if($estagio_atividades) { ?>
              <p class="item__info">
                <span>Atividades</span>

                <?php echo strip_tags($estagio_atividades, '<br>'); ?>
              </p>
            <?php } ?>

            <?php if($estagio_beneficios) { ?>
              <p class="item__info">
                <span>Benefícios</span>

                <?php echo strip_tags($estagio_beneficios, '<br>'); ?>
              </p>
            <?php } ?>

            <?php if($estagio_horario) { ?>
              <p class="item__info">
                <span>Horário</span>

                <?php echo strip_tags($estagio_horario, '<br>'); ?>
              </p>
            <?php } ?>
          </div>

          <?php if($estagio_forma_de_contato) { ?>
            <p class="item__bottom">
              <span>Forma de contato com e empresa:</span>
              <?php echo strip_tags($estagio_forma_de_contato); ?>
            </p>
          <?php } ?>

          <a href="#" rel="modal:close" class="item__close">Voltar</a>
        </div>
      </div>

      <?php $counter_modal++;?>
    <?php } ?>
    </div>

    <?php $counter++; ?>
  <?php } ?>
</div>
