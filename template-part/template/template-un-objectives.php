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
  $groupContent = get_field("conteudo");
  $titleContent = $groupContent['titulo'];
  $imagemDesktopContentUrl = $groupContent['imagem_desktop']['url'];
  $imagemDesktopContentAlt = $groupContent['imagem_desktop']['alt'];
  $imagemMobileContentUrl = $groupContent['imagem_mobile']['url'];
  $imagemMobileContentAlt = $groupContent['imagem_mobile']['alt'];
  $subtitle = $groupContent['subtitulo'];
  $listaOds = $groupContent['lista_odss'];

?>
  <div class="template__content">
    <a href="javascript:history.back()" class="template__back">Voltar</a>

    <p class="template__title">
      <?php echo $titleContent; ?>
    </p>

    <img class="full desktop-only" src="<?php echo $imagemDesktopContentUrl; ?>" alt="<?php echo $imagemDesktopContentAlt; ?>"/>

    <img class="full mobile-only" src="<?php echo $imagemMobileContentUrl; ?>" alt="<?php echo $imagemMobileContentAlt; ?>"/>

    <p class="template__subtitle">
      <?php echo $subtitle; ?>
    </p>

    <p class="template__paragraph">
      <?php foreach($listaOds as $item) : ?>
        <?php
          $descriptionContent = $item['descricao'];
        ?>
        <br />
        <?php echo $descriptionContent; ?>
      <?php endforeach; ?>
    </p>
  </div>
</section>
