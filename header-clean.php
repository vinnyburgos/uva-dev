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
  <header class="header-clean">
    <div class="header-clean__wrapper">
      <svg xmlns="http://www.w3.org/2000/svg" width="147.027" height="40" viewBox="0 0 147.027 40">
        <g id="LOGO_UVA_PP_v01" transform="translate(-0.328 -0.219)">
          <path id="Caminho_5" data-name="Caminho 5" d="M73.347,287.552,64.81,312.125h-.195l-8.537-24.573H45.6l14.269,37.063h9.484L83.65,287.552Zm19.96,23.5,4.082-12.05h.194l4.092,12.05Zm9.441-23.5H92.391L78.137,324.615H88.2l2.456-6.186H104.3l2.474,6.186H117ZM33.683,307.068c0,4.818-.345,10.079-6.539,10.079s-6.538-5.261-6.538-10.079V287.552H10.972V308.4c0,4.768.2,9.487,3.885,13.074,3.1,3.049,7.964,4.129,12.287,4.129s9.192-1.081,12.291-4.129c3.685-3.587,3.882-8.306,3.882-13.074V287.552H33.683Z" transform="translate(-10.644 -285.854)" fill="#004470"/>
          <ellipse id="Elipse_6" data-name="Elipse 6" cx="19.992" cy="20" rx="19.992" ry="20" transform="translate(107.371 0.219)" fill="#e60073"/>
        </g>
      </svg>
    </div>
  </header>
