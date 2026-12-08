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
    <spam class="banner__title">
      <?php echo $titleBanner; ?>
    </spam>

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

    <div style="display:none">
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

        <button class="payment-offers__button btn btn--pink" name="inscri-submit" type="button" disabled>Continuar</button>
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
    <div class="payment-offers__tabs" data-active-tab="payments-offers-prouni">
      <input type="radio" name="payment-offers-finance" id="payments-offers-prouni" checked />
      <label class="payment-offers__tab" for="payments-offers-prouni">ProUni</label>

      <input type="radio" name="payment-offers-finance" id="payments-offers-novos-lideres" />
      <label class="payment-offers__tab" for="payments-offers-novos-lideres" style="display:none;">PROSUP</label>
    </div>

    <div class="payment-offers__content" data-tab-content="payments-offers-prouni">
      <?php
        $groupContent = get_field("prouni");
        $descriptionProuni = $groupContent['descricao_prouni'];
        $infoProuniCovid = $groupContent['informacoes_prouni'];
        $documentInfoProuni = $groupContent['texto_documentacao'];
        $btnDocumentProuni = $groupContent['lista_botao'];
      ?>
      <div>
        <p class="payment-offers__paragraph">
          <?php echo $descriptionProuni; ?>
        </p>

        <div class="payment-offers__spotlight">
          <p class="payment-offers__paragraph">
            <?php echo $infoProuniCovid; ?>
          </p>
        </div>

        <p class="payment-offers__paragraph">
          <?php echo $documentInfoProuni; ?>
        </p>

        <?php foreach($btnDocumentProuni as $btn) : ?>
          <?php
            $btnUrlProuni = $btn['url_do_botao'];
            $btnTextProuni = $btn['texto_do_botao'];
          ?>
          <a href="<?php echo $btnUrlProuni; ?>" target="" class="payment-offers__button btn btn--pink">
            <?php echo $btnTextProuni; ?>
          </a>
        <?php endforeach; ?>

        
        <?php
          $textContactProuni = $groupContent['texto_email'];
          $descontoProuni = $groupContent['texto_negrito_desconto'];
          $requisitosProuni = $groupContent['texto_requisitos'];
          $listRequisitosProuni = $groupContent['lista_requisitos'];
          $infoInscricao = $groupContent['informacoes_inscricao'];
          $infoGraduate = $groupContent['texto_graduacao'];
          $imageUrl = $groupContent['imagem_adesao']['url'];
          $imageAlt = $groupContent['imagem_adesao']['alt'];
        ?>
        <p class="payment-offers__paragraph">
          <?php echo $textContactProuni; ?>
        </p>

        <p class="payment-offers__subtitle">
          <?php echo $descontoProuni; ?>
        </p>

        <p class="payment-offers__paragraph">
          <?php echo $requisitosProuni; ?>
        </p>

        <ul class="payment-offers__list">
          <?php foreach($listRequisitosProuni as $requisito) : ?>
            <?php
              $textRequisito = $requisito['requisito'];
            ?>
            <li>
              <p class="payment-offers__paragraph">
                <?php echo $textRequisito; ?>
              </p>
            </li>
          <?php endforeach; ?>
        </ul>

        <p class="payment-offers__paragraph">
          <?php echo $infoInscricao; ?>
        </p>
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

      <?php
        $groupConfirmedInfo = get_field("comprovacao_informacoes");
        $titleConfirmedInfor = $groupConfirmedInfo['titulo_comprovacao'];
        $documentConfirmedInfor = $groupConfirmedInfo['documentacao_necessaria'];
        $btnUrlConfirmedInforListDocuments = $groupConfirmedInfo['url_do_botao_lista_documentos'];
        $btnTextConfirmedInforListDocuments = $groupConfirmedInfo['texto_do_botao_lista_documentos'];
        $listPassos = $groupConfirmedInfo['lista_passos'];
        $btnUrlConfirmedInfor = $groupConfirmedInfo['url_do_botao'];
        $btnTextConfirmedInfor = $groupConfirmedInfo['texto_do_botao'];
      ?>
      <!--<div class="payment-offers__steps">
        <p class="payment-offers__paragraph"><b>
          <?php echo $titleConfirmedInfor; ?>
        </b></p>

        <ul class="payment-offers__list">
          <li>
            <p class="payment-offers__paragraph">
              <?php echo $documentConfirmedInfor; ?>
            </p>
          </li>
        </ul>

        <a href="<?php echo $btnUrlConfirmedInforListDocuments; ?>" target="_blank" class="payment-offers__button btn btn--pink">
          <?php echo $btnTextConfirmedInforListDocuments; ?>
        </a>

        <ul class="payment-offers__list">
          <?php foreach($listPassos as $itemPasso) : ?>
            <?php
              $textoPasso = $itemPasso['texto_passos'];
            ?>
            <li>
              <p class="payment-offers__paragraph">
                <?php echo $textoPasso; ?>
              </p>
            </li>
          <?php endforeach; ?>
        </ul>

        <a href="<?php echo $btnUrlConfirmedInfor; ?>" target="_blank" class="payment-offers__button btn btn--pink">
          <?php echo $btnTextConfirmedInfor; ?>
        </a>
      </div>-->

      <?php
        $groupSubscribe = get_field("inscreva-se");
        $listSubscribe = $groupSubscribe['lista_inscrevase'];

      ?>
      <div class="payment-offers__flex">
        <?php foreach($listSubscribe as $itemSubscribe) : ?>
          <?php
            $typeContent = $itemSubscribe['tipo_conteudo'];
            $textSubscribe = $itemSubscribe['texto_inscrevase'];
            $btnUrlSubscribe = $itemSubscribe['url_do_botao'];
            $btnTextSubscribe = $itemSubscribe['texto_do_botao'];
          ?>
          <?php if($typeContent === 'tituo_texto_botao') { ?>
            <?php
              $titleSubscribe = $itemSubscribe['titulo'];
            ?>
            <div>
              <p class="payment-offers__subtitle payment-offers__subtitle--blue">
                <?php echo $titleSubscribe; ?>
              </p>
              <p class="payment-offers__paragraph">
                <?php echo $textSubscribe; ?>
              </p>
              <a href="<?php echo $btnUrlSubscribe; ?>" target="" class="payment-offers__button btn btn--pink">
                <?php echo $btnTextSubscribe; ?>
              </a>
            </div>
          <?php } else if($typeContent === 'texto_botao') { ?>
            <div>
              <p class="payment-offers__paragraph">
                <?php echo $textSubscribe; ?>
              </p>
              <a href="<?php echo $btnUrlSubscribe; ?>" target="" class="payment-offers__button btn btn--pink">
                <?php echo $btnTextSubscribe; ?>
              </a>
            </div>
          <?php } ?>  
        <?php endforeach; ?>

        
      </div>
    </div>

    <div class="payment-offers__content" data-tab-content="payments-offers-novos-lideres" style="display:none;">
      <?php
        $groupPrograms = get_field("programa_novos_lideres");
        $description = $groupPrograms['descricao_programa'];
        $listBenefits = $groupPrograms['lista_beneficios'];
        $btnUrlPrograms = $groupPrograms['url_do_botao'];
        $btnTextPrograms = $groupPrograms['texto_do_botao'];
      ?>
      <p class="payment-offers__paragraph">
        <?php echo $description; ?>
      </p>

      <ul class="payment-offers__list">
        <?php foreach($listBenefits as $itemBenefits) : ?>
          <?php
            $textBenefits = $itemBenefits['texto_beneficios'];
          ?>
          <li>
            <p class="payment-offers__paragraph">
              <?php echo $textBenefits; ?>
            </p>
          </li>
        <?php endforeach; ?>
      </ul>

      <a href="<?php echo $btnUrlPrograms; ?>" target="_blank" class="payment-offers__button btn btn--pink">
        <?php echo $btnTextPrograms; ?>
      </a>
    </div>
  </div>
</section>