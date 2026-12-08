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

  <?php
    $groupContent = get_field("conteudo_pagina");
    $titleContent = $groupContent['titulo'];
    $descriptionContent = $groupContent['descricao'];
    $listParagraphs = $groupContent['lista_paragrafos'];
    $textDoubles = $groupContent['texto_duvidas'];

  ?>
  <div class="template__content template__content--rematricula">
    <p class="template__title template__title--blue">
      <?php echo $titleContent; ?>
    </p>

      <?php echo $descriptionContent; ?>
      
      <?php foreach($listParagraphs as $paragraph) : ?>
        <?php
          $titleParagraph = $paragraph['titulo_paragrafo'];
          $textParagraph = $paragraph['texto_paragrafo'];
        ?>

        <h2 class="template__subtitle">
          <?php echo $titleParagraph; ?>
        </h2>

        <p class="template__paragraph">
          <?php echo $textParagraph; ?>
        </p>
      <?php endforeach; ?>

      <p class="template__paragrap">
        <?php echo $textDoubles; ?>
      </p>
  </div>
</section>