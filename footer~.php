<script>
    $('body > div:nth-child(105)').hide(); 
  setInterval(function () {
    
    
    var examples = document.querySelectorAll('.course__title');

examples.forEach(example => {
  example.innerHTML = example.innerHTML.replaceAll("&nbsp;", "");
});
    
    
    var examplesC = document.querySelectorAll('.course-intro__title');
    
    examplesC.forEach(exampleC => {
  exampleC.innerHTML = exampleC.innerHTML.replaceAll("&nbsp;", "");
});
    
  }, 500);
</script>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
      <!--?php include 'modais.php'; ?-->
  <footer class="footer">
    <!--div class="footer__heading">
      <img src="<!?php echo $pathToImages . 'uva-logo.svg'; ?>" alt="Uva">
    </div-->
    <div class="footer__menus">
      <div class="footer__menus__menu footer__menus__menu__1">
        <h5 class="footer__menus__menu__title">
          A UVA
          <img class="footer__menus__menu__title__icon" src="<?php echo $pathToImages . 'arrow-down-icon.svg'?>"
            alt="Seta para baixo">
        </h5>
        <?php
          //$urlPageAbout= get_permalink(get_page_by_title('Sobre'));
          $page = get_posts([
            'post_type' => 'page',
            'title' => 'Sobre',
            'numberposts' => 1
          ]);
          $urlPageAbout = $page ? get_permalink($page[0]->ID) : '#';

          //$urlPageCenterHealth = get_permalink(get_page_by_title('Centro de Saúde'));
          $pageCenterHealth = get_posts([
            'post_type' => 'page',
            'title' => 'Centro de Saúde',
            'numberposts' => 1
          ]);
          $urlPageCenterHealth = $pageCenterHealth ? get_permalink($pageCenterHealth[0]->ID) : '#';
          //$urlPageLibrary = get_permalink(get_page_by_title('Biblioteca'));
          $pageLibrary = get_posts([
            'post_type' => 'page',
            'title' => 'Biblioteca',
            'numberposts' => 1
          ]);
          $urlPageLibrary = $pageLibrary ? get_permalink($pageLibrary[0]->ID) : '#';
          //$urlPageLaboratories = get_permalink(get_page_by_title('Laboratórios'));
          $pageLaboratories = get_posts([
            'post_type' => 'page',
            'title' => 'Laboratórios',
            'numberposts' => 1
          ]);
          $urlPageLaboratories = $pageLaboratories ? get_permalink($pageLaboratories[0]->ID) : '#';
          //$urlPageCampisPolos = get_permalink(get_page_by_title('Campi / Unidades'));
          $pageCampisPolos = get_posts([
            'post_type' => 'page',
            'title' => 'Campi / Unidades',
            'numberposts' => 1
          ]);
          $urlPageCampisPolos = $pageCampisPolos ? get_permalink($pageCampisPolos[0]->ID) : '#';
          //$urlPageAboutProject = get_permalink(get_page_by_title('Projetos UVA'));
          $pageAboutProject = get_posts([
            'post_type' => 'page',
            'title' => 'Projetos UVA',
            'numberposts' => 1
          ]);
          $urlPageAboutProject = $pageAboutProject ? get_permalink($pageAboutProject[0]->ID) : '#';
        ?>

        <ul class="footer__menus__menu__list">
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="<?php echo $urlPageAbout;?>">
              Por que a UVA?
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="<?php echo $urlPageCenterHealth;?>">
              Centro de Saúde
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="<?php echo $urlPageLibrary;?>">
              Bibliotecas
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="<?php echo $urlPageLaboratories;?>">
              Laboratórios
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="<?php echo $urlPageCampisPolos;?>">
              Campi/Unidades
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="<?php echo $urlPageAboutProject;?>">
              Projetos UVA
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/home-alunos">
              Home Alunos
            </a>
          </li>
		  <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/politica-de-privacidade">
              Privacidade
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/seja-um-parceiro-ead">
              Seja um parceiro EAD
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/mec-inep">
              Informações e-MEC
            </a>
          </li>
            <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/regulamentos/">
              Regulamentos
            </a>
          </li>
             <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/relatorios/">
              Relatórios
            </a>
          </li>
          </li>
        </ul>
      </div>
      <div class="footer__menus__menu footer__menus__menu__2">
        <h5 class="footer__menus__menu__title">
          Cursos
          <img class="footer__menus__menu__title__icon" src="<?php echo $pathToImages . 'arrow-down-icon.svg'?>"
            alt="Seta para baixo">
        </h5>
        <?php
          $typeCourseCategoryId = get_cat_ID('Tipos de Cursos');
          $graduationCategoryId = get_cat_ID('Graduação');
          //$urlPageListCourse = get_permalink(get_page_by_title('Listagem de Cursos'));
          $pageListCourse = get_posts([
            'post_type' => 'page',
            'title' => 'Listagem de Cursos',
            'numberposts' => 1
          ]);
          $urlPageListCourse = $pageListCourse ? get_permalink($pageListCourse[0]->ID) : '#';
        ?>
        <ul class="footer__menus__menu__list">
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="<?php echo "
              {$urlPageListCourse}?categoryId={$graduationCategoryId}&&parentCategory={$typeCourseCategoryId}"?>">
              Graduação
            </a>
          </li>
          <?php
            $posGraduationCategoryId = get_cat_ID('Pós-graduação');
          ?>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="<?php echo "
              {$urlPageListCourse}?categoryId={$posGraduationCategoryId}&&parentCategory={$typeCourseCategoryId}"?>">
              Pós-graduação e MBA
            </a>
          </li>
          <?php
            $masterDegreeCategoryId = get_cat_ID('Mestrado');
          ?>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="<?php echo "
              {$urlPageListCourse}?categoryId={$masterDegreeCategoryId}&&parentCategory={$typeCourseCategoryId}"?>">
              Mestrado
            </a>
          </li>
          <?php
            $doctorateDegreeCategoryId = get_cat_ID('Doutorado');
          ?>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="<?php echo "
              {$urlPageListCourse}?categoryId={$doctorateDegreeCategoryId}&&parentCategory={$typeCourseCategoryId}"?>">
              Doutorado
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a target="_blank" class="footer__menus__menu__list__item__link" href="https://landinguva.com.br/teste-vocacional-uva/">
              Teste Vocacional
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a target="_blank" class="footer__menus__menu__list__item__link"
              href="https://admission.worka.love/chat/uva?utm_source=Site&utm_content=P%C3%A1gina+Testes+de+Perfil+de+Carreira&link_identification=1093&utm_medium=link">
              Teste de Orientação e de Carreira
            </a>
          </li>
        </ul>
      </div>
      <div class="footer__menus__menu footer__menus__menu__3">
        <h5 class="footer__menus__menu__title">
          Formas de Ingresso
          <img class="footer__menus__menu__title__icon" src="<?php echo $pathToImages . 'arrow-down-icon.svg'?>"
            alt="Seta para baixo">
        </h5>
        <?php
          //$waysFormPageUrl = get_permalink(get_page_by_title('Formas de Ingresso'));
          $pageWaysForm = get_posts([
            'post_type' => 'page',
            'title' => 'Formas de Ingresso',
            'numberposts' => 1
          ]);
          $waysFormPageUrl = $pageWaysForm ? get_permalink($pageWaysForm[0]->ID) : '#';
        ?>
        <ul class="footer__menus__menu__list">
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link"
              href="<?php echo "{$waysFormPageUrl}?type=admission-online";?>">
              Vestibular online
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link"
              href="<?php echo "{$waysFormPageUrl}?type=admission-traditional";?>">
              Vestibular tradicional
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link"
              href="<?php echo "{$waysFormPageUrl}?type=admission-scheduled";?>">
              Vestibular agendado
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link"
              href="<?php echo "{$waysFormPageUrl}?type=admission-enem";?>">
              Enem
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link"
              href="<?php echo "{$waysFormPageUrl}?type=admission-transfer";?>">
              Transferência
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link"
              href="<?php echo "{$waysFormPageUrl}?type=admission-graduate";?>">
              Portador de diploma
            </a>
          </li>
        </ul>
      </div>
      <div class="footer__menus__menu footer__menus__menu__4">
        <h5 class="footer__menus__menu__title">
          Financiamento e Bolsas
          <img class="footer__menus__menu__title__icon" src="<?php echo $pathToImages . 'arrow-down-icon.svg'?>"
            alt="Seta para baixo">
        </h5>
        <ul class="footer__menus__menu__list">
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/financiamento/?financingForm=payments-offers-fies">
              FIES
            </a>
          <!--li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link"
              href="/financiamento/?financingForm=payments-offers-pravaler">
              PRAVALER
            </a>
          </li-->
          <?php
            //$urlBagsStudy = get_permalink(get_page_by_title('Bolsa de Estudos'));
            $pageBagsStudy = get_posts([
              'post_type' => 'page',
              'title' => 'Bolsa de Estudos',
              'numberposts' => 1
            ]);
            $urlBagsStudy = $pageBagsStudy ? get_permalink($pageBagsStudy[0]->ID) : '#';
          ?>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="<?php echo "
              {$urlBagsStudy}?bagStudy=payments-offers-prouni";?>">
              PROUNI
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="<?php echo "
              {$urlBagsStudy}?bagStudy=payments-offers-novos-lideres";?>">
              PROSUP
            </a>
          </li>
          <?php 
          //$urlPageConvenants = get_permalink(get_page_by_title('Convênios')); 
          $pageConvenants = get_posts([
            'post_type' => 'page',
            'title' => 'Convênios',
            'numberposts' => 1
          ]);
          $urlPageConvenants = $pageConvenants ? get_permalink($pageConvenants[0]->ID) : '#';
          ?>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="<?php echo $urlPageConvenants;?>">
              Convênios com empresas
            </a>
          </li>
        </ul>
      </div>
      <div class="footer__menus__menu footer__menus__menu__5">
        <h5 class="footer__menus__menu__title">
          Acontece na Uva
          <img class="footer__menus__menu__title__icon" src="<?php echo $pathToImages . 'arrow-down-icon.svg'?>"
            alt="Seta para baixo">
        </h5>
        <ul class="footer__menus__menu__list">
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/noticias">
              Notícias
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/blog/">
              Blog
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/eventos">
              Eventos
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link"
              href="/tv-uva">
              TV UVA
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/diversidade-humana">
              Diversidade Humana
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/escolas-vivenciando">
              Vivenciando UVA
            </a>
          </li>
        </ul>
      </div>
      <div class="footer__menus__menu footer__menus__menu__6">
        <h5 class="footer__menus__menu__title">
          Atendimento
          <img class="footer__menus__menu__title__icon" src="<?php echo $pathToImages . 'arrow-down-icon.svg'?>"
            alt="Seta para baixo">
        </h5>
        <?php 
        //$urlPageAttendance = get_permalink(get_page_by_title('Atendimento'))
        $pageAttendance = get_posts([
          'post_type' => 'page',
          'title' => 'Atendimento',
          'numberposts' => 1
        ]);
        $urlPageAttendance = $pageAttendance ? get_permalink($pageAttendance[0]->ID) : '#';
        ?>
        <ul class="footer__menus__menu__list">
        <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="<?php bloginfo( 'url' ); ?>/faq">
              F.A.Q.
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="<?php echo $urlPageAttendance;?>">
              Fale conosco
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="<?php bloginfo( 'url' ); ?>/ouvidoria/">
              Ouvidoria
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/sala-de-imprensa">
              Sala de imprensa
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
            <a class="footer__menus__menu__list__item__link" href="/trabalhe-conosco">
              Trabalhe conosco
            </a>
          </li>
          <li class="footer__menus__menu__list__item">
              <a class="footer__menus__menu__list__item__link" href="https://www6.uva.br/fornecedor/">
                Cadastro de Fornecedor
              </a>
            </li>
          <li class="footer__menus__menu__list__item">
            <p class="footer__menus__menu__list__item__link" style="padding-right: 40px;color: #FFD000;line-height: 100%;font-weight: 600;font-size: 15px;">
  CONSULTE <a style="color: #FFD000;text-decoration: underline;" href="https://emec.mec.gov.br/emec/consulta-cadastro/detalhamento/d96957f455f6405d14c6542552b0f6eb/MTY1" target="_blank">AQUI</a> O CADASTRO DA UVA NO SISTEMA E-MEC
                <img style="margin-top: 8px;" src="<?php bloginfo( 'template_directory' ); ?>/dist/images/webp/qrcodemec.webp" width="124px" height="179px">
            </p>
          </li>
        </ul>
      </div>
    </div>
    <div class="footer__contact">
      <h4 class="footer__contact__title">Contato</h4>
      <div class="footer__contact__phone">
        <p class="footer__contact__phone__text">
          Rio de Janeiro
        </p>
        <a class="footer__contact__phone__link" href="tel:+552125748888">
          <img class="footer__contact__phone__link__icon" src="<?php echo $pathToImages . 'phone-icon.svg'; ?>"
            alt="Telefone UVA">
          <span class="footer__contact__phone__link__number">
            (21) 2574 8888
          </span>
        </a>
      </div>
      <div class="footer__contact__phone">
        <p class="footer__contact__phone__text">
          Atendimento WhatsApp
        </p>
        <a id="wpp-footer__contact__phone__link" class="footer__contact__phone__link" target="_blank" href="https://api.whatsapp.com/send?phone=552139246060">
          <img class="footer__contact__phone__link__icon" src="<?php echo $pathToImages . 'phone-icon.svg'; ?>"
            alt="Whatsapp UVA">
          <span class="footer__contact__phone__link__number">
            (21) 3924 6060
          </span>
        </a>
      </div>
      <div class="footer__contact__phone">
        <p class="footer__contact__phone__text">
          Demais localidades
        </p>
        <a class="footer__contact__phone__link" href="tel:08000246172">
          <img class="footer__contact__phone__link__icon" src="<?php echo $pathToImages . 'phone-icon.svg'; ?>"
            alt="Telefone UVA">
          <span class="footer__contact__phone__link__number">
            0800 024 6172
          </span>
        </a>
      </div>
      <!--<div class="footer__contact__phone">
        <p class="footer__contact__phone__text">
          Pós Online
        </p>
        <a class="footer__contact__phone__link" href="tel:2125748942">
          <img class="footer__contact__phone__link__icon" src="<?php echo $pathToImages . 'phone-icon.svg'; ?>"
            alt="Telefone UVA">
          <span class="footer__contact__phone__link__number">
         	21 3900-3081
          </span>
        </a>
      </div>-->
      <div class="footer__contact__socials">
        <p class="footer__contact__socials__text">
          Siga a UVA nas redes sociais
        </p>
        <ul class="footer__contact__socials__list">
          <li class="footer__contact__socials__list__item">
            <a target="_blank" class="footer__contact__socials__list__item__link"
              href="https://www.facebook.com/veigadealmeida">
              <img src="<?php echo $pathToImages . 'facebook-icon-footer.svg'; ?>" alt="Facebook UVA">
            </a>
          </li>
          <!-- <li class="footer__contact__socials__list__item">
            <a target="_blank" class="footer__contact__socials__list__item__link" href="https://twitter.com/uva_veiga">
              <img src="<?php echo $pathToImages . 'twitter-icon-footer.svg'; ?>" alt="Tik Tok UVA">
            </a>
          </li> -->
          <li class="footer__contact__socials__list__item">
            <a target="_blank" class="footer__contact__socials__list__item__link" href="https://vm.tiktok.com/ZM8Gqvj28/">
              <img src="<?php echo $pathToImages . 'tiktok-icon-footer.svg'; ?>" alt="Twitter UVA">
            </a>
          </li>
          <li class="footer__contact__socials__list__item">
            <a target="_blank" class="footer__contact__socials__list__item__link"
              href="https://www.youtube.com/user/UVAveigadealmeida">
              <img src="<?php echo $pathToImages . 'youtube-icon-footer.svg'; ?>" alt="Youtube UVA">
            </a>
          </li>
          <li class="footer__contact__socials__list__item">
            <a target="_blank" class="footer__contact__socials__list__item__link"
              href="https://www.linkedin.com/edu/school?id=10734">
              <img src="<?php echo $pathToImages . 'linkedin-icon-footer.svg'; ?>" alt="Linkedin UVA">
            </a>
          </li>
          <li class="footer__contact__socials__list__item">
            <a target="_blank" class="footer__contact__socials__list__item__link"
              href="https://www.instagram.com/uva_oficial/">
              <img src="<?php echo $pathToImages . 'instagram-icon-footer.svg'; ?>" alt="Instagram UVA">
            </a>
          </li>
        </ul>
      </div>
      <!--div class="footer__contact__app">
        <p class="footer__contact__app__text">
          Baixe o aplicativo UVA
        </p>
        <div class="footer__contact__app__icons">
          <a href="https://play.google.com/store/apps/details?id=br.uva.AppUVA&gl=US" target="_blank">
            <img src="<!?php echo $pathToImages . '/webp/google-play.webp'; ?>" alt="Google Play">
          </a>
          <a href="https://apps.apple.com/br/app/uva-mobile/id1473345736 " target="_blank">
            <img src="<!?php echo $pathToImages . '/webp/app-store.webp'; ?>" alt="App Store">
          </a>
        </div>
        
      </div-->
      <!--div class="footer__developed">
        <p class="footer__developed__text">
          Desenvolvido por:
        </p>
		 <a href="https://peopleinteractive.com.br/" target="_blank" style="display: inline-block;">
			<img src="<!-?php echo $pathToImages . 'people-logo.svg'; ?>" alt="People Interactive">
		</a>
        
      </div-->
    </div>
  </footer>

  <!-- Swiper JS -->
  <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
  <!-- jQuery Modal -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.full.min.js"></script>
  <script src="https://unpkg.com/imask"></script>
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
  <?php wp_footer(); ?>
      
      
      <!-- START Botmaker WebChat-->
      <!--link rel="stylesheet" href="https://hmlsite.uva.br/wp-content/themes/uva-theme/dist/css/style-lab.css"-->
<script>

    (function () {

        let js = document.createElement('script');

        js.type = 'text/javascript';

        js.async = 1;

        js.src = 'https://go.botmaker.com/rest/webchat/p/H3L2KZ61AW/init.js';

        document.body.appendChild(js);

    })();

</script>

<!-- END Botmaker WebChat-->
      
     
      
           
<button onclick="window.open('https://api.whatsapp.com/send?phone=552139246060');" id="wc-button" tabindex="0" aria-label="Abrir chat" class="wc-button wc-button-anim wc-button-minimized">
	<div id="wc-button-whatsapp-001" class="wc-button-1 wc-button-1-anim"></div>
</button>

<style>
    
.wc-button {
    cursor: pointer;
    margin-right: 25px;
    margin-bottom: 10px;
    position: fixed !important;
    bottom: 10px;
    right: 0;
    backface-visibility: hidden;
    overflow: visible;
    -webkit-tap-highlight-color: transparent;
    transition: all 0.1s ease-in-out;
    border: none;
    background-color: unset;
        z-index: 99999;
}

.wc-button-minimized {
    background-image: var(--main-bm-launcher-img);
    background-size: var(--main-bm-launcher-img-width) var(--main-bm-launcher-img-height);
    height: var(--main-bm-launcher-img-height);
    width: var(--main-bm-launcher-img-width);
    background-repeat: no-repeat;
}


.wc-button-1-anim {
    animation-name: wc-button-1-anim;
    animation-duration: 1s;
    animation-delay: calc(1s + var(--main-bm-launcher-animation-delay));
    animation-iteration-count: 1;
    animation-fill-mode: backwards;
}


.wc-button-1 {
    background-image: var(https://i.imgur.com/ZrplXra.png);
    background-repeat: no-repeat;
    opacity: 0;
    position: absolute;
    bottom: 0;
    right: 0;
    width: 50px;
    height: 50px;
    background-size: 50px 50px;
}
                          
                          @media (min-width: 900px) AND (max-with: 1070px){
        .courses__list .list__course .course__info .info__title {
    font-size: 1em !important;
}
    }

</style>
      
      
      <div vw class="enabled">
    <div vw-access-button class="active"></div>
    <div vw-plugin-wrapper>
      <div class="vw-plugin-top-wrapper"></div>
    </div>
  </div>
  <script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
  <script>
    new window.VLibras.Widget('https://vlibras.gov.br/app');
  </script>
      
                          
<script>
  
  
 $("body > div.jquery-modal.blocker.current > div > div > button").click(function(){
   

    //REUNE DADOS
                                var url_string = window.location.href;
                                var url = new URL(url_string);
                                
                                var modal = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(2) > span > span.selection > span > span.select2-selection__rendered').html();
                                var tipo = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(1) > span > span.selection > span > span.select2-selection__rendered').html();
                                var campus = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(3) > span > span.selection > span > span.select2-selection__rendered').html();
                                var curso = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(4) > span > span.selection > span > span.select2-selection__rendered').html();

                                var nome = 
                                    + $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(5) > input[type=text]').val() 
                                    + ' ' 
                                    + $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(6) > input[type=text]').val()
                                ;
                                var cpf = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(7) > input[type=text]').val();
                                var email = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(8) > input[type=email]').val();
                                var cel = $('body > div.jquery-modal.blocker.current > div > form > div.modal__input.modal__input--tel > input[type=text]').val();

                                var landingSource = url.searchParams.get("utm_source");
                                var landingMedium = url.searchParams.get("utm_medium");
                                var landingTerm = url.searchParams.get("utm_term");
                                var landingContent = url.searchParams.get("utm_content");
                                var landingIP = url.searchParams.get("utm_campaign");

                                //NAO UTILIZADAS
                                var turno = '';
                                var forma = '';
                                
                                //DISPAROS
                                
                                //if( modal != '' && modal != 'Modalidade'  && cel != ''){
                                
                                    var hutk = getCookie("hubspotutk");

                                    var dadosHub =
                                        + '999=' + "999"
                                        + '&landing=' + "Site - form. Sol Info UVA"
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
                                        + '&empresa=' + "."
                                        + '&hutk=' + hutk
                                    +'';

                                    // SALVANDO DADOS HUBSPOT
                                    $.ajax({
                                        type: "POST",
                                    async: false,
                                        url: "https://recursoslab.com/API/Hubspot/contact.php",
                                        data: dadosHub
                                    });
                                
                                
                               // }
   

});



</script>
      
      <style type="text/css" charset="utf-8"></style>

                          <!-- Start of HubSpot Embed Code -->
<script type="text/javascript" id="hs-script-loader" async defer src="//js.hs-scripts.com/23345940.js"></script>
<!-- End of HubSpot Embed Code -->
      
<div class="sticky-chat-box stick-close" onclick="abrechat();">X</div>
                          <div class="sticky-chat-box">
        <img id="sticky-chat-box-open" src="https://recursoslab.com/teste-box-sites/svg/main.svg" class="sticky-chat-main-icon" onclick="openStickyChat();">
        <p id="sticky-chat-box-close" class="sticky-chat-box-close" onclick="closeStickyChat();">X</p>
    </div>
    <div id="sticky-chat-box-text" class="sticky-chat-text">Oi, como posso te ajudar?<div class="sticky-chat-sidearrow"></div></div>

    <div id="sticky-chat-box-content" class="sticky-chat-content">
      <p class="sticky-content-title">ESCOLHA UMA DESTAS OPÇÕES E <a class="sticky-content-title-pink">FALE COM A GENTE:</a></p>
      <div id="wpp-sticky-chat-item" class="sticky-chat-item" onclick="window.open('https://api.whatsapp.com/send?phone=552139246060');"><img style="max-width: 28px;" src="https://recursoslab.com/teste-box-sites/svg/wpp.svg" class="sticky-item-icon"><a class="sticky-item-link" id="btn_whats">WhatsApp</a></div>
      <div class="sticky-chat-item" onclick="abrechat();closeStickyChat();"><img style="max-width: 35px;" src="https://recursoslab.com/teste-box-sites/svg/chat.svg" class="sticky-item-icon"><a class="sticky-item-link" id="btn_chat" href="#">Nosso chat</a></div>
      <div class="sticky-chat-item" onclick="window.open('tel:2125748888');"><img style="max-width: 26px;" src="https://recursoslab.com/teste-box-sites/svg/tel.svg" class="sticky-item-icon"><a class="sticky-item-link" id="bt_tel">(21) 2574 8888</a></div>
    </div>

    <script>                   
      function openStickyChat() {
        $('#sticky-chat-box-content').show();
        $('#sticky-chat-box-close').show();
        $('#sticky-chat-box-open').hide();
        $('body > div:nth-child(105)').show();
      }

      function closeStickyChat() {
        $('#sticky-chat-box-content').hide();
        $('#sticky-chat-box-close').hide();
        $('#sticky-chat-box-open').show();
        $('body > div:nth-child(105)').hide();
      }
      
        setInterval(function() {
           $('.wc-button').css('display','none');
         }, 100);


        function abrechat() {

          //find iframe
          var iframe = $('iframe[name="Botmaker"]');

          //find button inside iframe
          var button = iframe.contents().find('#wc-button');

          //trigger button click
          button.trigger("click");

          //$('body > div.sticky-chat-box.stick-close').toggle();

        };

        setInterval(function() {
            var iframe = $('iframe[name="Botmaker"]');
            var button = iframe.contents().find('#wc-button');
            button.hide();
            $('iframe[name="Botmaker"]').parent().css('z-index','999');
        	

          var chat = iframe.contents().find('#wc-chat-frame');
          if( chat.width()>=1 ){
              $('body > div.sticky-chat-box.stick-close').show();
              $('body > b > b > div.sticky-chat-box.stick-close').show();
          }else{
              $('body > div.sticky-chat-box.stick-close').hide();
              $('body > b > b > div.sticky-chat-box.stick-close').hide();
          };
        
        }, 100);
		</script>

    <style>
        .sticky-item-link {
         color: #004B78;
         text-decoration: none; 
         font-family: Neutro,sans-serif;
         margin-top: 5px;
      }

        #sticky-chat-box-content {
          display: none;
          transition: 0.5s;
        }

        #sticky-chat-box-close {
          display: none;
        }

        .sticky-chat-box {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999999;
            width: 80px;
            height: 80px;
            border-radius: 50px;
            background-color: #fff;
            box-shadow: 0px 0px 20px #55555574;
        }

        .sticky-chat-box:hover {
          cursor: pointer;
        }

        .sticky-chat-text {
          display: none;
          background-color: #fff;
          position: fixed;
          right: 120px;
          bottom: 40px;
          padding: 8px;
          font-size: 10pt;
          border-radius: 5px;
          color: #555;
          transition: 0.5s;
    	  z-index: 999999;
          box-shadow: 0px 0px 20px #55555574;
        }

        .sticky-chat-box-close {
          color: #E60073;
          font-size: 24pt;
          position: fixed;
          right: 40px;
          bottom: 39px;
          padding: 0 10px;
          font-weight: 600;
        }

        .sticky-chat-box:hover + .sticky-chat-text{
          display: block;
        }

        .sticky-chat-main-icon {
          padding: 21px;
        }

        .sticky-chat-sidearrow {
          right: 107px;
          bottom: 47px;
          position: fixed;
          border-top: 10px solid transparent;
          border-left: 15px solid #fff;
          border-bottom: 10px solid transparent;
        }

        .sticky-chat-content {
          background-color: #fff;
          width: 290px;
          height: 340px;
          position: fixed;
          right: 20px;
          bottom: 110px;
          box-shadow: 0px 0px 20px #55555574;
          padding: 22px;
          font-size: 11pt;
          font-weight: 600;
          z-index: 99999;
        }

        .sticky-content-title {
          margin-top: 10px;
          margin-bottom: 30px;
        }

        .sticky-content-title-pink {
          color: #E60073;
          text-decoration: none;
        }

        .sticky-content-title-pink:hover {
          cursor: pointer;
        }

        .sticky-chat-item {
          margin: 0 10px;
          height: 50px;
          background-color: #FFD000;
          padding: 11px 40px;
          margin-top: 20px;
          color: #004B78;
          font-weight: 600;
          display: flex;
        }

        .sticky-chat-item:hover {
          cursor: pointer;
        }

        .sticky-item-icon {
          margin-right: 8px;
        }

        .sticky-item-text {
          margin-top: 3px;
        }

        .stick-close{
          bottom: 40px;
          position: fixed;
          bottom: 100px;
          right: 20px;
          z-index: 9999;
          width: 30px;
          height: 30px;
          background-color: #fff;
          box-shadow: 0px 0px 20px #55555574;
          z-index: 9999999;
          text-align: center;
          line-height: 30px;
          font-weight: bold;
          color: #E60073;
          /*display: none;*/
        }
      
                          
                          
                          
                          
   .happens-in-uva__content-left__last-noticie__content__title{
  margin-left: 2px !important;
  margin-bottom: 0.9375rem;
}
.happens-in-uva__content-left__last-noticie__content__short-description{
  margin-bottom: 15px;
}
.happens-in-uva__content-left__last-noticie__link{
  margin-bottom: 14.75rem;
}
.happens-in-uva__content-right{
  width: 233% !important;
  z-index: 0;
  margin: -311px;
  margin-top: -87px;
  margin-right: -58px;
  margin-left: -422px;
  margin-bottom: 0px;
  padding-bottom: 81px;
}
.happens-in-uva__content-right__last-noticies-list{
  z-index: 9999;
  margin-top: 235px !important;
  left: -3%;
}
.happens-in-uva__content-right__event-list__title{
  margin-left: 757px !important;
}
.happens-in-uva__content-right__event-list__link{
  margin-left: 446px !important;
}
.happens-in-uva__content-right__event-list__item{
  margin-left: 313px;
}
.happens-in-uva__content-right__event-list {
 {
  text-align: left;
  margin-left: 227px;
  z-index: 99999;
  color: antiquewhite;
  margin-bottom: 212px;
}
.happens-in-uva__content-left__last-noticie .desktop {
    display: block;
    margin-left: 232px;
    margin-top: 50px;
}
.happens-in-uva__content-left__last-noticie__image{
  margin-top: -27px;
}
.happens-in-uva__content-left__title {
  color: #fff !important;
  z-index: 9999 !important;
  margin-top: -100px;
}
.title-section{
  color: #fff !important;
  z-index: 9999 !important;
  margin-top: -100px !important;
}

.happens-in-uva__content-right__event-list__view-all-events{
  margin-left: 766px;
}

.happens-in-uva__content-right__last-noticies-list__post__image{
  height: 140px;
  width: 219px;
}
.happens-in-uva__content-right__last-noticies-list__post__content__title{
  font-size: 20px !important;
  line-height: 15px;
  color: #fff;
  margin-left: 7px;
  margin-top: -64px!important;
}
.happens-in-uva__content-right__last-noticies-list__post{
  width: 440px;
}
.btn--blue{
  margin-right: 114px;
  padding: 26px;
  padding-left: 6px;
  padding-right: 48px;
}

.btn--white-transparent{
  margin: -6px;
}

.happens-in-uva__content-right__last-noticies-list__view-all-noticies{
  margin-left: -1001px;
}
happens-in-uva__content-right__last-noticies-list__view-all-noticies btn btn--blue{
  white-space: nowrap;
  transform: translateX(-28px);
  padding: 20px;
  background: #E60073;
}

}
@media (max-width: 900px) {
.happens-in-uva__content-right__event-list__title {
    margin-bottom: 45px;
    margin-top: 252px;
    margin-right: 306px;
}
.btn--pink {
  margin-left: 10px !important;
}
.happens-in-uva__content-right__last-noticies-list {
  width: 381px !important;
  margin-left: 384px !important;
  margin-top: -32px !important;
  white-space: nowrap;
  transform: translateX(-28px);
  padding: 0px !important;
  background: #E60073;
  margin: 50px;
  white-space: unset;
}
.happens-in-uva__content-right__last-noticies-list__view-all-noticies{
  margin-top: 25px !important;
  margin-right: -629px !important;
  margin-left: -772px !important;
}
.happens-in-uva__content-right__last-noticies-list__view-all-noticies {
    margin-top: 25px !important;
    margin-right: -629px !important;
    padding-top: 5px;
    padding-bottom: 5px;
}
}

@media (max-width: 450px) { 
  .simulator__sucess .sucess__wrapper .botaoenviar {
    margin-bottom: 40px;
  }

  .btn--pink {
    margin-left: 0!important;
  }

  .btn.btn--pink1 {
    margin-left: 0!important;
  }

  .box-formulario-child {
    display: inline-block !important;
  }
}

.footer__contact__phone__text, .footer__contact__title, .footer__menus__menu__list__item__link{
  margin: 6px;
}

.footer__contact__phone__text, .footer__contact__title, .footer__menus__menu__list__item__link{
  font-size: 1.11rem;
}

.footer__contact{
  max-width: 1415px;
}
    </style>
                          
                          
                          <script>
  setInterval(function () {
    
    
    const examples = document.querySelectorAll('.course__title');

examples.forEach(example => {
  example.innerHTML = example.innerHTML.replaceAll("&nbsp;", "");;
});
    
  }, 500);
</script>
<div id="hubspot-controller-button" class="hubspot-c-cyPWlR" onClick="(function(){var _hsp = window._hsp = window._hsp || [];_hsp.push(['showBanner']);})()">
    <div class="hubspot-c-bnqOOO">
        <img class="fixed-img-footer" src="https://i.imgur.com/LHV4Kcm.png" alt="hubspot controller">
    </div>
</div>
<style>
  @media (max-width: 997px) {
    .fixed-img-footer {
      width: 90px!important;
      height: 90px!important;
    }
  }
    .hubspot-c-cyPWlR {
        all: unset!important;
        position: fixed!important;
        bottom: 20px!important;
        left: 20px!important;
        width: 60px!important;
        height: 60px!important;
        cursor: pointer!important;
        opacity: 0.5!important;
        z-index: 2147483647!important;
        border-radius: 50%!important;
        overflow: hidden!important;
    }
    
    .hubspot-c-cyPWlR:hover {
      opacity: 1!important;
    }
                          
    .hubspot-c-bnqOOO {
        all: unset!important;
        display: flex!important;
        justify-content: center!important;
        align-items: center!important;
        width: 100%!important;
        height: 100%!important;
        border-radius: 50%!important;
        background: rgb(0, 75, 120)!important;
    }
</style>
  <script>
	document.addEventListener('DOMContentLoaded', function () {
    const baseUrl = 'https://www7.uva.br/inscricao/Home/IndexLab';
    const currentParams = new URLSearchParams(window.location.search);

    const linkMap = [
        { id: 'btn-inscreva-se_header', decodedOrigem: 'UVA | Site | Botao Inscreva-se | Header' },
        { id: 'btn-inscreva-se_header_cursos', decodedOrigem: 'UVA | Site | Botao Inscreva-se | Cursos | Header' },
        { id: 'btn-inscreva-se_header_fdi', decodedOrigem: 'UVA | Site | Botao Inscreva-se | FDI | Header' },
        { id: 'btn-inscreva-se_header_financiamento', decodedOrigem: 'UVA | Site | Botao Inscreva-se | Financiamento | Header' },
        { id: 'btn-inscreva-se_header_conclua-sua-matricula', decodedOrigem: 'UVA | Site | Botao Inscreva-se | Conclua | Header' },
        { id: 'btn-inscreva-se_home_registration', decodedOrigem: 'UVA | Site | Inscreva-se | Home' },
        { id: 'btn_inscreva-se_formas-de-ingresso_enem', decodedOrigem: 'UVA | Site | Formas de Ingresso | Enem' },
        { id: 'btn_inscreva-se_formas-de-ingresso_vestibular_online', decodedOrigem: 'UVA | Site | Formas de Ingresso | Vest Online' },
        { id: 'btn_inscreva-se_formas-de-ingresso_te', decodedOrigem: 'UVA | Site | Formas de Ingresso | TE' },
        { id: 'btn_inscreva-se_formas-de-ingresso_pd', decodedOrigem: 'UVA | Site | Formas de Ingresso | PD' },
        { id: 'btn_inscreva-se_sobre-o-curso', decodedOrigem: 'UVA | Site | Curso | Sobre' },
        { id: 'btn_inscreva-se_registro-de-curso_ead', decodedOrigem: 'UVA | Site | Curso | EAD' },
        { id: 'btn_inscreva-se_registro-de-curso_semipresencial', decodedOrigem: 'UVA | Site | Curso | GSP' },
        { id: 'btn_inscreva-se_registro-de-curso_presencial', decodedOrigem: 'UVA | Site | Curso | GP' }

    ];
  
    linkMap.forEach(function(link) {
        const el = document.getElementById(link.id);
        if (el) {
            const params = new URLSearchParams(currentParams.toString());
            const encodedOrigem = encodeURIComponent(link.decodedOrigem);
            params.set('origem', link.decodedOrigem);
            const finalUrl = `${baseUrl}?${params.toString()}`;
            el.setAttribute('href', finalUrl);
        }
    });
});


document.addEventListener('DOMContentLoaded', function () {
    const currentParams = new URLSearchParams(window.location.search);
    const excludedParams = ['type', 'consultor', 'fonte', 'categoryId', 'parentCategory', 'financingForm', 'cat', 'firstCategoryId', 'firstCategoryParentId', 'secondCategoryId', 'secondCategoryParentId'];

    const seenKeys = new Set();
    const cleanedParams = new URLSearchParams();

    // Remove duplicates and excluded
    currentParams.forEach((value, key) => {
        const lowerKey = key.toLowerCase();
        if (!seenKeys.has(lowerKey) && !excludedParams.includes(lowerKey)) {
            cleanedParams.set(key, value);
            seenKeys.add(lowerKey);
        }
    });

    // OPTIONAL: Clean the current URL in the browser bar
    if (window.history.replaceState) {
        const url = new URL(window.location.href);
        url.search = cleanedParams.toString();
        window.history.replaceState({}, '', url);
    }

    if ([...cleanedParams].length === 0) return;

    // Update internal links
    document.querySelectorAll('a[href]').forEach(link => {
        const href = link.getAttribute('href');
        if (!href || href.startsWith('mailto:') || href.startsWith('#')) return;

        const isInternal = href.startsWith('/') || href.includes(location.hostname);
        if (!isInternal) return;

        try {
            const url = new URL(href, location.origin);

            // Remove existing keys
            cleanedParams.forEach((_, key) => url.searchParams.delete(key));
            // Append cleaned keys
            cleanedParams.forEach((value, key) => url.searchParams.append(key, value));

            link.setAttribute('href', url.toString());
        } catch (e) {
            console.warn('Bad link:', href, e);
        }
    });

    // JS redirects patch
    const patchRedirect = (originalFn) => function (url) {
        try {
            const u = new URL(url, location.origin);
            cleanedParams.forEach((_, key) => u.searchParams.delete(key));
            cleanedParams.forEach((value, key) => u.searchParams.append(key, value));
            return originalFn.call(location, u.toString());
        } catch (e) {
            return originalFn.call(location, url);
        }
    };

    window.location.assign = patchRedirect(window.location.assign);
    window.location.replace = patchRedirect(window.location.replace);

    Object.defineProperty(window.location, 'href', {
        set: patchRedirect(function (url) {
            location.href = url;
        }),
        get: function () {
            return location.href;
        }
    });
});
</script>

  </body>
</html>