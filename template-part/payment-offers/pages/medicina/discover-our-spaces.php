<?php
  $fotosSectiondiscoverOurSpaces = get_field("galeria_discover-our-spaces");
?>
<section class="discover-our-spaces">
  <div class="discover-our-spaces__content">
    <h5 class="discover-our-spaces__content__title">Conheça nossos espaços</h5>
    <div class="discover-our-spaces__content__wrapper">
      <div class="discover-our-spaces__content__gallery">
        <?php
          $index = 0;
          if( $fotosSectiondiscoverOurSpaces ):
          for( $i = 0; $i < 7; $i++ ):
            $foto_url = $fotosSectiondiscoverOurSpaces[$i]['url'];
            $foto_title = $fotosSectiondiscoverOurSpaces[$i]['title'];
        ?>
          <div class="gallery-img gallery-img-<?php echo $i+1?>">
            <a href="#modal-gallery" rel="modal:open" onclick="$('.swiper-pagination-bullet:nth-child(<?php echo $i+1;?>)').click();">
              <img src="<?php echo $foto_url?>" alt="<?php echo $foto_title?>">
              <legend><?php echo $foto_title?></legend>
            </a>
          </div>
        <?php
          endfor;
          endif;
        ?>
      </div>
      <p class="vejamaisfotos">Veja mais fotos <a href="#modal-gallery" rel="modal:open">aqui</a>.</p>
    </div>
  </div>
</section>

<section class="modal-video sliders lightbox swiper swiper155" id="modal-gallery">
  <div class="modal-video__header">
    &nbsp;
    <a href="#modal-gallery" rel="modal:close" class="modal-video__header__close">
      <span aria-hidden="true">&times;</span>
    </a>
  </div>
  <div class="sliders__slide swiper-wrapper modal-video__body">
    <?php
      $index = 0;
      if( $fotosSectiondiscoverOurSpaces ):
      for( $i = 0; $i < count($fotosSectiondiscoverOurSpaces); $i++ ):
        $foto_url = $fotosSectiondiscoverOurSpaces[$i]['url'];
        $foto_title = $fotosSectiondiscoverOurSpaces[$i]['title'];
    ?>
      <style>
        :root {
        --bullet-img-<?php echo $i+1?>:url('<?php echo $foto_url?>');
        }
      </style>
      <div class="slide__item swiper-slide">
        <span style="background-image: var(--bullet-img-<?php echo $i+1?>);"></span>
        <img src="<?php echo $foto_url?>" alt="<?php echo $foto_title?>">
        <legend><?php echo $foto_title?></legend>
      </div>
    <?php
      endfor;
      endif;
    ?>
  </div>
  <div class="swiper-pagination155"></div>
</section>
<div class="points">
  <div class="left swiper-button-prev swiper-button-prev155"></div>
  <div class="right swiper-button-next swiper-button-next155"></div>
</div>
