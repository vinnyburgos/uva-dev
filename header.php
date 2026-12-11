<?php
global $isTestEnvironment;
$pathToImages = get_template_directory_uri() . '/dist/images/';
$pathToIco = get_template_directory_uri() . '/dist/';
$externalSite = $isTestEnvironment ? "https://hsrvwww5.uva.br/" : "https://www5.uva.br/";
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <title><?php wp_title(); ?></title>

  <link rel="preconnect" href="https://use.typekit.net/fma2duu.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.13.3/css/selectize.min.css"
    integrity="sha512-bkB9w//jjNUnYbUpATZQCJu2khobZXvLP5GZ8jhltg7P/dghIrTaSJ7B/zdlBUT0W/LXGZ7FfCIqNvXjWKqCYA=="
    crossorigin="anonymous" />
  <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.css" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.full.min.js"></script>
  <script defer src="/wp-content/themes/uva-theme/dist/js/linkbuilder.js"></script>

  <link rel="shortcut icon" href="<?php echo $pathToIco . 'favicon.ico'; ?>?ver=1.0" type="image/vnd.microsoft.icon">

  <meta name="google-site-verification" content="ZNLtXfcNs4BTciE2fanLcCuD0kBKYWlHB321MInQB3c" />
  <meta name="google-site-verification" content="VwkxeHl3uAmOO9ohX8rs4AJ1LWOp9y45oZFuirNKse8" />

  <script defer>
    var mainDomain = '<?php echo $externalSite; ?>';
  </script>

  <?php if ($isTestEnvironment): ?>
    <meta name="robots" content="noindex">
  <?php endif; ?>
  <?php wp_head(); ?>

  <script>
    window.addEventListener('load', function() {
      (function(w, d, s, l, i) {
        w[l] = w[l] || [];
        w[l].push({
          'gtm.start': new Date().getTime(),
          event: 'gtm.js'
        });
        var f = d.getElementsByTagName(s)[0],
          j = d.createElement(s),
          dl = l != 'dataLayer' ? '&l=' + l : '';
        j.async = true;
        j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
        f.parentNode.insertBefore(j, f);
      })(window, document, 'script', 'dataLayer', 'GTM-P5FF32');
    });
  </script>

  <script>
    window.addEventListener('load', function() {
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({
        event: 'page_view'
      });
    });
  </script>
  
  
<!--   <script>
    (function () {
      function sumirLyceum() {
        var nos = document.querySelectorAll('a[href*="sis.lyceum.com.br"], form[action*="sis.lyceum.com.br"]');
        for (var i = 0; i < nos.length; i++) {
          nos[i].remove();
        }
      }

      if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", sumirLyceum);
      } else {
        sumirLyceum();
      }
    })();
</script> -->



</head>

<script>
  $("input[type=email]").focusout(function() {
    return emailval($(this).val());
  });

  $("input[name='inscri-submit']").click(function() {
    return emailval($(this).val());
  });


  function emailval(emaila) {


    reg = /^[\w.\+]+@\w+.\w{2,}(?:.\w{2})?$/;

    val1 = reg.test(emaila);
    val2 = false;
    val3 = false;

    emailFin = emaila.split('@')[1];
    val2 = emaila.includes('.com');
    val3 = emaila.includes('.br');

    if (val1 && (val2 || val3)) {
      return true;
    } else {
      alert('Por Favor, digite um e-mail válido');
      $(this).focus();
      return false;

    }


  };

  function getCookie(name) {
    var value = `; ${document.cookie}`;
    var parts = value.split(`; ${name}=`);
    if (parts.length === 2) return parts.pop().split(";").shift();
  }
</script>
<script type="text/javascript">
  if (typeof jQuery == 'undefined') {
    document.write('<script src="https://code.jquery.com/jquery-3.6.0.min.js"><\/script>');
  }
</script>

<body>







<!-- modal popup vin bf -->
<!-- <style>
  #promo-pop{position:fixed;inset:0;z-index:999999;display:none;align-items:center;justify-content:center;background:rgba(0,0,0,.72);padding:24px}
  #promo-pop.is-open{display:flex}
  #promo-pop .box{position:relative;max-width:min(920px,100%);line-height:0}
  #promo-pop img{display:block;width:100%;height:auto;max-height:88vh;object-fit:contain;border-radius:16px;cursor:pointer}
  #promo-pop .x{position:absolute;top:-14px;right:-14px;z-index:2;width:36px;height:36px;border:0;border-radius:50%;background:#fff;color:#111;font:700 22px/34px Arial,sans-serif;cursor:pointer;box-shadow:0 2px 10px rgba(0,0,0,.35)}
  @media(max-width:640px){#promo-pop{padding:16px}#promo-pop .x{top:8px;right:8px}}
</style>
<script>
(function () {
  var POP = {
    uva: { img: "https://inscricao.uva.br/wp-content/uploads/2026/11/popupUva.png", alt: "Black Friday UVA. Cupom BLACKFRIDAY5S até 30/11.", href: "https://www7.uva.br/inscricao/Home/IndexLab" },
    unijorge: { img: "https://inscricao.uva.br/wp-content/uploads/2026/11/popUpUj.png", alt: "Black November UJ. Cupom BLACKFRIDAY5S até 30/11.", href: "https://app.unijorge.edu.br/inscricao/Home/IndexLab" }
  };

  function marca() {
    var q = new URLSearchParams(location.search).get("popup");
    if (q === "uva") return "uva";
    if (q === "uj" || q === "unijorge") return "unijorge";
    var h = location.hostname.toLowerCase();
    if (h.indexOf("unijorge") !== -1 || h.indexOf("uj") !== -1) return "unijorge";
    if (h.indexOf("uva") !== -1) return "uva";
    return "";
  }

  function jaViu(id) {
    try { return sessionStorage.getItem("promo-pop-" + id) === "1"; } catch (e) { return false; }
  }
  function marcar(id) {
    try { sessionStorage.setItem("promo-pop-" + id, "1"); } catch (e) {}
  }

  var disparado = false;

  function abrir() {
    if (disparado || location.pathname.indexOf("/wp-admin") === 0) return;
    var id = marca();
    var item = POP[id];
    if (!item || jaViu(id)) return;
    disparado = true;
    marcar(id);

    var root = document.createElement("div");
    root.id = "promo-pop";
    root.setAttribute("role", "dialog");
    root.setAttribute("aria-modal", "true");
    root.setAttribute("aria-label", item.alt);

    var box = document.createElement("div");
    box.className = "box";

    var btn = document.createElement("button");
    btn.type = "button";
    btn.className = "x";
    btn.setAttribute("aria-label", "Fechar");
    btn.textContent = "×";

    var img = document.createElement("img");
    img.src = item.img;
    img.alt = item.alt;

    var visual = img;
    if (item.href) {
      var link = document.createElement("a");
      link.href = item.href;
      link.appendChild(img);
      visual = link;
    }

    box.appendChild(btn);
    box.appendChild(visual);
    root.appendChild(box);

    function fechar() {
      root.classList.remove("is-open");
      document.body.style.overflow = "";
      document.removeEventListener("keydown", onKey);
      root.remove();
    }
    function onKey(e) { if (e.key === "Escape") fechar(); }

    btn.addEventListener("click", fechar);
    root.addEventListener("click", function (e) { if (e.target === root) fechar(); });
    document.addEventListener("keydown", onKey);

    document.body.appendChild(root);
    document.body.style.overflow = "hidden";
    root.classList.add("is-open");
  }

  function vigiarSaida() {
    var id = marca();
    if (!id || !POP[id] || jaViu(id) || location.pathname.indexOf("/wp-admin") === 0) return;

    var pronto = false;
    setTimeout(function () { pronto = true; }, 1500);

    document.documentElement.addEventListener("mouseleave", function (e) {
      if (!pronto || e.clientY > 0) return;
      abrir();
    });

    if (window.matchMedia("(hover: none)").matches) {
      history.pushState({ promoPop: 1 }, "");
      window.addEventListener("popstate", function () {
        if (disparado || jaViu(marca())) return;
        abrir();
        history.pushState({ promoPop: 1 }, "");
      });
    }
  }

  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", vigiarSaida);
  else vigiarSaida();
})();
</script> -->
<!-- modal popup vin bf -->





  <input type="hidden" name="userip" value="XXXX" id="userIP">
  <script>
    function getuserIP() {
      $(function() {
        $.getJSON("https://api64.ipify.org?format=jsonp&callback=getip",
          function(json) {
            $('#userIP').val(json.ip);
            console.log(json.ip);
          }
        );
      });
    }
  </script>

  <?php
  if ($isTestEnvironment) {
    echo "<div style='position: fixed; top: 0; left: 0; color: red; z-index: 9999999;'>Ambiente de teste</div>";
  }
  ?>
  <div class="modal-overlay"></div>
  <header class="header">
    <div class="header__wrapper">
      <div class="header__content">
        <div class="header__logo">
          <a href="/">
            <img class="lazyload" src="<?php echo $pathToImages . 'header_logo.svg' ?>" alt="Uva">
          </a>
        </div>

        <div class="header__search"></div>

        <a href="/home-alunos/" class="header__aluno">
          ÁREA DO<br /> ALUNO
        </a>
        <div class="header__open"></div>

        <div class="header__menu">
          <div class="menu__item">
            <p class="menu__title">A UVA <b class="seta_desk">></b></p>

            <div class="menu__content content-1" style="transform: translateY(91%);">
              <div class="menu__boxes">
                <div class="boxes__item">
                  <p class="boxes__title">Por que a UVA?</p>

                  <div class="boxes__grid">
                    <?php
                    $urlPageAbout = get_permalink(get_page_by_path('sobre'));
                    ?>
                    <a href="<?php echo $urlPageAbout; ?>" class="box" style="height: 75px!important;">
                      <p class="box__title box__novo_0">A UVA</p>
                      <p class="box__text">Diferenciais, metodologia, avaliações e valores</p>
                    </a>
                  </div>
                </div>

                <div class="boxes__item">
                  <p class="boxes__title">Infraestrutura</p>

                  <div class="boxes__grid">
                    <?php
                    $urlPageCenterHealth = get_permalink(get_page_by_title('Centro de Saúde'));
                    ?>
                    <a href="<?php echo $urlPageCenterHealth; ?>" class="box box--yellow" style="height: 75px!important;">
                      <p class="box__title box__novo">centro de saúde</p>
                    </a>
                    <?php
                    $urlPageLibrary = get_permalink(get_page_by_title('Biblioteca'));
                    ?>
                    <a href="<?php echo $urlPageLibrary; ?>" class="box box--yellow" style="height: 75px!important;">
                      <p class="box__title box__novo">bibliotecas</p>
                    </a>
                    <?php
                    $urlPageLaboratories = get_permalink(get_page_by_title('Laboratórios'));
                    ?>
                    <a href="<?php echo $urlPageLaboratories; ?>" class="box box--yellow" style="height: 75px!important;">
                      <p class="box__title box__novo">Laboratórios</p>
                    </a>
                    <?php
                    $urlPageCampisPolos = get_permalink(get_page_by_title('Campi / Unidades'));
                    ?>
                    <a href="<?php echo $urlPageCampisPolos; ?>" class="box box--yellow" style="height: 75px!important;">
                      <p class="box__title box__novo">campi/unidades</p>
                    </a>
                  </div>
                </div>

                <div class="boxes__item">
                  <p class="boxes__title">Projetos</p>
                  <?php
                  $urlPageAboutProject = get_permalink(get_page_by_title('Projetos UVA'));
                  ?>
                  <div class="boxes__grid boxes__novo_2" style="height: 0!important;">
                    <a href="<?php echo $urlPageAboutProject; ?>" class="box" style="background-color: #8CD5BE!important;height: 75px!important;">
                      <p class="box__title box__novo_2">projetos uva</p>
                    </a>
                  </div>
                </div>
              </div>

              <div class="menu__buttons" style="border:none;height:80px;">
                <!-- <a href="#inscricao" rel="modal:open" class="btn btn--pink btn--clean" style="margin-left:0;">INSCREVA-SE</a> -->
                <a id="menuinsccontainer2" onclick="turnDropdownEditalOn2()" class="header__button header__button--pink" style="width:144px;height:50px;margin-top:0px;">INSCREVA-SE</a>
                <div id="menuinscdisplay2">
                  <ul class="dropdown-edital-medicina">
                    <li class="dropdown-edital-medicina-li">
                      <a id="btn_inscreva-se_header_sobre-a-uva" href="https://www7.uva.br/inscricao/Home/IndexLab?origem=UVA%20%7C%20Site%20%7C%20Botao%20Inscreva-se" style="margin-right: 0;" class="edital-drop-inside inscricaoGradBtn">Graduação</a>
                    </li>

                    <li class="dropdown-edital-medicina-li">
                      <a href="https://econ.rio.br/uva26-2" target="_blank" style="margin-right: 0;" class="edital-drop-inside">Medicina</a>
                    </li>

                    <li class="dropdown-edital-medicina-li">
                      <a href="/listagem-de-cursos/?firstCategoryId=11&&firstCategoryParentId=9&&secondCategoryId=17&&secondCategoryParentId=15" target="_blank" style="margin-right: 0;" class="edital-drop-inside">Pós-Graduação</a>
                    </li>

                  </ul>
                </div>
                <a href="/simulador-de-desconto/" class="btn btn--blue">SIMULE SEU DESCONTO</a>
                <!-- a href="/mec-inep" target="" class="header__link regula" style="">Regulamentos</a -->
                <!--a href="/matricula-online/" class="btn btn--blue">Matrícula
                  online</a-->
              </div>
            </div>
          </div>

          <div class="menu__item">
            <p class="menu__title">CURSOS <b class="seta_desk">></b></p>

            <div class="menu__content menu__content--cursos content-2">
              <div class="menu__list">
                <div class="list__item">
                  <a class="list__title" href="/graduacao/">GRADUAÇÃO</a>
                  <?php
                  $typeCourseCategoryId = get_cat_ID('Tipos de Cursos');
                  $graduationCategoryId = get_cat_ID('Graduação');
                  $urlPageListCourse = get_permalink(get_page_by_title('Listagem de Cursos'));
                  ?>
                  <ul>
                    <?php
                    $modalityCategoryId = get_cat_ID('Modalidades');
                    $presentialCategoryId = get_cat_ID('Presencial');
                    ?>
                    <li><a href="<?php echo "{$urlPageListCourse}?firstCategoryId={$graduationCategoryId}&&firstCategoryParentId={$typeCourseCategoryId}&&secondCategoryId={$presentialCategoryId}&&secondCategoryParentId={$modalityCategoryId}" ?>">Presencial</a>
                    </li>
                    <?php
                    $distanceCategoryId = get_cat_ID('A Distância');
                    ?>
                    <li><a href="<?php echo "{$urlPageListCourse}?firstCategoryId={$graduationCategoryId}&&firstCategoryParentId={$typeCourseCategoryId}&&secondCategoryId={$distanceCategoryId}&&secondCategoryParentId={$modalityCategoryId}" ?>">A
                        distância</a></li>
                    <?php
                    $semiPresentialCategoryId = get_cat_ID('Semipresencial');
                    ?>
                    <li><a href="<?php echo "{$urlPageListCourse}?firstCategoryId={$graduationCategoryId}&&firstCategoryParentId={$typeCourseCategoryId}&&secondCategoryId={$semiPresentialCategoryId}&&secondCategoryParentId={$modalityCategoryId}" ?>">Semipresencial</a>
                    </li>
                    <ul>
                </div>

                <div class="list__item">
                  <a class="list__title" href="/mestrado-e-doutorado/">PÓS-GRADUAÇÃO<br class="desktop-only" /> STRICTO SENSU</a>
                  <ul>
                    <li>
                      <a href="/listagem-de-cursos/?categoryId=14&parentCategory=9">Mestrado e <br class="desktop-only" /> Doutorado</a>
                    </li>
                    <li>
                      <!--a href="/listagem-de-cursos/?categoryId=12&parentCategory=9">Doutorado</a-->
                    </li>
                  </ul>
                </div>
                <div class="list__item">
                  <a class="list__title" href="/pos-graduacao-e-mba/">PÓS-GRADUAÇÃO<br class="desktop-only" /> E MBA</a>
                  <?php
                  $posGraduationCategoryId = get_cat_ID('Pós-graduação');
                  ?>
                  <ul>
                    <!--<li><a href="/pos-graduacao-presencial/">Presencial</a> -->
                    </li>
                    <li><a href="https://www.uva.br/listagem-de-cursos/?firstCategoryId=11&&firstCategoryParentId=9&&secondCategoryId=17&&secondCategoryParentId=15">On-line</a>
                    </li>
                    <ul>
                </div>
                <div class="list__item">
                  <a class="list__title" href="/cursos-de-extensao/">CURSOS<br class="desktop-only" /> DE EXTENSÃO</a>
                </div>
              </div>


              <div class="menu__links" style="padding-bottom:0;padding-left: 30px;">
                <a href="<?php bloginfo('url'); ?>/medicina/" class="btn4">MEDICINA</a>
                <a href="https://cursosgratuitos.uva.br/" target="_blank" class="menu__link" style="margin-top: 13px;margin-left: 15px;">Conteúdos gratuitos</a>
                <!-- <a href="#" class="menu__link">e-books</a> -->
                <?php $urlPageInitiationCientific = get_permalink(get_page_by_title('Iniciação Científica')); ?>
                <!--a href="<?php echo $urlPageInitiationCientific; ?>" class="menu__link">Iniciação Científica</a-->
              </div>

              <div class="menu__boxes" style="max-height: 250px;">
                <div class="boxes__item boxes__item--small">
                  <p class="boxes__title" style="color: #707070;font-size: 15px;font-weight: 500;">ÁREAS DE CONHECIMENTO</p>
                  <?php
                  $studyAreaCategoryId = get_cat_ID('Áreas de Estudo');
                  ?>
                  <?php
                  $scienceCategoryId = get_cat_ID('Ciências Sociais e Jurídicas');
                  ?>
                  <div class="boxes__grid">
                    <a href="<?php echo "{$urlPageListCourse}?categoryId={$scienceCategoryId}&&parentCategory={$studyAreaCategoryId}" ?>"
                      class="box box--yellow">
                      <p class="box__title" style="font-size: 14px!important;">Ciências Sociais<br /> e Jurídicas</p>
                    </a>
                    <?php
                    $educationCategoryId = get_cat_ID('Educação');
                    ?>
                    <a href="<?php echo "{$urlPageListCourse}?categoryId={$educationCategoryId}&&parentCategory={$studyAreaCategoryId}" ?>"
                      class="box box--yellow">
                      <p class="box__title" style="font-size: 14px!important;">Educação</p>
                    </a>
                    <?php
                    $managerEnterpriseCategoryId = get_cat_ID('Gestão e Negócios');
                    ?>
                    <a href="<?php echo "{$urlPageListCourse}?categoryId={$managerEnterpriseCategoryId}&&parentCategory={$studyAreaCategoryId}" ?>"
                      class="box box--yellow">
                      <p class="box__title" style="font-size: 14px!important;">Gestão<br /> e Negócios</p>
                    </a>
                    <?php
                    $comunicationDesignArchitectureCategoryId = get_cat_ID('Comunicação, Design e Arquitetura');
                    ?>
                    <a href="<?php echo "{$urlPageListCourse}?categoryId={$comunicationDesignArchitectureCategoryId}&&parentCategory={$studyAreaCategoryId}" ?>"
                      class="box box--yellow">
                      <p class="box__title" style="font-size: 14px!important;">Comunicação,<br /> Design e<br class="mobile-only" /> Arquitetura</p>
                    </a>
                    <?php
                    $engineeringTechnologyCategoryId = get_cat_ID('Engenharias e Tecnologias');
                    ?>
                    <a href="<?php echo "{$urlPageListCourse}?categoryId={$engineeringTechnologyCategoryId}&&parentCategory={$studyAreaCategoryId}" ?>"
                      class="box box--yellow">
                      <p class="box__title" style="font-size: 14px!important;">Engenharias e<br /> Tecnologias</p>
                    </a>
                    <?php
                    $healthScienceLifeCategoryId = get_cat_ID('Saúde - Ciências da Vida');
                    ?>
                    <a href="<?php echo "{$urlPageListCourse}?categoryId={$healthScienceLifeCategoryId}&&parentCategory={$studyAreaCategoryId}" ?>"
                      class="box box--yellow">
                      <p class="box__title" style="font-size: 14px!important;">Saúde -<br /> Ciências da Vida</p>
                    </a>
                  </div>
                </div>
              </div>

              <div class="menu__buttons" style="padding-left: 30px;">
                <!-- <a href="#inscricao" rel="modal:open" class="btn btn--pink" style="margin-left:0;">INSCREVA-SE</a> -->
                <a id="menuinsccontainer4" onclick="turnDropdownEditalOn4()" class="header__button header__button--pink" style="padding:10px;width:144px;height:50px;margin-top:0px;">INSCREVA-SE</a>
                <div id="menuinscdisplay4">
                  <ul class="dropdown-edital-medicina">
                    <li class="dropdown-edital-medicina-li">
                      <a id="btn_inscreva-se_header_cursos" target="_blank" style="margin-right: 0;" class="edital-drop-inside" href="https://www7.uva.br/inscricao/Home/IndexLab?origem=UVA%20%7C%20Site%20%7C%20Botao%20Inscreva-se">Graduação</a>
                    </li>

                    <li class="dropdown-edital-medicina-li">
                      <a href="https://econ.rio.br/uva26-2" target="_blank" style="margin-right: 0;" class="edital-drop-inside">Medicina</a>
                    </li>

                    <li class="dropdown-edital-medicina-li">
                      <a href="/listagem-de-cursos/?firstCategoryId=11&&firstCategoryParentId=9&&secondCategoryId=17&&secondCategoryParentId=15" target="_blank" style="margin-right: 0;" class="edital-drop-inside">Pós-Graduação</a>
                    </li>

                  </ul>
                </div>
                <a href="/simulador-de-desconto/" class="btn btn--blue">SIMULE SEU DESCONTO</a>
                <a href="#informacoes" rel="modal:open" class="btn btn--blue">SOLICITE INFORMAÇÕES</a>

              </div>

              <div class="menu__doubt">
                <!--p>AINDA EM<br /> DÚVIDA?</p-->
                <div onclick="location.href='/medicina/';" class="boxes__grid box__med-header" style="background-color: #004B78;max-width:393px;width:100%; padding: 9px;max-height: 105px;">
                  <p class="box__title" style="display: flex;line-height: 16px;font-size: 14px !important; margin-bottom: 10px;color: #fff;"><img alt="xxx" width="16" height="15" class="estrela-med-icon lazyload" src="<?php echo esc_url(get_stylesheet_directory_uri() . '/dist/images/estrela-med.svg'); ?>" />NOVO CURSO - MEDICINA</p>
                  <div class="box__med-header_text-img">
                    <div class="box__med-header_text">
                      <p class="box__title box__vocacional__2" style="display: flex;line-height: 16px;font-size: 13px !important;color: #8CD5BE;">Graduação Presencial</p>
                      <p class="box__title box__vocacional__2" style="display: flex;line-height: 16px;font-size: 13px !important;color: #8CD5BE;">Campus Botafogo</p>
                    </div>
                    <img alt="xxx" class="estrela-med-img lazyload" loading="lazy" src="<?php bloginfo('template_directory'); ?>/dist/images/webp/med-header.webp" style="max-width:180px;">
                  </div>
                </div>
                <div class="boxes__grid" style="background-color: #8CD5BE;width: 220px;height: 75px; padding: 5px;">
                  <a href="https://landinguva.com.br/teste-vocacional-uva/"
                    class="box box--yellow">
                    <p class="box__title box__vocacional" style="display: flex;line-height: 16px;font-size: 14px !important;">TESTE VOCACIONAL GRATUITO</p>
                  </a>
                </div>
              </div>
            </div>
          </div>

          <div class="menu__item">
            <p class="menu__title" style="margin-top: -8px;">FORMAS DE INGRESSO <b class="seta_desk">></b></p>

            <div class="menu__content content-3">
              <div class="menu__boxes">
                <div class="boxes__item">
                  <div class="boxes__grid">
                    <?php
                    $waysFormPageUrl = get_permalink(get_page_by_title('Formas de Ingresso'));
                    ?>
                    <a href="<?php echo "{$waysFormPageUrl}?type=admission-online"; ?>" class="box box--diff" style="height:85px!important;">
                      <p class="box__title" style="display: flex;line-height: 16px;margin-top: 7px;">Vestibular online</p>
                      <p class="box__text"> Realize seu vestibular de forma rápida e simples.</p>
                    </a>

                    <!--a href="<!?php echo "{$waysFormPageUrl}?type=admission-traditional";?>" class="box box--diff" style="height:85px!important;">
                      <p class="box__title">Vestibular tradicional</p>
                      <p class="box__text">Inscrição, resultado, matrícula.</p>
                    </a -->

                    <!--a href="<!?php echo "{$waysFormPageUrl}?type=admission-scheduled";?>" class="box box--diff" style="height:85px!important;">
                      <p class="box__title">Vestibular agendado</p>
                      <p class="box__text">Inscrição, resultado, matrícula.</p>
                    </a-->

                    <a href="<?php echo "{$waysFormPageUrl}?type=admission-enem"; ?>" class="box box--diff" style="height:85px!important;">
                      <p class="box__title">Enem</p>
                      <p class="box__text">Use sua nota do ENEM para estudar na UVA.</p>
                    </a>

                    <a href="<?php echo "{$waysFormPageUrl}?type=admission-transfer"; ?>" class="box box--diff" style="height:85px!important;">
                      <p class="box__title">Transferência</p>
                      <p class="box__text">Peça sua transferência e venha estudar na UVA.</p>
                    </a>

                    <a href="<?php echo "{$waysFormPageUrl}?type=admission-graduate"; ?>" class="box box--diff" style="height:85px!important;">
                      <p class="box__title" style="display: flex;line-height: 16px;margin-top: 7px;">Portador de diploma</p>
                      <p class="box__text box__text--lg">Faça uma nova graduação ou Pós On-line na UVA.</p>
                    </a>

                    <a href="<?php echo "{$waysFormPageUrl}?type=admission-reopening"; ?>" class="box box--diff" style="height:85px!important;">
                      <p class="box__title" style="">Reingresso</p>
                      <p class="box__text">Retome os seus estudos de onde parou</p>
                    </a>

                    <a href="<?php echo "{$waysFormPageUrl}?type=admission-pos"; ?>" class="box box--diff" style="height:85px!important;">
                      <p class="box__title" style="">Pós-Graduação</p>
                      <p class="box__text">Faça uma nova graduação na UVA</p>
                    </a>
                  </div>
                </div>
              </div>

              <div class="menu__buttons">
                <!-- <a href="#inscricao" rel="modal:open" class="btn btn--pink btn--clean" style="margin-left:0;">INSCREVA-SE</a> -->
                <a id="menuinsccontainer5" onclick="turnDropdownEditalOn5()" class="header__button header__button--pink" style="width:144px;height:50px;margin-top:0px;">INSCREVA-SE</a>
                <div id="menuinscdisplay5">
                  <ul class="dropdown-edital-medicina">
                    <li class="dropdown-edital-medicina-li">
                      <a id="btn_inscreva-se_header_fdi" href="https://www7.uva.br/inscricao/Home/IndexLab?origem=UVA%20%7C%20Site%20%7C%20Botao%20Inscreva-se" style="margin-right: 0;" class="edital-drop-inside inscricaoGradBtn">Graduação</a>
                    </li>

                    <li class="dropdown-edital-medicina-li">
                      <a href="https://econ.rio.br/uva26-2" target="_blank" style="margin-right: 0;" class="edital-drop-inside">Medicina</a>
                    </li>

                    <li class="dropdown-edital-medicina-li">
                      <a href="/listagem-de-cursos/?firstCategoryId=11&&firstCategoryParentId=9&&secondCategoryId=17&&secondCategoryParentId=15" target="_blank" style="margin-right: 0;" class="edital-drop-inside">Pós-Graduação</a>
                    </li>

                  </ul>
                </div>
                <a href="/simulador-de-desconto/" class="btn btn--blue">SIMULE SEU DESCONTO</a>
                <!--a href="#informacoes" rel="modal:open" class="btn btn--blue">Solicitar informações</a-->
                <!--a href="/matricula-online/" class="btn btn--blue">Matrícula
                  online</a-->
              </div>
            </div>
          </div>

          <div class="menu__item">
            <p class="menu__title">FINANCIAMENTO E BOLSAS <b class="seta_desk">></b></p>

            <div class="menu__content content-4">
              <div class="menu__boxes menu__boxes--green">
                <div class="boxes__item">
                  <p class="boxes__title">Financiamento</p>
                  <?php
                  $urlFinancingPage = get_permalink(get_page_by_title('Financiamento'));
                  ?>
                  <div class="boxes__grid">
                    <a href="<?php echo " {$urlFinancingPage}?financingForm=payments-offers-fies"; ?>" class="box
                      box--green" style="height:65px!important;background-color: #004B78;">
                      <p class="box__title box__novo_0" style="font-size: 15px!important;color:#FFD000;">fies</p>
                    </a>

                    <a href="https://www.uva.br/financiamento-e-bolsa/" class="box
                      box--green" style="height:65px!important;background-color: #004B78;">
                      <p class="box__title box__novo_0" style="font-size: 15px!important;color:#FFD000;">PÉ DE MEIA</p>
                    </a>
                  </div>
                </div>
                <?php $urlPageConvenants = get_permalink(get_page_by_title('Financiamento e bolsa')); ?>
                <div class="boxes__item">
                  <p class="boxes__title"></p>
                  <div class="boxes__grid">


                  </div>
                  <div class="boxes__grid">
                    <a href="<?php echo $urlPageConvenants; ?>" class="box box--green" style="height:65px!important;background-color:#004B78; margin-top: 31px !important;">
                      <p class="box__title box__novo" style="font-size: 15px!important;color:#FFD000 !important;display: flex;line-height: 16px;">FINANCIAMENTO Faça Acontecer – Sicoob</p>
                    </a>
                  </div>
                </div>
                <div class="boxes__item">
                  <p class="boxes__title">Bolsas de estudo</p>
                  <?php
                  $urlBagsStudy = get_permalink(get_page_by_title('Bolsa de Estudos'));
                  ?>
                  <div class="boxes__grid">
                    <a href="<?php echo " {$urlBagsStudy}?bagStudy=payments-offers-prouni"; ?>" class="box box--green" style="height:65px!important;background-color:#ffd000;">
                      <p class="box__title box__novo" style="font-size: 15px!important;color:#004B78;">prouni</p>
                    </a>

                    <a style="display: none;" href="/prosup/" class="box
                      box--green" style="height:65px!important;background-color:#ffd000;">
                      <p class="box__title box__novo" style="font-size: 15px!important;color:#004B78;">PROSUP</p>
                    </a>
                  </div>
                </div>
                <?php $urlPageConvenants = get_permalink(get_page_by_title('Convênios')); ?>

                <div class="boxes__item">
                  <p class="boxes__title">Convênios</p>

                  <div class="boxes__grid">
                    <a href="<?php echo $urlPageConvenants; ?>" class="box box--green" style="height:65px!important;background-color:#8CD5BE;">
                      <p class="box__title box__novo" style="font-size: 15px!important;color:#FFF;display: flex;line-height: 16px;">convênios com empresas</p>
                    </a>
                  </div>
                </div>


              </div>


              <div class="menu__buttons" style="height: 100px!important;">
                <!-- <a href="#inscricao" rel="modal:open" class="btn btn--pink btn--clean" style="margin-left:0;">INSCREVA-SE</a> -->
                <a id="menuinsccontainer3" onclick="turnDropdownEditalOn3()" class="header__button header__button--pink" style="width:144px;height:50px;margin-top:0px;">INSCREVA-SE</a>
                <div id="menuinscdisplay3">
                  <ul class="dropdown-edital-medicina">
                    <li class="dropdown-edital-medicina-li">
                      <a id="btn_inscreva-se_header_financiamento" href="https://www7.uva.br/inscricao/Home/IndexLab?origem=UVA%20%7C%20Site%20%7C%20Botao%20Inscreva-se" style="margin-right: 0;" class="edital-drop-inside inscricaoGradBtn">Graduação</a>
                    </li>

                    <li class="dropdown-edital-medicina-li">
                      <a href="https://econ.rio.br/uva26-2" target="_blank" style="margin-right: 0;" class="edital-drop-inside">Medicina</a>
                    </li>

                    <li class="dropdown-edital-medicina-li">
                      <a href="/listagem-de-cursos/?firstCategoryId=11&&firstCategoryParentId=9&&secondCategoryId=17&&secondCategoryParentId=15" target="_blank" style="margin-right: 0;" class="edital-drop-inside">Pós-Graduação</a>
                    </li>

                  </ul>
                </div>
                <a href="/simulador-de-desconto/" class="btn btn--blue">SIMULE SEU DESCONTO</a>
              </div>
            </div>
          </div>
        </div>
        <?php $urlPageAttendance = get_permalink(get_page_by_title('Atendimento')) ?>
        <div class="header__links">
          <a href="/noticias" class="header__link">Acontece na UVA</a>
          <a href="<?php echo $urlPageCampisPolos; ?>" class="header__link">Campi/Unidades</a>
          <a href="<?php echo $urlPageAttendance; ?>" class="header__link">Atendimento (21) 2574 8888</a>
          <div class="dropdown conclua-matricula">
            <button class="header__link">Conclua sua Matrícula</button>
            <div class="dropdown-content" style="z-index:99 !important;">
              <a id="btn_inscreva-se_header_conclua-sua-matricula" target='_blank' href="https://www7.uva.br/inscricao/MinhasInscricoes/buscar?origem=UVA%20%7C%20Site%20%7C%20Botao%20Conclua-Sua-Matricula" class="header__link">Graduação</a>
              <a target='_blank' href="https://econ.rio.br/uva26-2" class="header__link">Medicina</a>
              <a target='_blank' href="https://www6.uva.br/inscricao-pos/MinhasInscricoes/buscar" class="header__link">Pós-Graduação</a>
            </div>
          </div>
        </div>

        <div class="header__buttons">
          <!-- <a href="#inscricao" rel="modal:open" class="header__button header__button--pink">INSCREVA-SE</a> -->

          <a id="menuinsccontainer" onclick="turnDropdownEditalOn()" class="header__button header__button--pink">INSCREVA-SE</a>
          <div id="menuinscdisplay">
            <ul class="dropdown-edital-medicina">
              <li class="dropdown-edital-medicina-li">
                <a id="btn_inscreva-se_header" data-gtm-ignore="true" href="https://www7.uva.br/inscricao/Home/IndexLab?origem=UVA%20%7C%20Site%20%7C%20Botao%20Inscreva-se" style="margin-right: 0;" class="edital-drop-inside inscricaoGradBtn">Graduação</a>
              </li>
              <li class="dropdown-edital-medicina-li">
                <a href="https://econ.rio.br/uva26-2" target="_blank" style="margin-right: 0;" class="edital-drop-inside">Medicina</a>
              </li>

              <li class="dropdown-edital-medicina-li">
                <a href="https://www.uva.br/pos-graduacao-e-mba/" style="margin-right: 0;" class="edital-drop-inside">Pós-Graduação</a>
              </li>

            </ul>
          </div>
          <style>
            .btn4 {
              display: inline-block;
              background-color: #A1D4C9;
              color: #003366;
              padding: 10px 20px;
              margin-top: 15px;
              text-decoration: none;
              font-weight: bold;
              border-radius: 5px;
            }

            .header__buttons {
              border-top: none !important;
            }


            .header__button .header__button--pink:hover {
              cursor: pointer;
            }

            .dropdown-edital-medicina {
              list-style-type: none;
              padding: 0;
              margin: 0;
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
            }

            .edital-drop-inside:hover {
              color: #fff !important;
            }

            #menuinscdisplay:hover {
              cursor: pointer;
            }

            #menuinscdisplay2:hover {
              cursor: pointer;
            }

            #menuinscdisplay3:hover {
              cursor: pointer;
            }

            #menuinscdisplay4:hover {
              cursor: pointer;
            }

            #menuinscdisplay5:hover {
              cursor: pointer;
            }

            #menuinsccontainer:hover {
              cursor: pointer;
            }

            #menuinsccontainer2:hover {
              cursor: pointer;
            }

            #menuinsccontainer3:hover {
              cursor: pointer;
            }

            #menuinsccontainer4:hover {
              cursor: pointer;
            }

            #menuinsccontainer5:hover {
              cursor: pointer;
            }

            .conclua-matricula button.header__link {
              border: none;
              background: none;
              width: fit-content;
              font-family: 'futura-pt', sans-serif;
            }

            .conclua-matricula button.header__link:hover {
              cursor: pointer;
              text-decoration: none !important;
            }

            .dropdown.conclua-matricula {
              width: fit-content !important;
              display: flex !important;
              justify-content: center;
            }

            .conclua-matricula .dropdown-content {
              margin: 40px auto 0;
            }

            #menuinscdisplay {
              display: none;
              position: absolute;
              box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
              z-index: 99;
              margin-top: 25px;
              margin-left: 0;
            }

            #menuinscdisplay2 {
              display: none;
              position: absolute;
              box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
              z-index: 99;
              margin-top: 220px;
              margin-left: 0;
            }

            #menuinscdisplay3 {
              display: none;
              position: absolute;
              box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
              z-index: 99;
              margin-top: 220px;
              margin-left: 0;
            }

            #menuinscdisplay4 {
              display: none;
              position: absolute;
              box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
              z-index: 99;
              margin-top: 220px;
              margin-left: 0;
            }

            #menuinscdisplay5 {
              display: none;
              position: absolute;
              box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
              z-index: 99;
              margin-top: 220px;
              margin-left: 0;
            }

            @media (max-width: 900px) {
              #menuinscdisplay {
                margin-top: -115px;
                margin-left: 0px;
              }

              #menuinscdisplay2 {
                margin-top: 81px;
                margin-left: 57px;
              }

              #menuinscdisplay3 {
                margin-top: 81px;
                margin-left: 57px;
              }

              #menuinscdisplay4 {
                margin-top: 81px;
                margin-left: 57px;
              }

              #menuinscdisplay5 {
                margin-top: 81px;
                margin-left: 57px;
              }
            }
          </style>
          <script>
            menuinscdisplay3

            function turnDropdownEditalOn() {

              if (document.getElementById('menuinscdisplay').style.display === "block") {
                document.getElementById('menuinscdisplay').style.display = "none";
              } else {
                document.getElementById('menuinscdisplay').style.display = "block";
              }
            }
            window.onclick = function(event) {
              var myBox = document.getElementById('menuinscdisplay');

              if (event.target.contains(myBox) && event.target !== myBox) {
                document.getElementById('menuinscdisplay').style.display = "none";
              }
            }

            function turnDropdownEditalOn2() {

              if (document.getElementById('menuinscdisplay2').style.display === "block") {
                document.getElementById('menuinscdisplay2').style.display = "none";
              } else {
                document.getElementById('menuinscdisplay2').style.display = "block";
              }
            }
            window.onclick = function(event) {
              var myBox2 = document.getElementById('menuinscdisplay2');

              if (event.target.contains(myBox) && event.target !== myBox) {
                document.getElementById('menuinscdisplay2').style.display = "none";
              }
            }

            function turnDropdownEditalOn3() {

              if (document.getElementById('menuinscdisplay3').style.display === "block") {
                document.getElementById('menuinscdisplay3').style.display = "none";
              } else {
                document.getElementById('menuinscdisplay3').style.display = "block";
              }
            }
            window.onclick = function(event) {
              var myBox3 = document.getElementById('menuinscdisplay3');

              if (event.target.contains(myBox) && event.target !== myBox) {
                document.getElementById('menuinscdisplay3').style.display = "none";
              }
            }

            function turnDropdownEditalOn4() {

              if (document.getElementById('menuinscdisplay4').style.display === "block") {
                document.getElementById('menuinscdisplay4').style.display = "none";
              } else {
                document.getElementById('menuinscdisplay4').style.display = "block";
              }
            }
            window.onclick = function(event) {
              var myBox4 = document.getElementById('menuinscdisplay4');

              if (event.target.contains(myBox) && event.target !== myBox) {
                document.getElementById('menuinscdisplay4').style.display = "none";
              }
            }

            function turnDropdownEditalOn5() {

              if (document.getElementById('menuinscdisplay5').style.display === "block") {
                document.getElementById('menuinscdisplay5').style.display = "none";
              } else {
                document.getElementById('menuinscdisplay5').style.display = "block";
              }
            }
            window.onclick = function(event) {
              var myBox5 = document.getElementById('menuinscdisplay5');

              if (event.target.contains(myBox) && event.target !== myBox) {
                document.getElementById('menuinscdisplay5').style.display = "none";
              }
            }
          </script>
          <a href="#informacoes" rel="modal:open" class="header__button header__button--blue">SOLICITE INFORMAÇÕES</a>
        </div>

        <div class="header__actions">
          <a class="header__home-alunos" href="/home-alunos/">ÁREA DO ALUNO</a>
          <div class="dropdown">
            <button class="login"><img alt="xxx" width="11" height="15" src="<?php echo esc_url(get_stylesheet_directory_uri() . '/dist/images/boneco.svg'); ?>" class="login-boneco-menu lazyload">LOGIN</button>
            <div class="dropdown-content" style="z-index:99;">
              <a style="margin-left: 8px; margin-right: 0;" target='_blank' href="https://portalaluno.uva.br/" class="login-inside">ALUNO</a>
              <a style="margin-left: 21px; margin-right: 0;" target='_blank' href="https://portalprofessor.uva.br/" class="login-inside">PROFESSOR</a>
            </div>
          </div>
          <?php echo do_shortcode('[gtranslate]'); ?>
        </div>
      </div>
    </div>
  </header>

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
      background: #E60073 !important;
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
        z-index: 9;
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
        height: auto !important;
      }

      .header__button {
        height: 90%;
        margin-top: -16px;
        z-index: 9;
        font-size: 15px;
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
        text-decoration: underline !important;
      }

      .header__home-alunos {
        color: #707070 !important;
      }

      .header__home-alunos:hover {
        text-decoration: underline !important;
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
        cursor: pointer !important;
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
      .dropdown-content a:hover {
        background-color: #F3F3F3;
        cursor: pointer !important;
      }

      /* Show the dropdown menu on hover */
      .dropdown:hover .dropdown-content {
        display: block;
      }

      /* Change the background color of the dropdown button when the dropdown content is shown */
      .dropdown:hover .dropbtn {
        background-color: #F3F3F3;
        cursor: pointer !important;
      }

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
        padding: 20px 39px 5px !important;
      }

      .header__menu .menu__boxes .box {
        height: 100px !important;
      }

      .header__menu .menu__boxes .box__text {
        font-size: 14px !important;
        text-align: left !important;
      }

      .header__menu .menu__boxes .box {
        margin: 5px 5px 0 0 !important;
      }

      .header__menu .menu__boxes .box {
        height: 60px !important;
      }

      .header__menu .menu__boxes .boxes__item--small .box {
        padding: 5px !important;
      }

      .header__menu .menu__buttons {
        border-top: none !important;
        gap: 10px;
      }

      .header__menu .menu__doubt {
        border-top: none !important;
      }

      .header__menu .menu__content--cursos .menu__boxes {
        padding: 20px 0 0 20px !important;
      }

      .header__menu .menu__boxes .boxes__item--small .boxes__grid {
        max-width: 650px !important;
      }

      .conclua-matricula .dropdown-content {
        margin: 35px auto 0 !important;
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
      cursor: pointer !important;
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
    .dropdown-content a:hover {
      background-color: #F3F3F3;
      cursor: pointer !important;
    }

    /* Show the dropdown menu on hover */
    .dropdown:hover .dropdown-content {
      display: block;
    }

    /* Change the background color of the dropdown button when the dropdown content is shown */
    .dropdown:hover .dropbtn {
      background-color: #F3F3F3;
      cursor: pointer !important;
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

    .box__novo_0 {
      color: #FFD000 !important;
    }

    .box__novo {
      color: #004B78 !important;
    }

    .box__novo_2 {
      color: #FFF !important;
    }

    .box__novo_0::before {
      background: #8CD5BE !important;
      width: 13px !important;
      min-width: 13px !important;
      height: 13px !important;
    }

    .box__novo::before {
      background: #E60073 !important;
      width: 13px !important;
      min-width: 13px !important;
      height: 13px !important;
    }

    .box__novo_2::before {
      background: #004B78 !important;
      width: 13px !important;
      min-width: 13px !important;
      height: 13px !important;
    }

    .boxes__novo_2 {
      background-color: #8CD5BE !important;
    }

    .box__title {
      font-size: 16px !important;
      font-weight: 600 !important;
    }

    .header__menu .menu__boxes .box {
      padding: 5px 10px 15px !important;
    }

    .header__menu .menu__list ul li {
      margin-bottom: 10px !important;
      font-size: 18px;
    }

    .box__med-header:hover {
      cursor: pointer;
    }

    .estrela-med-icon {
      height: 15px;
      margin-right: 5px;
    }

    .box__vocacional {
      color: #FFF !important;
      width: 205px !important;
      font-size: 14px !important;
    }

    .box__vocacional::before {
      content: '';
      display: inline-block;
      width: 13px;
      min-width: 13px;
      height: 13px;
      background: #004B78 !important;
      border-radius: 50%;
      margin: 0 5px -2px 0;
    }

    .box__vocacional__2::before {
      content: '';
      display: inline-block;
      width: 10px;
      min-width: 10px;
      height: 10px;
      background: #FFD000 !important;
      border-radius: 50%;
      margin: 3px 5px 0px 0;
    }

    .header__menu .menu__boxes .box__title::before {
      width: 14px !important;
      min-width: 14px !important;
      height: 14px !important;
    }

    .header__menu .menu__boxes .box {
      padding: 5px 8px 15px !important;
    }

    .content-1 {
      transform: translateY(91%) !important;
    }

    .content-2 {
      transform: translateY(94.2%) !important;
    }

    .content-3 {
      transform: translateY(91.2%) !important;
    }

    .content-4 {
      transform: translateY(91.2%) !important;
    }

    @media (max-width: 900px) {
      .content-1 {
        transform: translateY(0%) !important;
      }

      .content-2 {
        transform: translateY(0%) !important;
      }

      .content-3 {
        transform: translateY(0%) !important;
      }

      .content-4 {
        transform: translateY(0%) !important;
      }

      .header__menu .menu__buttons {
        flex-direction: row !important;
        padding-left: 0 !important;
        width: 100%;
        gap: 5px;
      }

      .header__menu .content-1 .menu__buttons,
      .header__menu .content-2 .menu__buttons {
        margin-top: 95px;
      }
    }

    p.box__title.box__novo_0 {
      margin-bottom: 5px;
    }

    .header__menu .menu__boxes .box__text {
      font-size: 13px !important;
      line-height: 10pt;
      text-align: left !important;
    }

    .regula {
      margin: 5px;
      margin-top: 35px;
    }

    @media (max-width: 1279px) {
      .header__menu .menu__boxes .box__text {
        font-size: 12px !important;
      }

      .box__title {
        font-size: 13px !important;
        font-weight: 600 !important;
      }

    }

    @media (max-width: 890px) {
      .regula {
        margin-top: 20px;
      }

    }

    .gtranslate_wrapper {
      display: flex !important;
    }

    b.seta_desk {
      margin-left: 5px;
      font-weight: 900;
      /*transition: all 0.2s ease-out;*/
    }

    .header__menu .menu__item:hover .menu__title .seta_desk {
      transform: rotate(90deg);
    }

    @media (max-width: 900px) {
      b.seta_desk {
        display: none;
      }
    }

    div.modal .modal__input {
      width: 100%;
      height: 40px;
      margin: 0 0 10px;
    }

    @media (max-width: 900px) {
      .select2-container {
        margin-bottom: 0px !important;
      }
    }


    @media (max-width: 1355px) {
      .header__menu .menu__doubt {
        display: block !important;
      }
    }
  </style>