<?php
  $groupBanner = get_field('banner');
  $titleBanner = $groupBanner['titulo'];
  $bannerImageDesktopUrl = $groupBanner['banner_desktop']['url'];
  $bannerImageDesktopAlt = $groupBanner['banner_desktop']['alt'];
  $bannerImageMobileUrl = $groupBanner['banner_mobile']['url'];
  $bannerImageMobileAlt = $groupBanner['banner_mobile']['alt'];
?>

<section class="banner">
  <div class="banner__wrapper">
    <ul class="banner__breadcrumb">
      <!-- <li><a href="#">breadcrumbs</a></li> -->
    </ul>
    <h1 class="banner__title"><?php echo $titleBanner; ?></h1>
  </div>

  <img class="banner__image desktop-only" src="<?php echo $bannerImageDesktopUrl; ?>" alt="<?php echo $bannerImageDesktopAlt; ?>" />
  <img class="banner__image mobile-only" src="<?php echo $bannerImageMobileUrl; ?>" alt="<?php echo $bannerImageMobileAlt; ?>" />
</section>

<div class="releases__wrapper pb-100">
  <section class="releases releases--about">
      <h2 class="releases__title">
        <?php the_title(); ?>
      </h2>
      <div class="releases__description">
        <?php the_content(); ?>
      </div>
  </section>
 <ul class="stats__list">
    <?php if( have_rows('conquistas') ): ?>
    <?php while( have_rows('conquistas') ): the_row();
        $conquestImage = get_sub_field('conquista_imagem')['url'];
      ?>
    <li class="stats__list__item">
      <img class="stats__list__item__image lazyload" loading="lazy" src="<?php echo $conquestImage; ?>" alt="Destaques da UVA">
    </li>
    <?php endwhile;?>
    <?php endif;?>
  </ul>
  <style>
  .ead-partner {
    background: #7fc1b2;
    padding: 40px;
    font-family: Arial, sans-serif;
    max-width: 1966px !important;
  }

  
  .ead-partner h5 {
    color: #1b1b1b;
    font-size: 13px;
    font-weight: 500;
    margin: 0 0 22px 0;
  }

  #ead-partner-form {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px 22px;
    align-items: start;
  }

  .ead-partner__input {
    display: flex;
    flex-direction: column;
  }

  .ead-partner__input input[type="text"],
  .ead-partner__input input[type="email"] {
    height: 38px;
    border-radius: 4px;
    border: none;
    padding: 0 12px;
    font-size: 14px;
    outline: none;
    background: #fff;
  }

  .ead-partner__input input::placeholder {
    color: #666;
  }

  .ead-partner__input .radios {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
  }

  .ead-partner__input label {
    font-size: 13px;
    color: #1b1b1b;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin: 0;
    cursor: pointer;
  }

  .ead-partner__input input[type="radio"] {
    transform: translateY(1px);
  }

  #ead-partner-place-detail-info {
    margin-top: 10px;
    height: 38px;
  }

  .ead-partner__buttons {
    grid-column: 2;
    display: flex;
    justify-content: flex-end;
    align-items: center;
    margin-top: 6px;
  }

  /* responsivo */
  @media (max-width: 768px) {
    .ead-partner {
      padding: 22px;
    }
    #ead-partner-form {
      grid-template-columns: 1fr;
      gap: 12px;
    }
    .ead-partner__buttons {
      grid-column: 1;
      justify-content: flex-start;
    }
  }
</style>

<div class="ead-partner">
  <h4>Cadastre seus dados e entraremos em contato:</h4>
  <h5>Formulário para utilização exclusiva por interessados em abertura de Unidade EAD</h5>

  <form id="ead-partner-form">
    <!-- linha 1 -->
    <div class="ead-partner__input">
      <input type="text" placeholder="Nome completo" maxlength="100" id="ead-partner-name">
    </div>

    <div class="ead-partner__input">
      <input type="text" placeholder="Número de telefone com DDD" maxlength="20" id="ead-partner-tel">
    </div>

    <!-- linha 2 -->
    <div class="ead-partner__input">
      <input type="email" placeholder="E-mail" maxlength="100" id="ead-partner-email">
    </div>

    <div class="ead-partner__input">
      <input type="text" placeholder="Local de interesse para abertura da Unidade EAD" maxlength="100" id="ead-partner-place">
    </div>

    <!-- linha 3 (esquerda) -->
    <div class="ead-partner__input">
      <p>Qual a sua disponibilidade para dedicação ao negócio?</p>
      <div class="radios">
        <label><input type="radio" name="ead-partner-availability" value="25% a 50%"> 25% a 50%</label>
        <label><input type="radio" name="ead-partner-availability" value="50% a 75%"> 50% a 75%</label>
        <label><input type="radio" name="ead-partner-availability" value="75% a 100%"> 75% a 100%</label>
      </div>
    </div>

    <!-- linha 3 (direita) -->
    <div class="ead-partner__input">
      <p>Já possui Curso/Escola/Sala para abertura da Unidade EAD</p>
      <div class="radios">
        <label><input type="radio" name="ead-partner-place-detail" value="Y"> Sim</label>
        <label><input type="radio" name="ead-partner-place-detail" value="N"> Não</label>
      </div>

      <input
        type="text"
        placeholder="Caso tenha respondido 'sim' na pergunta anterior, favor informar aqui o endereço"
        maxlength="100"
        id="ead-partner-place-detail-info"
        style="display: none;"
      >
    </div>

    <!-- botão (embaixo à direita, igual ao print) -->
    <div class="ead-partner__buttons">
      <button class="btn btn--pink" id="ead-partner-form-submit" type="button">Enviar</button>
    </div>
  </form>
</div>

<script>
  // Mostrar/ocultar o campo de endereço quando marcar "Sim"
  document.querySelectorAll('input[name="ead-partner-place-detail"]').forEach(radio => {
    radio.addEventListener('change', function () {
      const field = document.getElementById('ead-partner-place-detail-info');
      field.style.display = (this.value === 'Y') ? 'block' : 'none';
    });
  });
</script>
</div>