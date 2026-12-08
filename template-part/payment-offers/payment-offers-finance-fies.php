<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php
    $groupBanner = get_field('banner');
    $titleBanner = $groupBanner['titulo_banner'];
    $imagemDesktopUrl = $groupBanner['banner_desktop']['url'];
    $imagemDesktopAlt = $groupBanner['banner_desktop']['alt'];
    $imagemMobileUrl = $groupBanner['banner_mobile']['url'];
    $imagemMobileAlt = $groupBanner['banner_mobile']['alt'];
    global $isTestEnvironment;
    $lyceymURL = $isTestEnvironment ? "https://homolog-uva-unijorge.lyceum.com.br/processo-seletivo/cadastro" : "https://sis.lyceum.com.br/processo-seletivo/cadastro";
?>
<section class="payment-offers-fies">
  <div class="banner banner--simple">
    <h1 class="banner__title">
      <?php echo $titleBanner; ?>
    </h1>

    <img class="banner__image desktop-only" src="<?php echo $imagemDesktopUrl; ?>" alt="<?php echo $imagemDesktopAlt; ?>"/>
    <img class="banner__image mobile-only" src="<?php echo $imagemMobileUrl; ?>" alt="<?php echo $imagemMobileAlt; ?>"/>
  </div>

  <div class="payment-offers-fies__body">
    <?php
      $titlePage = get_field("titulo_pagina");
      $descriptionPage = get_field("descricao_pagina");
      $link = get_field("link_saiba_mais");
    ?>
    <div>
      <h2 class="payment-offers-fies__title">
        <?php echo $titlePage; ?>
      </h2>

      <p class="payment-offers-fies__paragraph">
        <?php echo $descriptionPage; ?>
		  <br><br>
		  <a class="btn payment-offers-fies__btn-saiba" href="<?php echo $link ?>">
            Saiba mais
        </a>
      </p>
    </div>

  </div>

</section>

<!-- About section -->

<?php $pathToSrc = get_template_directory_uri() . '/dist/'; ?>

<?php
  $groupUniversity = get_field('sobre_a_universidade');
  $titleUniversity = $groupUniversity['titulo'];
  $descriptionUniversity = $groupUniversity['descricao'];
  $imageUrl = $groupUniversity['imagem_de_fundo']['url'];
  $imageAlt = $groupUniversity['imagem_de_fundo']['alt'];
  $texto = $groupUniversity['descricao'];
?>

<div class="university">
  <h2 class="university__title">
    <?php echo $titleUniversity; ?>
  </h2>

  <div class="university__banner">

    <div class="university__thumbnail university__thumbnail--image" overlay-linear>
      <img src="<?php echo $imageUrl?>" alt="<?php echo $imageAlt; ?>">
    </div>

  </div>

  <div class="university__content">
    <p class="university__text" style="display: none;">
      <span style="display: none;" class="university__more"></span>
    </p>
    <?php echo $descriptionUniversity; ?>
    <br>
    <a href="#cronograma" rel="modal:open" class="graduation__button btn btn--pink">Ver Cronograma</a>
  </div>
</div>


<!-- Accordeon -->
<?php
  $groupAccordion = get_field('lista_de_diferenciais');
  $titleAccordion = $groupAccordion['titulo'];
  $listItemAccordion = $groupAccordion['item_diferenciais'];

?>

<div class="about-accordion">
  <h2 class="about-accordion__title">
    <?php echo $titleAccordion; ?>
  </h2>

  <?php foreach($listItemAccordion as $item) : ?>
    <?php
      $titleItemAccordion = $item['titulo_diferencial'];
      $description = $item['descricao'];
      //$typeContent = $item['tipo_de_conteudo'];

      //$listagemProgramas = $item['listagem_de_programas'];

      //$btnAccordion = $item['botao_diferenciais'];
      //$btnAccordionUrl = $item['botao_diferenciais_url'];
    ?>
    <div class="about-accordion__item">
      <p class="item__header">
        <?php echo $titleItemAccordion; ?>
      </p>

      <div class="item__content">
        <p class="about-accordion__text">
          <?php echo $description; ?>
        </p>

        <?php if($listagemProgramas) : ?>
          <?php foreach($listagemProgramas as $lista) : ?>
            <?php if($typeContent === 'image') : ?>
              <?php
                $programs = $lista['programas_de_estagio'];
              ?>
              <div class="about-accordion__grid">
                <?php foreach($programs as $itemProgram) : ?>
                  <?php
                    $imageProgramsUrl = $itemProgram['imagem']['url'];
                    $imageProgramsAlt = $itemProgram['imagem']['alt'];
                    $titlePrograms = $itemProgram['titulo_do_programa'];
                    $descriptionPrograms = $itemProgram['descricao_do_programa'];
                    $btnPrograms = $itemProgram['botao_programas_estagio'];
                    $btnProgramsUrl = $itemProgram['botao_programas_estagio_url'];
                  ?>
                  <div class="grid__item">
                    <img class="grid__image" src="<?php echo $imageProgramsUrl; ?>" alt="<?php echo $imagePrograimageProgramsAltmsUrl; ?>">

                    <div class="grid__content">
                      <p class="grid__title">
                        <?php echo $titlePrograms; ?>
                        <!-- Fundação Mudes -->
                      </p>

                      <p class="about-accordion__text">
                        <?php echo $descriptionPrograms; ?>
                      </p>

                      <a href="<?php echo $btnProgramsUrl; ?>" target="_blank" class="about-accordion__link">
                        <?php echo $btnPrograms; ?>
                      </a>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <?php if($typeContent === 'titulo_texto') : ?>
              <?php
                $titleOtherPrograms = $lista['titulo_outros_programas'];
                $descriptionOtherPrograms = $lista['descricao_outros_programas'];
              ?>
              <p class="about-accordion__subtitle">
                <?php echo $titleOtherPrograms; ?>
              </p>

              <p class="about-accordion__text">
                <?php echo $descriptionOtherPrograms; ?>
              </p>
            <?php endif; ?>

            <?php if($typeContent === 'texto') : ?>
            <?php endif; ?>
          <?php endforeach; ?>
        <?php endif; ?>


        <?php if( $btnAccordionUrl && strpos($btnAccordionUrl, "maker") == false ) : ?>
          <a href="<?php echo $btnAccordionUrl; ?>" class="about-accordion__link">
            <?php echo $btnAccordion; ?>
            <!-- https://www.uva.br/programa-acolher-par-->
          </a>
        <?php endif; ?>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<!-- Passo a Passo -->
<?php
  $passos = get_field('passo_a_passo');
?>
<div class="finance__steps">
  <div class="finance__steps__wrapper">
    <div class="section-duvidas__title">
      <h2 class="title title--duvidas">
        Passo a passo aditamento FIES
      </h2>
    </div>
    <div class="finance__steps__content">
      <?php $index = 1; ?>
      <?php foreach($passos as $passo) : ?>
        <div class="finance__steps__content__item">
          <div class="finance__steps__content__item__header">
            <span class="finance__steps__content__item__number"><?php echo $index ?></span>
            <h5 class="finance__steps__content__item__title"><?php echo $passo['titulo'] ?></h5>
          </div>
          <p><?php echo $passo['texto'] ?></p>
        </div>
        <?php $index++ ?>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<div class="modal-video modal__cronograma" id="cronograma">
  <div class="modal-video__header">
    Cronograma
    <a href="#cronograma" rel="modal:close" class="modal-video__header__close">
      <span aria-hidden="true">&times;</span>
    </a>
  </div>
  <div class="modal-video__body">
    <?php
      $groupAccordion = get_field('cronograma');
      $listagemAccordion = $groupAccordion['antigo_fies'];
      $listagemAccordion2 = $groupAccordion['novo_fies'];
    ?>
    <h2 class="payment-offers-fies__title payment-offers-fies__title__modal">
      <?php
      $cronograma = get_field('cronograma');
      echo ($cronograma['antigo_fies'][0]['titulo_principal']);
      ?>
    </h2>
    
    <div class="accordion-group">
      <?php foreach($listagemAccordion as $item) : ?>
        <?php
          $titleAccordion = $item['titulo'];
          $descriptionAccordion = $item['descricao'];
        ?>
        <div class="accordion">
          <p class="accordion__title">
            <?php echo $titleAccordion; ?>
          </p>

          <div class="accordion__content">
            <p class="accordion__text">
              <?php echo $descriptionAccordion; ?>
            </p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <h2 class="payment-offers-fies__title payment-offers-fies__title__modal">
    <?php
      $cronograma = get_field('cronograma');
      echo ($cronograma['novo_fies'][0]['titulo_principal']);
      ?>
    </h2>
    <div class="accordion-group">
      <?php foreach($listagemAccordion2 as $item) : ?>
        <?php
          $titleAccordion = $item['titulo'];
          $descriptionAccordion = $item['descricao'];
        ?>
        <div class="accordion">
          <p class="accordion__title">
            <?php echo $titleAccordion; ?>
          </p>

          <div class="accordion__content">
            <p class="accordion__text">
              <?php echo $descriptionAccordion; ?>
            </p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>