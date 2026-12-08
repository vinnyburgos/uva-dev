<?php
// Campos básicos
$valueSectionSelectiveProcess          = get_field('valor');
$subtituloSectionSelectiveProcess      = get_field('subtitulo_selective_process') ?: '';
$descricaoSectionSelectiveProcess      = get_field('descricao_selective_process') ?: '';

$img_sel                               = get_field('imagem_selective_process');
$fotoSectionSelectiveProcess           = is_array($img_sel) ? ($img_sel['url'] ?? '') : '';

$edital                                = get_field('arquivo_do_edital');
$urlSectionSelectiveProcessEdital      = is_array($edital) ? ($edital['url'] ?? '') : '';

$urlSectionSelectiveProcessInscrevase  = get_field('url_inscrevase') ?: '';
$urlSelectionEditalEnem                = get_field('botao_edital1') ?: '';
$urlSelectionEditalTransferencia       = get_field('botao_edital2') ?: '';
$urlSelectionEdital3       = get_field('botao_edital_3') ?: '';
$urlSelectionEdital4       = get_field('botao_edital_4') ?: '';

// Card 1
$fundo_card_1   = get_field('ebook_fundo_card_1');
$titulointerno  = get_field('ebook_titulo') ?: '';
$textoebook     = get_field('ebook_texto') ?: '';
$titulo1        = get_field('ebook_titulo_interno') ?: '';
$url01          = get_field('botao_ebook_medicina_') ?: '';

// Card 2 (mantidos os nomes originais para não quebrar ACF já existentes)
$fundo_card_2   = get_field('ebook_fundo_card_2');
$titulointerno2 = get_field('ebook_titulo_2') ?: '';
$textoebook2    = get_field('ebook_texto_2') ?: '';
$titulo2        = get_field('ebook_titulo_2') ?: '';
$url02          = get_field('botao_ebook_medicina__2') ?: '';

// Card 3
$fundo_card_3   = get_field('ebook_fundo_card_3');
$titulointerno3 = get_field('ebook_titulo_interno_3') ?: '';
$textoebook3    = get_field('ebook_texto_3') ?: '';
$titulo3        = get_field('ebook_titulo_3') ?: '';
$url03          = get_field('botao_ebook_medicina__3') ?: '';
?>
<section class="selective-process" id="selective-process">
  <div class="selective-process__content">
    <h5 class="selective-process__content__title">PROCESSO SELETIVO</h5>
    <div class="selective-process__content__wrapper">
      <div class="selective-process__content__column">
        <div>
          <h5 class="selective-process__content__subtitle"><?php echo esc_html($subtituloSectionSelectiveProcess); ?></h5>
          <div class="selective-process__content__description">
            <?php echo wp_kses_post($descricaoSectionSelectiveProcess); ?>
          </div>
        </div>
        <div class="selective-process__content__buttons">
          <!-- Botão de dropdown acessível -->
          <a id="menucontainer" role="button" tabindex="0" onclick="turnDropdownEditalMedOn()" class="btn btn--pink btn-edital">Veja os editais</a>

          <div id="menudisplay" style="display:none;">
            <!-- Caso queira voltar para URLs dinâmicas via ACF, descomente este bloco e remova o bloco fixo abaixo
            <ul class="dropdown-edital-medicina">
              <li class="dropdown-edital-medicina-li">
                <a href="<?php echo esc_url($urlSelectionEditalEnem); ?>" target="_blank" rel="noopener" style="margin-right:0;" class="edital-drop-inside">Enem e Vestibular</a>
              </li>
              <li class="dropdown-edital-medicina-li">
                <a href="<?php echo esc_url($urlSelectionEditalTransferencia); ?>" target="_blank" rel="noopener" style="margin-right:0;" class="edital-drop-inside">Transferência Externa e Portador de Diploma</a>
              </li>
            </ul>
            -->
            <ul class="dropdown-edital-medicina">
              <li class="dropdown-edital-medicina-li">
                <a href="<?php echo esc_url($urlSelectionEditalEnem); ?>" target="_blank" rel="noopener" style="margin-right: 0;" class="edital-drop-inside">Vestibular</a>
              </li>
              <li class="dropdown-edital-medicina-li">
                <a href="<?php echo esc_url($urlSelectionEditalTransferencia); ?>" target="_blank" rel="noopener" style="margin-right: 0;" class="edital-drop-inside">Enem e Certificações Internacionais</a>
              </li>
              <li class="dropdown-edital-medicina-li">
                <a href="<?php echo esc_url($urlSelectionEdital3); ?>" target="_blank" rel="noopener" style="margin-right: 0;" class="edital-drop-inside">Transferência Externa e Portador de Diploma</a>
              </li>
              <li class="dropdown-edital-medicina-li">
                <a href="<?php echo esc_url($urlSelectionEdital4); ?>" target="_blank" rel="noopener" style="margin-right: 0;" class="edital-drop-inside">Reingresso</a>
              </li>
            </ul>
          </div>

          <style>
             @media (max-width: 900px) {
            .page-medicina .selective-process__content__buttons .btn {
              margin-top: 10px !important;

            }
          }

            
            .page-medicina .selective-process__content__buttons .btn { position: relative; margin-top: -83px; }
            .page-medicina .selective-process__content__buttons .btn::after {
              content: '';
              width: 10%;
              height: 30%;
              position: absolute;
              right: 27px;
              top: 24px;
              transform: rotate(90deg) scale(1.4);
              color: #fff;
              transition: .3s ease;
              display: flex;
              justify-content: center;
              align-items: center;
              border: none;
            }
            .page-medicina .selective-process__content__buttons .btn.btn-edital::before {
              content: 'Veja os editais';
              position: absolute;
              left: -10px;
            }
            .page-medicina .selective-process__content__buttons .btn.btn-edital::after {
              content: '>';
            }
            .page-medicina .selective-process__content__buttons .btn:hover::after {
              color: #004b78;
              font-size: 16px;
            }
            .page-medicina .selective-process__content__buttons .btn.btn-inscrevase::after {
              content: ' ';
              display: none;
            }
            .dropdown-edital-medicina {
              list-style-type: none;
              padding: 0;
              margin: 0;
              margin-top: -111px;
            }
            .dropdown-edital-medicina-li {
              padding: 18px 1px;
              border-bottom: 1px solid #004b78;
              background-color: #8cd5be;
            }
            .dropdown-edital-medicina-li:hover {
              cursor: pointer;
            }
            .edital-drop-inside {
              padding: 18px 60px;
              padding-left: 15px;
              text-decoration: none;
              color: #004b78 !important;
              font-weight: 600;
              display: block;
            }
            .edital-drop-inside:hover {
              color: #fff !important;
            }
            #menudisplay {
              position: absolute;
              box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
              z-index: 99;
              margin-top: 101px;
              margin-left: 0;
            }
            @media (max-width: 900px) {
              #menudisplay {
                margin-top: 81px;
                margin-left: 57px;
              }
            }
          </style>

          <script>
            function turnDropdownEditalMedOn() {
              const menu = document.getElementById('menudisplay');
              menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
            }
            // Acessível via teclado
            document.addEventListener('DOMContentLoaded', function() {
              const btn = document.getElementById('menucontainer');
              if (btn) {
                btn.addEventListener('keydown', function(e){
                  if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); turnDropdownEditalMedOn(); }
                });
              }
            });
            // Clique fora para fechar
            window.addEventListener('click', function(event) {
              const menu = document.getElementById('menudisplay');
              const btn  = document.getElementById('menucontainer');
              if (menu && menu.style.display === 'block') {
                if (!menu.contains(event.target) && event.target !== btn) {
                  menu.style.display = 'none';
                }
              }
            });
          </script>

          <a href="<?php echo esc_url($urlSectionSelectiveProcessInscrevase); ?>" class="btn btn--pink btn-inscrevase">Inscreva-se</a>
        </div>
      </div>

      <div class="selective-process__content__column">
        <div class="selective-process__content__img">
          <img src="<?php echo esc_url($fotoSectionSelectiveProcess); ?>" alt="">
        </div>

        <section class="simulator">
          <div class="simulator__simule" id="simulador-simule">
            <form method="post" id="form-desconto" name="form-desconto" class="simulator__form">
              <input type="hidden" name="origem"   value="OLBR-5060" id="origem">
              <input type="hidden" name="campanha" value="" id="campanha">

              <a style="text-decoration: none" class="graduation__tab__title"><b><span style="color:#004b78;">DESCUBRA O VALOR E MAIS INFORMAÇÕES</span></b></a>

              <div class="simulator__form-flex">
                <div class="hidden">
                  <select aria-required="true" required class="form-control valid" name="modal" id="modal" onchange="buscaTipo();resetaa();">
                    <option value="">Modalidade</option>
                    <option value="presencial" selected>Presencial</option>
                    <option value="virtual">A distância</option>
                    <option value="MIX">Semipresencial</option>
                  </select>
                </div>
                <div class="hidden">
                  <select name="tipo" id="tipo" onchange="buscaCampus();resetaa1();" aria-required="true" required>
                    <option value="">Tipo de Programa</option>
                    <option value="grad" selected>Graduação</option>
                  </select>
                </div>
                <div class="hidden">
                  <select aria-required="true" required id="campus" onchange="buscaTurno();resetaa2();">
                    <option value="321" selected>Campus</option>
                  </select>
                </div>
                <div class="hidden">
                  <select aria-required="true" required name="turno" id="turno">
                    <option value="4" selected>Turno</option>
                  </select>
                </div>
                <div class="hidden">
                  <select aria-required="true" required name="curso" id="curso">
                    <option value="03.110;ODONTOLOGIA;PRE-BAC;74995" selected>Curso de interesse</option>
                  </select>
                </div>

                <div style="grid-column: span 2;">
                  <input style="width: 100%;" type="text" name="nome" pattern="[A-Za-zÀ-ú ]+$" id="nome" placeholder="Nome completo" aria-required="true" required>
                </div>
                <div>
                  <input type="email" name="email" class="form-control" placeholder="E-mail" id="email" aria-required="true" required>
                </div>
                <div>
                  <input type="text" name="cpf" class="form-control" placeholder="CPF" aria-required="true" required id="cpf">
                  <input type="hidden" name="cpfflag" id="cpfflag">
                </div>
                <div>
                  <input type="tel" name="celular" class="form-control" placeholder="Celular" aria-required="true" required id="celular">
                </div>
                <div>
                  <input type="hidden" name="celtag" id="celflag">
                  <select name="forma" id="forma" class="form-control" aria-required="true" required>
                    <option disabled selected>Forma de Ingresso</option>
                    <option value="EN">ENEM</option>
                    <option value="PD">Portador de Diploma</option>
                    <option value="TE">Transferência Externa</option>
                    <option value="UOV">Vestibular Presencial</option>
                    <option value="UOV_O">Vestibular On-line</option>
                    <option value="CI">Certificações Internacionais</option>
                  </select>
                </div>
                <div></div>
              </div>

              <div class="simulator__check">
                <input aria-required="true" type="checkbox" id="termos_aceite" name="scales" class="styled" required>
                <label for="termos_aceite">Li e aceito os <a href="/politica-de-privacidade" target="_blank" rel="noopener">termos de uso e política de dados</a> da UVA.</label>
              </div>

              <button type="button" name="button_descubra" class="simulator__button btn btn--blue" id="descubra">Descubra</button>
            </form>
          </div>

          <div class="simulator__sucess" id="resultado">
            <div class="sucess__wrapper" style="margin:0;padding-bottom:20px;padding-top:30px;">
              <div class="box-formulario">
                <div class="box-resultado">
                  <div class="divresult" id="desconto" style="display:none;"></div>
                  <div class="divresultstatic">
                    <div>
                      <h5><b>Curso:</b> Medicina</h5>
                      <h5><b>Modalidade:</b> Presencial</h5>
                      <div style="width:190%;margin-bottom:-20px;font-size:14pt;font-weight:500;color:#555;">Aproveite 12% de desconto:</div>
                      <h3 style="margin-top:20px;font-size:1.3em;margin-bottom:20px;"><b>Valor:</b> De <s>R$ 15.347/mês</s> por R$ 13.505,36/mês</h3>
                      <div style="width:190%;margin-bottom:-5px;font-size:14pt;font-weight:500;color:#555;">+5% de desconto</div>
                      <h3 style="margin-bottom:20px;width:150%;font-size:24px;"><b>Valor:</b> De <s>R$ 13.505,36/mês</s><br> por R$ 12.830,09/mês</h3>
                      <h4 id="pagBoleto" style="margin:10px 0;margin-top:-15px;width:150%;font-size:11pt;font-weight:500;color:#555;">Para pagamentos realizados até o dia do vencimento do boleto.</h4>
                      <h4 id="pagBoletoTE" style="margin:10px 0;margin-top:-15px;width:150%;font-size:11pt;font-weight:500;color:#555;"></h4>
                      <div id="novoLegal" style="width:190%;margin-bottom:20px;font-size:14pt;font-weight:500;"></div>
                    </div>
                    <div>
                      <h5><b>Turno:</b> Integral</h5>
                      <h5><b>Campus:</b> Botafogo</h5>
                    </div>
                  </div>

                  <div class="botaoenviar">
                    <a href="http://econ.rio.br/uva25-2" target="_blank" rel="noopener" class="btn btn--blue" id="inscricaoMed">Conclua sua inscrição</a>
                  </div>

                  <div id="legal_med"></div>

                  <style>
                    @media screen and (min-width: 768px) {
                      .selective-process__content__column {
                        height: 925px;
                      }
                    }
                    div#legal_med {
                      margin-bottom: 15px;
                      font-weight: 500;
                      font-size: 14px;
                    }
                  </style>
                  <script>
                  // espaço reservado para scripts do resultado, se necessário
                  </script>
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
    <embed src="<?php echo esc_url($urlSectionSelectiveProcessEdital); ?>" width="100%" height="100%" type="application/pdf">
  </div>
</div>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Seção Sicoob</title>

  <style>
    /* ===== Base ===== */
    *, *::before, *::after { box-sizing: border-box; }
    body { margin: 0; font-family: futura-pt, sans-serif; }

    :root{
      --bg: #59d4c3;        /* ajuste fino do verde-água */
      --title: #0b3f5f;     /* azul escuro do título */
      --text: #0e4e6d;      /* azul do texto */
      --btn: #0b3f5f;       /* botão */
      --btnHover: #07324b;
      --card: #ffffff;
      --shadow: 0 10px 24px rgba(0,0,0,.12);
      --bullet: rgba(11,63,95,.9);
    }

    /* ===== Seção ===== */
    .sicoob-hero{
      width: 100%;
      background: #8cd5be;
      padding: 28px 0;
      border-bottom: 2px solid rgba(0,0,0,.25);
      max-width: 1699px;
      margin: 0 auto;
    }

    /* “margem do site”: centraliza e limita largura */
    .sicoob-hero__container{
      max-width: 90%;
      margin: 0 auto;
      padding: 0 24px;     /* “gutter” lateral */
      display: flex;
      gap: 34px;
      align-items: center;
    }

    /* ===== Coluna esquerda ===== */
    .sicoob-hero__content{
      flex: 1 1 52%;
      color: var(--text);
      margin-left: -56px;

    }

    .sicoob-hero__title{
      margin: 0 0 12px 0;
      letter-spacing: .5px;
      line-height: 1.03;
      font-size: 27px;
      color: var(--title);
      text-transform: uppercase;
      margin-left: -1px;
    }

    .sicoob-hero__text{
      margin: 0 0 10px 0;
      font-size: 18px;
      line-height: 1.45;
      max-width: 560px;
    }

    .sicoob-hero__whats{
      color: #1f7a49;
      font-weight: 700;
      text-decoration: none;
    }
    .sicoob-hero__whats:hover{ text-decoration: underline; }

    .sicoob-hero__subtitle{
      margin: 14px 0 10px;
      font-size: 18px;
      font-weight: 700;
      color: var(--title);
    }

    @media (max-width: 768px) {
  .sicoob-hero__content {
    margin-left: 0 !important;
    flex: 1 1 100%;
    padding: 16px;
    box-sizing: border-box;
  }

  .sicoob-hero__img{
    width: 104%;
  }
}

    .sicoob-hero__list{
      list-style: none;
      margin: 0 0 18px 0;
      padding: 0;
      max-width: 600px;
      color: #000000;
    }

    .sicoob-hero__list li{
      position: relative;
      padding-left: 20px;
      margin: 6px 0;
      font-size: 18px;
      line-height: 1.55;
    }

    .sicoob-hero__list li::before{
      content: "";
      position: absolute;
      left: 0;
      top: .55em;
      width: 10px;
      height: 10px;
      border: 2px solid var(--bullet);
      border-radius: 999px;
      transform: translateY(-50%);
      background: #000000;

    }

    .sicoob-hero__btn{
      display: inline-block;
      background: var(--btn);
      color: #fff;
      text-decoration: none;
      font-weight: 600;
      font-size: 13px;
      padding: 10px 16px;
      border-radius: 6px;
      text-transform: uppercase;
      box-shadow: 0 2px 0 rgba(0,0,0,.2);
      white-space: nowrap;
    }
    .sicoob-hero__btn:hover{ background: var(--btnHover); }

    
    .sicoob-hero__media{
      flex: 1 1 48%;
      display: flex;
      justify-content: flex-end;
    }



    .sicoob-hero__img{
      width: 110%;
      height: auto;
      display: block;
      border-radius: 2px;
      margin-top: -4px;    
    }

    /* ===== Responsivo ===== */
    @media (max-width: 860px){
      .sicoob-hero__container{
        flex-direction: column;
        align-items: stretch;
      }
      .sicoob-hero__media{
        justify-content: center;
      }
      .sicoob-hero__btn{
        white-space: normal;
        text-align: center;
      }
      .sicoob-hero__text,
      .sicoob-hero__list{
        max-width: none;
        color: #000000;
      }
    }

    @media (min-width: 1280px) {
      .page-medicina .selective-process__content__description {
        max-height: 500px;
      }
    }
    @media (max-width: 1480px) {
      a.btn.btn--pink.btn-inscrevase {
        margin-top: 20px;
      }
    }
  </style>
</head>

<body>
  <section class="sicoob-hero" aria-label="Financiamento Faça Acontecer - Sicoob">
    <div class="sicoob-hero__container">

      <!-- COLUNA ESQUERDA -->
      <div class="sicoob-hero__content">
        <h2 class="sicoob-hero__title">
          FINANCIAMENTO FAÇA<br />
          ACONTECER – SICOOB
        </h2>

        <p class="sicoob-hero__text">
          O Faça Acontecer é um financiamento estudantil do Sicoob e com ele, você garante os recursos
          para investir no seu futuro sem complicação. Realize seu sonho de estudar Medicina na UVA.
        </p>

        <p class="sicoob-hero__text">
          Em caso de dúvida, fale com a gente pelo
          <a class="sicoob-hero__whats" href="#" aria-label="Falar pelo WhatsApp">WhatsApp</a>
          ou (21) 2574-8888 – Rio de Janeiro | 0800-024-6172 – Demais localidades e saiba mais.
        </p>

        <p class="sicoob-hero__subtitle">Vantagens do Faça Acontecer:</p>

        <ul class="sicoob-hero__list">
          <li>O dobro do tempo do curso para pagar;</li>
          <li>Melhores taxas do mercado;</li>
          <li>
            Crédito a partir do 1º período; O aluno precisa inserir, no mínimo 1 avalista,
            sem limite de avalistas para atingir a renda mínima;
          </li>
          <li>Não há necessidade de garantia real, apenas avalista(s);</li>
          <li>O aluno não precisa ter renda;</li>
          <li>100% digital</li>
        </ul>

        <a class="sicoob-hero__btn" href="https://facaacontecer.sicoobes.com.br/cadastro/uva">CLIQUE AQUI E FAÇA SUA SIMULAÇÃO</a>
      </div>

      <!-- COLUNA DIREITA -->
      <div class="sicoob-hero__media">
        <div class="sicoob-hero__imgWrap">
          <img
            class="sicoob-hero__img"
            src="https://uva.br/conteudo/shutterstock_2589911833.jpg"
            alt="Estudantes em laboratório"
            loading="lazy"
          />
        </div>
      </div>

    </div>
  </section>
</body>
</html>


<style>
  * { box-sizing: border-box; }
  body { background: #fff; }

  .card-container {
    display: flex;
    gap: 40px;
    justify-content: center;
    flex-wrap: wrap;
    margin-bottom: -111px;
  }
  .card-box {
    display: flex;
    flex-direction: column;
    align-items: center;
  }
  .card {
    position: relative;
    width: 349px;
    height: 336px;
    overflow: hidden;
    border: 2px solid #00537a;
    background-size: cover;
    background-position: center;
    transition: transform 0.3s ease;
    cursor: pointer;
  }
  .card:hover { transform: translateY(-5px); }

  .card-overlay {
    position: absolute;
    inset: 0;
    background-color: rgba(0, 83, 122, 0.95);
    color: #fff;
    opacity: 0;
    padding: 20px;
    transition: opacity 0.3s ease;
    display: flex;
    flex-direction: column;
    justify-content: center;
    text-align: center;
  }
  .card:hover .card-overlay { opacity: 1; }

  .card-title {
    position: absolute;
    bottom: 20px;
    width: 100%;
    text-align: center;
    font-weight: bold;
    color: #fff;
    font-size: 20px;
    padding: 10px;
    text-shadow: 1px 1px 4px #000;
    transition: opacity 0.3s ease;
  }
  .card:hover .card-title { opacity: 0; }

  .card-button {
    margin-top: 15px;
    padding: 10px 25px;
    background-color: #ec008c;
    color: #fff;
    border: none;
    border-radius: 25px;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.3s ease;
    text-decoration: none;
    display: inline-block;
  }
  .card-button:hover { background-color: #c60074; }

  .swiper-horizontal>.swiper-pagination-bullets,
  .swiper-pagination-bullets.swiper-pagination-horizontal,
  .swiper-pagination-custom,
  .swiper-pagination-fraction { display: none !important; }

  .swiper-horizontal>.swiper-pagination-bullets .swiper-pagination-bullet,
  .swiper-pagination-horizontal.swiper-pagination-bullets .swiper-pagination-bullet { display: none; }

  .ebooks-section { text-align: center; padding: 40px 20px; }
  .ebooks-section h2 {
    font-size: 20px;
    font-weight: bold;
    color: #004374;
    margin-bottom: 10px;
    text-transform: uppercase;
  }
  .ebooks-section p {
    font-size: 18px;
    color: #555;
    max-width: 500px;
    margin: 0 auto;
    line-height: 1.4;
  }
</style>

<section class="ebooks-section">
  <h2>E-BOOKS GRATUITOS</h2>
  <p>A UVA possui livros digitais produzidos para ajudar nos seus estudos. Selecione o do seu interesse e aproveite.</p>
</section>

<div class="card-container">
  <!-- CARD 1 -->
  <div class="card-box">
    <div class="card" style="background-image:url('https://uva.br/conteudo/IA_Med-png.avif');">
      <!-- Para usar imagem do ACF:
      <div class="card" style="background-image:url('<?php echo esc_url(is_array($fundo_card_1) ? ($fundo_card_1['url'] ?? '') : ''); ?>');">
      -->
      <div class="card-overlay">
        <h3><?php echo esc_html($titulointerno); ?></h3>
        <p><?php echo esc_html($textoebook); ?></p>
      </div>
      <div class="card-title"><?php echo esc_html($titulo1); ?></div>
    </div>
    <a class="card-button" href="<?php echo esc_url($url01); ?>" target="_blank" rel="noopener">BAIXAR E-BOOK</a>
  </div>

  <!-- CARD 2 -->
  <div class="card-box">
    <div class="card" style="background-image:url('https://uva.br/conteudo/bannerMedico.png');">
      <div class="card-overlay">
        <h3><?php echo esc_html($titulointerno2); ?></h3>
        <p><?php echo esc_html($textoebook2); ?></p>
      </div>
      <div class="card-title"><?php echo esc_html($titulo2); ?></div>
    </div>
    <a class="card-button" href="<?php echo esc_url($url02); ?>" target="_blank" rel="noopener">BAIXAR E-BOOK</a>
  </div>

  <!-- CARD 3 -->
  <div class="card-box">
    <div class="card" style="background-image:url('https://uva.br/conteudo/o52mTgw-png.avif');">
      <div class="card-overlay">
        <h3><?php echo esc_html($titulointerno3); ?></h3>
        <p><?php echo esc_html($textoebook3); ?></p>
      </div>
      <div class="card-title"><?php echo esc_html($titulo3); ?></div>
    </div>
    <a class="card-button" href="<?php echo esc_url($url03); ?>" target="_blank" rel="noopener">BAIXAR E-BOOK</a>
  </div>
</div>