<?php
  $blogData = $args['blogData'];
?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<div class="blog-posts__posts__container">
  <?php foreach($blogData as $blogItem) : ?>
  <div class="blog-posts__card-post">
    <?php
      $blogItemId = $blogItem->ID;
      $thumbnailMobile = get_field('thumbnail_mobile', $blogItemId);
      $thumbnailMobileUrl = $thumbnailMobile['url'];
      $thumbnailMobileAlt = $thumbnailMobile['alt'];
      $blogLink = get_permalink($blogItemId);
    ?>

    <!-- Envolver imagem e título dentro da mesma tag <a> -->
    <a href="<?php echo $blogLink;?>" class="blog-posts__card-post__link">
      <?php if($thumbnailMobile) : ?>
        <img src="<?php echo $thumbnailMobileUrl;?>" alt="<?php echo $thumbnailMobileAlt;?>" class="blog-posts__card-post__image">
      <?php else : ?>
        <img src="https://hsite.uva.br/wp-content/uploads/2021/07/uva_placeholder_artigo.png" alt="<?php echo $thumbnailMobileAlt;?>" class="blog-posts__card-post__image">
      <?php endif; ?>

      <div class="blog-posts__card-post__content">
        <p class="blog-posts__card-post__date">
          <?php echo get_the_date('d/m/Y', $blogItemId); ?>
        </p>
        <h2 class="blog-posts__card-post__title">
          <?php echo get_the_title($blogItemId); ?>
        </h2>
        <style>
            .blog-posts__card-post__title{
               display: -webkit-box;
               -webkit-box-orient: vertical;
               -webkit-line-clamp: 2;
                overflow: hidden;
            }
          </style>
        <!--<p class="blog-posts__card-post__resume">
          <?php echo substr(get_field('resumo', $blogItemId), 0, 127) . '...'; ?>
        </p>-->
      </div>
    </a>

    <!-- Botão "Ver artigo completo" separado -->
    <a href="<?php echo $blogLink;?>" class="blog-posts__card-post__link btn btn--blue btn--blue-transparent">
      Ver artigo completo
    </a>
  </div>
  <?php endforeach; ?>
</div>