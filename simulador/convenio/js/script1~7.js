<?php
  global $isTestEnvironment;
  $lyceymURL = $isTestEnvironment ? "https://homolog-uva-unijorge.lyceum.com.br/processo-seletivo/cadastro" : "https://sis.lyceum.com.br/processo-seletivo/cadastro"
?>
      
      <style>
      	
      div.modal--blue .modal__checkbox .text-checkbox:before {
    display: none !important;
}

div.modal--blue .modal__checkbox input[type=checkbox]:checked+label:after {
    display: none !important;
}

div.modal--blue .modal__checkbox input[type=checkbox], div.modal--pink .modal__close {
    display: inline-block !important;
}

      </style>

<script>
  
     $(document).ready( function(){
        $('body > div.jquery-modal > a').remove();

        $("body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > button").click(function(){
            disparo_vest_o();
        });
        $("body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > button").click(function(){
            disparo_enem();
        });
        $("body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > button").click(function(){
            disparo_transf();
        });
        $("body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > button").click(function(){
            disparo_pd();
        });
        $("#informacoes > div > button").click(function(){
            disparo_sol();
        });
        $("#inscri-header > div.modal__buttons > button").click(function(){
            disparo_inscr();
        });
        
    });
  
function disparo_vest_o(){

  //REUNE DADOS
  var url_string = window.location.href;
  var url = new URL(url_string);
  
  var modal = $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(10) > span > span.selection > span > span.select2-selection__rendered').html();
  var tipo = $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(11) > span > span.selection > span > span.select2-selection__rendered').html();
  var campus = $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(12) > span > span.selection > span > span.select2-selection__rendered').html();
  var curso = $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(13) > span > span.selection > span > span.select2-selection__rendered').html();
  var forma = 'Vestibular_Online';

  var nome = 
      $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val() 
      + ' ' 
      + $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val()
  ;
  var cpf = $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(8) > input[type=text]').val();
  var email = $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(7) > input[type=email]').val();
  var cel = $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(9) > input.info-phone-full').val();

  var landingSource = url.searchParams.get("utm_source");
  var landingMedium = url.searchParams.get("utm_medium");
  var landingTerm = url.searchParams.get("utm_term");
  var landingContent = url.searchParams.get("utm_content");
  var landingIP = url.searchParams.get("utm_campaign");

  //NAO UTILIZADAS
  var turno = '';
  //var forma = '';
  
  //DISPAROS
  
  if( modal != '' && modal != 'Modalidade'  && cel != ''){
  
      var hutk = getCookie("hubspotutk");

      var dadosHub =
          + '999=' + "999"
          + '&landing=' + "Site - form. FDI Vest O UVA"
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
          + '&nome=' + $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val()
          + '&sobrenome=' + $('body > main > section.admission > div:nth-child(4) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val()
          + '&email=' + email
          + '&cpf=' + cpf
          + '&celular=' + cel
          + '&empresa=' + "."
          + '&hutk=' + hutk
          + '&url_request=' + encodeURIComponent(window.location.href)
      +'';

      // SALVANDO DADOS HUBSPOT
      $.ajax({
          type: "POST",
          async: false,
          url: "https://recursoslab.com/API/Hubspot/contact.php",
          data: dadosHub
      });

      // BANCO INTERNO
      var dadosInternos =
                                    + '999=' + "999"
                                    + '&landing=' + "Site - UOV_O UVA"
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
                                +'';

                                $.ajax({
                                    type: "POST",
                                async: false,
                                    url: "https://recursoslab.com/API/leadsInternos/UVA/control/cadLead.php",
                                    data: dadosInternos,
                                    success: function(data) {
                                    console.log(data);

                                    }
                                });


      
  
  
  }
}


function disparo_enem(){

  //REUNE DADOS
  var url_string = window.location.href;
  var url = new URL(url_string);

  var modal = $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(10) > span > span.selection > span > span.select2-selection__rendered').html();
  var tipo = 'grad';
  var campus = $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(11) > span > span.selection > span > span.select2-selection__rendered').html();
  var curso = $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(12) > span > span.selection > span > span.select2-selection__rendered').html();
  var turno = $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(13) > span > span.selection > span > span.select2-selection__rendered').html();
  var forma = 'ENEM';

  var nome = 
      $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val() 
      + ' ' 
      + $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val()
  ;
  var cpf = $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(8) > input[type=text]').val();
  var email = $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(7) > input[type=email]').val();
  var cel = $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(9) > input.info-phone-full').val();

  var landingSource = url.searchParams.get("utm_source");
  var landingMedium = url.searchParams.get("utm_medium");
  var landingTerm = url.searchParams.get("utm_term");
  var landingContent = url.searchParams.get("utm_content");
  var landingIP = url.searchParams.get("utm_campaign");

  //NAO UTILIZADAS
  //var forma = '';

  //DISPAROS

  if( modal != '' && modal != 'Modalidade'  && cel != ''){

      var hutk = getCookie("hubspotutk");

      var dadosHub =
          + '999=' + "999"
          + '&landing=' + "Site - form. FDI ENEM UVA"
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
          + '&nome=' + $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val() 
          + '&sobrenome=' + $('body > main > section.admission > div:nth-child(7) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val()
          + '&email=' + email
          + '&cpf=' + cpf
          + '&celular=' + cel
          + '&empresa=' + "."
          + '&hutk=' + hutk
          + '&url_request=' + encodeURIComponent(window.location.href)
      +'';

      // SALVANDO DADOS HUBSPOT
      $.ajax({
          type: "POST",
      async: false,
          url: "https://recursoslab.com/API/Hubspot/contact.php",
          data: dadosHub
      });

      // BANCO INTERNO
      var dadosInternos =
                                    + '999=' + "999"
                                    + '&landing=' + "Site - ENEM UVA"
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
}


function disparo_transf(){

    //REUNE DADOS
    var url_string = window.location.href;
    var url = new URL(url_string);

    var modal = $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(10) > span > span.selection > span > span.select2-selection__rendered').html();
    var tipo = 'grad';
    var campus = $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(11) > span > span.selection > span > span.select2-selection__rendered').html();
    var curso = $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(12) > span > span.selection > span > span.select2-selection__rendered').html();
    var turno = $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(13) > span > span.selection > span > span.select2-selection__rendered').html();;
    var forma = 'Trasferencia';

    var nome = 
        $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val() 
        + ' ' 
        + $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val()
    ;
    var cpf = $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(8) > input[type=text]').val();
    var email = $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(7) > input[type=email]').val();
    var cel = $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(9) > input.info-phone-full').val();

    var landingSource = url.searchParams.get("utm_source");
    var landingMedium = url.searchParams.get("utm_medium");
    var landingTerm = url.searchParams.get("utm_term");
    var landingContent = url.searchParams.get("utm_content");
    var landingIP = url.searchParams.get("utm_campaign");

    //NAO UTILIZADAS
    //var forma = '';

    //DISPAROS

    if( modal != '' && modal != 'Modalidade'  && cel != ''){

        var hutk = getCookie("hubspotutk");

        var dadosHub =
            + '999=' + "999"
            + '&landing=' + "Site - form. FDI TE UVA"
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
            + '&nome=' + $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]:nth-child(2)').val()
            + '&sobrenome=' + $('body > main > section.admission > div:nth-child(8) > div:nth-child(2) > form > div:nth-child(6) > input[type=text]').val()
            + '&email=' + email
            + '&cpf=' + cpf
            + '&celular=' + cel
            + '&empresa=' + "."
            + '&hutk=' + hutk
            + '&url_request=' + encodeURIComponent(window.location.href)
        +'';

        // SALVANDO DADOS HUBSPOT
        $.ajax({
            type: "POST",
        async: false,
            url: "https://recursoslab.com/API/Hubspot/contact.php",
            data: dadosHub
        });

        // BANCO INTERNO
        var dadosInternos =
                                        + '999=' + "999"
                                        + '&landing=' + "Site - TE UVA"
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
}


function disparo_pd(){

    //REUNE DADOS
    var url_string = window.location.href;
    var url = new URL(url_string);

    var modal = $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(10) > span > span.selection > span > span.select2-selection__rendered').html();
    var tipo = 'grad';
    var campus = $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(11) > span > span.selection > span > span.select2-selection__rendered').html();
    var curso = $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(12) > span > span.selection > span > span.select2-selection__rendered').html();
    var turno = $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(13) > span > span.selection > span > span.select2-selection__rendered').html();;
    var forma = 'Portador Diploma';

    var nome = 
        $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(4) > input[type=text]:nth-child(2)').val() 
        + ' ' 
        + $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]').val()
    ;
    var cpf = $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(8) > input[type=text]').val();
    var email = $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(7) > input[type=email]').val();
    var cel = $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(9) > input.info-phone-full').val();

    var landingSource = url.searchParams.get("utm_source");
    var landingMedium = url.searchParams.get("utm_medium");
    var landingTerm = url.searchParams.get("utm_term");
    var landingContent = url.searchParams.get("utm_content");
    var landingIP = url.searchParams.get("utm_campaign");

    //NAO UTILIZADAS
    //var forma = '';

    //DISPAROS

    if( modal != '' && modal != 'Modalidade'  && cel != ''){

        var hutk = getCookie("hubspotutk");

        var dadosHub =
            + '999=' + "999"
            + '&landing=' + "Site - form. PDI PD UVA"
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
            + '&nome=' + $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(4) > input[type=text]:nth-child(2)').val()
            + '&sobrenome=' + $('body > main > section.admission > div:nth-child(9) > div:nth-child(2) > form > div:nth-child(5) > input[type=text]').val()
            + '&email=' + email
            + '&cpf=' + cpf
            + '&celular=' + cel
            + '&empresa=' + "."
            + '&hutk=' + hutk
            + '&url_request=' + encodeURIComponent(window.location.href)
        +'';

        // SALVANDO DADOS HUBSPOT
        $.ajax({
            type: "POST",
        async: false,
            url: "https://recursoslab.com/API/Hubspot/contact.php",
            data: dadosHub
        });

        // BANCO INTERNO
        var dadosInternos =
                                        + '999=' + "999"
                                        + '&landing=' + "Site - PD UVA"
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
}


function disparo_sol(){
   

    //REUNE DADOS
                                var url_string = window.location.href;
                                var url = new URL(url_string);
                                
                                var modal = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(2) > span > span.selection > span > span.select2-selection__rendered').html();
                                var tipo = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(1) > span > span.selection > span > span.select2-selection__rendered').html();
                                var campus = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(3) > span > span.selection > span > span.select2-selection__rendered').html();
                                var curso = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(4) > span > span.selection > span > span.select2-selection__rendered').html();

                                var nome = 
                                    $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(5) > input[type=text]').val() 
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
                                
                                if( modal != '' && modal != 'Modalidade'  && cel != ''){
                                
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
                                        + '&nome=' + $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(5) > input[type=text]').val() 
                                        + '&sobrenome=' + $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(6) > input[type=text]').val() 
                                        + '&email=' + email
                                        + '&cpf=' + cpf
                                        + '&celular=' + cel
                                        + '&empresa=' + "."
                                        + '&hutk=' + hutk
                                        + '&url_request=' + encodeURIComponent(window.location.href)
                                    +'';

                                    // SALVANDO DADOS HUBSPOT
                                    $.ajax({
                                        type: "POST",
                                    async: false,
                                        url: "https://recursoslab.com/API/Hubspot/contact.php",
                                        data: dadosHub
                                    });

                                    // BANCO INTERNO
                                var dadosInternos =
                                    + '999=' + "999"
                                    + '&landing=' + "Site - sol. info UVA"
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
   

}

function disparo_inscr(){

    //DISPAROS//
    var url_string = window.location.href;
                            var url = new URL(url_string);
                            
                            
                            var modal = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(9) > span > span.selection > span > span.select2-selection__rendered').html();
                            var tipo = 'grad';
                            var forma = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(8) > span > span.selection > span > span.select2-selection__rendered').html();
                            var curso = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(11) > span > span.selection > span > span.select2-selection__rendered').html();
                            var campus = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(10) > span > span.selection > span > span.select2-selection__rendered').html();
                            var turno = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(12) > span > span.selection > span > span.select2-selection__rendered').html();
                            
                            var nome = 
                                $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(3) > input[type=text]').val() 
                                + ' ' 
                                + $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(4) > input[type=text]').val()
                            ;
                            var cpf = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(7) > input[type=text]').val();
                            var email = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(5) > input[type=email]').val();
                            var cel = $('body > div.jquery-modal.blocker.current > div > form > div:nth-child(6) > input.info-phone-full').val();

                            var landingSource = url.searchParams.get("utm_source");
                            var landingMedium = url.searchParams.get("utm_medium");
                            var landingTerm = url.searchParams.get("utm_term");
                            var landingContent = url.searchParams.get("utm_content");
                            var landingIP = url.searchParams.get("utm_campaign");
                            
                            //DISPAROS
                        
                            if( modal != '' ){

                                //GA
                                dataLayer.push({
                                    "event": "DATA_SEND",
                                    "modalidad": modal,
                                    "programa": curso,
                                    "type": tipo,
                                    "ingresso": "form_inscr_site"
                                });
                                
                                // HUBSPOT
                                
                                var hutk = getCookie("hubspotutk");
                                
                                var dadosHub =
                                    + '999=' + "999"
                                    + '&landing=' + "Site - form. de inscricao UVA"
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
                                    url: "https://recursoslab.com/API/Hubspot/contact.php",
                                    data: dadosHub
                                });
                                
                                

                                // BANCO INTERNO
                                var dadosInternos =
                                    + '999=' + "999"
                                    + '&landing=' + "Site - form. de inscricao UVA"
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
      <input required type="hidden" name="NOME_COMPLETO" placeholder="Nome" />
      <input required type="text" name="NOME" placeholder="Nome" />
    </div>

    <div class="modal__input">
      <input required type="text" name="SOBRENOME" placeholder="Sobrenome" />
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
      <select required id="inscri-turn" name="turno" disabled="disabled">
        <option></option>
      </select>
    </div>

    <div class="modal__buttons">
      <a href="#informacoes" rel="modal:close" class="modal__back">Voltar</a>
      <button class="btn btn--blue" type="button" name="inscri-submit" id="inscri-submit" disabled>Continuar Inscrição</button>
    </div>
  </form>

</div>

<div id="informacoes" class="modal modal--blue">
  <a href="#informacoes" rel="modal:close" class="modal__close desktop-only">&times;</a>
  <p class="modal__subtitle">Tem dúvidas ou precisa de ajuda?</p>

  <form class="modal__form" data-form="info-crm-modal" method="POST">
    <div class="modal__input">
      <select required name="info-type-course-crm">
        <option selected="true" value="" disabled="disabled">Tipo de Curso</option>
      </select>
    </div>

    <div class="modal__input">
      <select required name="info-modality-crm">
        <option selected="true" value="" disabled="disabled">Modalidade</option>
      </select>
    </div>

    <div class="modal__input">
      <select required name="info-campus-crm">
        <option selected="true" value="" disabled="disabled">Campus</option>
      </select>
    </div>

    <div class="modal__input">
      <select required name="info-courses-crm">
        <option disabled="true" value="" selected="true">Curso</option>
      </select>
    </div>

    <div class="modal__input">
      <input required type="text" name="name" placeholder="Nome" />
    </div>

    <div class="modal__input">
      <input required type="text" name="surname" placeholder="Sobrenome" />
    </div>

    <div class="modal__input">
      <input required id="info-cpf" type="text" name="cpf" placeholder="CPF" />
    </div>

    <div class="modal__input">
      <input required type="email" name="email" placeholder="E-mail" />
    </div>

    <div class="modal__input modal__input--tel">
      <input required id="info-phone-full" type="text" name="phone" placeholder="Telefone Celular" />
    </div>

    <div class="modal__checkbox">
      <input name="terms" required type="checkbox" id="termos-checkbox" checked />
      <label for="termos-checkbox" class="text-checkbox">Li e aceito os <a class="text-checkbox__link"
          href="/politica-de-privacidade/" target="_blank">termos de uso e política de dados</a> da UVA.</label>
    </div>
  </form>

  <div class="modal__buttons">
    <a href="#informacoes" rel="modal:close" class="modal__back">Voltar</a>
    <button data-send="send-crm" class="btn btn--pink">Solicitar informação</button>
  </div>
<p class="section-duvidas__message">Perfeito! Em breve entraremos em contato com você!</p>
  <p class="section-duvidas__message section-duvidas__message--error">Algo de errado aconteceu :(. Revise os campos</p>
</div>

<div id="programa" class="modal modal--programa">
  <div class="modal__wrapper">

    <form class="modal__form">
      <div class="modal__input">
        <input required type="text" name="nome" placeholder="Nome" />
      </div>

      <div class="modal__input">
        <input required type="text" name="email" placeholder="E-mail" />
      </div>

      <div class="modal__input">
        <select required>
          <option value="">Área de interesse</option>
        </select>
      </div>
    </form>

    <div class="modal__buttons">
      <a href="#informacoes" rel="modal:close" class="modal__back">Voltar</a>
      <a href="#" class="btn btn--pink">Receber programa</a>
    </div>
  </div>
</div>

<div id="documentos" class="modal modal--documentos">
  <div class="modal__wrapper">
    <p class="modal__subtitle">documentos necessários</p>

    <?php include 'course-documents.php'; ?>
  </div>
</div>