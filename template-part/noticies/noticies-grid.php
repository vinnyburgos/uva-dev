<?php
  $noticiesList = $args['noticiesData']
?>
<section class="news-component more-news">
  <div class="news__wrapper">
    <div class="news-component--list">
      <?php foreach($noticiesList as $newsItem) : ?>
      <?php
        $featuredImage = get_field('noticia_imagem_destaque', $newsItem->ID);
        $noticeTitle = $newsItem->post_title;
        $dateNotice = get_the_date('d/m/y', $newsItem->ID);
        $linkNotice = get_the_permalink($newsItem->ID);
      ?>
      <div class="news-component--list__item">
        <img class="item__image" src="<?php echo $featuredImage;?>" alt="<?php echo $noticeTitle;?>" />
        <p class="date"><?php echo $dateNotice;?></p>
        <h3 class="title"><?php echo $noticeTitle;?></h3>
        <a href="<?php echo $linkNotice;?>">Ver notícia completa</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>