                                    + '&landing=' + "UVA | Site | Evento"
                                    + '&ies=' + "UVA"
                                    + '&utmSource=' + landingSource
                                    + '&utmMedium=' + landingMedium
                                    + '&utmTerm=' + landingTerm
                                    + '&utmContent=' + landingContent
                                    + '&utmIP=' + landingIP
                                    + '&tipo=' + tipo
                                    + '&modal=' + modal
                                    + '&turno=' + turno
                                    + '&campus=' + campus
                                    + '&curso=' + curso
                                    + '&forma=' + forma
                                    + '&nome=' + $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(3) > input[type=text]').val()
                                    + '&sobrenome=' + $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(4) > input[type=text]').val()
                                    + '&email=' + email
                                    + '&cpf=' + cpf
                                    + '&celular=' + cel
                                    + '&empresa=' + "."
                                    + '&hutk=' + hutk
                                    + '&url_request=' + encodeURIComponent(window.location.href)
                                +'';


                                $.ajax({
                                    type: "POST",
                                async: false,
                                    url: "https://recursoslab.com/API/Hubspot/prod/contact.php",
                                    data: dadosHub
                                });
                                
                                

                                // BANCO INTERNO
                                var dadosInternos =
                                    + '999=' + "999"
                                    + '&landing=' + "UVA | Site | Evento"
                                    + '&ies=' + "UVA"
                                    + '&utmSource=' + landingSource
                                    + '&utmMedium=' + landingMedium
                                    + '&utmTerm=' + landingTerm
                                    + '&utmContent=' + landingContent
                                    + '&utmIP=' + landingIP
                                    + '&tipo=' + tipo
                                    + '&modal=' + modal 
                                    + '&turno=' + turno
                                    + '&campus=' + campus
                                    + '&curso=' + curso
                                    + '&forma=' + forma
                                    + '&nome=' + nome
                                    + '&email=' + email
                                    + '&cpf=' + cpf
                                    + '&celular=' + cel
                                    + '&hutk=' + hutk
                                    + '&url=' + encodeURIComponent(window.location.href)
                                +'';

                                $.ajax({
                                    type: "POST",
                                async: false,
                                    url: "https://recursoslab.com/API/leadsInternos/UVA/control/cadLead.php",
                                    data: dadosInternos,
                                    success: function(data) {
                                    console.log(data);
                                    //alert(data);

                                    }
                                });
                            
                            }
                            //FIM DISPAROS//


}


</script>

<div id="inscricao" class="modal modal--pink">
  <a href="#informacoes" rel="modal:close" class="modal__close desktop-only">&times;</a>
  <p class="modal__subtitle">Faça<br class="mobile-only" /> aqui sua<br class="mobile-only" /> inscrição</p>

  <form class="modal__form" name="inscri" id="inscri-header" method="POST" action="<?php echo $lyceymURL; ?>">
    <input type="hidden" id="et" name="et" value="5">
    <input type="hidden" id="codOferta" name="codOferta" value="">

    <div class="modal__input">
      <input required type="hidden" name="NOME_COMPLETO" placeholder="Primeiro Nome" />
      <input required type="text" name="NOME" placeholder="Primeiro Nome" />
    </div>

    <div class="modal__input">
      <input required type="text" name="SOBRENOME" placeholder="Sobrenome Completo" />
    </div>

    <div class="modal__input">
      <input required type="email" name="E_MAIL" placeholder="E-mail" />
    </div>

    <div class="modal__input">
      <input required type="hidden" name="DDD_FONE_CELULAR" />
      <input required type="hidden" name="FONE_CELULAR" />
      <input required type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" />
    </div>

    <div class="modal__input">
      <input required id="info-cpf" type="text" name="CPF" placeholder="CPF" />
    </div>

    <div class="modal__input">
      <select required id="inscri-entrance" name="ingresso">
        <?php include 'get-entrance.php'; ?>
      </select>
    </div>

    <div class="modal__input">
      <select required id="inscri-modality" name="modalidade" disabled="disabled">
        <option></option>
      </select>
    </div>

    <div class="modal__input">
      <select required id="inscri-campus" name="campus" disabled="disabled">
        <option></option>
      </select>
    </div>

    <div class="modal__input">
      <select required id="inscri-course" name="curso" disabled="disabled">
        <option></option>
      </select>
    </div>

    <div class="modal__input">
      <select onchange="getuserIP()" required id="inscri-turn" name="turno" disabled="disabled">
        <option></option>
      </select>
    </div>
    <style>
  .icon-container {
    position: relative;
    display: inline-block;
    margin: -2px 0 0 10px;
  }

  .icon-inscricao {
    border: 1px solid #ffffff;
    padding: 0 8px;
    border-radius: 50px;
    font-size: 11pt;
    scale: 0.9;
    cursor: pointer;
    color: #ffff;
    margin-top: 5px;
    margin-bottom: 15px;
  }

  .icon-container:hover .text,
  .icon-container:focus .text {
    display: block;
  }

  .text {
    display: none;
    position: absolute;
    background-color: white; /* fundo branco */
    border: 1px solid #004b78;
    padding: 10px;
    border-radius: 5px;
    top: 100%;
    left: 0;
    z-index: 1000;
    height: 165px;
    width: 302px;
  }
</style>

<div class="icon-container">
  <div class="icon-inscricao">i</div>
  <div class="text">Lembre-se: o curso de Reingresso é destinado a quem deseja reingressar no mesmo curso que saiu. Para ingressar em um novo curso, opte por uma das outras opções: vestibular, ENEM, transferência ou portador de diploma. </div>
</div>


    <div class="modal__checkbox" id="modal_checkbox_out_f" style="display: inline-flex;">
        <input class="termos-checkbox" name="terms" required="" type="checkbox" id="termos-checkbox-footer" onchange="checkboxFormInscricaoF()" style="margin-right:5px;height: auto;width: 14px;" checked="">
        <label style="color:#fff;" for="termos-checkbox-footer" class="text-checkbox">
            Li e aceito os <a class="text-checkbox__link" href="/politica-de-privacidade/" target="_blank">termos de uso e política de dados</a> da UVA.
        </label>
    </div>

    <div class="modal__buttons">
      <a href="#informacoes" rel="modal:close" class="modal__back">Voltar</a>
      <button class="btn btn--blue" type="button" name="inscri-submit-before" id="inscri-submit-before" disabled>Continuar Inscrição</button>
      <button class="btn btn--blue" type="button" name="inscri-submit" id="inscri-submit" style="display: none;">Continuar Inscrição</button>
    </div>
  </form>