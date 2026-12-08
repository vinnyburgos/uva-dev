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

    <?php $titlePage = get_field("titulo_pagina"); ?>
    <h1 class="template__title">
      <?php echo $titlePage; ?>
    </h1>

    <?php
      $groupAccessibility = get_field("acessibilidade_e_inclusao");
      $titleAccessibility = $groupAccessibility['titulo_acessibilidade'];
      $textAccessibility = $groupAccessibility['texto_acessibilidade'];
      $listInformationAccessibility = $groupAccessibility['lista_informacoes'];
      $btnTextoAccessibility = $groupAccessibility['texto_do_botao'];
      $btnUrlAccessibility = $groupAccessibility['url_do_botao'];
    ?>

    <h2 class="template__subtitle">
      <?php echo $titleAccessibility; ?>
    </h2>

    <p class="template__paragraph">
      <?php echo $textAccessibility; ?>
    </p>

    <?php foreach($listInformationAccessibility as $itemLista) :  ?>
      <?php 
        $subtitleAccessibility = $itemLista['subtitulo'];
        $textAccessibilityList = $itemLista['texto'];
      ?>
      <p class="template__paragraph template__paragraph--blue">
        <?php echo $subtitleAccessibility; ?>
      </p>

      <p class="template__paragraph">
        <?php echo $textAccessibilityList; ?>
      </p>
    <?php endforeach; ?>

    <a href="<?php echo $btnUrlAccessibility; ?>" target="_blank" class="template__link">
      <?php echo $btnTextoAccessibility; ?>
    </a>

    <?php
      $groupWho = get_field("quem_somos");
      $titleWho = $groupWho['titulo'];
      $listWho = $groupWho['lista_informacoes_quem_somos'];
    ?>

    <h2 class="template__subtitle template__subtitle--md">
      <?php echo $titleWho; ?>
    </h2>

    <?php foreach($listWho as $itemWhor) : ?>
      <?php
        $subtitleWho = $itemWhor['subtitulo'];
        $textoWho = $itemWhor['texto_descritivo'];
      ?>
      <p class="template__paragraph template__paragraph--blue">
        <?php echo $subtitleWho; ?>
      </p>

      <p class="template__paragraph">
        <?php echo $textoWho; ?>
      </p>
    <?php endforeach; ?>

    <?php
      $groupActions = get_field("acoes");
      $titleActions = $groupActions['titulo'];
      $subtitleActions = $groupActions['subtitulo'];
      $listActions = $groupActions['lista_episodios'];
    ?>
    <h2 class="template__subtitle template__subtitle--md">
      <?php echo $titleActions; ?>
    </h2>

    <p class="template__paragraph template__paragraph--blue">
      <?php echo $subtitleActions; ?>
    </p>

    <div class="template__gallery">
      <?php foreach($listActions as $itemActions) : ?>
      <?php
        $linkEpisode = $itemActions['url_do_video'];
        $imageEpisodeUrl = $itemActions['imagem_episodio']['url'];
        $imageEpisodeAlt = $itemActions['imagem_episodio']['alt'];
        $textEpisode = $itemActions['descricao_episodio'];
      ?>
      <a href="<?php echo $linkEpisode; ?>" target="_blank" class="gallery__item">
        <div class="gallery__thumbnail">
          <img src="<?php echo $imageEpisodeUrl; ?>" alt="<?php echo $imageEpisodeAlt; ?>"/>
        </div>

        <p class="template__paragraph">
          <?php echo $textEpisode; ?>
        </p>
      </a>
      <?php endforeach; ?>
    </div>

    <?php 
      $groupMedia = get_field("diversidade_midia");
      $titleMedia = $groupMedia['titulo_midia'];
      $listMedia = $groupMedia['lista_links_midia'];
      $descriptionMedia = $groupMedia['descricao_acordo'];
      $imageMediaUrl = $groupMedia['imagem_selo_acordo']['url'];
      $imageMediaAlt = $groupMedia['imagem_selo_acordo']['alt'];
    ?>    
    <h2 class="template__subtitle">
      <?php echo $titleMedia; ?>
    </h2>

    <?php foreach($listMedia as $itemMedia) : ?>
      <?php
        $textLinkMedia = $itemMedia['texto_do_link'];
        $urlLinkMedia = $itemMedia['url_do_link'];
      ?>
      <a href="<?php echo $urlLinkMedia; ?>" target="_blank" class="template__link template__link--simple"><?php echo $textLinkMedia; ?></a>
    <?php endforeach; ?>

    <p class="template__paragraph">
      <?php echo $descriptionMedia; ?>
    </p>

    <img src="<?php echo $imageMediaUrl; ?>" alt="<?php echo $imageMediaAlt; ?>"/>

    <?php
      $groupNucleo = get_field('nucleo_acessibilidade');
      $titleNucleo = $groupNucleo['titulo_nucleo'];
      $textNucleo = $groupNucleo['texto_nucleo'];
      $subtitleNucleo = $groupNucleo['subtitulo_nucleo_contato'];
      $descriptionNucleo = $groupNucleo['descricao_nucleo_contato'];
      $emailContato = $groupNucleo['emails_contato'];

    ?>

    <h2 class="template__subtitle">
      <?php echo $titleNucleo; ?>
    </h2>

    <p class="template__paragraph">
      <?php echo $textNucleo; ?>
    </p>

    <p class="template__paragraph template__paragraph--blue">
      <?php echo $subtitleNucleo; ?>
    </p>

    <p class="template__paragraph">
      <?php echo $descriptionNucleo; ?> 
      
      <br /><br />
    </p>

    <p class="template__paragraph">
      <?php echo $emailContato; ?>
    </p>

  </div>
</section>