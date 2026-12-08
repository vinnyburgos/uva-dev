<?php get_header(); ?>
<?php // Template Name: Single Blog 
?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php
$postData = get_post();
$postId = $postData->ID;
?>
<main>
  <section class="post-blog">
    <div class="post-blog__container">
      <header class="post-blog__header">
        <div class="post-blog__content">
          <?php
          $titlePost = get_the_title($postId);
          ?>
          <h1 class="post-blog__title">
            <?php echo $titlePost; ?>
          </h1>
          <ul class="post-blog__tags-list">
            <?php
            $tags = get_the_tags($postId);
            if ($tags) :
              foreach ($tags as $tag) : ?>
                <li class="post-blog__tags-item"><?php echo esc_html($tag->name); ?></li>
              <?php endforeach; ?>
            <?php endif;
            ?>
          </ul>
          <div class="post-blog__author-date">
            <?php
            $authorId = $postData->post_author;
            $authorName = get_the_author_meta('display_name', $authorId);
            ?>
            <span class="post-blog__author">Por <?php echo $authorName; ?></span>
            <span class="post-blog__separator">|</span>
            <?php
            $postDate = get_the_date('d/m/Y', $postId);
            ?>
            <span class="post-blog__date"><?php echo $postDate; ?></span>
          </div>
          <div class="post-blog__share">
            <p class="post-blog__share__text">Compartilhe</p>
            <?php
            $currentUrlPost = get_permalink();
            ?>
            <ul class="post-blog__share__social-list">
              <li class="post-blog__share__social-item">
                <a class="post-blog__share__social-link"
                  href="https://facebook.com/sharer/sharer.php?u=<?php echo urlencode(utf8_encode($currentUrlPost)); ?>"
                  target="_blank" rel="noopener" aria-label="Share on Facebook">
                  <img class="post-blog__share__social-icon"
                    src="<?php echo $pathToImages . 'single-blog-mock/facebook-icon.png'; ?>" alt="Facebook">
                </a>
              </li>
              <li class="post-blog__share__social-item">
                <a class="post-blog__share__social-link" href="">
                  <img class="post-blog__share__social-icon"
                    src="<?php echo $pathToImages . 'single-blog-mock/instagram-icon.png'; ?>" alt="Instagram">
                </a>
              </li>
              <li class="post-blog__share__social-item">
                <a class="post-blog__share__social-link"
                  href="https://twitter.com/intent/tweet/?text=<?php echo strtoupper(urlencode($titlePost)); ?>&amp;url=<?php echo urlencode(utf8_encode($currentUrlPost)); ?>"
                  target="_blank" rel="noopener" aria-label="Share on Twitter">
                  <img class="post-blog__share__social-icon"
                    src="<?php echo $pathToImages . 'single-blog-mock/twitter-icon.png'; ?>" alt="Twitter">
                </a>
              </li>
              <li class="post-blog__share__social-item">
                <a class="post-blog__share__social-link"
                  href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode(utf8_encode($currentUrlPost)); ?>&title=<?php echo strtoupper(urlencode($titlePost)); ?>&summary=<?php echo strtoupper(urlencode($titlePost)); ?>&source=<?php echo urlencode(utf8_encode($currentUrlPost)); ?>"
                  target="_blank" rel="noopener" aria-label="Share on LinkedIn">
                  <img class="post-blog__share__social-icon"
                    src="<?php echo $pathToImages . 'single-blog-mock/linkedin-icon.png'; ?>" alt="Linkedin">
                </a>
              </li>
            </ul>
          </div>
        </div>
        <div class="post-blog__featured-image">
          <?php
          $thumbnailDesktop = get_field('thumbnail_desktop', $postId);
          $thumbnailDesktopUrl = $thumbnailDesktop['url'];
          $thumbnailDesktopAlt = $thumbnailDesktop['alt'];
          $thumbnailMobile = get_field('thumbnail_mobile', $postId);
          $thumbnailMobileUrl = $thumbnailMobile['url'];
          $thumbnailMobileAlt = $thumbnailMobile['alt'];
          ?>
          <img width="650" height="434" class="desktop-only" src="<?php echo $thumbnailDesktopUrl; ?>" alt="<?php echo $thumbnailDesktopAlt; ?>">
          <img width="" height="" class="mobile-only" src="<?php echo $thumbnailMobileUrl; ?>" alt="<?php echo $thumbnailMobileAlt; ?>">
        </div>
      </header>
      <?php
      $postContent = get_field('conteudo', $postId);
      ?>
      <div class="post-blog__content post-blog__wisiwig">
        <?php echo $postContent; ?>
      </div>
    </div>
  </section>
  <div class="gallery">
    <?php
    $galleryImagesList = get_field('galeria', get_post()->ID);
    ?>
    <?php if ($galleryImagesList) : ?>
      <div class="news-item__gallery">
        <?php
        $numberOfSliders = count($galleryImagesList);
        ?>
        <div
          class="news-item__gallery__sliders <?php echo $numberOfSliders >= 5 ? 'news-item__gallery__sliders--fade' : '' ?> <?php echo wp_is_mobile() ? '' : 'swiper'; ?>">
          <ul class="news-item__gallery__sliders__list swiper-wrapper">
            <?php foreach ($galleryImagesList as $galleryImageItem) : ?>
              <li class=" news-item__gallery__sliders__item swiper-slide">
                <img src="<?php echo $galleryImageItem['url']; ?>" alt="<? echo $galleryImageItem['alt']; ?>"
                  class="news-item__gallery__sliders__image">
              </li>
            <?php endforeach; ?>
          </ul>
          <div class="news-item__gallery__sliders__button news-item__gallery__sliders__button__next swiper-button-next">
          </div>
          <div class="news-item__gallery__sliders__button news-item__gallery__sliders__button__prev swiper-button-prev">
          </div>
        </div>
      </div>
    <?php endif; ?>
    <a class="news-item--content__goback" href="javascript:history.go(-1)">Voltar para artigos</a>
  </div>

  <?php
  //$relatedArticles = get_field('artigos_relacionados', $postId);
  $relatedArticles = new WP_Query(array(
    'post_type' => 'postagens',
    'post_status' => array('publish'),
    'posts_per_page' => 4,
    'post__not_in' => [get_the_ID()],
    'orderby' => 'publish_date',
    'order' => 'DESC',
  ));
  ?>
  <?php if ($relatedArticles->have_posts()) : ?>
    <section class="more-articles">
      <div class="more-articles__container">
        <h3 class="more-articles__title">Mais Artigos</h3>
        <div class="more-articles__articles-container">
          <?php while ($relatedArticles->have_posts()) : ?>
            <?php
            $relatedArticles->the_post();
            $thumbnailMobile = get_field('thumbnail_mobile');
            $thumbnailMobileUrl = $thumbnailMobile['url'];
            $thumbnailMobileAlt = $thumbnailMobile['alt'];
            ?>
            <style>
              .more-articles__articles-container {
                 display: grid;
                 grid-template-columns: repeat(4, 1fr);
                 gap: 20px;
                }
                .card-post {
                  display: grid !important;
                  flex-direction: column;
                  background-color: #f2f2f2;
                   }

              .more-articles__container {
                  max-width: 1424px !important;
              }
                
              </style>
            <article class="more-articles__article card-post">
              <div class="card-post__image">
                <img src="<?php echo $thumbnailMobileUrl; ?>" alt="<?php echo $thumbnailMobileAlt; ?>"
                  class="more-articles__article__image card-post__image">
              </div>
              <div class="card-post__content">
                <?php
                $postDate = get_the_date('d/m/Y');
                ?>
                <p class="card-post__date">
                  <?php echo $postDate; ?>
                </p>
                <?php
                $titlePost = get_the_title();
                ?>
                <h2 class="card-post__title">
                  <?php echo $titlePost; ?>
                </h2>
                <?php
                $resumePost = get_field('resumo');
                ?>
                <p class="card-post__resume">
                  <?php echo substr($resumePost, 0, 127) . '...'; ?>
                </p>
                <?php
                $linkArticle = get_permalink();
                ?>
                <a href="<?php echo $linkArticle; ?>" class="card-post__link btn btn--blue btn--blue-transparent">
                  Ver artigo completo
                </a>
              </div>
            </article>
          <?php endwhile; ?>
        </div>
        <?php
        $blogPageData = get_page_by_path('blog');
        $blogPageUrl = get_permalink($blogPageData->ID);
        ?>
        <a href="<?php echo $blogPageUrl; ?>" class="more-articles__view-all-articles btn btn--pink">Ver todos os
          artigos</a>
      </div>
    </section>
  <?php endif; ?>
</main>
<?php include 'modais.php'; ?>
<?php get_footer(); ?>