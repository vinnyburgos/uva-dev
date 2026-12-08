<?php
  global $isTestEnvironment;
  $lyceymURL = $isTestEnvironment ? "https://ambiente-hep3.lyceum.com.br/processo-seletivo/cadastro" : "https://sis.lyceum.com.br/processo-seletivo/cadastro";
  $pathToSrc = get_template_directory_uri() . '/dist/';
?>



<section class="admission">
  <div class="desktop-only">
    <?php include 'admission-banner.php'; ?>
  </div>

  <?php include 'admission-intro.php'; ?>

  <div class="admission__tabs" data-active-tab="admission-online">
    <input type="radio" name="admission-tab" id="admission-online" checked />
    <label class="admission__tab" for="admission-online">Vestibular<br /> Online</label>

    <!--input type="radio" name="admission-tab" id="admission-traditional" />
    <label class="admission__tab" for="admission-traditional">Vestibular<br /> Tradicional</label>

    <input type="radio" name="admission-tab" id="admission-scheduled" />
    <label class="admission__tab" for="admission-scheduled">Vestibular<br /> Agendado</label-->

    <input type="radio" name="admission-tab" id="admission-enem" />
    <label class="admission__tab" for="admission-enem">ENEM</label>

    <input type="radio" name="admission-tab" id="admission-transfer" />
    <label class="admission__tab" for="admission-transfer">Transferência</label>

    <input type="radio" name="admission-tab" id="admission-graduate" />
    <label class="admission__tab" for="admission-graduate">Portador de Diploma</label>

    <input type="radio" name="admission-tab" id="admission-reopening" />
    <label class="admission__tab" for="admission-reopening">Reingresso</label>
  </div>

  <div class="admission__body" data-tab-content="admission-online">
    <?php
      $groupVesibularOnline = get_field("vestibular_online");
      $groupBoxes = $groupVesibularOnline["graduacao_ofertas"];
      $listBoxes = $groupBoxes['lista_graduacao_ofertas'];
      $nextSteps = $groupVesibularOnline['proximos_passos_conteudo'];
    ?>
    <div class="admission__subtabs" data-active-tab="admission-online-1">
      <input type="radio" name="admission-online-tab" id="admission-online-1" checked />
      <label class="admission__subtab" for="admission-online-1">Inscreva-se</label>

      <!--input type="radio" name="admission-online-tab" id="admission-online-3" />
      <label class="admission__subtab" for="admission-online-3">Resultado</label-->

      <input type="radio" name="admission-online-tab" id="admission-online-2" />
      <label class="admission__subtab" for="admission-online-2">Matrícula</label>

      <?php if ($nextSteps && sizeof($nextSteps) > 0) : ?>

        <input type="radio" name="admission-online-tab" id="admission-online-next" />
        <label class="admission__subtab" for="admission-online-next">Próximos Passos</label>

      <?php endif ?>
    </div>

    <div class="admission__content" data-tab-content="admission-online-1">
      <form class="admission__form admission__form--small" name="admission_vestibular_online" method="POST" action="<?php echo $lyceymURL; ?>">
        <p class="form__title">Faça aqui sua inscrição</p>
        <input type="hidden" name="et" value="5">
        <input type="hidden" name="codOferta" value="">
        <input type="hidden" name="ingresso" value="Vestibular">

        <div class="form__input">
          <input required="" type="hidden" name="NOME_COMPLETO" placeholder="Nome completo">
          <input required="" type="text" name="NOME" placeholder="Nome">
        </div>

        <div class="form__input">
          <input required="" type="text" name="SOBRENOME" placeholder="Sobrenome">
        </div>

        <div class="form__input">
          <input required="" type="email" name="E_MAIL" placeholder="E-mail">
        </div>

        <div class="form__input">
          <input required id="info-cpf" type="text" name="CPF" placeholder="CPF" />
        </div>

        <div class="form__input">
          <input required="" type="hidden" name="DDD_FONE_CELULAR">
          <input required="" type="hidden" name="FONE_CELULAR">
          <input required="" type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" maxlength="15">
        </div>

        <div class="form__input">
          <select required name="modalidade" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="campus" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="curso" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="turno" disabled="disabled">
            <option></option>
          </select>
        </div>

        <button onclick="" style="display: block;width: 100%;" name="inscri-submit" disabled
          class="admission__button btn btn--pink">Continuar</button>
      </form>

      <div class="admission__boxes">
        <?php foreach($listBoxes as $boxe) : ?>
          <?php
            $titleBoxes = $boxe['titulo'];
            $textBoxes = $boxe['texto'];
          ?>
          <div class="admission__box">
            <p class="box__title">
              <?php echo $titleBoxes; ?>
            </p>
            <p class="box__text">
              <?php echo $textBoxes; ?>
            </p>
          </div>
        <?php endforeach; ?>
      </div>

      <?php
        $descriptionUvaOnline = $groupVesibularOnline['texto_sobre_uva'];
        $listBtn = $groupVesibularOnline['lista_botoes'];
      ?>
      <div class="admission__area">
      <p class="admission__text">
      Aproveite essa oportunidade e volte a estudar com qualidade em 2024.2. Fique mais próximo de conquistar o seu tão sonhado diploma. Faça seu reingresso e conclua o seu curso!

Fique atento, pois o processo mudou e ficou ainda mais fácil solicitar o seu reingresso. Confira abaixo o passo a passo: 

1. Clique em “Inscreva-se” na parte superior do site.
2. Preencha os seus dados e em “Forma de Ingresso” selecione “Reingresso”, escolhendo o mesmo curso e modalidade de ensino que estava antes.
3. O sistema vai identificar que você já tem cadastro, então acesse com seu login (seu CPF) e senha.
4. Após o login, conclua o preenchimento dos dados da sua inscrição e clique em “Próximo”.
5. Você será direcionado para uma página com os dados da sua inscrição onde você deve clicar em “Matricule-se”.
6. Confirme os seus dados e em seguida dê o aceite no contrato.
7. Em seguida, efetue o seu pagamento via boleto ou cartão de crédito.
 
Após o aceite do contrato e pagamento, seu reingresso estará confirmado!
        </p>

        <?php if (is_array($listBtn)) : ?>
          <?php foreach($listBtn as $btn) : ?>
            <?php
              $btnUrl = $btn['url_do_botao'];
              $btnText = $btn['texto_do_botao'];
              $blank = "";

              if( $btnUrl != "https://hmlsite.uva.br/simulador-de-desconto/" && $btnUrl != "https://www.uva.br/simulador-de-desconto/" ){
                $blank = '_blank';
              }

            ?>
            <a href="<?php echo $btnUrl; ?>" target="<?php echo $blank ?>" class="admission__button btn btn--pink">
              <?php echo $btnText; ?>
            </a>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <?php
        $textNewsAdmission = $groupVesibularOnline['texto_nova_forma_ingresso'];
        $titleProcces = $groupVesibularOnline['titulo_processo_seletivo'];
        $textCarta = $groupVesibularOnline['texto_carta_apresentacao'];
      ?>
      <div class="admission__area">
        <div>
          <p class="admission__text">
            <?php echo $textNewsAdmission; ?>
            <br /><br />
          </p>

          <p class="admission__title">
            <?php echo $titleProcces; ?>
          </p>
          <p class="admission__text">
            <?php echo $textCarta; ?>
          </p>
        </div>
      </div>

      <?php
        $titleRedacao = $groupVesibularOnline['titulo_tema_redacao'];
        $descriptionRedacao = $groupVesibularOnline['descricao_redacao'];
      ?>
      <div class="admission__area admission__area--flex">
        <div>
          <p class="admission__title">
            <?php echo $titleRedacao; ?>
          </p>
          <p class="admission__text">
            <?php echo $descriptionRedacao; ?>
          </p>
        </div>

        <?php
          $textoVideo = $groupVesibularOnline['texto_video'];
          $urlVideo = $groupVesibularOnline['url_video'];
          $imagemVideoUrl = $groupVesibularOnline['imagem_video']['url'];
          $imagemVideoAlt = $groupVesibularOnline['imagem_video']['alt'];
        ?>
        <div class="admission__video" overlay>
          <img src="<?php echo $imagemVideoUrl; ?>" alt="<?php echo $imagemVideoAlt; ?>">

          <a href="#video-reitora" rel="modal:open" class="admission__play">
            <?php echo $textoVideo; ?>
          </a>
        </div>
      </div>

      <?php
        $textCentralAdmission = $groupVesibularOnline['texto_central_admissao'];
        $btnConferirUrl = $groupVesibularOnline['url_do_botao'];
        $btnConferirText = $groupVesibularOnline['texto_do_botao'];
      ?>
      <div class="admission__area">
        <p class="admission__text">
          <?php echo $textCentralAdmission; ?>
        </p>
        <?php if (strlen($btnConferirUrl) > 0) : ?>
          <a href="<?php echo $btnConferirUrl; ?>" target="" class="admission__link"><?php echo $btnConferirText; ?></a>
        <?php else: ?>
          <br />
        <?php endif; ?>
      </div>
    </div>

    <?php
      $textInstructonline = $groupVesibularOnline['texto_instrucoes'];
      $titleRequisitos = $groupVesibularOnline['titulo_requisitos'];
      $subtitleRequisitos = $groupVesibularOnline['subtitulo'];
      $textInfo = $groupVesibularOnline['texto_informacoes'];
      $documentRequisitos = $groupVesibularOnline['texto_documentos'];
    ?>
    <div class="admission__content" data-tab-content="admission-online-2">
      <p class="admission__text admission__text--top">
        Se você já foi aprovado em nosso processo, conclua sua matrícula.
      </p>

      <a href="https://sis.lyceum.com.br/processo-seletivo/r/historico" class="admission__online btn btn--pink">
        Conclua sua Matrícula
      </a>

      <div class="admission__requirements">
        <p class="requirements__title">
          <!--?php echo $titleRequisitos; ?-->
          Outros Requisitos
        </p>

        <p class="requirements__subtitle">
          <!--?php echo $subtitleRequisitos; ?-->
          Documentos
        </p>

        <p class="requirements__text">
          <!--?php echo $textInfo; ?-->
          • Histórico Escolar com Diploma/Certificado de Conclusão do Ensino Médio (cópia autenticada);<br>

          • Documento de Identidade (cópia);<br>

          • CPF (cópia);<br>

          • Comprovante/Declaração de residência;
        </p><br>

        <p class="requirements__text">
          <!--?php echo $documentRequisitos; ?-->
          Caso não possua todos os documentos listados, eles poderão ser entregues posteriormente ao processo de matrícula, que consiste no aceite do Contrato de Prestação de Serviços Educacionais (CPSE) e pagamento da matrícula. Mas atenção: é necessário respeitar o prazo de entrega dos documentos e as regras estabelecidas no CPSE.
        </p>
      </div>
    </div>

    <?php if ($nextSteps && sizeof($nextSteps) > 0) : ?>

        <div class="admission__content" data-tab-content="admission-online-next">
          <?php echo $groupVesibularOnline['proximos_passos_resumo']; ?>

          <?php foreach($nextSteps as $step) : ?>
            <div class="admission__requirements">
              <?php echo $step["texto"]; ?>

              <?php if(!empty($step["texto_botao"])) : ?>
                <a href="<?php echo $step["url_botao"]; ?>" target="_blank" class="admission__button btn btn--pink"><?php echo $step["texto_botao"]; ?></a>
              <?php endif; ?>

            </div>
          <?php endforeach; ?>
        </div>
    <?php endif ?>

    <!--div class="admission__content" data-tab-content="admission-online-3">
      <form class="admission__form" onsubmit="return false;">
        <p class="form__title">Confira o resultado do seu processo seletivo</p>

        <div class="form__input">
          <input type="text" placeholder="CPF" class="result-online" />
        </div>

        <p class="form__help">Digite somente os números do seu CPF</p>

        <button class="admission__button btn btn--pink btn-result-online">Buscar</button>

        <div class="area-result area-result--online"></div>
      </form>
    </div-->
  </div>

  <div class="admission__body" data-tab-content="admission-traditional">
    <?php
        $groupVesibularTradicional = get_field("vestibular_tradicional");
        $groupBoxes = $groupVesibularTradicional["graduacao_ofertas"];
        $listBoxes = $groupBoxes['lista_graduacao_ofertas'];
        $nextSteps = $groupVesibularTradicional['proximos_passos_conteudo'];
    ?>
    <div class="admission__subtabs" data-active-tab="admission-traditional-1">
      <input type="radio" name="admission-traditional-tab" id="admission-traditional-1" checked />
      <label class="admission__subtab" for="admission-traditional-1">Inscreva-se</label>

      <input type="radio" name="admission-traditional-tab" id="admission-traditional-3" />
      <label class="admission__subtab" for="admission-traditional-3">Resultado</label>

      <input type="radio" name="admission-traditional-tab" id="admission-traditional-2" />
      <label class="admission__subtab" for="admission-traditional-2">Matrícula</label>

      <?php if ($nextSteps && sizeof($nextSteps) > 0) : ?>
	      <input type="radio" name="admission-traditional-tab" id="admission-traditional-next" />
	      <label class="admission__subtab" for="admission-traditional-next">Próximos Passos</label>
      <?php endif ?>
    </div>

    <div class="admission__content" data-tab-content="admission-traditional-1">
      <form class="admission__form admission__form--small" name="admission_vestibular_tradicional" method="POST" action="<?php echo $lyceymURL; ?>">
        <p class="form__title">Faça aqui sua inscrição</p>

        <input type="hidden" name="et" value="5">
        <input type="hidden" name="codOferta" value="">
        <input type="hidden" name="ingresso" value="Vestibular">

        <div class="form__input">
          <input required="" type="hidden" name="NOME_COMPLETO" placeholder="Nome completo">
          <input required="" type="text" name="NOME" placeholder="Nome">
        </div>

        <div class="form__input">
          <input required="" type="text" name="SOBRENOME" placeholder="Sobrenome">
        </div>

        <div class="form__input">
          <input required="" type="email" name="E_MAIL" placeholder="E-mail">
        </div>

        <div class="form__input">
          <input required id="info-cpf" type="text" name="CPF" placeholder="CPF" />
        </div>

        <div class="form__input">
          <input required="" type="hidden" name="DDD_FONE_CELULAR">
          <input required="" type="hidden" name="FONE_CELULAR">
          <input required="" type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" maxlength="15">
        </div>

        <div class="form__input">
          <select required name="modalidade" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="campus" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="curso" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="turno" disabled="disabled">
            <option></option>
          </select>
        </div>

        <button style="display: block;width: 100%;" name="inscri-submit" disabled
          class="admission__button btn btn--pink">Continuar</button>
      </form>


      <div class="admission__boxes">
        <?php foreach($listBoxes as $boxe) : ?>
          <?php
            $titleBoxes = $boxe['titulo'];
            $textBoxes = $boxe['texto'];
          ?>
          <div class="admission__box">
            <p class="box__title">
              <?php echo $titleBoxes; ?>
            </p>
            <p class="box__text">
              <?php echo $textBoxes; ?>
            </p>
          </div>
        <?php endforeach; ?>
      </div>

      <?php
        $descriptionVestibularTradicional = $groupVesibularTradicional['texto_sobre_vestibular_tradicional'];
        $btnUrlConferirTradicional = $groupVesibularTradicional['url_do_botao'];
        $btnTextConferirTradicional = $groupVesibularTradicional['texto_do_botao'];
        $descriptionUvaOnline = $groupVesibularTradicional['texto_sobre_uva'];
        $listBtn = $groupVesibularTradicional['lista_botoes'];
        $titleForms = $groupVesibularTradicional['titulo_formas_vestibular_tradicional'];
        $descriptionForms = $groupVesibularTradicional['descricao_formas_vestibular_tradicional'];
      ?>
      <div class="admission__area">
        <p class="admission__text">
          <?php echo $descriptionVestibularTradicional; ?>
        </p>

        <?php if (strlen($btnUrlConferirTradicional) > 0) : ?>
          <a href="<?php echo $btnUrlConferirTradicional; ?>" class="admission__link">
            <?php echo $btnTextConferirTradicional; ?>
          </a>
        <?php else: ?>
          <br />
        <?php endif; ?>

        <p class="admission__text">
          <?php echo $descriptionUvaOnline; ?>
        </p>

        <?php foreach($listBtn as $btn) : ?>
          <?php
            $btnUrl = $btn['url_do_botao'];
            $btnText = $btn['texto_do_botao'];
            $blank = "";

            if( $btnUrl != "https://hmlsite.uva.br/simulador-de-desconto/" && $btnUrl != "https://www.uva.br/simulador-de-desconto/" ){
              $blank = '_blank';
            }

          ?>
          <a href="<?php echo $btnUrl; ?>" target="<?php echo $blank ?>" class="admission__button btn btn--pink">
            <?php echo $btnText; ?>
          </a>
        <?php endforeach; ?>
      </div>

      <div class="admission__area">
        <div>
          <p class="admission__title">
            <?php echo $titleForms; ?>
          </p>
          <p class="admission__text">
            <?php echo $descriptionForms; ?>
          </p>
        </div>

        <?php
          $textoVideo = $groupVesibularTradicional['texto_video'];
          $urlVideo = $groupVesibularTradicional['url_video'];
          $imagemVideoUrl = $groupVesibularTradicional['imagem_video']['url'];
          $imagemVideoAlt = $groupVesibularTradicional['imagem_video']['alt'];
        ?>
        <div class="admission__video" overlay>
          <img src="<?php echo $imagemVideoUrl; ?>" alt="<?php echo $imagemVideoAlt; ?>">

          <a href="#video-reitora" rel="modal:open" class="admission__play">
            <?php echo $textoVideo; ?>
          </a>
        </div>

      </div>
    </div>

    <?php
      $textInstruct = $groupVesibularTradicional['texto_instrucoes'];
      $titleRequisitos = $groupVesibularTradicional['titulo_requisitos'];
      $subtitleRequisitos = $groupVesibularTradicional['subtitulo'];
      $textInfo = $groupVesibularTradicional['texto_informacoes'];
      $documentRequisitos = $groupVesibularTradicional['texto_documentos'];
    ?>
    <div class="admission__content" data-tab-content="admission-traditional-2">
      <p class="admission__text">
        <?php echo $textInstruct; ?>
      </p>

      <form class="admission__form" action="/matricula-online/">
        <p class="form__title">Conclua o seu cadastro</p>

        <div class="form__input">
          <input type="text" placeholder="CPF" name="cpfSearch"/>
        </div>

        <div class="form__input">
          <input type="text" placeholder="Data de Nascimento (dd/mm/aaaa)" name="nascimentoSearch"/>
        </div>

        <p class="form__help">Digite somente os números do seu CPF</p>
        <div class="admission__buttons">
          <button type="submit" class="admission__button btn btn--pink">Continuar</button>
          <a href="/matricula-online/"
            class="admission__online btn btn--pink">Matrícula Online</a>
        </div>
      </form>

      <div class="admission__requirements">
        <p class="requirements__title">
          <?php echo $titleRequisitos; ?>
        </p>

        <p class="requirements__subtitle">
          <?php echo $subtitleRequisitos; ?>
        </p>

        <p class="requirements__text">
          <?php echo $textInfo; ?>
        </p><br>

        <p class="requirements__text">
          <?php echo $documentRequisitos; ?>
        </p>
      </div>
    </div>

    <div class="admission__content" data-tab-content="admission-traditional-3">
      <form class="admission__form" onsubmit="return false;">
        <p class="form__title">Confira o resultado do seu processo seletivo</p>

        <div class="form__input">
          <input type="text" placeholder="CPF" class="result-tradicional" />
        </div>

        <p class="form__help">Digite somente os números do seu CPF</p>

        <button class="admission__button btn btn--pink btn-result-tradicional">Buscar</button>

        <div class="area-result area-result--tradicional"></div>
      </form>
    </div>

    <?php if ($nextSteps && sizeof($nextSteps) > 0) : ?>

        <div class="admission__content" data-tab-content="admission-traditional-next">
          <?php echo $groupVesibularTradicional['proximos_passos_resumo']; ?>

          <?php foreach($nextSteps as $step) : ?>
            <div class="admission__requirements">
              <?php echo $step["texto"]; ?>

              <?php if(!empty($step["texto_botao"])) : ?>
                <a href="<?php echo $step["url_botao"]; ?>" target="_blank" class="admission__button btn btn--pink"><?php echo $step["texto_botao"]; ?></a>
              <?php endif; ?>

            </div>
          <?php endforeach; ?>
        </div>

    <?php endif ?>
  </div>

  <div class="admission__body" data-tab-content="admission-scheduled">
    <?php
      $groupVestibularAgendado = get_field("vestibular_agendado");
      $groupBoxes = $groupVestibularAgendado["graduacao_ofertas"];
      $listBoxes = $groupBoxes['lista_graduacao_ofertas'];
      $nextSteps = $groupVestibularAgendado['proximos_passos_conteudo'];
    ?>
    <div class="admission__subtabs" data-active-tab="admission-scheduled-1">
      <input type="radio" name="admission-scheduled-tab" id="admission-scheduled-1" checked />
      <label class="admission__subtab" for="admission-scheduled-1">Inscreva-se</label>

      <input type="radio" name="admission-scheduled-tab" id="admission-scheduled-3" />
      <label class="admission__subtab" for="admission-scheduled-3">Resultado</label>

      <input type="radio" name="admission-scheduled-tab" id="admission-scheduled-2" />
      <label class="admission__subtab" for="admission-scheduled-2">Matrícula</label>

      <?php if ($nextSteps && sizeof($nextSteps) > 0) : ?>

	      <input type="radio" name="admission-scheduled-tab" id="admission-scheduled-next" />
	      <label class="admission__subtab" for="admission-scheduled-next">Próximos Passos</label>

      <?php endif ?>
    </div>

    <div class="admission__content" data-tab-content="admission-scheduled-1">
      <form class="admission__form admission__form--small" name="admission_vestibular_agendado" method="POST" action="<?php echo $lyceymURL; ?>">
        <p class="form__title">Faça aqui sua inscrição</p>

        <input type="hidden" name="et" value="5">
        <input type="hidden" name="codOferta" value="">
        <input type="hidden" name="ingresso" value="Vestibular">

        <div class="form__input">
          <input required="" type="hidden" name="NOME_COMPLETO" placeholder="Nome completo">
          <input required="" type="text" name="NOME" placeholder="Nome">
        </div>

        <div class="form__input">
          <input required="" type="text" name="SOBRENOME" placeholder="Sobrenome">
        </div>

        <div class="form__input">
          <input required="" type="email" name="E_MAIL" placeholder="E-mail">
        </div>

        <div class="form__input">
          <input required id="info-cpf" type="text" name="CPF" placeholder="CPF" />
        </div>

        <div class="form__input">
          <input required="" type="hidden" name="DDD_FONE_CELULAR">
          <input required="" type="hidden" name="FONE_CELULAR">
          <input required="" type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" maxlength="15">
        </div>

        <div class="form__input">
          <select required name="modalidade" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="campus" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="curso" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="turno" disabled="disabled">
            <option></option>
          </select>
        </div>

        <button style="display: block;width: 100%;" name="inscri-submit" disabled
          class="admission__button btn btn--pink">Continuar</button>
      </form>

      <div class="admission__boxes">
        <?php foreach($listBoxes as $boxe) : ?>
          <?php
            $titleBoxes = $boxe['titulo'];
            $textBoxes = $boxe['texto'];
          ?>
          <div class="admission__box">
            <p class="box__title">
              <?php echo $titleBoxes; ?>
            </p>
            <p class="box__text">
              <?php echo $textBoxes; ?>
            </p>
          </div>
        <?php endforeach; ?>
      </div>

      <?php
        $descriptionVestibularAgendado = $groupVestibularAgendado['texto_sobre_vestibular_agendado'];
        $btnUrlConferirAgendado = $groupVestibularAgendado['url_do_botao'];
        $btnTextConferirAgendado = $groupVestibularAgendado['texto_do_botao'];
        $descriptionUvaOnline = $groupVestibularAgendado['texto_sobre_uva'];
        $listBtn = $groupVestibularAgendado['lista_botoes'];
        $titleForms = $groupVestibularAgendado['titulo_processo_seletivo'];
        $descriptionForms = $groupVestibularAgendado['descricao_processo_seletivo'];
      ?>
      <div class="admission__area">
        <p class="admission__text">
          <?php echo $descriptionVestibularAgendado; ?>
        </p>

        <?php if (strlen($btnUrlConferirAgendado) > 0) : ?>
          <a href="<?php echo $btnUrlConferirAgendado; ?>" class="admission__link">
            <?php echo $btnTextConferirAgendado; ?>
          </a>
        <?php else: ?>
          <br />
        <?php endif; ?>

        <p class="admission__text">
          <?php echo $descriptionUvaOnline; ?>
        </p>

        <?php foreach($listBtn as $btn) : ?>
          <?php
            $btnUrl = $btn['url_do_botao'];
            $btnText = $btn['texto_do_botao'];
            $blank = "";

            if( $btnUrl != "https://hmlsite.uva.br/simulador-de-desconto/" && $btnUrl != "https://www.uva.br/simulador-de-desconto/" ){
              $blank = '_blank';
            }

          ?>
          <a href="<?php echo $btnUrl; ?>" target="<?php echo $blank ?>" class="admission__button btn btn--pink">
            <?php echo $btnText; ?>
          </a>
        <?php endforeach; ?>
      </div>

      <div class="admission__area">
        <div>
          <p class="admission__title">
            <?php echo $titleForms; ?>
          </p>
          <p class="admission__text">
            <?php echo $descriptionForms; ?>
          </p>
        </div>

        <?php
          $textoVideo = $groupVestibularAgendado['texto_video'];
          $urlVideo = $groupVestibularAgendado['url_video'];
          $imagemVideoUrl = $groupVestibularAgendado['imagem_video']['url'];
          $imagemVideoAlt = $groupVestibularAgendado['imagem_video']['alt'];
        ?>
        <div class="admission__video" overlay>
          <img src="<?php echo $imagemVideoUrl; ?>" alt="<?php echo $imagemVideoAlt; ?>">

          <a href="#video-reitora" rel="modal:open" class="admission__play">
            <?php echo $textoVideo; ?>
          </a>
        </div>

      </div>
    </div>

    <?php
      $textInstruct = $groupVestibularAgendado['texto_instrucoes'];
      $titleRequisitos = $groupVestibularAgendado['titulo_requisitos'];
      $subtitleRequisitos = $groupVestibularAgendado['subtitulo'];
      $textInfo = $groupVestibularAgendado['texto_informacoes'];
      $documentRequisitos = $groupVestibularAgendado['texto_documentos'];
    ?>
    <div class="admission__content" data-tab-content="admission-scheduled-2">
      <p class="admission__text">
        <?php echo $textInstruct; ?>
      </p>


      <form class="admission__form" action="/matricula-online/">
        <p class="form__title">Conclua o seu cadastro</p>

        <div class="form__input">
          <input type="text" placeholder="CPF" name="cpfSearch"/>
        </div>

        <div class="form__input">
          <input type="text" placeholder="Data de Nascimento (dd/mm/aaaa)" name="nascimentoSearch"/>
        </div>

        <p class="form__help">Digite somente os números do seu CPF</p>
        <div class="admission__buttons">
          <button type="submit" class="admission__button btn btn--pink">Continuar</button>
          <a href="/matricula-online/"
            class="admission__online btn btn--pink">Matrícula Online</a>
        </div>
      </form>

      <div class="admission__requirements">
        <p class="requirements__title">
          <?php echo $titleRequisitos; ?>
        </p>

        <p class="requirements__subtitle">
          <?php echo $subtitleRequisitos; ?>
        </p>

        <p class="requirements__text">
          <?php echo $textInfo; ?>
        </p><br>

        <p class="requirements__text">
          <?php echo $documentRequisitos; ?>
        </p>
      </div>
    </div>

    <div class="admission__content" data-tab-content="admission-scheduled-3">
      <form class="admission__form" onsubmit="return false;">
        <p class="form__title">Confira o resultado do seu processo seletivo</p>

        <div class="form__input">
          <input type="text" placeholder="CPF" class="result-agendado" />
        </div>

        <p class="form__help">Digite somente os números do seu CPF</p>

        <button class="admission__button btn btn--pink btn-result-agendado">Buscar</button>

        <div class="area-result area-result--agendado"></div>
      </form>
    </div>

    <?php if ($nextSteps && sizeof($nextSteps) > 0) : ?>

        <div class="admission__content" data-tab-content="admission-scheduled-next">
          <?php echo $groupVestibularAgendado['proximos_passos_resumo']; ?>

          <?php foreach($nextSteps as $step) : ?>
            <div class="admission__requirements">
              <?php echo $step["texto"]; ?>

              <?php if(!empty($step["texto_botao"])) : ?>
                <a href="<?php echo $step["url_botao"]; ?>" target="_blank" class="admission__button btn btn--pink"><?php echo $step["texto_botao"]; ?></a>
              <?php endif; ?>

            </div>
          <?php endforeach; ?>
        </div>

    <?php endif ?>

  </div>

  <div class="admission__body" data-tab-content="admission-enem">
    <?php
      $groupEnem = get_field("enem");
      $groupBoxes = $groupEnem["graduacao_ofertas"];
      $listBoxes = $groupBoxes['lista_graduacao_ofertas'];
      $nextSteps = $groupEnem['proximos_passos_conteudo'];
    ?>
    <div class="admission__subtabs" data-active-tab="admission-enem-1">
      <input type="radio" name="admission-enem-tab" id="admission-enem-1" checked />
      <label class="admission__subtab" for="admission-enem-1">Inscreva-se</label>

      <input type="radio" name="admission-enem-tab" id="admission-enem-2" />
      <label class="admission__subtab" for="admission-enem-2">Matrícula</label>

      <?php if ($nextSteps && sizeof($nextSteps) > 0) : ?>
	      <input type="radio" name="admission-enem-tab" id="admission-enem-next" />
	      <label class="admission__subtab" for="admission-enem-next">Próximos Passos</label>
      <?php endif ?>

    </div>

    <div class="admission__content" data-tab-content="admission-enem-1">
      <form class="admission__form admission__form--small" name="admission_enem" method="POST" action="<?php echo $lyceymURL; ?>">
        <p class="form__title">Faça aqui sua inscrição</p>
        <input type="hidden" name="et" value="5">
        <input type="hidden" name="codOferta" value="">
        <input type="hidden" name="ingresso" value="ENEM">

        <div class="form__input">
          <input required="" type="hidden" name="NOME_COMPLETO" placeholder="Nome completo">
          <input required="" type="text" name="NOME" placeholder="Nome">
        </div>

        <div class="form__input">
          <input required="" type="text" name="SOBRENOME" placeholder="Sobrenome">
        </div>

        <div class="form__input">
          <input required="" type="email" name="E_MAIL" placeholder="E-mail">
        </div>

        <div class="form__input">
          <input required id="info-cpf" type="text" name="CPF" placeholder="CPF" />
        </div>

        <div class="form__input">
          <input required="" type="hidden" name="DDD_FONE_CELULAR">
          <input required="" type="hidden" name="FONE_CELULAR">
          <input required="" type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" maxlength="15">
        </div>

        <div class="form__input">
          <select required name="modalidade" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="campus" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="curso" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="turno" disabled="disabled">
            <option></option>
          </select>
        </div>

        <button onclick="" style="display: block;width: 100%;" name="inscri-submit" disabled
          class="admission__button btn btn--pink">Continuar</button>
      </form>


      <div class="admission__boxes">
        <?php foreach($listBoxes as $boxe) : ?>
          <?php
            $titleBoxes = $boxe['titulo'];
            $textBoxes = $boxe['texto'];
          ?>
          <div class="admission__box">
            <p class="box__title">
              <?php echo $titleBoxes; ?>
            </p>
            <p class="box__text">
              <?php echo $textBoxes; ?>
            </p>
          </div>
        <?php endforeach; ?>
      </div>

      <?php
        $descriptionEnem = $groupEnem['texto_sobre_enem'];
        $btnUrlConferirEnem = $groupEnem['url_do_botao'];
        $btnTextConferirEnem = $groupEnem['texto_do_botao'];
        $descriptionUvaOnline = $groupEnem['texto_sobre_uva'];
        $listBtn = $groupEnem['lista_botoes'];
        $titleEnem = $groupEnem['titulo_nota_enem'];
        $descriptionNoteEnem = $groupEnem['descricao_enem'];
        $textRecado = $groupEnem['texto_recado'];
        $descontoEnemBtnUrl = $groupEnem['url_desconto'];
        $descontoEnemBtnText = $groupEnem['texto_desconto'];
      ?>
      <div class="admission__area">
        <p class="admission__text">
          <?php echo $descriptionEnem; ?>
        </p>

        <?php if (strlen($btnUrlConferirEnem) > 0) : ?>
          <a href="<?php echo $btnUrlConferirEnem; ?>" class="admission__link">
            <?php echo $btnTextConferirEnem; ?>
          </a>
        <?php else: ?>
          <br />
        <?php endif; ?>

        <p class="admission__text">
          <?php echo $descriptionUvaOnline; ?>
        </p>

        <?php foreach($listBtn as $btn) : ?>
          <?php
            $btnUrl = $btn['url_do_botao'];
            $btnText = $btn['texto_do_botao'];
            $blank = "";

            if( $btnUrl != "https://hmlsite.uva.br/simulador-de-desconto/" && $btnUrl != "https://www.uva.br/simulador-de-desconto/" ){
              $blank = '_blank';
            }

          ?>
          <a href="<?php echo $btnUrl; ?>" target="<?php echo $blank ?>" class="admission__button btn btn--pink">
            <?php echo $btnText; ?>
          </a>
        <?php endforeach; ?>
      </div>

      <div class="admission__area admission__area--flex template-wisiwig">
        <div>
          <p class="admission__title">
            <?php echo $titleEnem; ?>
          </p>

          <?php echo $descriptionNoteEnem; ?>

          <a href="<?php echo $descontoEnemBtnUrl; ?>" target=""
            class="admission__button btn btn--pink">
            <?php echo $descontoEnemBtnText; ?>
          </a>
          <br/>

          <p class="admission__text">
            <?php echo $textRecado; ?>
          </p>
        </div>

        <?php
          $textoVideo = $groupEnem['texto_video'];
          $urlVideo = $groupEnem['url_video'];
          $imagemVideoUrl = $groupEnem['imagem_video']['url'];
          $imagemVideoAlt = $groupEnem['imagem_video']['alt'];
        ?>
        <div class="admission__video" overlay>
          <img src="<?php echo $imagemVideoUrl; ?>" alt="<?php echo $imagemVideoAlt; ?>">

          <a href="#video-reitora" rel="modal:open" class="admission__play">
            <?php echo $textoVideo; ?>
          </a>
        </div>
      </div>
    </div>

    <?php
      $textInstruct = $groupEnem['texto_instrucoes'];
      $btnPortalUrl = $groupEnem['url_do_botao_portal'];
      $btnPortalText = $groupEnem['texto_do_botao_portal'];
      $titleRequisitos = $groupEnem['titulo_requisitos'];
      $subtitleRequisitos = $groupEnem['subtitulo'];
      $documentRequisitos = $groupEnem['texto_documentos'];
    ?>
    <div class="admission__content" data-tab-content="admission-enem-2">
      <p class="admission__text admission__text--top">
        <?php echo $textInstruct; ?>
      </p>

      <a href="https://sis.lyceum.com.br/processo-seletivo/r/historico" target="_blank" class="admission__button btn btn--pink">
        Conclua sua Matrícula
      </a>

      <div class="admission__requirements">
        <p class="requirements__title">
          <?php echo $titleRequisitos; ?>
        </p>

        <p class="requirements__subtitle">
          <?php echo $subtitleRequisitos; ?>
        </p>

        <p class="requirements__text">
          <?php echo $documentRequisitos; ?>
        </p>
      </div>
    </div>

    <?php if ($nextSteps && sizeof($nextSteps) > 0) : ?>

        <div class="admission__content" data-tab-content="admission-enem-next">
          <?php echo $groupEnem['proximos_passos_resumo']; ?>

          <?php foreach($nextSteps as $step) : ?>
            <div class="admission__requirements">
              <?php echo $step["texto"]; ?>

              <?php if(!empty($step["texto_botao"])) : ?>
                <a href="<?php echo $step["url_botao"]; ?>" target="_blank" class="admission__button btn btn--pink"><?php echo $step["texto_botao"]; ?></a>
              <?php endif; ?>

            </div>
          <?php endforeach; ?>
        </div>

    <?php endif ?>
  </div>

  <div class="admission__body" data-tab-content="admission-transfer">
    <?php
      $groupTrasnfer = get_field("transferencia");
      $groupBoxes = $groupTrasnfer["graduacao_ofertas"];
      $listBoxes = $groupBoxes['lista_graduacao_ofertas'];
      $nextSteps = $groupTrasnfer['proximos_passos_conteudo'];
    ?>
    <div class="admission__subtabs" data-active-tab="admission-transfer-1">
      <input type="radio" name="admission-transfer-tab" id="admission-transfer-1" checked />
      <label class="admission__subtab" for="admission-transfer-1">Inscreva-se</label>

      <input type="radio" name="admission-transfer-tab" id="admission-transfer-2" />
      <label class="admission__subtab" for="admission-transfer-2">Matrícula</label>

      <?php if ($nextSteps && sizeof($nextSteps) > 0) : ?>
	      <input type="radio" name="admission-transfer-tab" id="admission-transfer-next" />
	      <label class="admission__subtab" for="admission-transfer-next">Próximos Passos</label>
      <?php endif ?>


    </div>

    <div class="admission__content" data-tab-content="admission-transfer-1">
      <form class="admission__form admission__form--small" name="admission_transferencia" method="POST" action="<?php echo $lyceymURL; ?>">
        <p class="form__title">Faça aqui sua inscrição</p>
        <input type="hidden" name="et" value="5">
        <input type="hidden" name="codOferta" value="">
        <input type="hidden" name="ingresso" value="Transferencia">

        <div class="form__input">
          <input required="" type="hidden" name="NOME_COMPLETO" placeholder="Nome completo">
          <input required="" type="text" name="NOME" placeholder="Nome">
        </div>

        <div class="form__input">
          <input required="" type="text" name="SOBRENOME" placeholder="Sobrenome">
        </div>

        <div class="form__input">
          <input required="" type="email" name="E_MAIL" placeholder="E-mail">
        </div>

        <div class="form__input">
          <input required id="info-cpf" type="text" name="CPF" placeholder="CPF" />
        </div>

        <div class="form__input">
          <input required="" type="hidden" name="DDD_FONE_CELULAR">
          <input required="" type="hidden" name="FONE_CELULAR">
          <input required="" type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" maxlength="15">
        </div>

        <div class="form__input">
          <select required name="modalidade" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="campus" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="curso" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="turno" disabled="disabled">
            <option></option>
          </select>
        </div>

        <button onclick="" style="display: block;width: 100%;" name="inscri-submit" disabled
          class="admission__button btn btn--pink">Continuar</button>
      </form>


      <div class="admission__boxes">
        <?php foreach($listBoxes as $boxe) : ?>
          <?php
            $titleBoxes = $boxe['titulo'];
            $textBoxes = $boxe['texto'];
          ?>
          <div class="admission__box">
            <p class="box__title">
              <?php echo $titleBoxes; ?>
            </p>
            <p class="box__text">
              <?php echo $textBoxes; ?>
            </p>
          </div>
        <?php endforeach; ?>
      </div>

      <?php
        $descriptionTrasnfer = $groupTrasnfer['texto_sobre_transferencia'];
        $btnUrlConferirTrasnfer = $groupTrasnfer['url_do_botao'];
        $btnTextConferirTrasnfer = $groupTrasnfer['texto_do_botao'];
        $descriptionUvaOnline = $groupTrasnfer['texto_sobre_uva'];
        $listBtn = $groupTrasnfer['lista_botoes'];
        $textTrasnfer = $groupTrasnfer['descricao_transferencia'];
      ?>
      <div class="admission__area">
        <p class="admission__text">
          <?php echo $descriptionTrasnfer; ?>
        </p>

        <?php if (strlen($btnUrlConferirTrasnfer) > 0) : ?>
          <a href="<?php echo $btnUrlConferirTrasnfer; ?>" class="admission__link">
            <?php echo $btnTextConferirTrasnfer; ?>
          </a>
        <?php else: ?>
          <br />
        <?php endif; ?>

        <p class="admission__text">
          <?php echo $descriptionUvaOnline; ?>
        </p>

        <?php foreach($listBtn as $btn) : ?>
          <?php
            $btnUrl = $btn['url_do_botao'];
            $btnText = $btn['texto_do_botao'];
            $blank = "";

            if( $btnUrl != "https://hmlsite.uva.br/simulador-de-desconto/" && $btnUrl != "https://www.uva.br/simulador-de-desconto/" ){
              $blank = '_blank';
            }

          ?>
          <a href="<?php echo $btnUrl; ?>" target="<?php echo $blank ?>" class="admission__button btn btn--pink">
            <?php echo $btnText; ?>
          </a>
        <?php endforeach; ?>
      </div>

      <div class="admission__area admission__area--flex">
        <div>
          <p class="admission__text">
            <?php echo $textTrasnfer; ?>
          </p>
        </div>


        <?php
          $textoVideo = $groupTrasnfer['texto_video'];
          $urlVideo = $groupTrasnfer['url_video'];
          $imagemVideoUrl = $groupTrasnfer['imagem_video']['url'];
          $imagemVideoAlt = $groupTrasnfer['imagem_video']['alt'];
        ?>
        <div class="admission__video" overlay>
          <img src="<?php echo $imagemVideoUrl; ?>" alt="<?php echo $imagemVideoAlt; ?>">

          <a href="#video-reitora" rel="modal:open" class="admission__play">
            <?php echo $textoVideo; ?>
          </a>
        </div>
      </div>
    </div>

    <?php
      $textInstruct = $groupTrasnfer['texto_instrucoes'];
      $btnPortalUrl = $groupTrasnfer['url_do_botao_portal'];
      $btnPortalText = $groupTrasnfer['texto_do_botao_portal'];
      $titleRequisitos = $groupTrasnfer['titulo_requisitos'];
      $subtitleRequisitos = $groupTrasnfer['subtitulo'];
      $documentRequisitos = $groupTrasnfer['texto_documentos'];

      $subtitleRequisitosDispense = $groupTrasnfer['subtitulo_dispensa'];
      $documentRequisitosDispense = $groupTrasnfer['texto_documentos_dispensa'];
    ?>
    <div class="admission__content" data-tab-content="admission-transfer-2">
      <p class="admission__text admission__text--top">
        <?php echo $textInstruct; ?>
      </p>

      <a href="<?php echo $btnPortalUrl; ?>" target="_blank" class="admission__button btn btn--pink">
        <?php echo $btnPortalText; ?>
      </a>

      <div class="admission__requirements">
        <p class="requirements__title">
          <?php echo $titleRequisitos; ?>
        </p>

        <p class="requirements__subtitle">
          <?php echo $subtitleRequisitos; ?>
        </p>

        <p class="requirements__text">
          <?php echo $documentRequisitos; ?>
        </p>

        <br/><br/>

        <p class="requirements__subtitle">
          <?php echo $subtitleRequisitosDispense; ?>
        </p>

        <p class="requirements__text">
          <?php echo $documentRequisitosDispense; ?>
        </p>
      </div>

    </div>

    <?php if ($nextSteps && sizeof($nextSteps) > 0) : ?>

        <div class="admission__content" data-tab-content="admission-transfer-next">
          <?php echo $groupTrasnfer['proximos_passos_resumo']; ?>

          <?php foreach($nextSteps as $step) : ?>
            <div class="admission__requirements">
              <?php echo $step["texto"]; ?>

              <?php if(!empty($step["texto_botao"])) : ?>
                <a href="<?php echo $step["url_botao"]; ?>" target="_blank" class="admission__button btn btn--pink"><?php echo $step["texto_botao"]; ?></a>
              <?php endif; ?>

            </div>
          <?php endforeach; ?>
        </div>

    <?php endif ?>
  </div>

  <div class="admission__body" data-tab-content="admission-graduate">
    <?php
      $groupDiplomado = get_field("portador_de_diploma");
      $groupBoxes = $groupDiplomado["graduacao_ofertas"];
      $listBoxes = $groupBoxes['lista_graduacao_ofertas'];
      $nextSteps = $groupDiplomado['proximos_passos_conteudo'];
    ?>
    <div class="admission__subtabs" data-active-tab="admission-graduate-1">
      <input type="radio" name="admission-graduate-tab" id="admission-graduate-1" checked />
      <label class="admission__subtab" for="admission-graduate-1">Inscreva-se</label>

      <input type="radio" name="admission-graduate-tab" id="admission-graduate-2" />
      <label class="admission__subtab" for="admission-graduate-2">Matrícula</label>

      <?php if ($nextSteps && sizeof($nextSteps) > 0) : ?>
	      <input type="radio" name="admission-graduate-tab" id="admission-graduate-next" />
	      <label class="admission__subtab" for="admission-graduate-next">Próximos Passos</label>
      <?php endif ?>


    </div>

    <div class="admission__content" data-tab-content="admission-graduate-1">
      <form class="admission__form admission__form--small" name="admission_diplomado" method="POST" action="<?php echo $lyceymURL; ?>">
        <p class="form__title">Faça aqui sua inscrição</p>
        <input type="hidden" name="et" value="5">
        <input type="hidden" name="codOferta" value="">

        <div class="form__input">
          <input required="" type="hidden" name="NOME_COMPLETO" placeholder="Nome completo">
          <input required="" type="text" name="NOME" placeholder="Nome">
        </div>

        <div class="form__input">
          <input required="" type="text" name="SOBRENOME" placeholder="Sobrenome">
        </div>

        <div class="form__input">
          <input required="" type="email" name="E_MAIL" placeholder="E-mail">
        </div>

        <div class="form__input">
          <input required id="info-cpf" type="text" name="CPF" placeholder="CPF" />
        </div>

        <div class="form__input">
          <input required="" type="hidden" name="DDD_FONE_CELULAR">
          <input required="" type="hidden" name="FONE_CELULAR">
          <input required="" type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" maxlength="15">
        </div>

        <div class="form__input">
          <select required id="inscri-entrance" name="ingresso">
            <option></option>
            <option value="Portador Diploma">Portador de Diploma</option>
            <option value="SegundaLicenciatura">Segunda Licenciatura</option>
          </select>
        </div>

        <div class="form__input">
          <select required name="modalidade" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="campus" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="curso" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="turno" disabled="disabled">
            <option></option>
          </select>
        </div>

        <button onclick="" style="display: block;width: 100%;" name="inscri-submit" disabled
          class="admission__button btn btn--pink">Continuar</button>
      </form>


      <div class="admission__boxes">
        <?php foreach($listBoxes as $boxe) : ?>
          <?php
            $titleBoxes = $boxe['titulo'];
            $textBoxes = $boxe['texto'];
          ?>
          <div class="admission__box">
            <p class="box__title">
              <?php echo $titleBoxes; ?>
            </p>
            <p class="box__text">
              <?php echo $textBoxes; ?>
            </p>
          </div>
        <?php endforeach; ?>
      </div>

      <?php
        $descriptionDiplomado = $groupDiplomado['texto_sobre_diplomado'];
        $btnUrlConferirDiplomado = $groupDiplomado['url_do_botao'];
        $btnTextConferirDiplomado = $groupDiplomado['texto_do_botao'];
        $descriptionUvaOnline = $groupDiplomado['texto_sobre_uva'];
        $listBtn = $groupDiplomado['lista_botoes'];
        $textDiplomado = $groupDiplomado['descricao_diplomado'];
      ?>
      <div class="admission__area">
        <p class="admission__text">
          <?php echo $descriptionDiplomado; ?>
        </p>

        <?php if (strlen($btnUrlConferirDiplomado) > 0) : ?>
          <a href="<?php echo $btnUrlConferirDiplomado; ?>" class="admission__link">
            <?php echo $btnTextConferirDiplomado; ?>
          </a>
        <?php else: ?>
          <br />
        <?php endif; ?>

        <p class="admission__text">
          <?php echo $descriptionUvaOnline; ?>
        </p>

        <?php foreach($listBtn as $btn) : ?>
          <?php
            $btnUrl = $btn['url_do_botao'];
            $btnText = $btn['texto_do_botao'];
            $blank = "";

            if( $btnUrl != "https://hmlsite.uva.br/simulador-de-desconto/" && $btnUrl != "https://www.uva.br/simulador-de-desconto/" ){
              $blank = '_blank';
            }

          ?>
          <a href="<?php echo $btnUrl; ?>" target="<?php echo $blank ?>" class="admission__button btn btn--pink">
            <?php echo $btnText; ?>
          </a>
        <?php endforeach; ?>
      </div>

      <div class="admission__area">
        <div>
          <p class="admission__text">
            <?php echo $textDiplomado; ?>
          </p>
        </div>


        <?php
          $textoVideo = $groupDiplomado['texto_video'];
          $urlVideo = $groupDiplomado['url_video'];
          $imagemVideoUrl = $groupDiplomado['imagem_video']['url'];
          $imagemVideoAlt = $groupDiplomado['imagem_video']['alt'];
        ?>
        <div class="admission__video" overlay>
          <img src="<?php echo $imagemVideoUrl; ?>" alt="<?php echo $imagemVideoAlt; ?>">

          <a href="#video-reitora" rel="modal:open" class="admission__play">
            <?php echo $textoVideo; ?>
          </a>
        </div>
      </div>
    </div>

    <?php
      $textInstruct = $groupDiplomado['texto_instrucoes'];
      $btnPortalUrl = $groupDiplomado['url_do_botao_portal'];
      $btnPortalText = $groupDiplomado['texto_do_botao_portal'];
      $titleRequisitos = $groupDiplomado['titulo_requisitos'];
      $subtitleRequisitos = $groupDiplomado['subtitulo'];
      $documentRequisitos = $groupDiplomado['texto_documentos'];

      $subtitleRequisitosDispense = $groupDiplomado['subtitulo_dispensa'];
      $documentRequisitosDispense = $groupDiplomado['texto_documentos_dispensa'];
    ?>
    <div class="admission__content" data-tab-content="admission-graduate-2">
      <p class="admission__text admission__text--top">
        <?php echo $textInstruct; ?>
      </p>

      <a href="<?php echo $btnPortalUrl; ?>" target="_blank" class="admission__button btn btn--pink">
        <?php echo $btnPortalText; ?>
      </a>

      <div class="admission__requirements">
        <p class="requirements__title">
          <?php echo $titleRequisitos; ?>
        </p>

        <p class="requirements__subtitle">
          <?php echo $subtitleRequisitos; ?>
        </p>

        <p class="requirements__text">
          <?php echo $documentRequisitos; ?>
        </p>

        <br/><br/>

        <p class="requirements__subtitle">
          <?php echo $subtitleRequisitosDispense; ?>
        </p>

        <p class="requirements__text">
          <?php echo $documentRequisitosDispense; ?>
        </p>
      </div>
    </div>

    <?php if ($nextSteps && sizeof($nextSteps) > 0) : ?>

        <div class="admission__content" data-tab-content="admission-graduate-next">
          <?php echo $groupDiplomado['proximos_passos_resumo']; ?>

          <?php foreach($nextSteps as $step) : ?>
            <div class="admission__requirements">
              <?php echo $step["texto"]; ?>

              <?php if(!empty($step["texto_botao"])) : ?>
                <a href="<?php echo $step["url_botao"]; ?>" target="_blank" class="admission__button btn btn--pink"><?php echo $step["texto_botao"]; ?></a>
              <?php endif; ?> 

            </div>
          <?php endforeach; ?>
        </div>

    <?php endif ?>

  </div>

  <div class="admission__body" data-tab-content="admission-reopening">
    <?php
      $groupReopening = get_field("reabertura_matricula");
      $listDescription = $groupReopening["lista_descricao"];
      $btnUrlProtocolo = $groupReopening["url_do_botao_protocolo"];
      $btnTextProtocolo = $groupReopening["texto_do_botao_protocolo"];
      $titleInformacoes = $groupReopening['titulo_informacoes_centrais'];
      $descriptionInformacoes = $groupReopening['descricao_informacoes_centrais'];
      $listCentrais = $groupReopening['lista_centrais'];
    ?>
    <!--div class="admission__reopening template-wisiwig--reopening">
      <!?php foreach($listDescription as $itemDescription) : ?>
        <!?php
          $titleDescriptionReopening = $itemDescription["titulo_reabertura"];
          $textDescriptionReopening = $itemDescription["descricao_reabertura"];
        ?>
        <p class="admission__title">
          <!?php echo $titleDescriptionReopening; ?>
        </p>
        <p class="admission__text">
          <!?php echo $textDescriptionReopening; ?>
        </p>
      <!?php endforeach; ?>

      <a href="<!?php echo $btnUrlProtocolo; ?>" target="_blank" class="admission__button btn btn--pink">
        <!?php echo $btnTextProtocolo; ?>
      </a>

      <p class="admission__title">
        <!?php echo $titleInformacoes; ?>
      </p>

      <p class="admission__text">
        <!?php echo $descriptionInformacoes; ?>
      </p>

      <!?php foreach($listCentrais as $central) : ?>
        <!?php
          $titleCentral = $central['titulo_central'];
          $descriptionCentral = $central['descricao_central'];
        ?>
        <p class="admission__campus">
          <!?php echo $titleCentral; ?>
        </p>

        <p class="admission__text">
          <!?php echo $descriptionCentral; ?>
        </p>
      <!?php endforeach; ?>
    </div-->
    <div class="admission__subtabs" data-active-tab="admission-reopening-1">
      <input type="radio" name="admission-reopening-tab" id="admission-reopening-1" checked />
      <label class="admission__subtab" for="admission-reopening-1">Inscreva-se</label>

      <input type="radio" name="admission-reopening-tab" id="admission-reopening-2" />
      <label class="admission__subtab" for="admission-reopening-2">Matrícula</label>

      <?php if ($nextSteps && sizeof($nextSteps) > 0) : ?>
	      <input type="radio" name="admission-reopening-tab" id="admission-reopening-next" />
	      <label class="admission__subtab" for="admission-reopening-next">Próximos Passos</label>
      <?php endif ?>


    </div>

    <div class="admission__content" data-tab-content="admission-reopening-1">
      <form class="admission__form admission__form--small" name="admission_reopening" method="POST" action="<?php echo $lyceymURL; ?>">
        <p class="form__title">Faça aqui sua inscrição</p>
        <input type="hidden" name="et" value="5">
        <input type="hidden" name="codOferta" value="">

        <div class="form__input">
          <input required="" type="hidden" name="NOME_COMPLETO" placeholder="Nome completo">
          <input required="" type="text" name="NOME" placeholder="Nome">
        </div>

        <div class="form__input">
          <input required="" type="text" name="SOBRENOME" placeholder="Sobrenome">
        </div>

        <div class="form__input">
          <input required="" type="email" name="E_MAIL" placeholder="E-mail">
        </div>

        <div class="form__input">
          <input required id="info-cpf" type="text" name="CPF" placeholder="CPF" />
        </div>

        <div class="form__input">
          <input required="" type="hidden" name="DDD_FONE_CELULAR">
          <input required="" type="hidden" name="FONE_CELULAR">
          <input required="" type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" maxlength="15">
        </div>

        <div class="form__input">
          <select required id="inscri-entrance" name="ingresso">
            <option></option>
            <option value="Reingresso">Reingresso</option>
          </select>
        </div>

        <div class="form__input">
          <select required name="modalidade" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="campus" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="curso" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__input">
          <select required name="turno" disabled="disabled">
            <option></option>
          </select>
        </div>

        <button onclick="" style="display: block;width: 100%;" name="inscri-submit" disabled
          class="admission__button btn btn--pink">Continuar</button>
      </form>
    
      
      <p class="admission__text" style="margin-top: -472px; margin-left: 589px;"> 
        Aproveite essa oportunidade e volte a estudar com qualidade em 2024.2. Fique mais próximo de conquistar o seu tão sonhado diploma. Faça seu reingresso e conclua o seu curso!
<br>
Fique atento, pois o processo mudou e ficou ainda mais fácil solicitar o seu reingresso. Confira abaixo o passo a passo: 
<br>
<br>1. Clique em “Inscreva-se” na parte superior do site.
<br>2. Preencha os seus dados e em “Forma de Ingresso” selecione “Reingresso”, escolhendo o mesmo curso e modalidade de ensino que estava antes.
<br>3. O sistema vai identificar que você já tem cadastro, então acesse com seu login (seu CPF) e senha.
<br>4. Após o login, conclua o preenchimento dos dados da sua inscrição e clique em “Próximo”.
<br>5. Você será direcionado para uma página com os dados da sua inscrição onde você deve clicar em “Matricule-se”.
<br>6. Confirme os seus dados e em seguida dê o aceite no contrato.
<br>7. Em seguida, efetue o seu pagamento via boleto ou cartão de crédito.
<br>
Após o aceite do contrato e pagamento, seu reingresso estará confirmado!
</p>
<div class="admission__area">
</div>

<div class="admission__boxes">
    
    <?php foreach($listBoxes as $boxe) : ?>
      <?php
        $titleBoxes = $boxe['titulo'];
        $textBoxes = $boxe['texto'];
      ?>
      <div class="admission__box">
        <p class="box__title">
          <?php echo $titleBoxes; ?>
        </p>
        <p class="box__text">
          <?php echo $textBoxes; ?>
        </p>
      </div>
    <?php endforeach; ?>
  </div>


      <?php
        $descriptionDiplomado = $groupDiplomado['texto_sobre_diplomado'];
        $btnUrlConferirDiplomado = $groupDiplomado['url_do_botao'];
        $btnTextConferirDiplomado = $groupDiplomado['texto_do_botao'];
        $descriptionUvaOnline = $groupDiplomado['texto_sobre_uva'];
        $listBtn = $groupDiplomado['lista_botoes'];
        $textDiplomado = $groupDiplomado['descricao_diplomado'];
      ?>
      <div class="admission__area" style="margin-top: -260px; margin-left: 589px;">
        <p class="admission__text">
          <!--?php echo $descriptionDiplomado; ?-->
        </p>

        <!--?php if (strlen($btnUrlConferirDiplomado) > 0) : ?>
          <a href="<!?php echo $btnUrlConferirDiplomado; ?>" class="admission__link">
            <!?php echo $btnTextConferirDiplomado; ?>
          </a>
        <!?php else: ?>
          <br />
        <!?php endif; ?-->

        <p class="admission__text">
          <?php echo $descriptionUvaOnline; ?>
        </p>

        <?php foreach($listBtn as $btn) : ?>
          <?php
            $btnUrl = $btn['url_do_botao'];
            $btnText = $btn['texto_do_botao'];
            $blank = "";

            if( $btnUrl != "https://hmlsite.uva.br/simulador-de-desconto/" && $btnUrl != "https://www.uva.br/simulador-de-desconto/" ){
              $blank = '_blank';
            }

          ?>
          <a href="<?php echo $btnUrl; ?>" target="<?php echo $blank ?>" class="admission__button btn btn--pink">
            <?php echo $btnText; ?>
          </a>
        <?php endforeach; ?>
      </div>

      <div class="admission__area">
        <div>
          <p class="admission__text">
          Esse processo é destinado para alunos cancelados com status de matrícula diferente de ativo.
Se você decidir ingressar em um outro curso, você não deverá optar pela forma de ingresso “Reingresso” e sim escolher alguma outra opção: vestibular, ENEM, transferência (caso venha de outra universidade) ou portador de diploma (se já tiver concluído outra graduação).
O concurso de reingresso é destinado aos candidatos que desejam reingressar no mesmo curso de onde saíram.<br>
Não se preocupe: caso opte por outro curso você poderá solicitar dispensa de disciplinas via abertura de um serviço (protocolo). Já no reingresso para o mesmo curso, a dispensa será analisada pela equipe acadêmica sem a necessidade de você abrir esse serviço.
  <br>
Importante: Caso você possua débitos anteriores, para solicitar sua reabertura, primeiro será necessário regularizar a situação financeira ligando para nossa central de cobrança (21) 3737-2010 ou através da Plataforma de Pagamento no link que consta dentro no Portal do Aluno. Se preferir, pode comparecer presencialmente em uma de nossas centrais de atendimento, onde teremos consultores prontos para dar todo suporte que precisar.
Confira os horários de atendimento dos campi [https://www.uva.br/atendimento/]

          </p>
        </div>


        <?php
          $textoVideo = $groupDiplomado['texto_video'];
          $urlVideo = $groupDiplomado['url_video'];
          $imagemVideoUrl = $groupDiplomado['imagem_video']['url'];
          $imagemVideoAlt = $groupDiplomado['imagem_video']['alt'];
        ?>
        <div class="admission__video" overlay>
          <img src="<?php echo $imagemVideoUrl; ?>" alt="<?php echo $imagemVideoAlt; ?>">

          <a href="#video-reitora" rel="modal:open" class="admission__play">
            <?php echo $textoVideo; ?>
          </a>
        </div>
      </div>
    </div>

    <?php
      $textInstructr = $groupDiplomado['texto_instrucoes_reingresso'];
      $btnPortalUrl = $groupDiplomado['url_do_botao_portal'];
      $btnPortalText = $groupDiplomado['texto_do_botao_portal'];
      $titleRequisitos = $groupDiplomado['titulo_requisitos'];
      $subtitleRequisitos = $groupDiplomado['subtitulo'];
      $documentRequisitos = $groupDiplomado['texto_documentos'];

      $subtitleRequisitosDispense = $groupDiplomado['subtitulo_dispensa'];
      $documentRequisitosDispense = $groupDiplomado['texto_documentos_dispensa'];
    ?>
    <div class="admission__content" data-tab-content="admission-reopening-2">
      <p class="admission__text admission__text--top">
        <?php echo $textInstructr; ?> 
      </p>
      
      <a href="<?php echo $btnPortalUrl; ?>" target="_blank" class="admission__button btn btn--pink">
        <?php echo $btnPortalText;?>
      </a>

      <div class="admission__requirements">
        <p class="requirements__title">
          <!--?php echo $titleRequisitos; ?-->
          Agora que você já solicitou o seu reingresso, é muito importante concluir a sua matrícula. Veja como é simples: 
        </p>

        <p class="requirements__subtitle">
          <!--?php echo $subtitleRequisitos; ?-->
          1.	Acesse o Sistema Acadêmico com seu login e senha, clique em “Histórico” e em seguida selecione novamente o concurso e clique em “Matricule-se”.
        </p>

        <p class="requirements__text">
          <!--?php echo $documentRequisitos; ?-->
          2.	Siga os passos para confirmar seus dados, dar aceite no contrato e efetuar o pagamento. Após aceite de contrato e pagamento, seu reingresso estará confirmado!
        </p>

        <br/><br/>

        <p class="requirements__subtitle">
          <!--?php echo $subtitleRequisitosDispense; ?-->
        </p>

        <p class="requirements__text">
          <!--?php echo $documentRequisitosDispense; ?-->
        </p>
      </div>
    </div>

    <?php if ($nextSteps && sizeof($nextSteps) > 0) : ?>

        <div class="admission__content" data-tab-content="admission-reopening-next">
          <?php echo $groupDiplomado['proximos_passos_resumo']; ?>

          <?php foreach($nextSteps as $step) : ?>
            <div class="admission__requirements">
              <?php echo $step["texto"]; ?>

              <?php if(!empty($step["texto_botao"])) : ?>
                <a href="<?php echo $step["url_botao"]; ?>" target="_blank" class="admission__button btn btn--pink"><?php echo $step["texto_botao"]; ?></a>
              <?php endif; ?> 

            </div>
          <?php endforeach; ?>
        </div>

    <?php endif ?>
  </div>
</section>
<div class="modal-video" id="video-reitora">
  <div class="modal-video__header">
    &nbsp;
    <a href="#video-reitora" rel="modal:close" class="modal-video__header__close">
      <span aria-hidden="true">&times;</span>
    </a>
  </div>
  <div class="modal-video__body">
    <iframe class="modal-video__body__video" src="<?php echo $urlVideo; ?>"
      title="YouTube video player" frameborder="0"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
      allowfullscreen></iframe>
  </div>
</div>

<style>
  .admission__reopening .admission__button {
    display:none;
  }
  .admission__button{
    display:none;
  }
</style>