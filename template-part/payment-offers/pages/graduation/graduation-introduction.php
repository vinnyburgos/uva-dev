<?php
  $graduationIntroductionText = get_field("introduction_text");

  $groupGraduacaoPresencial = get_field('resumo_graduacao_presencial');
  $imagemUrlGraduacaoPresencial = $groupGraduacaoPresencial['imagem'];
  $tituloGraduacaoPresencial = $groupGraduacaoPresencial['titulo'];
  $resumoGraduacaoPresencial = $groupGraduacaoPresencial['resumo'];

  $groupGraduacaoSemiPresencial = get_field('resumo_graduacao_semipresencial');
  $imagemUrlGraduacaoSemiPresencial = $groupGraduacaoSemiPresencial['imagem'];
  $tituloGraduacaoSemiPresencial = $groupGraduacaoSemiPresencial['titulo'];
  $resumoGraduacaoSemiPresencial = $groupGraduacaoSemiPresencial['resumo'];

  $groupGraduacaoADistancia = get_field('resumo_graduacao_a_destancia');
  $imagemUrlGraduacaoADistancia = $groupGraduacaoADistancia['imagem'];
  $tituloGraduacaoADistancia = $groupGraduacaoADistancia['titulo'];
  $resumoGraduacaoADistancia = $groupGraduacaoADistancia['resumo'];
?>

<section class="section-duvidas graduation__introduction">
  <div class="wrapper section-duvidas__wrapper">

    <div class="graduation__introduction__column">
      <div class="section-duvidas__title">
        <h1 class="title title--duvidas circle-title circle-title--pink">Graduação UVA</h1>
      </div>

      <div class="graduation__introduction__text">
        <?php echo $graduationIntroductionText; ?>
      </div>

      <div class="graduation__introduction__resumo">
        <div class="column">
          <img src="https://hmlsite.uva.br/conteudo/graduacao-presencial.png" alt="">
          <h5>Graduação Presencial</h5>
          <p>
            Aulas presenciais e toda a infraestrutura a campus oferece.
          </p>
        </div>
        <div class="column">
          <img src="https://hmlsite.uva.br/conteudo/graduacao-semipresencial.png" alt="">
          <h5>Graduação Semipresencial</h5>
          <p>
            Algumas aulas online e ao vivo. Outras presenciais, no campus.
          </p>
        </div>
        <div class="column">
          <img src="https://hmlsite.uva.br/conteudo/graduacao-a-distancia.png" alt="">
          <h5>Graduação a Distância</h5>
          <p>
            Aulas pré-gravadas para assistir no seu tempo e de onde quiser.
          </p>
        </div>
      </div>
    
    
      <div class="graduation__introduction__resumo">
        <div class="column">
          <img src="<?php echo $imagemUrlGraduacaoPresencial; ?>" alt="">
          <h5><?php echo $tituloGraduacaoPresencial; ?></h5>
          <p>
            <?php echo $resumoGraduacaoPresencial; ?>
          </p>
        </div>
        <div class="column">
          <img src="<?php echo $imagemUrlGraduacaoSemiPresencial; ?>" alt="">
          <h5><?php echo $tituloGraduacaoSemiPresencial; ?></h5>
          <p>
            <?php echo $resumoGraduacaoSemiPresencial; ?>
          </p>
        </div>
        <div class="column">
          <img src="<?php echo $imagemUrlGraduacaoADistancia; ?>" alt="">
          <h5><?php echo $tituloGraduacaoADistancia; ?></h5>
          <p>
            <?php echo $resumoGraduacaoADistancia; ?>
          </p>
        </div>
      </div>
    </div>

    <div class="graduation__introduction__column">
      <section class="simulator">
        <div class="simulator__simule" id="simulador-simule">
          <form method="post" id="form-desconto" name="form-desconto" class="simulator__form">
              <input name="origem" value="OLBR-5060" class="hidden valid" id="origem" aria-invalid="false">
              <input type="text" name="campanha" class="hidden" value="" id="campanha">

              <a href="#" style="text-decoration: none" class="graduation__tab__title"><b><font color="#004b78" size="+3">Simule seu desconto aqui</font></b></a>
              <p class="simulator__form__p">Preencha os campos abaixo:</p>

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
              </div>
              <div class="simulator__check">
                <input style="" aria-required="true" type="checkbox" id="termos_aceite" name="scales" class="styled" required>
                <label for="termos_aceite">Li e aceito os <a href="/politica-de-privacidade" target="_blank">termos de uso e política de dados</a> da UVA.</label>
              </div>
              <button type="button" name="button_descubra" class="simulator__button btn btn--pink" id="descubra">Descobrir meu desconto</button>
          </form>

        </div>
        <div class="simulator__sucess" id="resultado">
         <div class="sucess__wrapper">
            <div class="box-formulario">
                <div class="box-resultado">
                  <div class="divresult" id="desconto"></div>
                  <div class="botaoenviar">
                      <a class="btn btn--pink" id="inscricao" target="blank">Faça já a sua inscrição</a>
                  </div>
                </div>
                <div class="aviso">
                </div>
            </div>
          </div>
         </div>
      </section>
  </div>


</section>


<style>
  .graduation__introduction__column:first-of-type {
margin-right: 16px;
margin-bottom: -57px;

</style>