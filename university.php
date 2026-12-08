<?php $pathToSrc = get_template_directory_uri() . '/dist/'; ?>

<?php
  $groupUniversity = get_field('sobre_a_universidade');
  $titleUniversity = $groupUniversity['titulo'];
  $descriptionUniversity = $groupUniversity['descricao'];
  $imageUrl = $groupUniversity['imagem_de_fundo']['url'];
  $imageAlt = $groupUniversity['imagem_de_fundo']['alt'];
  $texto = $groupUniversity['texto'];
  $typeMidia = $groupUniversity['tipo_de_midia'];
?>

<div class="university">
  <h2 class="university__title">
    <?php echo $titleUniversity; ?>
  </h2>

  <div class="university__banner">

    <?php if($typeMidia === 'audio') : ?>
      <?php
        $arquivo = $groupUniversity['arquivo']['url'];
      ?>
      <div class="university__thumbnail university__thumbnail--audio" overlay-linear>
        <img src="<?php echo $imageUrl; ?>" alt="<?php echo $imageAlt; ?>">

        <div class="university__play">
          <p>
            <?php echo $texto; ?>
          </p>
          <br/>

          <audio controls="controls">
            <source src="<?php echo $arquivo; ?>" type="audio/mp3" />
          </audio>
        </div>
      </div>
    <?php endif; ?>

    <?php if($typeMidia === 'video') : ?>
      <?php
        $urlVideo = $groupUniversity['url_do_video'];
      ?>
      <a href="#modal" rel="modal:open" data-video-project>
        <div class="university__thumbnail university__thumbnail--video"  overlay-linear>
          <img src="<?php echo $pathToImages . 'about-mock/university.png'?>" alt="Universidade">

          <div class="university__play">
            <p class="university__play__title">
              <?php echo $texto; ?>
            </p>
            <img class="university__play__image" src="<?php echo $pathToImages . 'projects-uva/play-icon.svg'?>" alt="Player Ícone">
          </div>
        </div>
      </a>

      <div id="modal" class="modal-video" data-video-modal="data-video-project-">
        <div class="modal-video__header modal-video__header--about">
          <a href="#" rel="modal:close">
            <button type="button"  class="modal-video__header__close">
              <span aria-hidden="true">&times;</span>
            </button>
          </a>
          </div>
        <div class="modal-video__body">
          <iframe class="modal-video__body__video" src="<?php echo $urlVideo;?>?autoplay=1" >
          </iframe>
        </div>
      </div>
    <?php endif; ?>

    <?php if($typeMidia === 'image') : ?>
      <div class="university__thumbnail university__thumbnail--image" overlay-linear>
        <img src="<?php echo $imageUrl?>" alt="<?php echo $imageAlt; ?>">
      </div>
    <?php endif; ?>
  </div>

  <div class="university__content">
    <p class="university__text">
      <?php echo $descriptionUniversity; ?>
      <span class="university__more">Leia mais +</span>
    </p>
  </div>
</div>