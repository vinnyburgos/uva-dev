<?php
   $groupBanner = get_field('banner');
   $imagemDesktopUrl = $groupBanner['banner_desktop']['url'];
   $imagemDesktopAlt = $groupBanner['banner_desktop']['alt'];
   $imagemMobileUrl = $groupBanner['banner_mobile']['url'];
   $imagemMobileAlt = $groupBanner['banner_mobile']['alt'];
   ?>
<section class="banner">
   <img class="banner__image desktop-only" src="<?php echo $imagemDesktopUrl; ?>"
      alt="<?php echo $imagemDesktopAlt; ?>" />
   <img class="banner__image mobile-only" src="<?php echo $imagemMobileUrl; ?>" alt="<?php echo $imagemMobileAlt; ?>" />
</section>
<section class="simulator">
   <?php
      $groupIntro = get_field("introducao");
      $titleIntro = $groupIntro['titulo_intro'];
      $textIntro = $groupIntro['texto_intro'];
      ?>
   <div class="simulator__body">
      <div>
         <h1 class="simulator__title">
            <?php echo $titleIntro; ?>
         </h1>
         <p class="simulator__paragraph">
            <?php echo $textIntro; ?>
         </p>
      </div>
      <?php
         $groupForm = get_field("textos_formulario");
         $titleForm = $groupForm['titulo_formulario'];
         $subtitleForm = $groupForm['subtitulo_formulario'];
         ?>
      <div class="simulator__simule" id="simulador-simule">
         <form method="post" id="form-desconto" name="form-desconto" class="simulator__form">
            <input name="origem" value="OLBR-5060" class="hidden valid" id="origem" aria-invalid="false">
            <input type="text" name="campanha" class="hidden" value="" id="campanha">
            <div class="simulator__form-flex">
               <div>
                  <select class="form-control" name="modal" id="modal" onchange="buscaTipo();resetaa();" >
                     <option value="">Modalidade</option>
                     <option value="presencial">Presencial</option>
                     <option value="virtual">A distância</option>
                     <option value="MIX">Semipresencial</option>
                  </select>
               </div>
               <div>
                  <select name="tipo" id="tipo" onchange="buscaCampus();resetaa1();" >
                     <option value="">Tipo de Programa</option>
                     <!--<option value="grad">Graduação</option>
                        <option value="pos">Pós-graduação</option>-->
                  </select>
               </div>
               <div>
                  <select id="campus" onchange="buscaTurno();resetaa2();" >
                     <option value="">Campus</option>
                  </select>
               </div>
               <div>
                  <select name="turno" id="turno">
                     <option value="">Turno</option>
                  </select>
               </div>
               <div>
                  <select name="curso" id="curso" >
                     <option value="">Curso de interesse</option>
                  </select>
               </div>
               <div>
                  <select name="forma" id="forma">
                     <option value="">Forma de ingresso</option>
                  </select>
               </div>
               <div>
                  <input type="text" name="nome" pattern="[A-Za-zÀ-ú ]+$" id="nome" placeholder="Nome completo" >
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
                  <input name="celtag" id="celflag" class="hidden">
               </div>
               <div>
                  <p style="color: #fff;">Como você prefere ser contatado?</p>
                  <select required id="info-contact-crm-sim" name="info-contact-crm-sim">
                    <option selected value="whatsapp">WhatsApp</option>
                    <option value="email">E-mail</option>
                    <option value="telefone">Telefone</option>
                    <option value="qualquer">Qualquer</option>
                  </select>
               </div>
            </div>
            <style>
  .icon-container {
    position: relative;
    display: inline-block;
    margin: -2px 0 0 10px;
  }

  .icon {
    border: 1px solid #004b78 !important;
    padding: 0 8px;
    color: #004b78 !important;
    border-radius: 50px;
    font-size: 11pt;
    scale: 0.9;
    cursor: pointer;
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
    width: 590px;
  }
</style>

<div class="icon-container" style="display: none;">
  <div class="icon">i</div>
  <div class="text">“Destinado a quem deseja reingressar no mesmo curso que saiu. Para ingressar em um novo curso, opte por uma das outras opções: vestibular, ENEM, transferência ou portador de diploma.</div>
</div>
            <div class="simulator__check">
               <input style="" aria-required="true" type="checkbox" id="termos_aceite" name="scales" class="styled" checked required>
               <label for="simulator-check">Li e aceito os <a href="/politica-de-privacidade" target="_blank">termos de uso e política de dados</a> da UVA.</label>
            </div>


            <button type="button" name="button_descubra" class="simulator__button btn btn--pink" id="descubra">Descobrir meu desconto</button>
         </form>
         
      </div>
      
      <div class="simulator__sucess" id="resultado">
         <div class="sucess__wrapper" >
               <div class="box-formulario">
                  <div class="box-resultado">
                     <div class="divresult" id="desconto"></div>
                   	 <p id="novoLegal2" class="simulador-texto-2"></p>
                     <div style="display:flex;margin-top:25px">
                     <div class="botaoenviar" style="margin-right: 20px">
                       <a class="btn btn--pink"  href="/faca-sua-inscricao">Faça já a sua inscrição</a></a/>
                     </div>
               <div class="botaoenviar">
                     <?php if($linkButtonAboutCourse) : ?>
                  <a href="<?php echo $linkButtonAboutCourse; ?>?" class="btn btn--pink">Conhecer curso</a>
                      <?php endif;?>
                  <?php if(!$linkButtonAboutCourse) : ?>
                 <a href="<?php the_permalink(); ?>?" class="btn btn--pink">Conhecer curso</a>
                     <?php endif;?>
               </div>
                  </div>
                  </div>
                  <div class="aviso">
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!--
      <div class="simulator__sucess" id="resultado">
        <div class="sucess__wrapper">
          <div class="box-formulario">
            <div class="box-resultado">
              <div class="divresult" id="desconto">
              <h3>Parabéns!</h3>
              <p style="display: inline;">Com a sua aprovação no vestibular, você pode estudar <b>ADMINISTRAÇÃO</b>, na modalidade <b>a distância</b> em <span style="text-transform: uppercase; display: inline-block;">Campus Barra</span> (virtual), com um desconto exclusivo: </p>
              <h1><strong>R$99</strong> na primeira mensalidade</h1>
              <h4><img src="https://localhost:8083/wp-content/themes/uva-theme/simulador/tradicional/img/icone-mais.svg" alt="icone mais"></h4>
              <h2><strong>69%</strong> EM TODO CURSO*<br><span>valor da mensalidade com desconto: <strong>R$</strong><strong>129</strong></span></h2></div>
              <div class="botaoenviar">
                <a class="btn btn--pink" id="inscricao" target="blank" href="https://hmlsite.uva.br/inscricao-vestibular-online/">Faça já a sua inscrição</a>
              </div>
            </div>
            <div class="aviso"><p>*Atenção: Oferta válida até 09/07/2022 apenas para o curso, o campus, o turno e a forma de ingresso aqui selecionados. Válido para todo curso mediante a manutenção do Coeficiente de rendimento acadêmico (CR) igual ou superior a 6. Se tiver dúvidas, mande um <a style="color: #d23172;" href="https://api.whatsapp.com/send?phone=552125748888&amp;">WhatsApp</a> ou ligue para 21 2574-8888.</p></div>
          </div>
        </div>
      </div>
      -->
   </div>
   <?php include 'course-suggestions-simulator.php'; ?>
</section>