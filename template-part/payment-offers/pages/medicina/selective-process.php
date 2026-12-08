<?php
  $valueSectionSelectiveProcess = get_field("valor");
  $subtituloSectionSelectiveProcess = get_field("subtitulo_selective_process");
  $descricaoSectionSelectiveProcess = get_field("descricao_selective_process");
  $fotoSectionSelectiveProcess = get_field("imagem_selective_process")[url];
  $urlSectionSelectiveProcessEdital = get_field("arquivo_do_edital")[url];
  $urlSectionSelectiveProcessInscrevase = get_field("url_inscrevase");
?>
<section class="selective-process" id="selective-process">
  <div class="selective-process__content">
    <h5 class="selective-process__content__title">PROCESSO SELETIVO</h5>
    <div class="selective-process__content__wrapper">
      <div class="selective-process__content__column">
        <div>
          <h5 class="selective-process__content__subtitle"><?php echo $subtituloSectionSelectiveProcess ?></h5>
          <div class="selective-process__content__description">
            <?php echo $descricaoSectionSelectiveProcess ?>
          </div>
        </div>
        <div class="selective-process__content__buttons">
          <a href="#modal-edital" rel="modal:open" class="btn btn--pink btn-edital">
            Veja o Edital
          </a>

          <a href="<?php echo $urlSectionSelectiveProcessInscrevase ?>" class="btn btn--pink btn-inscrevase">
            Inscreva-se
          </a>
        </div>
      </div>
      <div class="selective-process__content__column">
        <div class="selective-process__content__img">
          <img src="<?php echo $fotoSectionSelectiveProcess?>" alt="">
        </div>
        <section class="simulator">
          <div class="simulator__simule" id="simulador-simule">
            <form method="post" id="form-desconto" name="form-desconto" class="simulator__form">
                <input name="origem" value="OLBR-5060" class="hidden valid" id="origem" aria-invalid="false">
                <input type="text" name="campanha" class="hidden" value="" id="campanha">

                <a style="text-decoration: none" class="graduation__tab__title"><b><font color="#004b78">DESCUBRA O VALOR E MAIS INFORMAÇÕES</font></b></a>

                <div class="simulator__form-flex">
                  <div class="hidden">
                    <select value="presencial" class="form-control valid" name="modal" id="modal" onchange="buscaTipo();resetaa();" aria-invalid="false">
                      <option value="">Modalidade</option>
                      <option value="presencial" selected>Presencial</option>
                      <option value="virtual">A distância</option>
                      <option value="MIX">Semipresencial</option>
                    </select>
                  </div>
                    <div class="hidden">
                      <select name="tipo" id="tipo" onchange="buscaCampus();resetaa1();" >
                        <option value="">Tipo de Programa</option>
                        <option value="grad" selected>Graduação</option>
                      </select>
                  </div>
                  <div class="hidden">
                      <select id="campus" onchange="buscaTurno();resetaa2();" value="321">
                        <option value="321" selected>Campus</option>
                      </select>
                  </div>
                  <div class="hidden">
                      <select name="turno" id="turno" value="4">
                        <option value="4" selected>Turno</option>
                      </select>
                  </div>
                  <div class="hidden">
                      <select name="curso" id="curso" value="03.110;ODONTOLOGIA;PRE-BAC;74995">
                        <option value="03.110;ODONTOLOGIA;PRE-BAC;74995" selected>Curso de interesse</option>
                      </select>
                  </div>




                  

                  <div style="grid-column: span 2;">
                      <input style="width: 100%;" type="text" name="nome" pattern="[A-Za-zÀ-ú ]+$" id="nome" placeholder="Nome completo" >
                  </div>
                  <div>
                      <input type="text" name="email" class="form-control" placeholder="E-mail" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$" id='email'>
                  </div>
                  <div>    
                      <input type="text" name="cpf" class="form-control" placeholder="CPF"  required='true' id='cpf' >
                      <input name="cpfflag" id="cpfflag" class="hidden">
                  </div>
                  <div>
                      <input type="tel" name="celular" class="form-control " placeholder="Celular"   id='celular'>
                  </div>
                  <div> 
                      <input name="celtag" id="celflag" class="hidden">
                      <select name="forma" id="forma" class="form-control" >
                        <option disabled selected>Forma de Ingresso</option>
                        <option value="EN">ENEM</option>
    					<option value="TE">Transferência Externa</option>
                        <option value="UOV">Vestibular</option>
                      </select>
                  </div>







                  <div>

                  </div>
                </div>
                <div class="simulator__check">
                  <input style="" aria-required="true" type="checkbox" id="termos_aceite" name="scales" class="styled" required>
                  <label for="termos_aceite">Li e aceito os <a href="/politica-de-privacidade" target="_blank">termos de uso e política de dados</a> da UVA.</label>
                </div>
                <button type="button" name="button_descubra" class="simulator__button btn btn--blue" id="descubra">Descubra</button>
            </form>

          </div>
          <div class="simulator__sucess" id="resultado">
            <div class="sucess__wrapper" style="margin: 0;">
              <div class="box-formulario">
                  <div class="box-resultado">
                    <div class="divresult" id="desconto" style="display: none;"></div>
                    <div class="divresultstatic" style="min-height: 194px;">
                      <div>
                        <h5><b>Curso:</b> Medicina</h5>
                        <h5><b>Modalidade:</b> Presencial</h5>
                        <h3 style="width: 120%;"><b>Valor:</b> R$ <?php echo $valueSectionSelectiveProcess; ?></h3>
                      </div>
                      <div>
                        <h5><b>Turno:</b> Integral</h5>
                        <h5><b>Campus:</b> Botafogo</h5>
                      </div>
                    </div>
                    <div style="margin-bottom: 20px;font-size: 16pt;font-weight: 500;">
                      Aproveite 5% de desconto de lançamento do curso e pague:
                      <br><br>
                      <b style="font-size: 23pt;color: #004B78;">R$14.155,00</b> /mês
                    </div>
                    <div class="botaoenviar">
                      <a href="https://uva.econrio.com.br/modulo/login/src/view/action/LoginIniciaAction.php?codEvento=23047" target="_blank"  class="btn btn--blue" id="inscricaoMed">Conclua sua inscrição</a>
                    </div>
                    <div id="legal_med" style="font-size: 0.9em;">
                    </div>
                    <style>
                      div#legal_med {
                          margin-bottom: 15px;
                          font-weight: 500;
                      }
                    </style>
                  </div>
              </div>
            </div>
          </div>
        </section>
      </div>
    </div>
  </div>
</section>

<div class="modal-video" id="modal-edital">
  <div class="modal-video__header">
    &nbsp;
    <a href="#modal-edital" rel="modal:close" class="modal-video__header__close">
      <span aria-hidden="true">&times;</span>
    </a>
  </div>
  <div class="modal-video__body">
    <embed src="<?php echo $urlSectionSelectiveProcessEdital ?>" width="100%" height="100%" type="application/pdf">
  </div>
</div>