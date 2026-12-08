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

    <img class="banner__image desktop-only" src="<?php echo $imagemDesktopUrl; ?>" alt="<?php echo $imagemDesktopAlt; ?>" />
    <img class="banner__image mobile-only" src="<?php echo $imagemMobileUrl; ?>" alt="<?php echo $imagemMobileAlt; ?>" />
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
    <div class="payment-offers__tabs" data-active-tab="payments-offers-alunos">
      <input type="radio" name="payment-offers-finance" id="payments-offers-alunos" checked />
      <label class="payment-offers__tab" for="payments-offers-alunos">Algumas de nossas conveniadas</label>

      <input type="radio" name="payment-offers-finance" id="payments-offers-simulator" />
      <label class="payment-offers__tab" for="payments-offers-simulator">Simular desconto</label>

      <input type="radio" name="payment-offers-finance" id="payments-offers-empresas" />
      <label class="payment-offers__tab" for="payments-offers-empresas">Conveniar sua empresa</label>
    </div>

    <?php
    $groupContent = get_field("conteudo_tab1");
    $description = $groupContent['descricao'];
    $paragraph = $groupContent['texto_informativo'];
    $btnText = $groupContent['texto_do_botao'];
    $btnUrl = $groupContent['url_do_botao'];
    $listServicesCustomized = $groupContent['lista_de_servicos_customizados'];
    ?>
    <div class="payment-offers__content" data-tab-content="payments-offers-alunos">
      <div>
        <p class="payment-offers__paragraph">
          <?php echo $description; ?>
        </p>

        <ul class="payment-offers__list">
          <?php foreach ($listServicesCustomized as $item) : ?>
            <?php
            $textList = $item['texto_lista'];
            ?>
            <li>
              <p class="payment-offers__paragraph">
                <?php echo $textList; ?>
              </p>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div>
        <div class="payment-offers__spotlight payment-offers__spotlight--green">
          <p class="payment-offers__paragraph">
            <?php echo $paragraph; ?>
            <a href="tel:55112574-8888">2574-8888</a>
          </p>
        </div>

        <a href="<?php echo $btnUrl; ?>"
          target="_blank" class="payment-offers__button btn btn--pink">
          <?php echo $btnText; ?>
        </a>
      </div>
    </div>

    <div class="payment-offers__content" data-tab-content="payments-offers-simulator">
      <div class="full">
        <p>Se você é colaborador de uma empresa conveniada, descubra agora o seu desconto.</p>
        <div class="simulator inner">
          <div class="simulator__simule" id="simulador-simule">
            <form method="post" id="form-desconto" name="form-desconto" class="simulator__form">
              <input name="origem" value="OLBR-5277" class="hidden valid" id="origem" aria-invalid="false">
              <input type="text" name="campanha" class="hidden" value="" id="campanha">
              <div class="simulator__form-flex">
                <div>
                  <select class="form-control" name="modal" id="modal" onchange="buscaTipo();resetaa();">
                    <option value="">Modalidade</option>
                    <option value="presencial">Presencial</option>
                    <option value="virtual">A distância</option>
                    <option value="MIX">Semipresencial</option>
                  </select>
                </div>
                <div>
                  <select name="tipo" id="tipo" onchange="buscaCampus();resetaa1();">
                    <option value="">Tipo de Programa</option>
                    <!--<option value="grad">Graduação</option>
                          <option value="pos">Pós-graduação</option>-->
                  </select>
                </div>
                <div>
                  <select id="campus" onchange="buscaTurno();resetaa2();">
                    <option value="">Campus</option>
                  </select>
                </div>
                <div>
                  <select name="turno" id="turno">
                    <option value="">Turno</option>
                  </select>
                </div>
                <div>
                  <select name="curso" id="curso">
                    <option value="">Curso de interesse</option>
                  </select>
                </div>
                <div>
                  <select name="forma" id="forma">
                    <option value="">Forma de ingresso</option>
                  </select>
                </div>
                <div>
                <select class="form-control" name="empresa" id="empresa" required="true">
                  <option value="">Empresa</option>
                  <?php
                    global $wpdb;
                    $rows = $wpdb->get_results("SELECT cod_empresa, Nome FROM empresas_convenio ORDER BY Nome ASC");
                    foreach ($rows as $r) {
                      $id   = (int) $r->cod_empresa;
                      $nome = preg_replace('/\s+/u', ' ', trim((string)$r->Nome));
                      echo '<option value="' . esc_attr($id) . '">' . esc_html($nome) . '</option>';
                    }
                  ?>
                </select>
                </div>
                <div>
                  <input type="text" name="nome" pattern="[A-Za-zÀ-ú ]+$" id="nome" placeholder="Nome completo">
                </div>
                <div>
                  <input type="text" name="email" class="form-control" placeholder="E-mail" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$" id='email'>
                </div>
                <div>
                  <input type="text" name="cpf" class="form-control" placeholder="CPF" required='true' id='cpf'>
                  <input name="cpfflag" id="cpfflag" class="hidden">
                </div>
                <div>
                  <input type="tel" name="celular" class="form-control " placeholder="Celular" id='celular'>
                  <input name="celtag" id="celflag" class="hidden">
                </div>
              </div>
              <div>
                  <p style="color: #555;">Como você prefere ser contatado?</p>
                  <select required id="info-contact-crm-b2b" name="info-contact-crm-b2b">
                    <option selected value="whatsapp">WhatsApp</option>
                    <option value="email">E-mail</option>
                    <option value="telefone">Telefone</option>
                    <option value="qualquer">Qualquer</option>
                  </select>
               </div>
              <div class="simulator__check">
                <input style="" aria-required="true" type="checkbox" id="termos_aceite" name="scales" class="styled" checked required>
                <label for="simulator-check">Li e aceito os <a href="#"
                    target="_blank">termos de uso e política de dados</a>.</label>
              </div>
              <button type="button" name="button_descubra" class="ssimulator__button btn btn--pink" id="descubra">Descobrir meu desconto</button>
            </form>
          </div>

          <div class="simulator__sucess" id="resultado">
            <div class="sucess__wrapper">
              <div class="box-formulario">
                <div class="box-resultado">
                  <div class="divresult" id="desconto"></div>
                  <p id="novoLegal2" class="simulador-texto-2"></p>
                  <div class="box-formulario-child" style="display: inline-flex;margin-top:25px;">
                    <div class="botaoenviar" style="width: fit-content;">
                      <?php if ($linkButtonAboutCourse) : ?>
                        <a href="<?php echo $linkButtonAboutCourse; ?>?" class="btn btn--pink" style="margin-top: 22px; padding: 12px; padding-left: 45px; padding-right: 45px; margin-top: -14px;">Conhecer curso</a>
                      <?php endif; ?>
                      <?php if (!$linkButtonAboutCourse) : ?>
                        <a id="simu-inscricao" class="btn btn--pink">Conhecer curso</a>
                      <?php endif; ?>
                    </div>
                    <div class="botaoenviar2" style="width: fit-content;">
                      <a class="btn btn--pink1" href="/faca-sua-inscricao/">Faça já a sua inscrição</a>
                    </div>
                  </div>
                </div>
                <div class="aviso"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="payment-offers__content" data-tab-content="payments-offers-empresas">
      <?php
      $groupAgree = get_field("conteudo_tab2");
      $descriptionAgree = $groupAgree['descricao_conveniar'];
      $linksAgree = $groupAgree['links'];
      $textForm = $groupAgree['texto_acima_formulario'];
      ?>
      <div>
        <p class="payment-offers__paragraph">
          <?php echo $descriptionAgree; ?>
        </p>
        <?php foreach ($linksAgree as $link) : ?>
          <?php
          $linkText = $link['texto_do_link'];
          $linkUrl = $link['url_do_link'];
          ?>
          <a href="<?php echo $linkUrl; ?>"
            target="_blank" class="payment-offers__button btn btn--pink">
            <?php echo $linkText; ?>
          </a>
        <?php endforeach; ?>


        <div>
          <p class="payment-offers__paragraph">
            <b>
              <?php echo $textForm; ?>
              <br /><br />
            </b>
          </p>

          <div class="google-form">
            <iframe
              src="https://docs.google.com/forms/d/e/1FAIpQLSc25nKDJGRpNL3QbD0Y9DOg3oL03JL4kWJ6AcMd4th-J0sGxw/viewform?embedded=true"
              width="100%" height="520" frameborder="0" marginheight="0" marginwidth="0">Carregando…</iframe>
          </div>
        </div>


      </div>
    </div>
  </div>


  <?php
  $groupConvenants = get_field("nossas_conveniadas");
  $titleConvenants = $groupConvenants['titulo'];
  $btnAllText = $groupConvenants['texto_do_botao'];
  $btnAllUrl = $groupConvenants['url_do_botao'];
  $textInformative = $groupConvenants['texto_mais_informacoes'];
  $listConvenants = $groupConvenants['lista_conveniados'];
  ?>
  <div class="payment-offers__partners">
    <p class="partners__title" style="color: #004b78; font-size: 35px;">
      <?php echo $titleConvenants; ?>
    </p>

    <div class="partners__list">

      <?php foreach ($listConvenants as $itemConvenant) : ?>
        <?php
        $listText = $itemConvenant['listagem'];
        ?>
        <div>
          <?php foreach ($listText as $itemText) : ?>
            <?php
            $text = $itemText['texto_da_lista'];
            ?>
            <p>
              <?php echo $text; ?>
            </p>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="convenants-find" style="margin-top: -250px; margin-left: 796px; ">
      <?php get_template_part('template-part/payment-offers/payment-offers', 'b2b'); ?>
    </div>
    <div class="consultants">
      <!--<a href="<?php echo $btnAllUrl; ?>" target="_blank"
        class="payment-offers__button btn btn--pink">
          <?php echo $btnAllText; ?>
      </a>-->
      <h2 style="color: #004b78;font-size: 38px;">CONSULTORES</h2>
      <p class="payment-offers__paragraph">
        <?php echo $textInformative; ?>
      </p>
      <?php get_template_part('template-part/payment-offers/payment-offers', 'consultants'); ?>
    </div>
  </div>

</section>

<style>
  .btn.btn--pink1 {
    padding: 15px !important;
    padding-left: 24px !important;
    padding-right: 24px !important;
    margin-left: 50px !important;
    background-color: #e60073;
    color: #fff !important;
  }
</style>