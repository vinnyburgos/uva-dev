<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>

<?php
   $groupBanner = get_field('banner');
   $titleBanner = $groupBanner['titulo_banner'];
   $imagemDesktopUrl = $groupBanner['banner_desktop']['url'];
   $imagemDesktopAlt = $groupBanner['banner_desktop']['alt'];
   $imagemMobileUrl = $groupBanner['banner_mobile']['url'];
   $imagemMobileAlt = $groupBanner['banner_mobile']['alt'];
?>

<section class="payment-offers">
  <div class="banner">
    <h1 class="banner__title">
      <?php echo $titleBanner; ?>
    </h1>

    <img class="banner__image desktop-only" src="<?php echo $imagemDesktopUrl; ?>" alt="<?php echo $imagemDesktopAlt; ?>"/>
    <img class="banner__image mobile-only" src="<?php echo $imagemMobileUrl; ?>" alt="<?php echo $imagemMobileAlt; ?>"/>
  </div>
<?php
  $groupTitle = get_field('titulo_da_pagina');
  $title = $groupTitle['titulo'];
?>
  <div class="payment-offers__body">
    <div>
      <h1 class="payment-offers__title">
        <?php echo $title; ?>
      </h1>
    </div>

    <div>
    </div>
  </div>

  <div class="payment-offers__box">
    <div class="payment-offers__tabs payment-offers__tabs--scroll" data-active-tab="payments-offers-fale-conosco">
      <input type="radio" name="payment-offers-finance" id="payments-offers-fale-conosco" checked />
      <label class="payment-offers__tab" for="payments-offers-fale-conosco">Fale conosco</label>

      <!--<input type="radio" name="payment-offers-finance" id="payments-offers-ouvidoria" />
      <label class="payment-offers__tab" for="payments-offers-ouvidoria">Ouvidoria</label>-->

      <input type="radio" name="payment-offers-finance" id="payments-offers-atendimento" />
      <label class="payment-offers__tab" for="payments-offers-atendimento">Atendimento<br /> nos campi</label>
    </div>

    <div class="payment-offers__content" data-tab-content="payments-offers-fale-conosco">
      <!-- <div>
        <p class="payment-offers__paragraph">
          Não encontrou no site? Fale com a gente por um de nossos canais de atendimento. Estamos prontos para atendê-lo(a)!
          <br /><br />
        </p>

        <div class="google-form">
          <iframe frameborder="0" height="520" marginheight="0" marginwidth="0" src="https://docs.google.com/forms/d/e/1FAIpQLSfEHo23YJyZfz6cMT01Ty_8mQ-ZsLYTDQ7D1WH2gTRzkNreoQ/viewform?embedded=true" width="100%">Carregando…</iframe>
        </div>
      </div> -->

      <?php
        $groupAttendance = get_field("fale_conosco");
        $btnText = $groupAttendance['texto_do_botao'];
        $btnUrl = $groupAttendance['url_do_botao'];
        $listaTel = $groupAttendance['lista_de_contatos'];
      ?>

      <div>
        <a id="atendimentoBtnWpp" href="<?php echo $btnUrl; ?>" target="_blank"
          class="payment-offers__whatsapp">
          <?php echo $btnText; ?>
          <p>Conferir</p>
        </a>

        <div class="payment-offers__spotlight">
          <?php foreach($listaTel as $item) : ?>
            <?php
              $titleNumber = $item['titulo_numero'];
              $number = $item['numero']
            ?>
            <p class="payment-offers__subtitle payment-offers__subtitle--blue">
              <?php echo $titleNumber; ?>
            </p>

            <p class="payment-offers__paragraph">
              <?php echo $number; ?>
            </p>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="payment-offers__content" data-tab-content="payments-offers-ouvidoria">
      <?php
        $groupOuvidoria = get_field("ouvidoria");
        $textOuvidoria = $groupOuvidoria['texto_descritivo'];
        $btnTextOuvidoria = $groupOuvidoria['texto_do_botao'];
        $btnUrlOuvidoria = $groupOuvidoria['url_do_botao'];
      ?>

      <p class="payment-offers__paragraph">
        <?php echo $textOuvidoria; ?>
      </p>

      <a href="<?php echo $btnUrlOuvidoria; ?>"
        target="_blank" class="payment-offers__button btn btn--pink">
        <?php echo $btnTextOuvidoria; ?>
      </a>
    </div>

    <div class="payment-offers__content" data-tab-content="payments-offers-atendimento">
      <?php
        $groupAtendimento = get_field("atendimento");
        $listaAtendimento = $groupAtendimento['lista_de_campis'];
      ?>
      <div class="payment-offers__campus">
        <?php foreach($listaAtendimento as $item) : ?>
          <?php
            $titleAttendance = $item['titulo_campi'];
            $descriptionAttendance = $item['descricao_atendimento'];
          ?>
          <div class="campus__item">
            <p class="item__title">
              <?php echo $titleAttendance; ?>
            </p>

            <p class="payment-offers__paragraph">
              <?php echo $descriptionAttendance; ?>
            </p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<script>
$(function() {
  if (window.location.href.includes('ouvidoria')) {
    $('#payments-offers-ouvidoria + label').trigger('click');

    $([document.documentElement, document.body]).animate({
      scrollTop: $("#payments-offers-ouvidoria + label").offset().top - 80
    }, 1000);
  } else if (window.location.href.includes('type=atendimento')) {
    $('#payments-offers-atendimento + label').trigger('click');

    $([document.documentElement, document.body]).animate({
      scrollTop: $("#payments-offers-atendimento + label").offset().top - 80
    }, 1000);
  }
});
</script>