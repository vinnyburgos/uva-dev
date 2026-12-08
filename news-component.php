<section class="news-component">
  <h2>Notícias</h2>
  <div class="news-component--list">
    <?php
    $args = array(
        'post_type'      => 'lista-de-noticias',
        'posts_per_page' => 4,
        'meta_key' => 'noticia_possui_destaque',
        'meta_value' => 'destaque0',
    );
    $loop = new WP_Query($args);
    while ( $loop->have_posts() ) {
      $loop->the_post();
      ?>
    <div class="news-component--list__item">
      <img class="item__image" src="<?php the_field('noticia_imagem_destaque'); ?>" alt="Featured image" />
      <p class="date"><?php the_date( 'd/m/Y' ); ?></p>
      <h3 class="title"><?php the_title(); ?></h3>
      <a href="<?php the_permalink(); ?>">Ver notícia completa</a>
    </div>
    <?php } ?>
  </div>
  <a class="news-component--show-all btn--pink" href="<?php home_url(); ?>/noticias">Ver todas as notícias</a>
</section>