<?php
  $fotosSectionPartnerships = get_field("galeria_partnerships");
  $descricaoSectionPartnerships = get_field("descricao_partnerships");
  
?>
<p style="text-align: center;"><?php the_field('texto_legal_medicina'); ?></p>
<section class="partnerships">
  <div class="partnerships__content">
    <h5 class="partnerships__content__title">Parcerias</h5>
    <div class="partnerships__content__wrapper">
      <div class="partnerships__content__description">
        <?php echo $descricaoSectionPartnerships ?>
      </div>
      <div class="partnerships__content__gallery">
        <?php
          $index = 0;
          if( $fotosSectionPartnerships ):
          for( $i = 0; $i < sizeof($fotosSectionPartnerships); $i++ ):
            $foto = $fotosSectionPartnerships[$i]['url'];
        ?>
          <img src="<?php echo $foto?>" alt="">
        <?php
          endfor;
          endif;
        ?>

      </div>
    </div>
  </div>
</section>