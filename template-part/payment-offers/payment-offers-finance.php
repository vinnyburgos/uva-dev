<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php
    $groupBanner = get_field('banner');
    $titleBanner = $groupBanner['titulo_banner'];
    $imagemDesktopUrl = $groupBanner['banner_desktop']['url'];
    $imagemDesktopAlt = $groupBanner['banner_desktop']['alt'];
    $imagemMobileUrl = $groupBanner['banner_mobile']['url'];
    $imagemMobileAlt = $groupBanner['banner_mobile']['alt'];
    global $isTestEnvironment;
    $lyceymURL = $isTestEnvironment ? "https://homolog-uva-unijorge.lyceum.com.br/processo-seletivo/cadastro" : "https://sis.lyceum.com.br/processo-seletivo/cadastro";
?>
<section class="payment-offers">
  <div class="banner banner--simple">
    <h1 class="banner__title">
      <?php echo $titleBanner; ?>
    </h1>

    <img class="banner__image desktop-only" src="<?php echo $imagemDesktopUrl; ?>" alt="<?php echo $imagemDesktopAlt; ?>"/>
    <img class="banner__image mobile-only" src="<?php echo $imagemMobileUrl; ?>" alt="<?php echo $imagemMobileAlt; ?>"/>
  </div>

  <div class="payment-offers__body">
    <?php
      $titlePage = get_field("titulo_pagina");
      $descriptionPage = get_field("descricao_pagina");
    ?>
    <div>
      <h1 class="payment-offers__title">
        <?php echo $titlePage; ?>
      </h1>

      <p class="payment-offers__paragraph">
        <?php echo $descriptionPage; ?>
      </p>
    </div>

    <div style="display:none;">
      <form class="payment-offers__form" name="payment_offers" method="POST" action="<?php echo $lyceymURL; ?>">
        <p class="form__title">Faça aqui sua inscrição</p>
        <input type="hidden" name="et" value="5">
        <input type="hidden" name="codOferta" value="">
        <div>
          <select required name="ingresso">
            <option></option>
            <option value="ENEM">ENEM</option>
            <option value="Vestibular">Vestibular</option>
            <option value="Transferencia">Transferência</option>
            <option value="Portador Diploma">Portador Diploma</option>
          </select>
        </div>

        <div>
          <select required name="modalidade" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div>
          <select required name="campus" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div>
          <select required name="curso" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div>
          <select required name="turno" disabled="disabled">
            <option></option>
          </select>
        </div>

        <button class="payment-offers__button btn btn--pink" name="inscri-submit" disabled>Continuar</button>
      </form>

      <!-- <div class="payment-offers__testimony">
        <p class="testimony__text">Hoje eu consigo aproveitar toda a qualidade da UVA direto da minha casa.</p>
        <p class="testimony__author">
          David Burguês
          <span>Aluno jornalismo 7º período</span>
        </p>
      </div> -->
    </div>
  </div>

  <div class="payment-offers__box">
    <div class="payment-offers__tabs" data-active-tab="payments-offers-fies">
      <input type="radio" name="payment-offers-finance" id="payments-offers-fies" checked />
      <label class="payment-offers__tab" for="payments-offers-fies">FIES*</label>

      <!--input type="radio" name="payment-offers-finance" id="payments-offers-pravaler" />
      <label class="payment-offers__tab" for="payments-offers-pravaler">PRAVALER</label-->
    </div>

    <?php
      $groupContent = get_field("fies");
      $attentionFies = $groupContent['texto_negrito'];
      $btnUrlComunicationFies = $groupContent['url_do_botao_comunicacao_fies'];
      $btnTextComunicationFies = $groupContent['texto_do_botao_comunicacao_fies'];
      $descriptionFies = $groupContent['descricao_fies'];
      $infoFiesCovid = $groupContent['informacoes_fies'];
      $documentInfoFies = $groupContent['texto_documentacao'];
      $btnDocumentFies = $groupContent['lista_botao'];
      $textContactFies = $groupContent['texto_email'];
      $btnUrlPassosFies = $groupContent['url_do_botao_passos_fies'];
      $btnTextPassosFies = $groupContent['texto_do_botao_passos_fies'];
      $infoGraduate = $groupContent['texto_graduacao'];
      $imageUrl = $groupContent['imagem_adesao']['url'];
      $imageAlt = $groupContent['imagem_adesao']['alt'];
    ?>
    <div class="payment-offers__content" data-tab-content="payments-offers-fies">
      <div>
        <p class="payment-offers__paragraph">
          <b>
            <?php echo $attentionFies; ?>  
          </b>
          
          <br /><br />

          <?php echo $descriptionFies; ?>
        </p>

        <div class="payment-offers__spotlight">
          <p class="payment-offers__paragraph">
            <?php echo $infoFiesCovid; ?>
          </p>
        </div>

        <p class="payment-offers__paragraph">
          <?php echo $documentInfoFies; ?>
        </p>

        <?php foreach($btnDocumentFies as $btn) : ?>
          <?php
            $btnUrlFies = $btn['url_do_botao'];
            $btnTextFies = $btn['texto_do_botao'];
          ?>
          <a href="<?php echo $btnUrlFies; ?>" target="_blank" class="payment-offers__button btn btn--pink">
            <?php echo $btnTextFies; ?>
          </a>
        <?php endforeach; ?>

        <p class="payment-offers__paragraph">
          <?php echo $textContactFies; ?> 
        </p>

        <a href="<?php echo $btnUrlPassosFies; ?>" target="_blank" class="payment-offers__button btn btn--pink">
          <?php echo $btnTextPassosFies; ?>
        </a>
      </div>

      <div>
        <p class="payment-offers__paragraph payment-offers__paragraph--center">
          <?php echo $infoGraduate; ?>
          <br /><br />
        </p>

        <img class="payment-offers__table"
          src="<?php echo $imageUrl; ?>" alt="<?php echo $imageAlt; ?>">
      </div>

      <?php
        $groupEbook = get_field("dicas_ebook");
        $titleEbook = $groupEbook['titulo_dicas'];
        $descriptionEbook = $groupEbook['descricao_dicas'];
        $subtitleEbook = $groupEbook['titulo_ebook'];
        $btnUrlEbook = $groupEbook['url_do_botao'];
        $btnTextEbook = $groupEbook['texto_do_botao'];
      ?>
      <div class="payment-offers__e-books">
        <p class="payment-offers__paragraph">
          <span>
            <?php echo $titleEbook; ?>
          </span>
          <?php echo $descriptionEbook; ?>
        </p>

        <div>
          <p class="e-books__title">
            <?php echo $subtitleEbook; ?>
          </p>
          <a href="<?php echo $btnUrlEbook; ?>" target="_blank" class="payment-offers__button btn btn--pink">
            <?php echo $btnTextEbook; ?>
          </a>
        </div>
      </div>
    </div>

    <?php
      $groupPravaler = get_field("pravaler");
      $textPravaler = $groupPravaler['descricao_pravaler'];
      $btnUrlPravaler = $groupPravaler['url_do_botao'];
      $btnTextPravaler = $groupPravaler['texto_do_botao'];
    ?>
    <div class="payment-offers__content" data-tab-content="payments-offers-pravaler">
      <p class="payment-offers__paragraph">
        <?php echo $textPravaler; ?>
      </p>

      <a href="<?php echo $btnUrlPravaler; ?>" target="_blank" class="payment-offers__button btn btn--pink">
        <?php echo $btnTextPravaler; ?>
      </a>
    </div>
  </div>
</section>