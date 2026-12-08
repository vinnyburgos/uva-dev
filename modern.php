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
      "tag" => "secao-laboratorios"
    ));
  while ($query->have_posts()) : $query->the_post();
  $titleSection = get_field('campos_laboratorios')['titulo'];
  $descriptionSection = get_field('campos_laboratorios')['descricao'];
  $btnFields = get_field('campos_laboratorios')['botao'];
  $galleryImages = get_field('campos_laboratorios')['galeria_de_imagens'];
  endwhile;
?>
<div class="modern">
  <div class="modern__wrapper">
    <?php if($titleSection) : ?>
    <h2 class="modern__title"><?php echo $titleSection;?></h2>
    <?php endif;?>
    <?php if($galleryImages) : ?>
    <div class="modern__slide">
      <div class="swiper">
        <div class="swiper-wrapper">
          <?php foreach($galleryImages as $image) : ?>
          <div class="swiper-slide">
            <img src="<?php echo $image['imagem']['url'];?>" alt="Modernidade Imagem">
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="swiper-button-next"></div>
    </div>
    <?php endif; ?>
    <?php if($descriptionSection) : ?>
    <p class="modern__text"><?php echo $descriptionSection;?></p>
    <?php endif;?>
    <?php if($btnFields) : ?>
    <a href="<?php echo $btnFields['link_do_botao'];?>"
      class="modern__button"><?php echo $btnFields['texto_do_botao'];?></a>
    <?php endif;?>
  </div>
</div>