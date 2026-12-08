<?php
  $groupProjects = get_field('grupo_de_projetos');
  $listaProjects = $groupProjects['lista_de_projetos_metodologia'];
?>

<div class="maker-features">
  <div class="maker-features__wrapper">
    <div class="flex-group">
      <div class="flex-group__content">
        <?php foreach($listaProjects as $item) : ?>
          <?php
            $typeContent = $item['tipo_de_conteudo'];
            $imageProjectsUrl = $item['imagem']['url'];
            $imageProjectsAlt = $item['imagem']['alt'];
            $titleProjects = $item['titulo'];
            $textProjects = $item['texto'];
          ?>
          <?php if($typeContent === "texto_e_botao") { ?>
            <?php
              $textBtnProjects = $item['texto_do_botao'];
              $urlBtnProjects = $item['url_do_botao'];
            ?>
            <div class="flex-group__item">
              <img class="flex-group__image" src="<?php echo $imageProjectsUrl?>" alt="<?php echo $imageProjectsAlt; ?>" />

              <div class="flex-group__text">
                <?php if($titleProjects): ?>
                  <p class="flex-group__title">
                    <?php echo $titleProjects; ?>
                  </p>
                <?php endif; ?>


                <?php if($textProjects): ?>
                  <p class="flex-group__description">
                    <?php echo $textProjects; ?>
                  </p>
                <?php endif; ?>

                <?php if($textBtnProjects): ?>
                  <a class="flex-group__link" target="" href="<?php echo $urlBtnProjects; ?>">
                    <?php echo $textBtnProjects; ?>
                  </a>
                <?php endif; ?>
              </div>
            </div>

          <?php } elseif($typeContent === "texto") {?>
            <?php
              $subtitleProjects = $item['subtitulo'];
            ?>
            <div class="flex-group__item">
              <img class="flex-group__image" src="<?php echo $imageProjectsUrl?>" alt="<?php echo $imageProjectsAlt; ?>" />

              <div class="flex-group__text">
                <?php if($titleProjects): ?>
                  <p class="flex-group__title">
                    <?php echo $titleProjects; ?>
                  </p>
                <?php endif; ?>

                <p class="flex-group__subtitle">
                  <?php echo $subtitleProjects; ?>
                </p>

                <?php if($textProjects): ?>
                  <p class="flex-group__description">
                    <?php echo $textProjects; ?>
                  </p>
                <?php endif; ?>
              </div>
            </div>
          <?php } ?>
        <?php endforeach; ?>
      </div>
    </div>

    <?php
      $groupCreate = $groupProjects['criado_pelos_alunos'];
      $title = $groupCreate['titulo'];
      $listItem = $groupCreate['lista_dos_itens'];
    ?>

    <div class="maker-features__list">
      <?php if($listItem) : ?>
        <p class="list__title">
          <?php echo $title; ?>
        </p>

        <ul>
          <?php foreach($listItem as $item) : ?>
            <?php $textItem = $item['texto'];?>

            <li><?php echo $textItem; ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif;?>
    </div>
  </div>
</div>