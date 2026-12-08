<?php
  $groupBanner = get_field('banner');
  $titleBanner = $groupBanner['titulo'];
  $bannerImageDesktopUrl = $groupBanner['banner_desktop']['url'];
  $bannerImageDesktopAlt = $groupBanner['banner_desktop']['alt'];
  $bannerImageMobileUrl = $groupBanner['banner_mobile']['url'];
  $bannerImageMobileAlt = $groupBanner['banner_mobile']['alt'];
?>
<section class="banner banner--simple">
  <h1 class="banner__title">
    <?php echo $titleBanner; ?>
  </h1>

  <img class="banner__image desktop-only" src="<?php echo $bannerImageDesktopUrl; ?>" alt="<?php echo $bannerImageDesktopAlt; ?>"/>
  <img class="banner__image mobile-only" src="<?php echo $bannerImageMobileUrl; ?>" alt="<?php echo $bannerImageMobileAlt; ?>"/>
</section>

<?php
  $groupAdvise = get_field('aviso');
  $textAdvise = $groupAdvise['texto_atencao'];
?>
<section class="tile-advise desktop-only">
  <div class="tile-advise__wrapper">
    <p class="tile-advise__text">
      <?php echo $textAdvise; ?>
    </p>
  </div>
</section>

<?php
  $groupStructure = get_field('estrutura_biblioteca');
  $titleStructure = $groupStructure['titulo'];
  $descriptionStructure = $groupStructure['descricao'];
?>
<section class="library library--structure">
  <div class="library__wrapper">
    <h1 class="library__title">
      <?php echo $titleStructure; ?>
    </h1>

    <div class="library__content">
      <p class="library__description">
        <?php echo $descriptionStructure; ?>
      </p>

      <div class="library__depoiment">
        <?php include 'components/testimony.php';?>
      </div>
    </div>
  </div>
</section>

<?php
  $groupVirtual = get_field('biblioteca_virtual');
  $titleVirtual = $groupVirtual['titulo'];
  $descriptonVirtual = $groupVirtual['descricao'];
?>
<section class="library library--virtual">
  <div class="library__wrapper">
    <h2 class="library__title">
      <?php echo $titleVirtual; ?>
    </h2>

    <div class="library__content">
      <p class="library__description">
        <?php echo $descriptonVirtual; ?>
      </p>

      <div class="library__accordions">
        <?php include 'components/accordion-group.php';?>
      </div>
    </div>
  </div>
</section>

<?php
  $groupSetorial = get_field('biblioteca_setorial');
  $titleSetorial = $groupSetorial['titulo'];
  $listagemBiblioteca = $groupSetorial['listagem_de_biblioteca_setorial'];
  $count = 0;
?>
<section class="library library--campus">
  <div class="library__wrapper">
    <h2 class="library__title library__title--centered">
      <?php echo $titleSetorial; ?>
    </h2>

    <div class="library__content">
      <div class="flex-group">
        <div class="flex-group__content">
          <?php foreach($listagemBiblioteca as $item) : ?>
          <?php
            $imagemListagemUrl = $item['imagem']['url'];
            $imagemListagemAlt = $item['imagem']['alt'];
            $titleListagem = $item['titulo'];
            $descriptionListagem = $item['descricao'];
            $btnListagem = $item['botao'];
          ?>
            <div class="flex-group__item">
              <img class="flex-group__image" src="<?php echo $imagemListagemUrl?>" alt="<?php echo $imagemListagemUrl?>" />

              <div class="flex-group__text">
                <p class="flex-group__title">
                  <?php echo $titleListagem; ?>
                </p>

                <p class="flex-group__description">
                  <?php echo $descriptionListagem; ?>
                </p>

                <a class="flex-group__link" rel="modal:open" href="#modal-<?php echo $count++; ?>">
                  <?php echo $btnListagem; ?>
                </a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
  $groupModal = $groupSetorial['modal_bibliotecas'];
  $listagemModal = $groupModal['listagem_de_modal'];
  $count = 0;
?>
<?php foreach($listagemModal as $itemModal): ?>
  <?php
    $titleModal = $itemModal['titulo'];
    $imagemModalUrl = $itemModal['imagem_modal']['url'];
    $imagemModalAlt = $itemModal['imagem_modal']['alt'];
    $paragraphModalOperation = $itemModal['funcionamento'];
    $paragraphModalLocalization = $itemModal['localizacao'];
    $paragraphModalTelephone = $itemModal['telefones'];
    $paragraphModalEmail = $itemModal['email'];
    $paragraphModal = $itemModal['paragrafo'];
  ?>
  <div class="modal-library modal--library" id="modal-<?php echo $count++; ?>">
      <div class="box-modal">
        <div class="header-modal">
          <h1 class="header-modal__title">
            <?php echo $titleModal; ?>
          </h1>
          <a class="header-modal__close" rel="modal:close"></a>
        </div>

        <div class="wrapper-infos">
          <div class="wrapper-infos__flex">
            <img class="wrapper-infos__image" src="<?php echo $imagemModalUrl; ?>" alt="<?php echo $imagemModalAlt; ?>" />

            <div class="flex-infos">
              <p class="wrapper-infos__paragraph">
                <?php echo $paragraphModalOperation; ?>
                <!-- <b>Funcionamento:</b> segunda a sexta-feira, das 8h às 22h; sábado, das 8h às 17h. -->
              </p>

              <p class="wrapper-infos__paragraph">
                <?php echo $paragraphModalLocalization; ?>
                <!-- <b>Localização:</b> Rua Ibituruna, 108, Tijuca – Rio de Janeiro, RJ – CEP: 20.271-020 -->
              </p>

              <p class="wrapper-infos__paragraph">
                <?php echo $paragraphModalTelephone; ?>
                <!-- <b>Telefones:</b> (21) 2574-8845 / 2574-8892 /2574-8899. -->
              </p>

              <p class="wrapper-infos__paragraph">
                <?php echo $paragraphModalEmail; ?>
                <!-- <b>E-mail:</b> bibliotecatijuca@uva.br -->
              </p>
            </div>
          </div>

          <div class="wrapper-infos__description">
            <p class="wrapper-infos__paragraph">
              <?php echo $paragraphModal; ?>
            </p>
          </div>

          <div class="wrapper-infos__buttons">
            <a href="#" rel="modal:close" class="btn btn--back">Voltar</a>
            <!-- <a href="#" class="btn">Conheça o campus</a> -->
          </div>
        </div>
      </div>
  </div>
<?php endforeach; ?>

<?php include 'simulation-library.php';?>

<?php include 'components/cta-whatsapp.php';?>

<?php include 'more-library.php';?>