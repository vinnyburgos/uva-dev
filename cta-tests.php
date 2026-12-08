<?php
$parentAllFiedlsSectionDoubt = get_field('secao_ficou_em_duvidas');

//$link_primeiro_card = $parentAllFiedlsSectionDoubt['link_do_primeiro_card_'] = 'https://landinguva.com.br/teste-vocacional-uva/';
$link_primeiro_card = 'https://landinguva.com.br/teste-vocacional-uva/';
?>

<?php
$legalityText = get_field('texto_legal');
?>
<?php if($legalityText) : ?>
<p class="legality-text">*<?php echo $legalityText;?></p>
<?php endif;?>
<!--section data-no-course class="cta-tests cta-tests--no-course cta-tests--no-course--disable">

  <div class="cta-tests__texts">
    <h2 class="cta-tests__title">Não há cursos disponíveis para os filtros selecionados.</h2>
    <p class="cta-tests__subtitle"><-?php echo $parentAllFiedlsSectionDoubt['texto_descritivo_da_secao'];?></p>
  </div>

  <div class="cta-tests__boxes">
    <a href="<-?php echo $link_primeiro_card;?>" target="_blank" class="cta-tests__box">
      <p class="box__title"><-?php echo $parentAllFiedlsSectionDoubt['titulo_do_primeiro_card'];?></p>
      <p class="box__subtitle"><-?php echo $parentAllFiedlsSectionDoubt['texto_do_primeiro_card'];?></p>
    </a>

    <a href="<-?php echo $parentAllFiedlsSectionDoubt['link_do_segundo_card'];?>" target="_blank" class="cta-tests__box">
      <p class="box__title"><-?php echo $parentAllFiedlsSectionDoubt['titulo_do_segundo_card'];?></p>
      <p class="box__subtitle"><-?php echo $parentAllFiedlsSectionDoubt['texto_do_segundo_card'];?></p>
    </a>
  </div>
</section-->
<section class="cta-tests">
  <div class="cta-tests__texts">
    <h2 class="cta-tests__title"><?php echo $parentAllFiedlsSectionDoubt['titulo_da_secao'];?></h2>
    <p class="cta-tests__subtitle"><?php echo $parentAllFiedlsSectionDoubt['texto_descritivo_da_secao'];?></p>
  </div>

  <div class="cta-tests__boxes">
    <a href="<?php echo $link_primeiro_card;?>" target="_blank" class="cta-tests__box">
      <h3 class="box__title"><?php echo $parentAllFiedlsSectionDoubt['titulo_do_primeiro_card'];?></h3>
      <p class="box__subtitle"><?php echo $parentAllFiedlsSectionDoubt['texto_do_primeiro_card'];?></p>
    </a>

    <a href="<?php echo $parentAllFiedlsSectionDoubt['link_do_segundo_card'];?>" target="_blank" class="cta-tests__box">
      <h3 class="box__title"><?php echo $parentAllFiedlsSectionDoubt['titulo_do_segundo_card'];?></h3>
      <p class="box__subtitle"><?php echo $parentAllFiedlsSectionDoubt['texto_do_segundo_card'];?></p>
    </a>
  </div>
</section>