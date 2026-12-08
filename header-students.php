<?php
  global $isTestEnvironment;
  $pathToImages = get_template_directory_uri() . '/dist/images/';
  $pathToIco = get_template_directory_uri() . '/dist/';
  $externalSite = $isTestEnvironment ? "https://hsrvwww5.uva.br/" : "https://www5.uva.br/";
  ?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
      <script>
      $("input[type=email]").focusout(function(){
  return emailval($(this).val());
});

$("#inscri-submit").click(function(){
  return emailval($(this).val());
});

$("input[name='inscri-submit']").click(function(){
  return emailval($(this).val());
});

function emailval(emaila){
	

	 reg = /^[\w.\+]+@\w+.\w{2,}(?:.\w{2})?$/;
      
        val1 = reg.test(emaila);
        val2 = false;
        val3 = false;
        
        emailFin = emaila.split('@')[1];
        val2 = emaila.includes('.com');
        val3 = emaila.includes('.br');
      
        if( val1 && ( val2 || val3) ){
          return true;
        }else{
            alert('Por Favor, digite um e-mail válido');
            $(this).focus();
          return false;
            
        }	

    
};
      </script>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <link rel="shortcut icon" href="<?php echo $pathToIco . 'favicon.ico';?>" type="image/vnd.microsoft.icon">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
  <?php if ($isTestEnvironment): ?>
    <meta name="robots" content="noindex">
  <?php endif; ?>
  <title><?php wp_title(); ?></title>
  <script>
    var mainDomain = '<?php echo $externalSite; ?>';
  </script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.13.3/css/selectize.min.css"
    integrity="sha512-bkB9w//jjNUnYbUpATZQCJu2khobZXvLP5GZ8jhltg7P/dghIrTaSJ7B/zdlBUT0W/LXGZ7FfCIqNvXjWKqCYA=="
    crossorigin="anonymous" />
  <?php wp_head(); ?>
  <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <meta name="adopt-website-id" content="3d872275-22b1-4f89-98a7-f6b029c1fd41" />
  <script src="//tag.goadopt.io/injector.js?website_code=3d872275-22b1-4f89-98a7-f6b029c1fd41" class="adopt-injector"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.full.min.js"></script>
  <?php if(!$isTestEnvironment) : ?>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var
    f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-P5FF32');</script>
    <!-- End Google Tag Manager -->
  <?php endif; ?>
</head>

<body>
  <?php
    if ($isTestEnvironment){
      echo "<div style='position: fixed; top: 0; left: 0; color: red; z-index: 9999999;'>Ambiente de teste</div>";
    }
  ?>
  <?php if(!$isTestEnvironment) : ?>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe
    src="https://www.googletagmanager.com/ns.html?id=GTM-P5FF32"
    height="0" width="0"
    style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
  <?php endif; ?>
  <div class="modal-overlay"></div>
  <header class="header header--students">
    <div class="header__wrapper">
      <div class="header__content">
        <div class="header__logo">
          <a href="/">
            <img src="<?php echo $pathToImages . 'header_logo.svg'; ?>" alt="Uva">
          </a>
        </div>

        <div class="header__search"></div>

        <a href="/" class="header__aluno">
          PÁGINA INICIAL
        </a>

        <div class="header__open"></div>

        <div class="header__menu">
          <div class="menu__item">
            <p class="menu__title">A UVA <b class="seta_desk">></b></p>

            <div class="menu__content">
              <div class="menu__boxes">
                <div class="boxes__item">
                  <p class="boxes__title">Por que a UVA?</p>

                  <div class="boxes__grid">
                    <a href="/home-alunos/sobre/" class="box" style="height: 75px!important;">
                      <p class="box__title box__title2">avaliações do mec</p>
                    </a>

                    <a href="/home-alunos/normas-institucionais/" class="box box--yellow" style="height: 75px!important;">
                      <p class="box__title">normas institucionais</p>
                    </a>

                    <a href="/home-alunos/biblioteca/" class="box box--yellow" style="height: 75px!important;">
                      <p class="box__title" style="font-size: 28px;">bibliotecas</p>
                    </a>

                    <a href="/home-alunos/centro-de-saude/" class="box box--yellow" style="height: 75px!important;">
                      <p class="box__title">centro de saúde</p>
                    </a>

                    <a href="/home-alunos/laboratorios/" class="box box--yellow" style="height: 75px!important;">
                      <p class="box__title">laboratórios</p>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="menu__item">
            <p class="menu__title">FINANCIAMENTO <b class="seta_desk">></b></p>

            <div class="menu__content">
              <div class="menu__boxes menu__boxes--green">
                <div class="boxes__item">
                  <p class="boxes__title">Financiamento</p>

                  <div class="boxes__grid">
                    <a href="/home-alunos/fies/?financingForm=payments-offers-fies" class="box" style="height: 75px!important;">
                      <p class="box__title box__title2">fies</p>
                    </a>
                    <!--a href="/home-alunos/financiamento/" class="box" style="height: 75px!important;">
                      <p class="box__title box__title2">Pravaler</p>
                    </a-->

                  </div>
                </div>

                <div class="boxes__item">
                  <p class="boxes__title">Bolsas de estudo</p>

                  <div class="boxes__grid">
                    <a href="/home-alunos/bolsa-de-estudos/" class="box box--yellow" style="height: 75px!important;">
                      <p class="box__title">prouni</p>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
<!--
          <div class="menu__item">
            <a href="/home-alunos/sucesso-do-estudante/" class="menu__title menu__title--link">ESTÁGIO</a>
          </div>
-->
          <div class="menu__item">
            <a href="/home-alunos/calendario-academico/" class="menu__title menu__title--link">CALENDÁRIO E MANUAL</a>
          </div>

          

          <div class="menu__item">
            <p class="menu__title">VIDA ACADÊMICA <b class="seta_desk">></b></p>

            <div class="menu__content menu__content2">
              <div class="menu__boxes">
                <div class="boxes__item">
                  <div class="boxes__grid">

                    <a href="/home-alunos/iniciacao-cientifica/" class="box" style="height: 75px!important;">
                      <p class="box__title box__title2">iniciação científica</p>
                    </a>

                    <a href="/home-alunos/proposta-pedagogica/" class="box" style="height: 75px!important;">
                      <p class="box__title box__title2">proposta pedagógica</p>
                    </a>

                    <a href="/home-alunos/enade-2/" class="box" style="height: 75px!important;">
                      <p class="box__title box__title2">ENADE</p>
                    </a>

                    <a href="/home-alunos/perguntas-frequentes/" class="box" style="height: 75px!important;">
                      <p class="box__title box__title2">F.A.Q</p>
                    </a>

                    <a href="/home-alunos/setores-e-horarios/" class="box" style="height: 75px!important;">
                      <p class="box__title box__title2">Setores e horários</p>
                    </a>

                    
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="header__links">
          <a href="/home-alunos/eventos/" class="header__link">Eventos</a>
          <a href="/home-alunos/noticias/" class="header__link">Acontece na UVA</a>
         

          <a href="/home-alunos/campi-unidades/" class="header__link">Campi/Unidades</a>
          <!--a href="https://ambiente-hep3.lyceum.com.br/processo-seletivo/r/historico" target="_blank" class="header__link">Conclua sua Matrícula</a-->

          <a href="/home-alunos/atendimento/" class="header__link">Atendimento (21) 2574 8888</a>
        </div>

        <div class="header__buttons">
         <!-- <a href="/rematricula" class="header__button header__button--pink">REMATRÍCULA</a>-->
          <a href="https://uva.br/reabertura-de-matricula/"
            class="header__button header__button--blue">REABERTURA DE MATRÍCULA</a>
        </div>

        <div class="header__actions">
          <a href="/" class="header__home-alunos">
            PÁGINA INICIAL
          </a>
          <div class="dropdown">
            <button class="login"><img alt="xxx" src="https://graduacao.uva.br/dist/svg/boneco.svg" class="login-boneco-menu">LOGIN</button>
            <div class="dropdown-content" style="z-index:99;">
                <a style="margin-left: 8px; margin-right: 0;" target='_blank' href="https://portalaluno.uva.br/" class="login-inside">ALUNO</a>
                <a style="margin-left: 21px; margin-right: 0;" target='_blank' href="https://portalprofessor.uva.br/" class="login-inside">PROFESSOR</a>
            </div>
          </div>
          <?php echo do_shortcode('[gtranslate]'); ?>
        </div>
      </div>
    </div>
              
              <style>
    .login-boneco-menu {
      height: 15px;
      margin-right: 5px;
    }
    .login-inside::before {
      content: '';
      display: inline-flex;
      width: 13px;
      min-width: 13px;
      height: 13px;
      background: #E60073!important;
      border-radius: 50%;
      margin: 0 5px -2px 0;
    }
    
    
    @media (min-width: 1280px) {
      .header__menu .menu__boxes .boxes__item--small .box {
        width: 205px;
      }
      .header__menu .menu__list {
        padding: 20px 0 25px 30px;
      }
      .header__menu .menu__list .list__title {
        font-size: 16px;
      }
    }

    @media (min-width: 900px) {

.header {
    min-height: 80px;
}

.header__wrapper {
    max-height: 80px;
}

.header__logo {
    border-right: transparent;
    height: 80%;
}

.header__links {
    height: 80%;
}

.header__links::after {
    background: transparent;
}

.header__menu .menu__title {
    height: 70%;
    margin-top: -8px;
}

.header__actions {
    /*margin-left: -40px;*/
}


.header__actions a {
    height: 80%;
}

.header__actions a.login {
    border: none;
}

a.menu__link {
    height: auto!important;
}

.header__button {
    height: 90%;
    margin-top: -16px;
    z-index: 9;
    margin-left: 135px;
}

.header__buttons{
  border-top: .0px solid #ffffffff !important;
}
.header__menu .menu__link::after {
    display: none;
}

.header__menu .menu__link {
    height: 100%;
}

.dropdown-login {
    position: relative;
    display: inline-block;
}

.header__link:hover {
    text-decoration: underline!important;
}

.header__home-alunos {
    color: #707070!important;
}

.header__home-alunos:hover {
    text-decoration: underline!important;
}

/* Dropdown Button */
.dropbtn {
  background-color: #04AA6D;
  color: white;
  padding: 16px;
  font-size: 15px;
  border: none;
}

/* The container <div> - needed to position the dropdown content */
.dropdown {
  position: relative;
  display: inline-block;
  height: 80%;
  width: 50%;
}

.dropdown:hover {
    cursor: pointer!important;
    background-color: #F3F3F3;
}

/* Dropdown Content (Hidden by Default) */
.dropdown-content {
  display: none;
  position: absolute;
  background-color: #F3F3F3;
  min-width: 160px;
  z-index: 10;
  margin-top: -4px;
  margin-left: -27px;
}

/* Links inside the dropdown */
.dropdown-content a {
  color: #707070;
  padding: 12px 16px;
  text-decoration: none;
  display: flex;
}

/* Change color of dropdown links on hover */
.dropdown-content a:hover {background-color: #F3F3F3;cursor: pointer!important;}

/* Show the dropdown menu on hover */
.dropdown:hover .dropdown-content {display: block;}

/* Change the background color of the dropdown button when the dropdown content is shown */
.dropdown:hover .dropbtn {background-color: #F3F3F3;cursor: pointer!important;}

.header__menu .menu__content {
    transform: translateY(95.2%);
}

.login {
    border: none;
    background-color: transparent;
    color: #707070;
    font-family: futura-pt, sans-serif;
    height: 100%;
    width: 100%;
    font-size: 15px;
    font-weight: 500;
}

.header__menu .menu__boxes {
    padding: 20px 39px 5px!important;
}

.header__menu .menu__boxes .box {
    height: 100px!important;
}

.header__menu .menu__boxes .box__text {
    font-size: 14px!important;
    text-align: left!important;
}

.header__menu .menu__boxes .box {
  margin: 5px 5px 0 0!important;
}

.header__menu .menu__boxes .box {
  height: 60px!important;
}

.header__menu .menu__boxes .boxes__item--small .box {
  padding: 5px!important;
}

.header__menu .menu__buttons {
  border-top: none!important;
}

.header__menu .menu__doubt {
  border-top: none!important;
}

.header__menu .menu__content--cursos .menu__boxes {
  padding: 20px 0 0 20px!important;
}

.header__menu .menu__boxes .boxes__item--small .boxes__grid {
  max-width: 650px!important;
}
}

@media (max-width: 900px) {
  .header {
    top: 25px;
  }
}

/* The container <div> - needed to position the dropdown content */
  .dropdown {
  position: relative;
  display: inline-block;
  height: 80%;
  width: 50%;
}

.dropdown:hover {
    cursor: pointer!important;
    background-color: #F3F3F3;
}

/* Dropdown Content (Hidden by Default) */
.dropdown-content {
  display: none;
  position: absolute;
  background-color: #F3F3F3;
  min-width: 160px;
  z-index: 10;
  margin-top: -4px;
  margin-left: -27px;
}

/* Links inside the dropdown */
.dropdown-content a {
  color: #707070;
  padding: 12px 16px;
  text-decoration: none;
  display: flex;
}

/* Change color of dropdown links on hover */
.dropdown-content a:hover {background-color: #F3F3F3;cursor: pointer!important;}

/* Show the dropdown menu on hover */
.dropdown:hover .dropdown-content {display: block;}

/* Change the background color of the dropdown button when the dropdown content is shown */
.dropdown:hover .dropbtn {background-color: #F3F3F3;cursor: pointer!important;}

.login {
    border: none;
    background-color: transparent;
    color: #707070;
    font-family: futura-pt, sans-serif;
    height: 100%;
    width: 100%;
    font-size: 15px;
    font-weight: 500;
}

.box__novo_0 {
    color: #FFD000!important;
}

.box__novo {
    color: #004B78!important;
}

.box__novo_2 {
    color: #FFF!important;
}

.box__novo_0::before {
    background: #8CD5BE!important;
    width: 13px!important;
    min-width: 13px!important;
    height: 13px!important;
}

.box__novo::before {
    background: #E60073!important;
    width: 13px!important;
    min-width: 13px!important;
    height: 13px!important;
}

.box__novo_2::before {
    background: #004B78!important;
    width: 13px!important;
    min-width: 13px!important;
    height: 13px!important;
}

.boxes__novo_2 {
    background-color: #8CD5BE!important;
}

.box__title {
  font-size: 14px!important;
    font-weight: 600!important;
}

.header__menu .menu__boxes .box {
    padding: 5px 10px 15px!important;
}

.header__menu .menu__list ul li {
  margin-bottom: 10px!important;
  font-size: 18px;
}

.box__vocacional {
  color: #FFF!important;
  width: 205px!important;
  font-size: 14px!important;
}

.box__vocacional::before {
    content: '';
    display: inline-block;
    width: 13px;
    min-width: 13px;
    height: 13px;
    background: #004B78!important;
    border-radius: 50%;
    margin: 0 5px -2px 0;
}

.header__menu .menu__boxes .box__title::before {
  width: 14px!important;
  min-width: 14px!important;
  height: 14px!important;
}

.header__menu .menu__boxes .box {
  padding: 5px 8px 15px!important;
}

    .content-1 {
      transform: translateY(91%)!important;
    }
    .content-2 {
      transform: translateY(94.2%)!important;
    }
    .content-3 {
      transform: translateY(91.2%)!important;
    }
    .content-4 {
      transform: translateY(91.2%)!important;
    }

    @media (max-width: 900px) {
      .content-1 {
      transform: translateY(0%)!important;
    }
    .content-2 {
      transform: translateY(0%)!important;
    }
    .content-3 {
      transform: translateY(0%)!important;
    }
    .content-4 {
      transform: translateY(0%)!important;
    }

    .header__menu .menu__buttons {
      flex-direction: row!important;
      padding-left: 0!important;
      margin-top: 100px;
      width: 100%;
    }
    }

    p.box__title.box__novo_0 {
      margin-bottom: 5px;
  }

.header__menu .menu__boxes .box__text {
    font-size: 13px!important;
    line-height: 10pt;
    text-align: left!important;
}

.regula{
  margin:5px;
  margin-top: 35px;
}

@media (max-width: 1279px){
  .header__menu .menu__boxes .box__text {
      font-size: 12px!important;
  }

  .box__title {
    font-size: 13px!important;
    font-weight: 600!important;
}

}

@media (max-width: 890px){
  .regula{
  margin-top: 20px;
}

}
.gtranslate_wrapper {
    display: flex!important;
}
                          
      .boxes__item {
    padding-bottom: 20px;
}

.box__title2:before{
  background: #8CD5BE !important;
}

.header__menu .menu__boxes .box--diff .box__title::before, .header__menu .menu__boxes .box--yellow .box__title::before {
    background: #E60073 !important;
}

.box__title2 {
    color: #FFD000 !important;
}

a.box.box--yellow .box__title {
    color: #004B78;
}



b.seta_desk {
    margin-left: 5px;
    font-weight: 900;
    /*transition: all 0.2s ease-out;*/
}

.header__menu .menu__item:hover .menu__title .seta_desk {
  transform: rotate(90deg);
}

@media (max-width: 900px){
  b.seta_desk {
     display: none;
  }
}

@media (min-width: 900px){

.header__menu .menu__content {
    transform: translateY(87.2%);
}

.menu__content2 {
    transform: translateY(83.2%) !important;
}

}


  </style>

  </header>