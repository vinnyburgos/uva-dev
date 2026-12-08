<?php
  $groupBanner = get_field("banner");
  $titleBanner = $groupBanner['titulo_banner'];
  $imageBannerDesktopUrl = $groupBanner['banner_desktop']['url'];
  $imageBannerDesktopAlt = $groupBanner['banner_desktop']['alt'];
  $imageBannerMobileUrl = $groupBanner['banner_mobile']['url'];
  $imageBannerMobileAlt = $groupBanner['banner_mobile']['alt'];
?>
<section class="banner banner--simple">
  <h1 class="banner__title">
    <?php echo $titleBanner; ?>
  </h1>

  <img class="banner__image desktop-only" src="<?php echo $imageBannerDesktopUrl; ?>" alt="<?php echo $imageBannerDesktopAlt; ?>"/>
  <img class="banner__image mobile-only" src="<?php echo $imageBannerMobileUrl; ?>" alt="<?php echo $imageBannerMobileAlt; ?>"/>
</section>


<?php
  $groupDescription = get_field("introducao");
  $titlePage = $groupDescription['titulo_introducao'];
  $descriptionPage = $groupDescription['descricao_introducao'];

  $groupEdital = $groupDescription['edital'];
  $title = $groupEdital['titulo'];
  $subtitle = $groupEdital['subtitulo'];
  $listItem = $groupEdital['lista_de_programas'];
?>

<section class="work-us">
  <div class="work-us__wrapper">
    <div class="work-us__description">
      <h2 class="work-us__title">
        <?php echo $titlePage; ?>
      </h2>

      <p class="work-us__paragraph">
        <?php echo $descriptionPage; ?>
      </p>
    </div>

    <div class="edital-work-us">
      <h2 class="edital-work-us__title">
        <?php echo $title; ?>
      </h2>

      <p class="edital-work-us__subtitle">
        <?php echo $subtitle; ?>
      </p>

      <ul class="list">
        <?php foreach($listItem as $item) : ?>
          <?php
            $btnText = $item['texto_do_botao'];
            $archive = $item['arquivo'];
            $archiveUrl = $archive['url'];
          ?>
          <li class="list__item">
            <a class="list__link" href="<?php echo $archiveUrl; ?>" target="_blank">
              <?php echo $btnText; ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>


<?php include 'more-work-us.php';?>
<?php include 'components/project-work-us.php';?>
<?php include 'doubts.php';?>

