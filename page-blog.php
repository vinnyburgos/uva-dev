<?php get_header(); ?>
<?php // Template Name: Blog ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php
    $titlePage = get_field('titulo');
  ?>
  <main class="blog">
 <?php get_template_part('components/header', 'page', array('titleHeader' => $titlePage, 'color' => 'blue')); ?>
  <div class="blog-filters">
    <div class="blog-filters__container">
      <div class="blog-filters__filter input-container desktop-only">
        <label for="study-area">Área de estudo</label>
        <select name="study-area" id="study-area">
          <option class="desktop-only" value="">Todos os resultados</option>
          <option class="mobile-only" value="">Área de estudo</option>
          <?php
            $studyAreaCategoryId = get_category_by_slug('areas-de-estudo')->term_id;
            $categories = get_categories( array(
              'orderby' => 'name',
              'order'   => 'ASC',
              'parent' => $studyAreaCategoryId,
            ));
          ?>
          <?php foreach($categories as $category) : ?>
          <?php
              $categoryParentId = get_category($category->parent)->term_id;
            ?>
          <option value="<?php echo $category->term_id;?>">
            <?php echo $category->name;?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="blog-filters__filter input-container">
        <label for="show">Exibir</label>
        <select name="show" id="show">
          <option class="desktop-only" value="">Todos os resultados</option>
          <option class="mobile-only" value="">Exibir</option>
          <?php
            $showCategoryId = get_category_by_slug('exibir')->term_id;
            $categories = get_categories( array(
              'orderby' => 'name',
              'order'   => 'ASC',
              'parent' => $showCategoryId,
            ));
          ?>
          <?php foreach($categories as $category) : ?>
          <?php
            $categoryParentId = get_category($category->parent)->term_id;
          ?>
          <option value="<?php echo $category->term_id;?>">
            <?php echo $category->name;?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="blog-filters__filter input-container">
        <label for="order-by">Ordernar por</label>
        <select name="order-by" id="order-by">
          <option class="desktop-only" value="">Qualquer</option>
          <option class="mobile-only" value="">Ordernar por</option>
          <option value="recents">Recentes</option>
          <option value="relevants">Relevantes</option>
        </select>
      </div>
      <div class="blog-filters__filter input-container desktop-only">
        <label for="per-date">Por Data</label>
        <select name="per-date" id="per-date">
          <option class="desktop-only" value="">Em qualquer data</option>
          <option class="mobile-only" value="">Por data</option>
          <option value="latest-24hours">Nas últimas 24 horas</option>
          <option value="latest-week">Na última semana</option>
          <option value="latest-month">No último mês</option>
          <option value="latest-year">No último ano</option>
        </select>
      </div>
      <div class="blog-filters__filter blog-filters__filter--input-search input-container input-container--search">
        <input name="blog-search" id="blog-search" type="text" class="input-search" placeholder="Busque por um termo">
        <div class="input-container__button input-container__button--search input-container__button--search-active">
        </div>
        <div class="input-container__button input-container__button--clear input-container__button--clear">
        </div>
      </div>
    </div>
  </div>

  <section class="blog-post-featureds">
    <div class="blog-post-featureds__container">
      <div class="blog-post-featureds__main">
        <?php
          $argsLatestPost = array(
            'numberposts' => 1,
            'post_type' => 'postagens',
          );
          $latestPost = get_posts($argsLatestPost);
          $latestPostId = $latestPost[0]->ID;
        ?>
        <div class="blog-post-featureds__main__content">
          <h1 class="blog-post-featureds__main__title">
            <?php echo get_the_title($latestPostId); ?>
          </h1>
          <div class="blog-post-featureds__main__date-hour">
            <p class="blog-post-featureds__main__date">
              <?php echo get_the_date('d/m/Y', $latestPostId);?>
            </p>
            <span class="blog-post-featureds__main__separator">|</span>
            <p class="blog-post-featureds__main__hour">
              <?php
                $latestPostTime = get_the_time('G:i a', $latestPostId);
                echo $latestPostTime;
              ?>
            </p>
          </div>
          
          <p><?php the_field('resumo', $latestPostId); ?></p>
         
          <p class="blog-post-featureds__main__resume">
            <?php echo $latestPostResume; ?>
          </p>
          <?php
            $latestPostLink = get_permalink($latestPostId);
          ?>
          <a class="blog-post-featureds__main__link btn btn--white btn--white-transparent"
            href="<?php echo $latestPostLink;?>">Ver artigo completo</a>
        </div>
        <div class="blog-post-featureds__main__featured-photo">
          <?php
            $thumbnailDesktop = get_field('thumbnail_desktop', $latestPostId);
            $thumbnailDesktopUrl = $thumbnailDesktop['url'];
            $thumbnailDesktopAlt = $thumbnailDesktop['alt'];
          ?>
          <img src="<?php echo $thumbnailDesktopUrl; ?>" alt="<?php echo $thumbnailDesktopAlt;?>">
        </div>
      </div>
      <div class="blog-post-featureds__others">
        <div class="blog-post-featureds__others__tabs">
          <button id="most-accessed"
            class="blog-post-featureds__others__tab blog-post-featureds__others__tab--active">Mais Acessadas</button>
          <!-- <button id="related" class="blog-post-featureds__others__tab">Relacionados</button> -->
        </div>
        <div id="most-accessed"
          class="blog-post-featureds__others__tabcontent blog-post-featureds__others__tabcontent--active">
          <?php
            $argsMostViewedPosts = array(
              'meta_key' => 'wpb_post_views_count',
              'orderby' => 'meta_value_num',
              'numberposts' => 4,
              'post_type' => 'postagens',
              'date_query' => array(
                  'relation' => 'OR',
                  array('year' => date("Y"))
              ),
            );
            $mostViewedPosts = get_posts($argsMostViewedPosts);
          ?>
          <?php foreach($mostViewedPosts as $mostViewedPostItem) : ?>
          <?php
            $mostViewedPostId = $mostViewedPostItem->ID;
          ?>
          <div class="blog-post-featureds__others__card-notice">
            <?php
              $thumbnailMobileMostViewdPost = get_field('thumbnail_mobile', $mostViewedPostId);
              $thumbnailMobileMostViewdPostUrl = $thumbnailMobileMostViewdPost['url'];
              $thumbnailMobileMostViewdPostAlt = $thumbnailMobileMostViewdPost['alt'];
            ?>
            <img src="<?php echo $thumbnailMobileMostViewdPostUrl;?>"
              alt="<?php echo $thumbnailMobileMostViewdPostAlt;?>"
              class="blog-post-featureds__others__card-notice__image">
            <div class="blog-post-featureds__others__card-notice__content">
              <?php
                $titleMostViewdPost = get_the_title($mostViewedPostId);
              ?>
              <p class="blog-post-featureds__others__card-notice__resume">
                <?php echo $titleMostViewdPost;?>
              </p>
              <?php
                $linkMostViewdPost = get_permalink($mostViewedPostId);
              ?>
              <a class="blog-post-featureds__others__card-notice__link btn btn--blue btn--blue-transparent"
                href="<?php echo $linkMostViewdPost;?>">Ver
                artigo completo</a>
            </div>
          </div>
          <?php endforeach;?>
        </div>
        <!-- <div id="related" class="blog-post-featureds__others__tabcontent">
          <div class="blog-post-featureds__others__card-notice">
            <img src="<?php //  echo $pathToImages . 'blog-mock/mock-other-notice.png';?>" alt="Outra Notícia"
              class="blog-post-featureds__others__card-notice__image">
            <div class="blog-post-featureds__others__card-notice__content">
              <p class="blog-post-featureds__others__card-notice__resume">
                Entenda como o mapa mental para estudo pode ajudar na preparação para as provas
              </p>
              <a class="blog-post-featureds__others__card-notice__link btn btn--blue btn--blue-transparent" href="">Ver
                artigo completo</a>
            </div>
          </div>
          <div class="blog-post-featureds__others__card-notice">
            <img src="<?php // echo $pathToImages . 'blog-mock/mock-other-notice.png';?>" alt="Outra Notícia"
              class="blog-post-featureds__others__card-notice__image">
            <div class="blog-post-featureds__others__card-notice__content">
              <p class="blog-post-featureds__others__card-notice__resume">
                Entenda como o mapa mental para estudo pode ajudar na preparação para as provas
              </p>
              <a class="blog-post-featureds__others__card-notice__link btn btn--blue btn--blue-transparent" href="">Ver
                artigo completo</a>
            </div>
          </div>
          <div class="blog-post-featureds__others__card-notice">
            <img src="<?php // echo $pathToImages . 'blog-mock/mock-other-notice.png';?>" alt="Outra Notícia"
              class="blog-post-featureds__others__card-notice__image">
            <div class="blog-post-featureds__others__card-notice__content">
              <p class="blog-post-featureds__others__card-notice__resume">
                Entenda como o mapa mental para estudo pode ajudar na preparação para as provas
              </p>
              <a class="blog-post-featureds__others__card-notice__link btn btn--blue btn--blue-transparent" href="">Ver
                artigo completo</a>
            </div>
          </div>
          <div class="blog-post-featureds__others__card-notice">
            <img src="<?php  // echo $pathToImages . 'blog-mock/mock-other-notice.png';?>" alt="Outra Notícia"
              class="blog-post-featureds__others__card-notice__image">
            <div class="blog-post-featureds__others__card-notice__content">
              <p class="blog-post-featureds__others__card-notice__resume">
                Entenda como o mapa mental para estudo pode ajudar na preparação para as provas
              </p>
              <a class="blog-post-featureds__others__card-notice__link btn btn--blue btn--blue-transparent" href="">Ver
                artigo completo</a>
            </div>
          </div>
        </div> -->
      </div>
    </div>
  </section>
  <section class="blog-posts">
    <div class="blog-posts__container">
      <div class="blog-posts__posts">
        <div class="first-ajax-result-blog">
          <div class="blog-loader loader loader--hide"></div>
        </div>
      </div>
    </div>
  </section>
  <section class="blog-result">
    <div class="blog-result__loader loader loader--hide"></div>
    <div class="blog-result__grid"></div>
  </section>
  <section class="newsletter news--newsletter" data-fase="1" style="margin-top: 70px;margin-bottom: 80px">
    <div class="newsletter__wrapper">
      <div class="area-1">
        <p class="newsletter__title">Receba todo o conteúdo<br class="desktop-only" /> UVA<br class="mobile-only" /> em seu e-mail</p>
        <p class="newsletter__subtitle">Receba a programação completa da UVA, novidades, ofertas<br
            class="desktop-only" /> e informações exclusivas.</p>
      </div>

      <div class="area-2">
        <div class="newsletter__register">
          <input class="newsletter__input" type="text" placeholder="Nome" name="newsletter-name" />
          <input class="newsletter__input" type="email" placeholder="E-mail" name="newsletter-email" />

          <label for="newsletter-checkbox" class="newsletter__check">
            <input type="checkbox" id="newsletter-checkbox" />
            Eu concordo em receber comunicações da UVA
          </label>

          <button class="btn btn--pink newsletter__button">Quero ser avisado</button>
        </div>

        <p class="newsletter__success">
          <span>Obrigado por ser cadastrar na UVA</span>
          Agora você vai ficar mais perto da gente!
        </p>

        <!--<div class="newsletter__question">
          <p>Caso deseje, também podemos<br /> entrar em contato você!</p>
          <a href="#">Quero que entrem em contato comigo</a>
        </div>

        <div class="newsletter__contact">
          <p class="text">Caso deseje, também podemos<br class="mobile-only" /> entrar em contato você!</p>

          <form>
            <input class="newsletter__input" type="text" placeholder="Nome" name="nome" />
            <input class="newsletter__input" type="email" placeholder="E-mail" name="email" />
            <input class="newsletter__input" type="text" placeholder="Área de interesse" name="interesse" />
          </form>

          <button class="btn btn--pink">Quero que a UVA entre em contato</button>
        </div>-->
      </div>
    </div>
  </section>
  <section class="our-network our-network--no-blog mt-0">
    <div class="our-network__container">
      <div class="our-network__content-left">
        <header class="our-network__content-left__header">
          <h1 class="our-network__content-left__header__title title-section circle-title circle-title--yellow">
            Faça parte da nossa rede
          </h1>
          <div class="our-network__content-left__header__socials">
            <p class="our-network__content-left__header__socials__text">
              Fique por dentro de todas as novidades, campanhas e anúncios em
              nossas redes sociais.
            </p>
            <ul class="our-network__content-left__header__socials__list">
              <li class="our-network__content-left__header__socials__list__item">
                <a target="_blank" class="our-network__content-left__header__socials__list__link"
                  href="https://www.facebook.com/veigadealmeida">
                  <img class="our-network__content-left__header__socials__list__link__image"
                    src="<?php echo $pathToImages . 'facebook-icon-pink.svg'; ?>" alt="Facebook UVA">
                </a>
              </li>
              <li class="our-network__content-left__header__socials__list__item">
                <a target="_blank" class="our-network__content-left__header__socials__list__link"
                  href="https://vm.tiktok.com/ZM8Gqvj28/">
                  <img class="our-network__content-left__header__socials__list__link__image"
                    src="<?php echo $pathToImages . 'tiktok-icon-pink.svg'; ?>" alt="TikTok UVA">
                </a>
              </li>
              <li class="our-network__content-left__header__socials__list__item">
                <a target="_blank" class="our-network__content-left__header__socials__list__link"
                  href="https://www.youtube.com/user/UVAveigadealmeida">
                  <img class="our-network__content-left__header__socials__list__link__image"
                    src="<?php echo $pathToImages . 'youtube-icon-pink.svg'; ?>" alt="Youtube UVA">
                </a>
              </li>
              <li class="our-network__content-left__header__socials__list__item">
                <a target="_blank" class="our-network__content-left__header__socials__list__link"
                  href="https://www.linkedin.com/edu/school?id=10734">
                  <img class="our-network__content-left__header__socials__list__link__image"
                    src="<?php echo $pathToImages . 'linkedin-icon-pink.svg'; ?>" alt="Linkedin UVA">
                </a>
              </li>
              <li class="our-network__content-left__header__socials__list__item">
                <a target="_blank" class="our-network__content-left__header__socials__list__link"
                  href="https://www.instagram.com/uva_oficial/">
                  <img class="our-network__content-left__header__socials__list__link__image"
                    src="<?php echo $pathToImages . 'instagram-icon-pink.svg'; ?>" alt="Instagram UVA">
                </a>
              </li>
            </ul>
          </div>
        </header>
        <div class="our-network__content-left__instagram">
          <?php echo do_shortcode('[instagram-feed]');?>
        </div>
      </div>
    </div>
  </section>

  <?php
    $relatedEvents = get_field('eventos_relacionados');
  ?>
  <?php get_template_part('events', 'cta', array('relatedEvents' => $relatedEvents));?>
</main>
<?php include 'modais.php'; ?>


<?php get_footer(); ?>