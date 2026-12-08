<section class="news news--top">
  <div class="news__wrapper">
    <h1 class="news--top__title"><?php the_title(); ?></h1>
  </div>
</section>
<section class="news news--search">
  <div class="news__wrapper">
    <div class="news__filters">
      <div class="news__filter news__filter--search">
        <p class="filter__text">&nbsp;</p>
        <div class="filter__input filter__input--search">
          <input type="text" id="news-search" placeholder="Busque o termo que deseja" />
          <div class="input-container__button input-container__button--search input-container__button--search-active">
          </div>
          <div class=" input-container__button input-container__button--clear input-container__button--clear"></div>
        </div>
      </div>
      <div class="news__filter d-none">
        <p class="filter__text">Tema</p>
        <div class="filter__input">
          <select id="theme" name="theme" class="filter__input__type-program">
            <option value="" class="mobile-only">Tema</option>
            <option value="" class="desktop-only">Qualquer</option>
            <?php
              $idCategoryTheme = get_category_by_slug('tema')->cat_ID;
              $parentCatArgsTheme = array('hide_empty' => false, 'parent' => $idCategoryTheme);
              $childrensCategoriesTheme = get_terms('category', $parentCatArgsTheme);
            ?>
            <?php foreach($childrensCategoriesTheme as $childCategory) : ?>
            <?php
              $idCategory = $childCategory->term_id;
              $nameCategory = $childCategory->name;
            ?>
            <option value="<? echo $idCategory; ?>">
              <? echo $nameCategory; ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="news__filter d-none">
        <p class="filter__text">Campus</p>

        <div class="filter__input">
          <?php
                    $argsCampiPolo = array(
                        'post_type' => 'campi-polos',
                        'posts_per_page' => -1
                    );
                    $result = new WP_Query($argsCampiPolo);
                    ?>
          <select id="location" name="campi-polo" class="filter__input__campi-polo">
            <option value="" class="mobile-only">Campus</option>
            <option value="" class="desktop-only">Qualquer</option>
            <?php while ( $result->have_posts() ) : $result->the_post(); ?>
            <option value="<?php the_ID(); ?>"><?php the_title(); ?></option>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
          </select>
        </div>
      </div>

      <div class="news__filter d-none">
        <p class="filter__text">Formato</p>
        <?php
                    $categorieModalitiesId = get_category_by_slug('modalidades')->term_id;
                    $argsCategorieModalities = array('child_of' => $categorieModalitiesId);
                    $categoriesModalities = get_categories($argsCategorieModalities);
                ?>
        <div class="filter__input">
          <select name="modality" id="format" class="filter__input__modality">
            <option value="" class="mobile-only">Formato</option>
            <option value="" class="desktop-only">Qualquer</option>

            <?php
              $idCategoryFormat = get_category_by_slug('formato')->cat_ID;
              $parentCatArgsFormat = array('hide_empty' => false, 'parent' => $idCategoryFormat);
              $childrensCategoriesFormat = get_terms('category', $parentCatArgsFormat);
            ?>
            <?php foreach($childrensCategoriesFormat as $childCategory) : ?>
            <?php
              $idCategory = $childCategory->term_id;
              $nameCategory = $childCategory->name;
            ?>
            <option value="<? echo $idCategory; ?>">
              <? echo $nameCategory; ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
    </div>
  </div>
</section>
<div class="news__wrapper news__wrapper--no-padding">
  <section class="news news--banner">
    <?php
            $args = array(
                'post_type'      => 'lista-de-noticias',
                'posts_per_page' => 1,
                'meta_key' => 'noticia_possui_destaque',
                'meta_value' => 'destaque1',
            );
            $loop = new WP_Query($args);
            while ( $loop->have_posts() ) {
            $loop->the_post();
        ?>
    <div>
      <div class="item item--one" style="background-image: url('<?php the_field('noticia_imagem_destaque');?>')">
        <div class="overlay">
          <div class="container">
            <ul class="tags">
              <?php
              $tags = get_the_tags(get_post()->ID);
              if ( $tags ) :
                foreach ( $tags as $tag ) : ?>
              <li><?php echo esc_html( $tag->name ); ?></li>
              <?php endforeach; ?>
              <?php endif; ?>
            </ul>
            <h2><?php the_title(); ?></h2>
            <p><?php the_field('noticia_resumo'); ?></p>
            <a href="<?php the_permalink(); ?>">Ver noticia completa</a>
          </div>
        </div>
      </div>
    </div>
    <?php } ?>
    <div>
      <?php
            $args = array(
                'post_type'      => 'lista-de-noticias',
                'posts_per_page' => 1,
                'meta_key' => 'noticia_possui_destaque',
                'meta_value' => 'destaque2',
            );
            $loop = new WP_Query($args);
            while ( $loop->have_posts() ) {
            $loop->the_post();
        ?>
      <div class="item item--two">
        <div class="container">
          <div class="image"
            style="background: url('<?php the_field('noticia_imagem_destaque')?>') no-repeat center/cover;">
          </div>
          <div class="content">
            <h3><?php echo mb_strimwidth( get_the_title(), 0, 60, '...' ); ?></h3>
            <a href="<?php the_permalink();?>">Ver noticia completa</a>
          </div>
        </div>
      </div>
      <?php } ?>
      <?php
            $args = array(
                'post_type'      => 'lista-de-noticias',
                'posts_per_page' => 1,
                'meta_key' => 'noticia_possui_destaque',
                'meta_value' => 'destaque3',
            );
            $loop = new WP_Query($args);
            while ( $loop->have_posts() ) {
            $loop->the_post();
        ?>
      <div class="item item--three">
        <div class="container">
          <div class="image" style="background-image: url('<?php the_field('noticia_imagem_destaque');?>')">
          </div>
          <div class="content">
            <h3><?php echo mb_strimwidth( get_the_title(), 0, 60, '...' ); ?></h3>
            <a href="<?php the_permalink();?>">Ver noticia completa</a>
          </div>
        </div>
      </div>
      <?php } ?>
      <?php
            $args = array(
                'post_type'      => 'lista-de-noticias',
                'posts_per_page' => 1,
                'meta_key' => 'noticia_possui_destaque',
                'meta_value' => 'destaque4',
            );
            $loop = new WP_Query($args);
            while ( $loop->have_posts() ) {
            $loop->the_post();
        ?>
      <div class="item item--four">
        <div class="container">
          <div class="image" style="background-image: url('<?php the_field('noticia_imagem_destaque');?>')">
          </div>
          <div class="content">
            <h3><?php echo mb_strimwidth( get_the_title(), 0, 60, '...' ); ?></h3>
            <a href="<?php the_permalink();?>">Ver noticia completa</a>
          </div>
        </div>
      </div>
      <?php } ?>
    </div>
  </section>
  <!-- section class="news--twitter">
    <div class="details" style="background-image: url('<?php echo $pathToImages . 'twitter-icon.png'?>')">
      <h3>Siga a gente no nosso twitter</h3>
      <h4>@UVA_Veiga</h4>
    </div>
    <div class="tweets">
      <?php echo do_shortcode ("[custom-twitter-feeds]"); ?>
    </div -->
</div>

<section class="news-component more-news first-ajax">
  <div class="news__wrapper">
    <h2>Mais Notícias</h2>
    <div class="first-ajax-result news-component--list">
      <?php
            $args = array(
                'post_type'      => 'lista-de-noticias',
                'posts_per_page' => wp_is_mobile() ? 4 : 8,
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
    <!-- <a data-load-more="" class="news-component--show-all btn--pink">Ver todas as notícias</a> -->
  </div>
</section>

<div class="news-result">
  <div class="news-result__loader loader loader--hide"></div>

  <div class="news-result__grid">

  </div>
</div>

<section class="news-component more-news-list mobile-only">
  <div class="news__wrapper">
    <h2>Mais Notícias</h2>
    <div class="news-component--list">
      <?php
            $args = array(
                'post_type'      => 'lista-de-noticias',
                'posts_per_page' => 8,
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
    <a class="news-component--show-all btn--pink" href="<?php home_url(); ?>/noticias/">Ver todas as
      notícias</a>
  </div>
</section>
<div class="news__wrapper">
<?php
    $dataPageListNotices = get_page_by_path('noticias');
    $relatedEvents = get_field('eventos_relacionados', $dataPageListNotices->ID);
  ?>
  <?php get_template_part('events', 'cta', array('relatedEvents' => $relatedEvents));?>
  <?php include 'more-library.php';?>
</div>
