<?php
  $isMestrado = $args['isMestrado'];
  $isDoutorado = $args['isDoutorado'];
  $tag = get_term_by('slug', 'secao-formas-de-ingresso', 'post_tag');
  $fieldsEntryWays = get_field('formas_de_ingresso', $tag->term_id);
  $titleSection = '';
  $firstColumn = '';
  $secondColumn = '';
  $thirdColumn = '';
  $query = new WP_Query(
    array(
      "post_type" => "secoes-interna-curso",
      "tag" => "secao-formas-de-ingresso"
    ));
  while ($query->have_posts()) : $query->the_post();
  $titleSection = get_field('formas_de_ingresso')['titulo'];
  $firstColumn = get_field('formas_de_ingresso')['coluna_1'];
  $secondColumn = get_field('formas_de_ingresso')['coluna_2'];
  $thirdColumn = get_field('formas_de_ingresso')['coluna_3'];
  endwhile; 

  if ($isMestrado || $isDoutorado || $ispos) {
  
  }
  else {
  ?>
  
<div class="course-entry">
  <div class="course-entry__wrapper">
    <h2 class="course-entry__title"><?php echo $titleSection;?></h2>
    <div class="course-entry__items">
      <?php if($firstColumn && !$isMestrado && !$isDoutorado) :?>
      <div class="course-entry__item course-entry__item--simulation">
        <h3 class="item__title"><?php echo $firstColumn['titulo'];?></h3>
        <p class="item__text"><?php echo $firstColumn['descricao'];?></p>

        <a href="<?php echo $firstColumn['botao']['link_do_botao'];?>" target="_blank"
          class="item__button btn btn--pink"><?php echo $firstColumn['botao']['titulo_do_botao'];?></a>
      </div>
      <?php endif;?>
      <div class="course-entry__column">
        <?php if($secondColumn) :?>
        <div class="course-entry__item course-entry__item--default">
          <h3 class="item__title"><?php echo $secondColumn['titulo'];?></h3>
          <p class="item__text"><?php echo $secondColumn['descricao'];?></p>
        </div>
        <?php endif;?>
        <div class="course-entry__item course-entry__item--financing">
          <?php if($thirdColumn) : ?>
          <h3 class="item__title"><?php echo $thirdColumn['titulo'];?></h3>
          <p class="item__text"><?php echo $thirdColumn['descricao'];?></p>
          <?php endif;?>
          <?php if($secondColumn) : ?>
          <a href="<?php echo $secondColumn['botao']['link_do_botao'];?>"
            class="item__button btn btn--pink"><?php echo $secondColumn['botao']['titulo_do_botao'];?></a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php
}

?>