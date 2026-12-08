<?php
  $tag = get_term_by('slug', 'secao-formas-de-ingresso', 'post_tag');
  $fieldsEntryWays = get_field('formas_de_ingresso', $tag->term_id);
  $titleSection = '';
  $descriptionSection = '';
  $btnFields = '';
  $galleryImages = '';
  $query = new WP_Query(
    array(
      "post_type" => "secoes-interna-curso",
      "tag" => "secao-intercambio"
    ));
  while ($query->have_posts()) : $query->the_post();
  $titleSection = get_field('campos_intercambio')['titulo'];
  $descriptionSection = get_field('campos_intercambio')['descricao'];
  $galleryImages = get_field('campos_intercambio')['galeria_de_imagens'];
  endwhile;
?>

<div class="course-exchange">
  <div class="course-exchange__wrapper">
    <?php if($titleSection) : ?>
    <h2 class="course-exchange__title"><?php echo $titleSection;?></h2>
    <?php endif;?>
    <div class="course-exchange__slider">
      <div class="swiper">
        <div class="swiper-wrapper">
          <?php foreach($galleryImages as $image) : ?>
          <div class="swiper-slide">
            <div class="course-exchange__image">
              <picture>
                <source media="(min-width:900px)" srcset="<?php echo $image['imagem']['url'];?>">
                <img src="<?php echo $image['imagem']['url'];?>" alt="Intercâmbio Imagem">
              </picture>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="swiper-button-next"></div>
    </div>

    <p class="course-exchange__text"><?php echo $descriptionSection;?></p>
  </div>
</div>