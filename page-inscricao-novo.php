<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Inscricao Novo ?>

<?php
  global $isTestEnvironment;
  $pathToImages = get_template_directory_uri() . '/dist/images/';
  $pathToIco = get_template_directory_uri() . '/dist/'; 
  $externalSite = $isTestEnvironment ? "https://hsrvwww5.uva.br/" : "https://www5.uva.br/";
  //$lyceymURL = $isTestEnvironment ? "https://homolog-uva-unijorge.lyceum.com.br/processo-seletivo/cadastro" : "https://sis.lyceum.com.br/processo-seletivo/cadastro";
  $lyceymURL = $isTestEnvironment ? "https://ambiente-hep3.lyceum.com.br/processo-seletivo/cadastro" : "https://sis.lyceum.com.br/processo-seletivo/cadastro";
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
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
  <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <meta name="adopt-website-id" content="3d872275-22b1-4f89-98a7-f6b029c1fd41" />
  <script src="//tag.goadopt.io/injector.js?website_code=3d872275-22b1-4f89-98a7-f6b029c1fd41" class="adopt-injector"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.full.min.js"></script>
  <?php wp_head(); ?>
  <!-- Google Tag Manager -->
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
  new Date().getTime(),event:'gtm.js'});var
  f=d.getElementsByTagName(s)[0],
  j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
  'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
  })(window,document,'script','dataLayer','GTM-P5FF32');</script>
  <!-- End Google Tag Manager -->

  
</head>

<body class="l_0722">
      
  <?php
    if ($isTestEnvironment){
      echo "<div style='position: fixed; top: 0; left: 0; color: red; z-index: 9999999;'>Ambiente de teste</div>";
    }
  ?>
      <input type="hidden" name="userip" value="XXXX" id="userIP">
<script>
      function getuserIP() {
      	$(function() {
          $.getJSON("https://api.ipify.org?format=jsonp&callback=?",
            function(json) {
              $('#userIP').val(json.ip);
              console.log(json.ip);
            }
          );
        });
      }
runCurso();
</script>
    <script>
    
  
  $(document).ready( function(){
        $('body > div.jquery-modal > a').remove();

        $("#inscri-submit").click(function(){
            disparo_hub();
        });
  });


  function disparo_hub(){

//REUNE DADOS
var url_string = window.location.href;
var url = new URL(url_string);

var modal = $('#select2-inscri-modality-container').html();
var tipo = 'grad';

var campusV = $('#select2-inscri-campus-container').html();
  var campus = 
  $('#inscri-campus option').filter(function () { return $(this).html() == campusV; }).val() +
  '#' +
  campusV
;

var nomeCursoV = $('#select2-inscri-course-container').html();
var curso = 
  $('#inscri-course option').filter(function () { return $(this).html() == nomeCursoV; }).val() +
  '#' +
  nomeCursoV
;

var turno = $('#select2-inscri-turn-container').html();
var forma = 'RI';

var sobrenome = $('#inscri-header > div:nth-child(4) > input').val();
var nome = 
    $('#inscri-header > div:nth-child(3) > input:nth-child(2)').val() 
    ;
var cpf = $('#info-cpf').val();
var email = $('#inscri-header > div:nth-child(5) > input').val();
var cel = $('#inscri-header > div:nth-child(6) > input:nth-child(3)').val();

var landingSource = url.searchParams.get("utm_source");
var landingMedium = url.searchParams.get("utm_medium");
var landingTerm = url.searchParams.get("utm_term");
var landingContent = url.searchParams.get("utm_content");
var landingIP = url.searchParams.get("utm_campaign");

//NAO UTILIZADAS
//var turno = '';
//var forma = '';

//DISPAROS

if( modal != '' && modal != 'Modalidade'  && cel != ''){
                                //META
var userIP = $('#userIP').val();
var sha256 = function sha256(ascii) {
function rightRotate(value, amount) {
  return (value>>>amount) | (value<<(32 - amount));
};

var mathPow = Math.pow;
var maxWord = mathPow(2, 32);
var lengthProperty = 'length'
var i, j; // Used as a counter across the whole file
var result = ''

var words = [];
var asciiBitLength = ascii[lengthProperty]*8;

//* caching results is optional - remove/add slash from front of this line to toggle
// Initial hash value: first 32 bits of the fractional parts of the square roots of the first 8 primes
// (we actually calculate the first 64, but extra values are just ignored)
var hash = sha256.h = sha256.h || [];
// Round constants: first 32 bits of the fractional parts of the cube roots of the first 64 primes
var k = sha256.k = sha256.k || [];
var primeCounter = k[lengthProperty];
/*/
var hash = [], k = [];
var primeCounter = 0;
//*/

var isComposite = {};
for (var candidate = 2; primeCounter < 64; candidate++) {
  if (!isComposite[candidate]) {
      for (i = 0; i < 313; i += candidate) {
          isComposite[i] = candidate;
      }
      hash[primeCounter] = (mathPow(candidate, .5)*maxWord)|0;
      k[primeCounter++] = (mathPow(candidate, 1/3)*maxWord)|0;
  }
}

ascii += '\x80' // Append Ƈ' bit (plus zero padding)
while (ascii[lengthProperty]%64 - 56) ascii += '\x00' // More zero padding
for (i = 0; i < ascii[lengthProperty]; i++) {
  j = ascii.charCodeAt(i);
  if (j>>8) return; // ASCII check: only accept characters in range 0-255
  words[i>>2] |= j << ((3 - i)%4)*8;
}
words[words[lengthProperty]] = ((asciiBitLength/maxWord)|0);
words[words[lengthProperty]] = (asciiBitLength)

// process each chunk
for (j = 0; j < words[lengthProperty];) {
  var w = words.slice(j, j += 16); // The message is expanded into 64 words as part of the iteration
  var oldHash = hash;
  // This is now the undefinedworking hash", often labelled as variables a...g
  // (we have to truncate as well, otherwise extra entries at the end accumulate
  hash = hash.slice(0, 8);
  
  for (i = 0; i < 64; i++) {
      var i2 = i + j;
      // Expand the message into 64 words
      // Used below if 
      var w15 = w[i - 15], w2 = w[i - 2];

      // Iterate
      var a = hash[0], e = hash[4];
      var temp1 = hash[7]
          + (rightRotate(e, 6) ^ rightRotate(e, 11) ^ rightRotate(e, 25)) // S1
          + ((e&hash[5])^((~e)&hash[6])) // ch
          + k[i]
          // Expand the message schedule if needed
          + (w[i] = (i < 16) ? w[i] : (
                  w[i - 16]
                  + (rightRotate(w15, 7) ^ rightRotate(w15, 18) ^ (w15>>>3)) // s0
                  + w[i - 7]
                  + (rightRotate(w2, 17) ^ rightRotate(w2, 19) ^ (w2>>>10)) // s1
              )|0
          );
      // This is only used once, so *could* be moved below, but it only saves 4 bytes and makes things unreadble
      var temp2 = (rightRotate(a, 2) ^ rightRotate(a, 13) ^ rightRotate(a, 22)) // S0
          + ((a&hash[1])^(a&hash[2])^(hash[1]&hash[2])); // maj
      
      hash = [(temp1 + temp2)|0].concat(hash); // We don't bother trimming off the extra ones, they're harmless as long as we're truncating when we do the slice()
      hash[4] = (hash[4] + temp1)|0;
  }
  
  for (i = 0; i < 8; i++) {
      hash[i] = (hash[i] + oldHash[i])|0;
  }
}

for (i = 0; i < 8; i++) {
  for (j = 3; j + 1; j--) {
      var b = (hash[i]>>(j*8))&255;
      result += ((b < 16) ? 0 : '') + b.toString(16);
  }
}
return result;
};

email_hash = sha256(email);
ph_hash = sha256(cel);
name_hash = sha256(nome);
lastname_hash = sha256(sobrenome);

var utcTimestamp = new Date().getTime();
var utcTimestamp2 = Math.floor(utcTimestamp / 1000); // Convert milliseconds to seconds

clientUserAgent = navigator.userAgent;

var data_json_meta = '';
data_json_meta += '{';
data_json_meta += '    "data": [{';
data_json_meta += '        "event_name": "Lead",';
data_json_meta += '        "event_id": "lead_01",';
data_json_meta += '        "event_time": "' + utcTimestamp2 + '",';
data_json_meta += '        "action_source": "website",';
data_json_meta += '        "user_data": {';
data_json_meta += '            "em": "' + email_hash + '",';
data_json_meta += '            "ph": "' + ph_hash + '",';
data_json_meta += '            "fn": "' + name_hash + '",';
data_json_meta += '            "ln": "' + lastname_hash + '",';
data_json_meta += '            "client_ip_address": "' + userIP + '",'; 
data_json_meta += '            "client_user_agent": "' + clientUserAgent + '"'; 
data_json_meta += '        }'; 
data_json_meta += '    }]';
data_json_meta += '}'; 


fetch('https://graph.facebook.com/v19.0/442646905918033/events?access_token=EAAFUCFPDKk4BO7LQ7cOEKCCrkdBfmhoUv7txp6Feq8WAiUcVDYQjL6GYAZCcSNIaNqeDZAC9EB7jT94pzyqh1gJOgeIZBkunZCCZBM9tqZBbhl6kJScyxiMiqKJvZBr5ZAgDZBSsE8KVfImfuZBZB3PzeLyaibmHrJsKKf8C5FVhz5nhutnzAk3mzXJjAZCXq4fbEgZDZD.', {
method: 'POST',
headers: {
  'Accept': 'application/json',
  'Content-Type': 'application/json'
},
body: data_json_meta
})
.then(response => response.json())
.then(response => console.log(JSON.stringify(response)))
console.log(data_json_meta);

    var cookies = document.cookie.split(';');
var hutkStr = cookies.find((c) => c.includes('hubspotutk'));
hutk = hutkStr.split('=')[1];
    
    function getUrlParameter(name) {
  var urlParams = new URLSearchParams(document.location.search);
  return urlParams.get(name);
}
    var landing = getUrlParameter('landing');
    var paramPolo = getUrlParameter('polo');
    if (paramPolo == '' || paramPolo == null) {
        var origemHub = "UVA | LP | Inscr Alter";
    }else {
        var origemHub = "UVA | LP | Inscr Alter";//inutilizado
    }
   
    if (landing == 'uva') {
        var origemHub = "LP Admissão UVA"
    }
		

    var dadosHub =
        + '999=' + "999"
        + '&landing=' + origemHub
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
        + '&sobrenome=' + sobrenome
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
        url: "https://recursoslab.com/API/Hubspot/prod/contact.php",
        data: dadosHub
    });

    // BANCO INTERNO
    var dadosInternos =
                                  + '999=' + "999"
                                  + '&landing=' + "UVA | Site | Inscr Alter"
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

                                  }
                              });


    


}
}


  </script>
    <!-- Google Tag Manager (noscript) -->
  <noscript><iframe
  src="https://www.googletagmanager.com/ns.html?id=GTM-P5FF32"
  height="0" width="0"
  style="display:none;visibility:hidden"></iframe></noscript>
  <!-- End Google Tag Manager (noscript) -->
  <div class="modal-overlay"></div>
  


<?php
  $idPage = get_post();
?>
<section class="inscricao_0722" style="background: #004B78 !important;">
  <header class="header-clean">
    <div class="header-clean__wrapper">
      <svg xmlns="http://www.w3.org/2000/svg" width="276.174" height="38" viewBox="0 0 276.174 38">
        <g id="LOGO_UVA_PP_v01" transform="translate(-0.328 -0.219)">
          <path id="Caminho_5" data-name="Caminho 5" d="M70.229,287.552,62.118,310.9h-.185l-8.11-23.344h-9.95l13.555,35.21h9.01l13.577-35.21ZM89.19,309.88l3.878-11.447h.184L97.14,309.88Zm8.969-22.328H88.32l-13.542,35.21h9.557l2.333-5.876H99.634l2.351,5.876H111.7Zm-65.612,18.54c0,4.577-.327,9.575-6.212,9.575s-6.211-5-6.211-9.575v-18.54H10.972v19.8c0,4.53.187,9.012,3.691,12.42,2.941,2.9,7.565,3.923,11.673,3.923s8.733-1.027,11.676-3.923c3.5-3.408,3.688-7.89,3.688-12.42v-19.8H32.547Z" transform="translate(-10.644 -285.928)" fill="#004470"/>
          <path id="Caminho_2067" data-name="Caminho 2067" d="M18.992,0A19,19,0,1,1,0,19,19,19,0,0,1,18.992,0Z" transform="translate(102.019 0.219)" fill="#ffc300"/>
          <path id="Caminho_2070" data-name="Caminho 2070" d="M9.882-4.014a3.524,3.524,0,0,1-2.718,1.26,3.353,3.353,0,0,1-2.232-.828,3.313,3.313,0,0,1-.972-2.34A3.353,3.353,0,0,1,5-8.388a3.041,3.041,0,0,1,2.16-.792A3.343,3.343,0,0,1,9.882-7.866v-3.726A7.443,7.443,0,0,0,7.074-12.2a6.37,6.37,0,0,0-4.536,1.872A6.429,6.429,0,0,0,.72-5.9,6.3,6.3,0,0,0,2.538-1.53,6.53,6.53,0,0,0,7.182.27a7.413,7.413,0,0,0,2.7-.594ZM24.57-5.994a6.211,6.211,0,0,0-1.89-4.5,6.844,6.844,0,0,0-4.734-1.782,6.844,6.844,0,0,0-4.734,1.782,6.211,6.211,0,0,0-1.89,4.5,6.23,6.23,0,0,0,1.89,4.482A6.844,6.844,0,0,0,17.946.27,6.844,6.844,0,0,0,22.68-1.512,6.23,6.23,0,0,0,24.57-5.994ZM17.946-9.252a3.594,3.594,0,0,1,2.412.954,3.24,3.24,0,0,1,.972,2.3,3.306,3.306,0,0,1-.972,2.3,3.29,3.29,0,0,1-2.412.936,3.406,3.406,0,0,1-2.43-.954,3.051,3.051,0,0,1-.954-2.232A3.291,3.291,0,0,1,15.516-8.3,3.458,3.458,0,0,1,17.946-9.252ZM28.872,0,29.9-6.912,32.67,0h1.242l2.9-6.912L37.692,0h3.114l-1.8-12.006H35.892L33.318-5.6l-2.43-6.408H27.81L25.776,0ZM55.494-5.994a6.211,6.211,0,0,0-1.89-4.5,6.844,6.844,0,0,0-4.734-1.782,6.844,6.844,0,0,0-4.734,1.782,6.211,6.211,0,0,0-1.89,4.5,6.23,6.23,0,0,0,1.89,4.482A6.844,6.844,0,0,0,48.87.27,6.844,6.844,0,0,0,53.6-1.512,6.23,6.23,0,0,0,55.494-5.994ZM48.87-9.252a3.594,3.594,0,0,1,2.412.954,3.24,3.24,0,0,1,.972,2.3,3.306,3.306,0,0,1-.972,2.3,3.29,3.29,0,0,1-2.412.936,3.406,3.406,0,0,1-2.43-.954,3.051,3.051,0,0,1-.954-2.232A3.291,3.291,0,0,1,46.44-8.3,3.458,3.458,0,0,1,48.87-9.252Zm19.62-2.754H61.668V0H68.49V-2.646H64.782v-2.07h3.51V-7.362h-3.51v-2H68.49ZM87.372-5.994a6.211,6.211,0,0,0-1.89-4.5,6.844,6.844,0,0,0-4.734-1.782,6.844,6.844,0,0,0-4.734,1.782,6.211,6.211,0,0,0-1.89,4.5,6.23,6.23,0,0,0,1.89,4.482A6.844,6.844,0,0,0,80.748.27a6.844,6.844,0,0,0,4.734-1.782A6.23,6.23,0,0,0,87.372-5.994ZM80.748-9.252A3.594,3.594,0,0,1,83.16-8.3a3.24,3.24,0,0,1,.972,2.3,3.306,3.306,0,0,1-.972,2.3,3.29,3.29,0,0,1-2.412.936,3.406,3.406,0,0,1-2.43-.954,3.051,3.051,0,0,1-.954-2.232A3.291,3.291,0,0,1,78.318-8.3,3.458,3.458,0,0,1,80.748-9.252ZM92.466,0V-7.344L98.208,0h3.114V-12.006H98.208v7.344l-5.742-7.344H89.352V0ZM108.2,0a6.52,6.52,0,0,0,4.608-1.818,5.536,5.536,0,0,0,1.566-4.158A5.861,5.861,0,0,0,112.7-10.35a6.7,6.7,0,0,0-4.77-1.656h-4.086V0Zm-1.242-9.36h.756A3.5,3.5,0,0,1,110.2-8.6a3.589,3.589,0,0,1,.936,2.628,3.271,3.271,0,0,1-.918,2.466,3.585,3.585,0,0,1-2.628.864h-.63Zm16.218-2.646h-6.822V0h6.822V-2.646h-3.708v-2.07h3.51V-7.362h-3.51v-2h3.708ZM0,7.994,5.04,20H7.47L12.582,7.994H9.2L6.282,15.3,3.4,7.994Zm26.1,6.012a6.211,6.211,0,0,0-1.89-4.5,6.844,6.844,0,0,0-4.734-1.782,6.844,6.844,0,0,0-4.734,1.782,6.281,6.281,0,0,0,0,8.982,6.844,6.844,0,0,0,4.734,1.782,6.844,6.844,0,0,0,4.734-1.782A6.23,6.23,0,0,0,26.1,14.006Zm-6.624-3.258a3.594,3.594,0,0,1,2.412.954,3.24,3.24,0,0,1,.972,2.3,3.261,3.261,0,0,1-3.384,3.24,3.406,3.406,0,0,1-2.43-.954,3.051,3.051,0,0,1-.954-2.232,3.291,3.291,0,0,1,.954-2.358A3.458,3.458,0,0,1,19.476,10.748ZM36.7,15.986a3.524,3.524,0,0,1-2.718,1.26,3.353,3.353,0,0,1-2.232-.828,3.313,3.313,0,0,1-.972-2.34,3.353,3.353,0,0,1,1.044-2.466,3.041,3.041,0,0,1,2.16-.792A3.343,3.343,0,0,1,36.7,12.134V8.408A7.443,7.443,0,0,0,33.894,7.8a6.3,6.3,0,0,0-6.354,6.3,6.3,6.3,0,0,0,1.818,4.374A6.53,6.53,0,0,0,34,20.27a7.413,7.413,0,0,0,2.7-.594Zm8.8-7.992H38.682V20H45.5V17.354H41.8v-2.07h3.51V12.638H41.8v-2H45.5ZM39.78,7.04l2.3-1.764L44.37,7.04l1.278-1.386L42.084,3.008,38.556,5.654Zm23,11.052a4.949,4.949,0,0,0,1.1-1.638,5.838,5.838,0,0,0,.486-2.412,6.244,6.244,0,0,0-1.854-4.518,6.972,6.972,0,0,0-4.77-1.8,6.791,6.791,0,0,0-4.752,1.818,6.218,6.218,0,0,0-1.854,4.41A6.418,6.418,0,0,0,52.83,18.29a6.529,6.529,0,0,0,5,1.98,6.234,6.234,0,0,0,3.15-.774l1.008,1.152,2.862-.432Zm-5.994-2.88L58.7,17.12a3.861,3.861,0,0,1-.972.126,3.581,3.581,0,0,1-2.43-.918,3.041,3.041,0,0,1-.9-2.178,3.53,3.53,0,0,1,.972-2.412,3.338,3.338,0,0,1,2.376-.99,3.575,3.575,0,0,1,2.394.99,3.391,3.391,0,0,1,.972,2.232,3.14,3.14,0,0,1-.558,1.764l-.828-.9Zm9.576-7.218v6.894a5.6,5.6,0,0,0,1.17,3.942,5.361,5.361,0,0,0,3.978,1.44,5.184,5.184,0,0,0,3.96-1.494,4.874,4.874,0,0,0,1.35-3.888V7.994H73.71v6.84a2.629,2.629,0,0,1-.7,2.178,2.212,2.212,0,0,1-2.916-.054A2.427,2.427,0,0,1,69.48,15.1V7.994Zm12.978,0V20h3.114V7.994ZM84.438,18.92a8.382,8.382,0,0,0,1.818.954,6.417,6.417,0,0,0,2.358.4,4.654,4.654,0,0,0,3.546-1.224,4.067,4.067,0,0,0,1.134-3.024,2.834,2.834,0,0,0-.774-2.142,4.586,4.586,0,0,0-2.178-1.188l-.954-.288a1.971,1.971,0,0,1-1.044-.54.8.8,0,0,1-.162-.54.889.889,0,0,1,.306-.648,1.5,1.5,0,0,1,1.026-.36,3.167,3.167,0,0,1,2.052.81L92.808,8.7A8.433,8.433,0,0,0,89.1,7.724a4.233,4.233,0,0,0-3.078,1.134,3.925,3.925,0,0,0-1.1,2.9,3.021,3.021,0,0,0,.684,2.124,3.921,3.921,0,0,0,1.728.972l.81.252a4.323,4.323,0,0,1,1.548.63.938.938,0,0,1,.342.72,1.074,1.074,0,0,1-.306.756,1.58,1.58,0,0,1-1.206.414A4.206,4.206,0,0,1,85.77,16.4Zm17.64-10.926H95.256V20h6.822V17.354H98.37v-2.07h3.51V12.638H98.37v-2h3.708Zm1.98,0V20h3.114V15.392L110.16,20h3.87l-3.762-4.914a3.363,3.363,0,0,0,1.656-.828,3.465,3.465,0,0,0,.954-2.5,3.952,3.952,0,0,0-1.026-2.7,3.879,3.879,0,0,0-2.934-1.062Zm3.114,2.412h.594a2.114,2.114,0,0,1,1.494.468,1.416,1.416,0,0,1,.414,1.008,1.5,1.5,0,0,1-.4,1.008,2.34,2.34,0,0,1-1.512.486h-.594Zm9.648,9.936a1.843,1.843,0,0,0,1.314-.558,1.869,1.869,0,0,0,.018-2.61,1.891,1.891,0,0,0-1.332-.576,1.872,1.872,0,0,0,0,3.744Z" transform="translate(153.328 16.219)" fill="#004470"/>
        </g>
      </svg>
    </div>
  </header>
  <div class="inscricao_0722__content">
    <div class="left">
      <h1><?php echo get_field("texto_1_inscr"); ?></h1>
      <h2><?php echo get_field("texto_2_inscr"); ?></h2>
      <p>
        <?php echo get_field("texto_botao_inscr"); ?>
        <svg xmlns="http://www.w3.org/2000/svg" width="25.925" height="15.854" viewBox="0 0 25.925 15.854">
          <g id="seta_icon" data-name="seta icon" transform="translate(-298 -4.088)">
            <path id="Arrow" d="M640.122,786l6.478,5.814L653.152,786" transform="translate(-469.23 658.652) rotate(-90)" fill="none" stroke="#fff" stroke-linecap="round" stroke-width="2"/>
            <circle id="Elipse_7" data-name="Elipse 7" cx="1.5" cy="1.5" r="1.5" transform="translate(298 11)" fill="#fff"/>
            <circle id="Elipse_10" data-name="Elipse 10" cx="1.5" cy="1.5" r="1.5" transform="translate(304 11)" fill="#fff"/>
            <circle id="Elipse_11" data-name="Elipse 11" cx="1.5" cy="1.5" r="1.5" transform="translate(310 11)" fill="#fff"/>
          </g> 
        </svg>
      </p>
    </div>
    <div class="right">
      <svg id="LOGO_UVA_PP_v01" xmlns="http://www.w3.org/2000/svg" width="160.044" height="96.961" viewBox="0 0 160.044 96.961">
        <path id="Caminho_5" data-name="Caminho 5" d="M78.87,287.552,69.577,314.3h-.212l-9.293-26.748h-11.4L64.2,327.9H74.527l15.557-40.345ZM100.6,313.136l4.443-13.116h.211l4.455,13.116Zm10.277-25.584H99.6L84.083,327.9H95.034l2.673-6.733h14.857l2.693,6.733h11.132ZM35.694,308.8c0,5.244-.375,10.971-7.118,10.971s-7.117-5.726-7.117-10.971V287.552H10.972v22.689c0,5.19.215,10.327,4.229,14.231,3.369,3.318,8.669,4.495,13.375,4.495s10.006-1.177,13.379-4.495c4.011-3.9,4.226-9.041,4.226-14.231V287.552H35.694Z" transform="translate(-10.972 -285.942)" fill="#004470"/>
        <ellipse id="Elipse_6" cx="21.762" cy="21.771" rx="21.762" ry="21.771" transform="translate(116.52)" fill="#ffc300"/>
        <path id="Caminho_2069" d="M12.078-4.906a4.307,4.307,0,0,1-3.322,1.54A4.1,4.1,0,0,1,6.028-4.378,4.049,4.049,0,0,1,4.84-7.238a4.1,4.1,0,0,1,1.276-3.014,3.717,3.717,0,0,1,2.64-.968,4.086,4.086,0,0,1,3.322,1.606v-4.554a9.1,9.1,0,0,0-3.432-.748A7.785,7.785,0,0,0,3.1-12.628,7.858,7.858,0,0,0,.88-7.216,7.7,7.7,0,0,0,3.1-1.87,7.981,7.981,0,0,0,8.778.33a9.061,9.061,0,0,0,3.3-.726ZM30.03-7.326a7.591,7.591,0,0,0-2.31-5.5A8.365,8.365,0,0,0,21.934-15a8.365,8.365,0,0,0-5.786,2.178,7.591,7.591,0,0,0-2.31,5.5,7.614,7.614,0,0,0,2.31,5.478A8.365,8.365,0,0,0,21.934.33,8.365,8.365,0,0,0,27.72-1.848,7.614,7.614,0,0,0,30.03-7.326Zm-8.1-3.982a4.393,4.393,0,0,1,2.948,1.166A3.96,3.96,0,0,1,26.07-7.326,4.041,4.041,0,0,1,24.882-4.51a4.021,4.021,0,0,1-2.948,1.144,4.163,4.163,0,0,1-2.97-1.166A3.729,3.729,0,0,1,17.8-7.26a4.022,4.022,0,0,1,1.166-2.882A4.226,4.226,0,0,1,21.934-11.308ZM35.288,0l1.254-8.448L39.93,0h1.518L44.99-8.448,46.068,0h3.806l-2.2-14.674H43.868L40.722-6.842l-2.97-7.832H33.99L31.5,0ZM67.826-7.326a7.591,7.591,0,0,0-2.31-5.5A8.365,8.365,0,0,0,59.73-15a8.365,8.365,0,0,0-5.786,2.178,7.591,7.591,0,0,0-2.31,5.5,7.614,7.614,0,0,0,2.31,5.478A8.365,8.365,0,0,0,59.73.33a8.365,8.365,0,0,0,5.786-2.178A7.614,7.614,0,0,0,67.826-7.326Zm-8.1-3.982a4.393,4.393,0,0,1,2.948,1.166,3.96,3.96,0,0,1,1.188,2.816A4.041,4.041,0,0,1,62.678-4.51,4.021,4.021,0,0,1,59.73-3.366a4.163,4.163,0,0,1-2.97-1.166A3.729,3.729,0,0,1,55.594-7.26a4.022,4.022,0,0,1,1.166-2.882A4.226,4.226,0,0,1,59.73-11.308Zm23.98-3.366H75.372V0H83.71V-3.234H79.178v-2.53h4.29V-9h-4.29V-11.44H83.71Zm23.078,7.348a7.591,7.591,0,0,0-2.31-5.5A8.365,8.365,0,0,0,98.692-15a8.365,8.365,0,0,0-5.786,2.178,7.591,7.591,0,0,0-2.31,5.5,7.614,7.614,0,0,0,2.31,5.478A8.365,8.365,0,0,0,98.692.33a8.365,8.365,0,0,0,5.786-2.178A7.614,7.614,0,0,0,106.788-7.326Zm-8.1-3.982a4.393,4.393,0,0,1,2.948,1.166,3.96,3.96,0,0,1,1.188,2.816A4.041,4.041,0,0,1,101.64-4.51a4.021,4.021,0,0,1-2.948,1.144,4.163,4.163,0,0,1-2.97-1.166A3.729,3.729,0,0,1,94.556-7.26a4.022,4.022,0,0,1,1.166-2.882A4.226,4.226,0,0,1,98.692-11.308ZM113.014,0V-8.976L120.032,0h3.806V-14.674h-3.806V-5.7l-7.018-8.976h-3.806V0Zm19.228,0a7.969,7.969,0,0,0,5.632-2.222A6.766,6.766,0,0,0,139.788-7.3a7.163,7.163,0,0,0-2.046-5.346,8.184,8.184,0,0,0-5.83-2.024h-4.994V0Zm-1.518-11.44h.924a4.275,4.275,0,0,1,3.036.924A4.387,4.387,0,0,1,135.828-7.3a4,4,0,0,1-1.122,3.014,4.382,4.382,0,0,1-3.212,1.056h-.77Zm19.822-3.234h-8.338V0h8.338V-3.234h-4.532v-2.53h4.29V-9h-4.29V-11.44h4.532ZM0,9.326,6.16,24H9.13L15.378,9.326H11.242L7.678,18.258,4.158,9.326Zm31.9,7.348a7.591,7.591,0,0,0-2.31-5.5A8.365,8.365,0,0,0,23.8,9a8.365,8.365,0,0,0-5.786,2.178,7.676,7.676,0,0,0,0,10.978A8.365,8.365,0,0,0,23.8,24.33a8.365,8.365,0,0,0,5.786-2.178A7.614,7.614,0,0,0,31.9,16.674Zm-8.1-3.982a4.393,4.393,0,0,1,2.948,1.166,3.96,3.96,0,0,1,1.188,2.816,3.986,3.986,0,0,1-4.136,3.96,4.163,4.163,0,0,1-2.97-1.166,3.729,3.729,0,0,1-1.166-2.728,4.022,4.022,0,0,1,1.166-2.882A4.226,4.226,0,0,1,23.8,12.692Zm21.054,6.4a4.307,4.307,0,0,1-3.322,1.54,4.1,4.1,0,0,1-2.728-1.012,4.049,4.049,0,0,1-1.188-2.86A4.1,4.1,0,0,1,38.9,13.748a3.717,3.717,0,0,1,2.64-.968,4.086,4.086,0,0,1,3.322,1.606V9.832a9.1,9.1,0,0,0-3.432-.748,7.7,7.7,0,0,0-7.766,7.7,7.7,7.7,0,0,0,2.222,5.346,7.981,7.981,0,0,0,5.676,2.2,9.061,9.061,0,0,0,3.3-.726ZM55.616,9.326H47.278V24h8.338V20.766H51.084v-2.53h4.29V15h-4.29V12.56h4.532Zm-7-1.166L51.436,6,54.23,8.16l1.562-1.694L51.436,3.232,47.124,6.466ZM76.736,21.668a6.049,6.049,0,0,0,1.342-2,7.135,7.135,0,0,0,.594-2.948A7.632,7.632,0,0,0,76.406,11.2,8.522,8.522,0,0,0,70.576,9a8.3,8.3,0,0,0-5.808,2.222,7.6,7.6,0,0,0-2.266,5.39,7.844,7.844,0,0,0,2.068,5.3,7.98,7.98,0,0,0,6.116,2.42,7.619,7.619,0,0,0,3.85-.946l1.232,1.408,3.5-.528Zm-7.326-3.52,2.332,2.332a4.718,4.718,0,0,1-1.188.154,4.377,4.377,0,0,1-2.97-1.122,3.717,3.717,0,0,1-1.1-2.662A4.314,4.314,0,0,1,67.672,13.9a4.08,4.08,0,0,1,2.9-1.21A4.369,4.369,0,0,1,73.5,13.9,4.144,4.144,0,0,1,74.69,16.63a3.838,3.838,0,0,1-.682,2.156L73,17.686Zm11.7-8.822v8.426a6.846,6.846,0,0,0,1.43,4.818,6.552,6.552,0,0,0,4.862,1.76,6.337,6.337,0,0,0,4.84-1.826,5.957,5.957,0,0,0,1.65-4.752V9.326H90.09v8.36a3.213,3.213,0,0,1-.858,2.662,2.7,2.7,0,0,1-3.564-.066,2.967,2.967,0,0,1-.748-2.266V9.326Zm15.862,0V24h3.806V9.326ZM103.2,22.68a10.245,10.245,0,0,0,2.222,1.166,7.843,7.843,0,0,0,2.882.484,5.689,5.689,0,0,0,4.334-1.5,4.971,4.971,0,0,0,1.386-3.7,3.464,3.464,0,0,0-.946-2.618,5.606,5.606,0,0,0-2.662-1.452l-1.166-.352a2.409,2.409,0,0,1-1.276-.66.982.982,0,0,1-.2-.66,1.086,1.086,0,0,1,.374-.792,1.828,1.828,0,0,1,1.254-.44,3.871,3.871,0,0,1,2.508.99l1.518-2.97A10.307,10.307,0,0,0,108.9,9a5.174,5.174,0,0,0-3.762,1.386,4.8,4.8,0,0,0-1.342,3.542,3.692,3.692,0,0,0,.836,2.6,4.793,4.793,0,0,0,2.112,1.188l.99.308a5.284,5.284,0,0,1,1.892.77,1.146,1.146,0,0,1,.418.88,1.312,1.312,0,0,1-.374.924,1.931,1.931,0,0,1-1.474.506,5.141,5.141,0,0,1-3.366-1.5Zm21.56-13.354h-8.338V24h8.338V20.766H120.23v-2.53h4.29V15h-4.29V12.56h4.532Zm2.42,0V24h3.806V18.368L134.64,24h4.73l-4.6-6.006a4.111,4.111,0,0,0,2.024-1.012,4.235,4.235,0,0,0,1.166-3.058,4.83,4.83,0,0,0-1.254-3.3,4.741,4.741,0,0,0-3.586-1.3Zm3.806,2.948h.726a2.583,2.583,0,0,1,1.826.572,1.73,1.73,0,0,1,.506,1.232,1.827,1.827,0,0,1-.484,1.232,2.86,2.86,0,0,1-1.848.594h-.726ZM142.78,24.418a2.253,2.253,0,0,0,1.606-.682,2.285,2.285,0,0,0,.022-3.19,2.311,2.311,0,0,0-1.628-.7,2.288,2.288,0,0,0,0,4.576Z" transform="translate(0 72.169)" fill="#004470"/>
      </svg>
      <h3>
        FAÇA AQUI SUA INSCRIÇÃO 
      </h3>
    <form></form>

      <form class="modal__form" name="inscri" id="inscri-header" method="POST" action="<?php echo $lyceymURL; ?>">
    <input type="hidden" id="et" name="et" value="5">
    <input type="hidden" id="codOferta" name="codOferta" value="">

    <div class="input-wrapper">
      <input required class="input-inscricao__form" type="hidden" name="NOME_COMPLETO" placeholder="Nome" />
      <input required class="input-inscricao__form" type="text" name="NOME" placeholder="Nome" />
    </div>

    <div class="input-wrapper">
      <input required class="input-inscricao__form" type="text" name="SOBRENOME" placeholder="Sobrenome" />
    </div>

    <div class="input-wrapper">
      <input required class="input-inscricao__form" type="email" name="E_MAIL" placeholder="E-mail" />
    </div>

    <div class="input-wrapper">
      <input required class="input-inscricao__form" type="hidden" name="DDD_FONE_CELULAR" />
      <input required class="input-inscricao__form" type="hidden" name="FONE_CELULAR" />
      <input required class="input-inscricao__form" type="text" name="phone" class="info-phone-full" placeholder="Telefone Celular" />
    </div>

    <div class="input-wrapper">
      <input required class="input-inscricao__form" id="info-cpf" type="text" name="CPF" placeholder="CPF" />
    </div>

    <div class="input-wrapper">
      <select required id="inscri-entrance" name="ingresso">
        <?php include 'get-entrance.php'; ?>
      </select>
    </div>

    <div class="input-wrapper">
      <select required id="inscri-modality" name="modalidade" disabled="disabled">
        <option></option>
      </select>
    </div>

    <div class="input-wrapper">
      <select required id="inscri-campus" name="campus" disabled="disabled">
        <option></option>
      </select>
    </div>

    <div class="input-wrapper">
      <select required id="inscri-course" name="curso" disabled="disabled">
        <option></option>
      </select>
    </div>

    <div class="input-wrapper">
      <select required id="inscri-turn" name="turno" disabled="disabled" onchange="getuserIP()">
        <option></option>
      </select>
    </div>

    <div class="input-wrapper modal__buttons">
      <!--a href="#informacoes" rel="modal:close" class="modal__back">Voltar</a-->
      <button class="btn btn--blue" type="button" name="inscri-submit" id="inscri-submit" disabled>Continuar Inscrição</button>
    </div>
  </form>
                        <script>
// Function to get URL parameters
function getUrlParameter(name) {
  var urlParams = new URLSearchParams(document.location.search);
  return urlParams.get(name);
}

// Function to populate input fields if URL parameters exist
function populateInputs() {
  // Get parameters from the URL
  var nome = getUrlParameter('nome');
  var sobrenome = getUrlParameter('sobrenome');
  var email = getUrlParameter('email');
  var cpf = getUrlParameter('cpf');
  var celular = getUrlParameter('celular');
  var curso = getUrlParameter('curso');

  // Populate inputs if parameters exist
  if (nome) document.getElementsByName('NOME')[0].value = nome;
  if (sobrenome) document.getElementsByName('SOBRENOME')[0].value = sobrenome;
  if (email) document.getElementsByName('E_MAIL')[0].value = email;
  if (cpf) document.getElementsByName('CPF')[0].value = cpf;
  if (celular) document.getElementsByName('phone')[0].value = celular;
}

function runCurso() {
  var origem = getUrlParameter('origem');
  var curso = getUrlParameter('curso');
  cursoRI = curso.slice(-2);

  /*if (origem == 'Simulador%20Desconto%20UVA' && cursoRI !== 'RI') {
    window.location.href = "https://www7.uva.br/inscricao/Home/IndexLab?origem=Simulador%20Desconto%20UVA";
  }
  if (origem == 'Simulador%20Desconto%20UVA' && cursoRI === 'RI') {
    window.location.href = "https://www7.uva.br/inscricao/Home/IndexLab?origem=Simulador%20Desconto%20UVA&RI";
  }*/
    
  if (curso == '810001;MEDICINA;PRE-BAC;257669' || curso == '810001;MEDICINA;PRE-BAC;288652UOV') {
    window.location.href = 'http://econ.rio.br/uva26-1';
  }

  if (curso == '810001;MEDICINA') {
    window.location.href = 'http://econ.rio.br/uva26-1';
  }

  if (curso == '810001;MEDICINA;PRE-BAC;266453UOV' || curso == '810001;MEDICINA;PRE-BAC;266453EN' || curso == '810001;MEDICINA;PRE-BAC;288652UOV' || curso == '810001;MEDICINA;PRE-BAC;288652EN') {
    window.location.href = 'http://econ.rio.br/uva26-1';
  }
  if (curso == '810001;MEDICINA;PRE-BAC;266453TE' || curso == '810001;MEDICINA;PRE-BAC;266453PD' || curso == '810001;MEDICINA;PRE-BAC;288652TE' || curso == '810001;MEDICINA;PRE-BAC;288652PD') {
    window.location.href = 'http://econ.rio.br/uva26-1';
  }

  if (curso == '810001;MEDICINA;PRE-BAC;257669UOV' || curso == '810001;MEDICINA;PRE-BAC;257669EN' || curso == '810001;MEDICINA;PRE-BAC;288652UOV' || curso == '810001;MEDICINA;PRE-BAC;288652EN') {
    window.location.href = 'http://econ.rio.br/uva26-1';
  }
   if (curso == '810001;MEDICINA;PRE-BAC;257669TE' || curso == '810001;MEDICINA;PRE-BAC;257669PD' || curso == '810001;MEDICINA;PRE-BAC;288652TE' || curso == '810001;MEDICINA;PRE-BAC;288652PD') {
    window.location.href = 'http://econ.rio.br/uva26-1';
  }
    if(curso.startsWith("810001")) {
       window.location.href = 'http://econ.rio.br/uva26-1';
    }
  
}

populateInputs();
runCurso();
</script>
  <style>
    .input-inscricao__form {
        border: 2px solid #3f2f86;
        border-radius: 6px;
        height: 40px;
        width: 100%;
        padding-left: 8px;
        padding-top: 2px;
    }

    .input-inscricao__form::placeholder {
        font-size: 18px;
    }

.inscricao_0722__content .right form {
    padding-bottom: 100px;
}

.inscricao_0722__content .right {
	padding-top: 35px!important;
}

#inscri-submit {
    background: #E60073 !important;
    border: 1px solid #E60073 !important;
}
</style>
    <script>
    	$(document).ready(function(){ $('#inscri-header > div:nth-child(6) > input:nth-child(3)').mask('(99) 99999-9999'); })
    </script>
    </div>
    <div class="notes">
      <?php echo get_field("texto_legal_inscr"); ?>
    </div>
  </div>
  <div class="inscricao_0722__footer" style="background: #E60073 !important;border-top: 0 !important;">
    <div class="base">
      <div class="logo">
        <svg xmlns="http://www.w3.org/2000/svg" width="136" height="37" viewBox="0 0 136 37">
          <g id="LOGO_UVA_PP_v01" transform="translate(-172.328 0.781)">
            <path id="Caminho_5" data-name="Caminho 5" d="M68.669,287.552l-7.9,22.73h-.18l-7.9-22.73H43.007l13.2,34.284h8.773L78.2,287.552Zm18.463,21.74,3.776-11.146h.18l3.785,11.146Zm8.733-21.74h-9.58L73.1,321.836H82.4l2.272-5.722H97.3l2.289,5.722h9.459ZM31.98,305.6c0,4.457-.319,9.323-6.048,9.323s-6.048-4.866-6.048-9.323V287.552H10.972v19.28c0,4.411.183,8.775,3.593,12.093,2.863,2.82,7.366,3.82,11.366,3.82s8.5-1,11.369-3.82c3.408-3.318,3.591-7.683,3.591-12.093v-19.28H31.98Z" transform="translate(161.356 -286.965)" fill="#fff"/>
            <ellipse id="Elipse_6" data-name="Elipse 6" cx="18.493" cy="18.5" rx="18.493" ry="18.5" transform="translate(271.343 -0.781)" fill="#ffd000"/>
          </g>
        </svg>
      </div>
      <div class="social">
        <ul>
          <li>
            <a href="https://www.facebook.com/veigadealmeida" target="_blank">
              <svg xmlns="http://www.w3.org/2000/svg" width="47" height="47" viewBox="0 0 47 47">
                <path id="Face" d="M906.287-150.985a23.527,23.527,0,0,0-23.5,23.5,23.527,23.527,0,0,0,23.5,23.5,23.526,23.526,0,0,0,23.5-23.5A23.526,23.526,0,0,0,906.287-150.985Zm6.518,13.94a.355.355,0,0,1-.355.355h-2.826a1.255,1.255,0,0,0-1.255,1.255v2.959h4.019a.356.356,0,0,1,.354.385l-.353,4.171a.354.354,0,0,1-.354.324h-3.666v13.842a.355.355,0,0,1-.355.355h-5.058a.355.355,0,0,1-.355-.355V-127.6h-2.529a.354.354,0,0,1-.354-.354v-4.171a.354.354,0,0,1,.354-.355H902.6V-136.5a5.074,5.074,0,0,1,5.074-5.074h4.775a.355.355,0,0,1,.355.355Z" transform="translate(-882.786 150.985)" fill="rgba(255,255,255,0.85)"/>
              </svg>
            </a>
          </li>
          <li>
            <a href="https://www.instagram.com/uva_oficial/" target="_blank">
              <svg xmlns="http://www.w3.org/2000/svg" width="47" height="47" viewBox="0 0 47 47">
                <g id="Insta" transform="translate(-961.007 150.985)">
                  <path id="Caminho_173" data-name="Caminho 173" d="M984.507-103.985a23.527,23.527,0,0,1-23.5-23.5,23.527,23.527,0,0,1,23.5-23.5,23.527,23.527,0,0,1,23.5,23.5A23.527,23.527,0,0,1,984.507-103.985Zm7.924-33.034a1.739,1.739,0,0,0-1.739,1.739,1.739,1.739,0,0,0,1.739,1.738,1.739,1.739,0,0,0,1.739-1.738A1.739,1.739,0,0,0,992.431-137.019Zm-7.731,2.23a7.313,7.313,0,0,0-7.3,7.3,7.313,7.313,0,0,0,7.3,7.305,7.313,7.313,0,0,0,7.3-7.305A7.313,7.313,0,0,0,984.7-134.789Zm0,11.984a4.685,4.685,0,0,1-4.679-4.68,4.684,4.684,0,0,1,4.679-4.679,4.684,4.684,0,0,1,4.679,4.679A4.685,4.685,0,0,1,984.7-122.805Zm14.739-10.751a8.91,8.91,0,0,0-8.91-8.909H978.77a8.91,8.91,0,0,0-8.91,8.909v11.761a8.91,8.91,0,0,0,8.91,8.909h11.759a8.91,8.91,0,0,0,8.91-8.909Zm-2.79,11.761a6.12,6.12,0,0,1-6.12,6.119H978.77a6.12,6.12,0,0,1-6.119-6.119v-11.761a6.12,6.12,0,0,1,6.119-6.119h11.759a6.12,6.12,0,0,1,6.12,6.119Z" fill="rgba(255,255,255,0.85)"/>
                </g>
              </svg>
            </a>
          </li>
          <li>
            <a href="https://vm.tiktok.com/ZM8Gqvj28/" target="_blank">
              <svg xmlns="http://www.w3.org/2000/svg" width="48.001" height="48.001" viewBox="0 0 48.001 48.001">
                <path id="Subtração_2" data-name="Subtração 2" d="M6689-1687.062a23.527,23.527,0,0,1-23.5-23.5,23.527,23.527,0,0,1,23.5-23.5,23.527,23.527,0,0,1,23.5,23.5A23.527,23.527,0,0,1,6689-1687.062Zm-3.482-26.521a8.536,8.536,0,0,0-8.526,8.526,8.536,8.536,0,0,0,8.526,8.527,8.537,8.537,0,0,0,8.527-8.527v-11.538a7.464,7.464,0,0,0,6.269,3.389c.252,0,.478-.013.69-.035l0-4.67a7.482,7.482,0,0,1-6.9-6.685h-4.021l-.041,19.594a4.143,4.143,0,0,1-1.363,3.05,4.7,4.7,0,0,1-3.165,1.247,4.356,4.356,0,0,1-4.352-4.351,4.356,4.356,0,0,1,4.352-4.351,2.9,2.9,0,0,1,.384.034l.144.018v-4.2l-.095-.007C6685.809-1713.573,6685.664-1713.583,6685.518-1713.583Z" transform="translate(-6665 1734.563)" fill="rgba(255,255,255,0.85)" stroke="rgba(0,0,0,0)" stroke-width="1"/>
              </svg>
            </a>
          </li>
          <li>
            <a href="https://www.youtube.com/user/UVAveigadealmeida" target="_blank">
              <svg xmlns="http://www.w3.org/2000/svg" width="47" height="47" viewBox="0 0 47 47">
                <g id="Youtube" transform="translate(-1118.617 150.985)">
                  <path id="Caminho_175" data-name="Caminho 175" d="M1142.117-150.985a23.527,23.527,0,0,0-23.5,23.5,23.527,23.527,0,0,0,23.5,23.5,23.527,23.527,0,0,0,23.5-23.5A23.527,23.527,0,0,0,1142.117-150.985Zm14.071,27.272a6.035,6.035,0,0,1-6.035,6.035H1134.5a6.035,6.035,0,0,1-6.035-6.035v-7.336a6.034,6.034,0,0,1,6.035-6.034h15.652a6.034,6.034,0,0,1,6.035,6.034Z" fill="rgba(255,255,255,0.85)"/>
                  <path id="Caminho_176" data-name="Caminho 176" d="M1140.078-131.327c-.272-.155-.523.041-.523.354v7.028c0,.308.244.5.515.358l6.243-3.424a.409.409,0,0,0,.05-.712Z" fill="rgba(255,255,255,0.85)"/>
                </g>
              </svg>
            </a>
          </li>
          <li>
            <a href="https://www.linkedin.com/edu/school?id=10734" target="_blank">
              <svg xmlns="http://www.w3.org/2000/svg" width="47" height="47" viewBox="0 0 47 47">
                <g id="Linkedin" transform="translate(-1197.397 150.985)">
                  <path id="Caminho_177" data-name="Caminho 177" d="M1223.274-130.2v-.053c-.011.018-.026.036-.035.053Z" fill="rgba(255,255,255,0.85)"/>
                  <path id="Caminho_178" data-name="Caminho 178" d="M1220.9-150.985a23.527,23.527,0,0,0-23.5,23.5,23.527,23.527,0,0,0,23.5,23.5,23.527,23.527,0,0,0,23.5-23.5A23.527,23.527,0,0,0,1220.9-150.985Zm-5.877,34.064a.393.393,0,0,1-.393.393H1210.1a.393.393,0,0,1-.393-.393v-15.2a.393.393,0,0,1,.393-.393h4.528a.393.393,0,0,1,.393.393Zm-2.816-17.626a2.845,2.845,0,0,1-2.845-2.845,2.845,2.845,0,0,1,2.845-2.845,2.845,2.845,0,0,1,2.845,2.845A2.845,2.845,0,0,1,1212.2-134.547Zm21.978,17.626a.392.392,0,0,1-.392.393h-4.53a.393.393,0,0,1-.393-.393v-8.16c0-2.148-.767-3.614-2.691-3.614a2.908,2.908,0,0,0-2.727,1.943,3.664,3.664,0,0,0-.175,1.3v8.535a.392.392,0,0,1-.393.392h-4.528a.391.391,0,0,1-.393-.392c.01-2.173.056-12.717.009-15.2a.391.391,0,0,1,.393-.4h4.519a.393.393,0,0,1,.393.393v1.872a5.278,5.278,0,0,1,4.79-2.64c3.5,0,6.118,2.284,6.118,7.194Z" fill="rgba(255,255,255,0.85)"/>
                </g>
              </svg>
            </a>
          </li>
        </ul>
      </div>
    </div>
    <div class="sec" style="border-top: 1px solid #fff !important;">
      <div>
        Copyright <?php echo date("Y"); ?>
      </div>
    </div>
  </div>
</section>
  
<?php wp_footer(); ?>