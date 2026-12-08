<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>

<?php
   $groupBanner = get_field('banner');
   $titleBanner = $groupBanner['titulo_banner'];
   $imagemDesktopUrl = $groupBanner['banner_desktop']['url'];
   $imagemDesktopAlt = $groupBanner['banner_desktop']['alt'];
   $imagemMobileUrl = $groupBanner['banner_mobile']['url'];
   $imagemMobileAlt = $groupBanner['banner_mobile']['alt'];
?>
<section class="template">
  <div class="banner">
    <h1 class="banner__title">
      <?php echo $titleBanner; ?>
    </h1>

    <img class="banner__image desktop-only" src="<?php echo $imagemDesktopUrl; ?>" alt="<?php echo $imagemDesktopAlt; ?>"/>
    <img class="banner__image mobile-only" src="<?php echo $imagemMobileUrl; ?>" alt="<?php echo $imagemMobileAlt; ?>"/>
  </div>

  <div class="template__content">
    <a href="javascript:history.back()" class="template__back">Voltar</a>

    <?php
      $groupContent = get_field("conteudo_pagina");
      $titleContent = $groupContent['titulo'];
      $subtitleContent = $groupContent['subtitulo'];
      $listaLinksContent = $groupContent['lista_links'];

    ?>
    <p class="template__title">
      <?php echo $titleContent ?>
    </p>

    <p class="template__subtitle">
      <?php echo $subtitleContent ?>
    </p>

    <?php foreach($listaLinksContent as $itemLink) : ?>
      <?php
        $linksTexto = $itemLink['texto_do_link'];
        $linksUrl = $itemLink['url_do_link'];
      ?>
      <a href="<?php echo $linksUrl; ?>" target="_blank" class="template__link">
        <?php echo $linksTexto; ?>
      </a>
    <?php endforeach; ?>
  </div>
</section>
