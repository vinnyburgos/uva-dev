<?php
  $tag = get_term_by('slug', 'secao-formas-de-ingresso', 'post_tag');
  $fieldsEntryWays = get_field('formas_de_ingresso', $tag->term_id);
  $titleSection = '';
  $descriptionSection = '';
  $btnFields = '';
  $typeMedia = '';
  $imageDesktop = '';
  $imageMobile = '';
  $bannerVideoDesktop = '';
  $bannerVideoMobile = '';
  $phraseVideo = '';
  $linkVideo = '';
  $query = new WP_Query(
    array(
      "post_type" => "secoes-interna-curso",
      "tag" => "secao-hands-on"
    ));
  while ($query->have_posts()) : $query->the_post();
  $titleSection = get_field('hands_on')['titulo'];
  $descriptionSection = get_field('hands_on')['subtitulo'];
  $btnFields = get_field('hands_on')['link'];
  $typeMedia = get_field('hands_on')['tipo_de_midia'];
  $imageDesktop = get_field('hands_on')['imagem_desktop'];
  $imageMobile = get_field('hands_on')['imagem_mobile'];
  $bannerVideoDesktop = get_field('hands_on')['capa_do_video_desktop'];
  $bannerVideoMobile = get_field('hands_on')['capa_do_video_mobile'];
  $phraseVideo = get_field('hands_on')['frase_do_video'];
  $linkVideo = get_field('hands_on')['url_do_video'];
  endwhile;

  if ($isMestrado || $isDoutorado || $ispos) {
  
  }
  else {
  ?>
<div class="course-methodology">
  <h2 class="course-methodology__title"><?php echo $titleSection;?></h2>

  <div class="course-methodology__banner">
    <?php if($typeMedia === 'imagem') : ?>
    <div class="course-methodology__thumbnail">
      <picture overlay-linear>
        <source media="(min-width:900px)" srcset="<?php echo $imageDesktop['url']; ?>">
        <img src="<?php echo $imageMobile['url'];?>" alt="Metodologia Banner">
      </picture>
    </div>
    <?php endif;?>
    <?php if($typeMedia === 'video') : ?>
    <div class="course-methodology__thumbnail">
      <picture overlay-linear>
        <source media="(min-width:900px)" srcset="<?php echo $bannerVideoDesktop['url'];?>">
        <img src="<?php echo $bannerVideoMobile['url'];?>" alt="Metodologia Banner">
      </picture>
      <?php if($phraseVideo) : ?>
      <div class="course-methodology__play">
        <p><?php echo $phraseVideo;?></p>
      </div>
      <?php endif;?>
    </div>
    <?php endif;?>
  </div>

  <p class="course-methodology__text"><?php echo $descriptionSection;?></p>
  <?php if($btnFields) : ?>
  <a href="<?php echo $btnFields['url_do_link'];?>"
    class="course-methodology__link"><?php echo $btnFields['texto_do_link'];?></a>
  <?php endif; ?>
</div>
<div class="about-course__modal modal-video" data-video-modal="data-video-methodology">
  <div class="about-course__modal__header modal-video__header">
    <p class="about-course__modal__header__name"></p>
    <button type="button" class="about-course__modal__header__close modal-video__header__close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
  <div class="about-course__modal__body modal-video__body">
    <iframe class="about-course__modal__video modal-video__body__video" src="<?php echo $linkVideo;?>">
    </iframe>
  </div>
</div>
<?php
}

?>