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
<section class="banner banner--simple">
  <div class="banner__wrapper">
    <ul class="banner__breadcrumb">
      <!-- <li><a href="#">breadcrumbs</a></li> -->
    </ul>
    <h1 class="banner__title">
      <?php echo $titleBanner; ?>
    </h1>
  </div>

  <img class="banner__image desktop-only" src="<?php echo $imagemDesktopUrl; ?>" alt="<?php echo $imagemDesktopAlt; ?>" />
  <img class="banner__image mobile-only" src="<?php echo $imagemMobileUrl; ?>" alt="<?php echo $imagemMobileAlt; ?>" />
</section>

<?php
$groupContent = get_field("introducao");
$titleContent = $groupContent['titulo'];
$descriptionContent = $groupContent['descricao'];
$iframeDesktopUrl = $groupContent['url_iframe_desktop'];
$iframeMobileUrl = $groupContent['url_iframe_mobile'];
?>
<section class="health health--about">
  <div class="health__wrapper">
    <div class="health__content">
      <h2 class="health__title">
        <?php echo $titleContent; ?>
      </h2>
      <p class="health__description">
        <?php echo $descriptionContent; ?>
      </p>
    </div>
    <div class="health__maps">
      <iframe class="desktop-only" src="<?php echo $iframeDesktopUrl; ?>" width="420" height="360" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
      <iframe class="mobile-only" src="<?php echo $iframeMobileUrl; ?>" width="90%" height="360" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>
  </div>
</section>


<?php
$groupCampus = get_field("conteudo");
$titleCampus = $groupCampus['titulo_conteudo'];
$imageCampusDesktopUrl = $groupCampus['imagem_desktop']['url'];
$imageCampusDesktopAlt = $groupCampus['imagem_desktop']['alt'];
$imageCampusMobileUrl = $groupCampus['imagem_mobile']['url'];
$imageCampusMobileAlt = $groupCampus['imagem_mobile']['alt'];
$typeContent = $groupCampus['tipo_de_conteudo'];
?>
<section class="health health--campus">
  <div class="health__wrapper">
    <h2 class="health__title health__title--centered">
      <?php echo $titleCampus; ?>
    </h2>

    <div class="health__structure">
      <div class="video">
        <?php if ($typeContent === 'video') { ?>
          <?php
          $urlVideo = $groupCampus['url_do_video'];
          $textoVideo = $groupCampus['texto_do_video'];
          ?>
          <a class="" rel="modal:open" href="#modal--video-saude" overlay>
            <img class="tradition__video__thumbnail-video desktop-only"
              src="<?php echo $imageCampusDesktopUrl; ?>" alt="<?php echo $imageCampusDesktopAlt; ?>" />
            <img class="tradition__video__thumbnail-video mobile-only"
              src="<?php echo $imageCampusMobileUrl; ?>" alt="<?php echo $imageCampusMobileAlt; ?>" />
            <div class="play">
              <?php echo $textoVideo; ?>
              <!-- Conhecer o nosso centro de saúde -->
            </div>
          </a>

          <div class="modal-health modal--health" id="modal--video-saude">
            <div class="box-modal">
              <div class="header-modal">
                <h1 class="header-modal__title">Conhecer o nosso centro de saúde</h1>
                <a class="header-modal__close" rel="modal:close"></a>
              </div>

              <div class="modal-video__body">
                <iframe class="modal-video__body__video" src="<?php echo $urlVideo; ?>"></iframe>
                <!-- https://www.youtube.com/embed/5OrrP3sxOSk?autoplay=1?autoplay=1?autoplay=1?autoplay=1 -->
              </div>
            </div>
          </div>
        <?php } elseif ($typeContent === 'imagem') { ?>
          <img class="tradition__video__thumbnail-video desktop-only"
            src="<?php echo $imageCampusDesktopUrl; ?>" alt="<?php echo $imageCampusDesktopAlt; ?>" />
          <img class="tradition__video__thumbnail-video mobile-only"
            src="<?php echo $imageCampusMobileUrl; ?>" alt="<?php echo $imageCampusMobileAlt; ?>" />
        <?php } ?>
      </div>

      <?php
      $groupTestimonial = $groupCampus['testemunha'];
      $titleTestimonial = $groupTestimonial['texto_depoimento'];
      $nameTestimonial = $groupTestimonial['nome_testemunha'];
      $courseTestimonial = $groupTestimonial['descricao_testemunha'];
      ?>
      <div class="testimonial">
        <div class="wrapper-info">
          <h4 class="title">
            <?php echo $titleTestimonial; ?>
          </h4>
          <p class="name">
            <?php echo $nameTestimonial; ?>
          </p>
          <p class="description">
            <?php echo $courseTestimonial; ?>
          </p>
        </div>
      </div>

      <?php
      $imagemRightDesktopUrl = $groupCampus['imagem_principal']['url'];
      $imagemRightDesktopAlt = $groupCampus['imagem_principal']['alt'];
      ?>
      <div class="images">
        <img class="tradition__video__thumbnail-video desktop-only"
          src="<?php echo $imagemRightDesktopUrl; ?>" alt="<?php echo $imagemRightDesktopAlt; ?>" />
      </div>
    </div>

    <?php
    $groupCentro = $groupCampus["centro_saude"];
    $listCenter = $groupCentro["lista_centros"];
    $count = 0;

    ?>
    <div class="health__content">
      <div class="flex-group">
        <div class="flex-group__content">
          <?php foreach ($listCenter as $itemCenter) : ?>
            <?php
            $imagemCenterUrl = $itemCenter["imagem_centro"]["url"];
            $imagemCenterAlt = $itemCenter["imagem_centro"]["alt"];
            $titleCenter = $itemCenter["titulo_centro"];
            $descriptionCenter = $itemCenter["descricao_centro"];
            $textBtn = $itemCenter["texto_do_botao"];
            ?>
            <div class="flex-group__item">
              <img class="flex-group__image" src="<?php echo $imagemCenterUrl; ?>" alt="<?php echo $imagemCenterAlt; ?>" />

              <div class="flex-group__text">
                <p class="flex-group__title">
                  <?php echo $titleCenter; ?>
                </p>

                <p class="flex-group__description">
                  <?php echo $descriptionCenter ?>
                </p>

                <a class="flex-group__link" rel="modal:open" href="#modal--<?php echo $count++; ?>">
                  <?php echo $textBtn; ?>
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
$count = 0;
$groupModais = $groupCampus['modais_mais_informacoes'];
$listModal = $groupModais['lista_modais'];
?>
<?php foreach ($listModal as $itemModal) : ?>
  <?php
  $titleModal = $itemModal['titulo_modal'];
  $imageModalUrl = $itemModal['imagem_modal']['url'];
  $imageModalAlt = $itemModal['imagem_modal']['alt'];
  $descriptionModal = $itemModal['descricao_modal'];
  ?>
  <div class="modal-health modal--health" id="modal--<?php echo $count++; ?>">
    <div class="box-modal">
      <div class="header-modal">
        <h1 class="header-modal__title">
          <?php echo $titleModal; ?>
        </h1>
        <a class="header-modal__close" rel="modal:close"></a>
      </div>

      <div class="wrapper-infos">
        <div class="wrapper-infos">
          <img class="wrapper-infos__image" src="<?php echo $imageModalUrl; ?>" alt="<?php echo $imageModalAlt; ?>" />
        </div>

        <div class="wrapper-infos__description">
          <p class="wrapper-infos__paragraph">
            <?php echo $descriptionModal; ?>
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

<?php include 'cta-yellow.php'; ?>
<?php include 'more-library.php'; ?>


<style>
  .rll-youtube-player img {
    margin: 18px;
    left: 156px;
    max-width: 78%;
    width: 78%;
  }

  .rll-youtube-player .play {
    top: 23%;
    left: 65%;
    margin-top: 102px;

  }
</style>