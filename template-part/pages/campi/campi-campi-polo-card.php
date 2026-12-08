<?php
  $campiPoloFeaturedImageData = get_field('foto_de_destaque');
  $campiPoloFeaturedImageDataDefault = get_template_directory_uri() . '/dist/images/campi-mock/campi-default.png';
  $campiPoloName = $post->post_title;
  $campiPoloAddress = get_field('endereco');
  $campiPoloContactList = get_field('contato');
  $campiPoloLinkGoogleMaps = get_field('link_no_google_maps');
  $campiPoloparagrafo = get_field('paragrafo_de_apresentacao');
?>
<div class="campi__paragrafo">
<p class="info__paragrafo"><?php echo $campiPoloparagrafo;?></p>
</div>
<div class="campi__item">
  <?php if($campiPoloFeaturedImageData) : ?>
  <div class="item__image ">
    <img src="<?php echo $campiPoloFeaturedImageData['url'];?>" alt="<?php echo $campiPoloName;?>">
  </div>
  <?php endif; ?>
  <?php if(!$campiPoloFeaturedImageData) : ?>
  <div class="item__image item__image item__image--default">
    <img src="<?php echo $campiPoloFeaturedImageDataDefault;?>" alt="<?php echo $campiPoloName;?>">
  </div>
  <?php endif; ?>
  <!-- <a href="#" class="item__link">Ver fotos</a> -->


  <p class="item__name"><?php echo $campiPoloName;?></p>

  <div class="item__info item__info--address">
    <p class="info__title">Endereço:</p>
    <p class="info__text"><?php echo $campiPoloAddress;?></p>
  </div>

  <div class="item__info item__info--contact">
    <p class="info__title">Contato:</p>
    <p class="info__text">
      <?php foreach($campiPoloContactList as $campiPoloContact) : ?>
      <?php foreach($campiPoloContact as $contactText) : ?>
      <?php echo $contactText ?>
      <?php endforeach;?>
      <?php endforeach;?>
    </p>
    <p class="info__title">Horário de atendimento:</p>
  <span><?php the_field('horario_de_atendimento'); ?> </span>
  
  </div>
  

  <div class="item__buttons">
    <a target="_blank" href="<?php echo $campiPoloLinkGoogleMaps;?>" class="item__map">Ver no mapa</a>
    <a href="#informacoes" rel="modal:open" class="item__button btn btn--blue">Solicitar informações</a>
  </div>
</div>