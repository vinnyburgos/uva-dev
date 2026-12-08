<div class="partner-companies">
  <?php
  $args = array(
      'post_type' => 'empresas-parceiras',
      'order' => 'ASC'
  );

  $loop = new WP_Query($args);

  while ( $loop->have_posts() ) { $loop->the_post();

    $empresa_logo = get_field('empresa-parceira-logo');
    $empresa_texto = get_field('empresa-parceira-texto');
    $empresa_link = get_field('empresa-parceira-link');

  ?>

  <div class="partner-companies__item">
    <?php if($empresa_logo) { ?>
      <img src="<?php echo $empresa_logo['url'] ?>" alt="<?php echo $empresa_logo['alt'] ?>"/>
    <?php } ?>

    <div class="partner-companies__title"><?php the_title();?></div>

    <?php if($empresa_texto) { ?>
      <p class="partner-companies__paragraph"><?php echo strip_tags($empresa_texto); ?></p>
    <?php } ?>

    <?php if($empresa_link) { ?>
      <a href="<?php echo $empresa_link ?>" class="partner-companies__link" target="_blank">Conhecer</a>
    <?php } ?>
  </div>

  <?php } ?>
</div>
