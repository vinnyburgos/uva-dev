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
  $subtitleContent = $groupContent['subtitulo'];
  $imagemDisciplineDesktopUrl = $groupContent['imagem_disciplina_desktop']['url'];
  $imagemDisciplineDesktopAlt = $groupContent['imagem_disciplina_desktop']['alt'];
  $imagemDisciplineMobileUrl = $groupContent['imagem_disciplina_mobile']['url'];
  $imagemDisciplineMobileAlt = $groupContent['imagem_disciplina_mobile']['alt'];
  $descriptionContent = $groupContent['descricao'];
  $imagemTypeDisciplineUrl = $groupContent['imagem_tipos_de_disciplina']['url'];
  $imagemTypeDisciplineAlt = $groupContent['imagem_tipos_de_disciplina']['alt'];
?>
  <div class="template__content">
    <a href="javascript:history.back()" class="template__back">Voltar</a>

    <p class="template__title">
      <?php echo $titleContent; ?>
    </p>

    <p class="template__subtitle">
      <?php echo $subtitleContent; ?>
    </p>

    <img class="full desktop-only" src="<?php echo $imagemDisciplineDesktopUrl; ?>" alt="<?php echo $imagemDisciplineDesktopAlt; ?>"/>

    <img class="full mobile-only" src="<?php echo $imagemDisciplineMobileUrl; ?>" alt="<?php echo $imagemDisciplineMobileAlt; ?>"/>

    <p class="template__paragraph template__paragraph--link">
      <?php echo $descriptionContent; ?>
    </p>

    <img src="<?php echo $imagemTypeDisciplineUrl; ?>" alt="<?php echo $imagemTypeDisciplineAlt; ?>"/>
  </div>
</section>