<?php
 $groupIntro = get_field('introducao');
 $titleIntro = $groupIntro['titulo_introducao'];
 $descriptionIntro = $groupIntro['descricao_introducao'];
?>

<section class="about-intro">
  <div class="about-intro__wrapper">
    <div class="about-intro__content">
      <h1 class="about-intro__title">
        <?php echo $titleIntro; ?>
      </h1>
      <p class="about-intro__text">
        <?php echo $descriptionIntro; ?>
      </p>
    </div>

    <div class="about-intro__tags">
      <?php if( have_rows('conquistas') ): ?>
        <?php while( have_rows('conquistas') ): the_row();
            $conquestImage = get_sub_field('conquista_imagem')['url'];
          ?>
          <div class="about-intro__tag">
            <img src="<?php echo $conquestImage; ?>" alt="">
          </div>
        <?php endwhile;?>
      <?php endif;?>
    </div>
  </div>
</section>

