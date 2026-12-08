<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Projetos UVA ?>
<?php
  $groupBanner = get_field('banner');
  $titleBanner = $groupBanner['titulo'];
  $bannerImageDesktopUrl = $groupBanner['banner_desktop']['url'];
  $bannerImageDesktopAlt = $groupBanner['banner_desktop']['alt'];
  $bannerImageMobileUrl = $groupBanner['banner_mobile']['url'];
  $bannerImageMobileAlt = $groupBanner['banner_mobile']['alt'];
?>
<section class="intro-banner">
  <h1 class="intro-banner__title">
    <?php echo $titleBanner; ?>
  </h1>
  <img class="intro-banner__image desktop-only" src="<?php echo $bannerImageDesktopUrl?>"
    alt="<?php echo $bannerImageDesktopAlt;?>" />
  <img class="intro-banner__image mobile-only" src="<?php echo $bannerImageMobileUrl;?>"
    alt="<?php echo $bannerImageMobileAlt;?>" />
</section>
<?php
  $groupProjectsUVA = get_field('sobre_projetos_uva');
  $titleProjectsUVA = $groupProjectsUVA['titulo'];
  $descriptionProjectsUVA = $groupProjectsUVA['descricao'];
?>
<section class="projects-uva-about">
  <div class="projects-uva-about__container">
    <h1 class="projects-uva-about__title">
      <?php echo $titleBanner;?>
    </h1>
    <p class="projects-uva-about__description">
      <?php echo $descriptionProjectsUVA; ?>
    </p>
  </div>
</section>
<?php
  $projectList = get_field('projetos');
?>
    
    
    
    
<?php
// echo utf8_encode('I SEMANA DE INTEGRAÇÃO ENSINO, PESQUISA, EXTENS�...');
?>
    
    
    
    
<section class="projects-uva">
  <div class="projects-uva__container">
    <div class="projects-uva__list">
      <?php $countModalVideo = 0;?>
      <?php if($projectList) : ?>
      <?php foreach($projectList as $projectItem) : ?>
      <?php
        $titleProject = $projectItem['titulo'];
        $typeContent = $projectItem['tipo_de_conteudo'];
        $descriptionProject = $projectItem['descricao'];
        $counter++;
      ?>
      <div class="projects-uva__item">
        <header class="projects-uva__header">
          <h2 class="projects-uva__title">
            <?php echo $titleProject; ?>
          </h2>
          <img class="projects-uva__arrow-down" src="<?php echo $pathToImages . 'projects-uva/arrow-down.svg';?>"
            alt="Seta para baixo">
        </header>
        <?php if($typeContent === 'text') : ?>
        <div class="projects-uva__content projects-uva__content--only-text">
          <p class="projects-uva__text">
            <?php echo $descriptionProject; ?>
          </p>
        </div>
        <?php endif; ?>
        <?php if($typeContent === 'image') : ?>
        <?php
          $imageProjectUrl = $projectItem['imagem']['url'];
          $imageProjectAlt = $projectItem['imagem']['alt'];
        ?>
        <div class="projects-uva__content projects-uva__content--media">
          <p class="projects-uva__text">
            <?php echo $descriptionProject; ?>
          </p>
          <img class="projects-uva__image" src="<?php echo $imageProjectUrl;?>" alt="<?php echo $imageProjectAlt;?>">
        </div>
        <?php endif; ?>
        <?php if($typeContent === 'video') : ?>
        <?php
          $thumbnailVideoProjectUrl = $projectItem['capa_do_video']['url'];
          $thumbnailVideoProjectAlt = $projectItem['capa_do_video']['alt'];
          $phraseCallToActionVideo = $projectItem['frase_do_video'];
        ?>
        <div class="projects-uva__content projects-uva__content--media">
          <p class="projects-uva__text">
            <?php echo $descriptionProject; ?>
          </p>
          <div overlay data-video-project="<?php echo $countModalVideo++;?>"
            class="projects-uva__media projects-uva__media--video">
            <img class="projects-uva__call-to-video__thumbnail"
              src="<?php echo $thumbnailVideoProjectUrl;?>" alt="<?php echo $thumbnailVideoProjectAlt;?>">
            <div class="projects-uva__call-to-video">
              <img src="<?php echo $pathToImages . 'projects-uva/play-icon.svg';?>" alt="Player Ícone">
              <span class="projects-uva__call-to-video__text"><?php echo $phraseCallToActionVideo;?></span>
            </div>
          </div>
        </div>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
      <?php endif;?>
    </div>
  </div>
</section>
<?php $count = 0; ?>
<?php if($projectList) : ?>
<?php foreach($projectList as $projectItem) : ?>
<?php
  $titleProject = $projectItem['titulo'];
  $typeContent = $projectItem['tipo_de_conteudo'];
  $urlVideo = $projectItem['url_do_video'];
?>
<?php if($typeContent === 'video') : ?>
<div class="projects-uva__video__modal modal-video" data-video-modal="data-video-project-<?php echo $count++;?>">
  <div class="projects-uva__video__modal__header modal-video__header">
    <p class="projects-uva__video__modal__header__name"></p>
    <button type="button" class="projects-uva__video__modal__header__close modal-video__header__close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
  <div class="projects-uva__video__modal__body modal-video__body">
    <iframe class="projects-uva__video__modal__video modal-video__body__video" src="<?php echo $urlVideo;?>">
    </iframe>
  </div>
</div>
<?php endif; ?>
<?php endforeach; ?>
<?php endif; ?>


  <?php get_template_part('events', 'cta', array('relatedEvents' => $relatedEvents));?>
  <?php
    $relatedNews = get_field('noticias_relacionadas', $currentPost->ID);
  ?>
  <?php get_template_part('components/news', 'cta', array('relatedNews' => $relatedNews));?>



<?php
  $listCourseSuggestions = get_field('sugestoes_de_curso');
?>

<?php get_template_part('template-part/projects-uva/projects-uva', 'course-suggestions', array('listCourse' => $listCourseSuggestions)); ?>


<?php get_footer(); ?>