<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="pt">
<head>

  <!-- Google Tag Manager -->
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
  new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
  j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
  'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-P5FF32');</script>
<!-- End Google Tag Manager -->

<title>Simulador UVA</title>


<link rel="stylesheet" href="../css/bootstrap.css?<?php echo microtime();?>">
<link rel="stylesheet" href="../css/master.css?<?php echo microtime();?>">
<link rel="stylesheet" href="../css/mastermobile.css?<?php echo microtime();?>">

<!-- ajax -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

<!--js mobile-->
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
<meta http-equiv="X-UA-Compatible" content="IE=edge;IE=EmulateIE8;chrome=1">
</head>
<body id="cadastrarcsv">

  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PCQB5X"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <!-- <header class="backyellow">
    <div class="container">
    <div class="col-md-12">
    <div class="col-md-4 col-xs-12">
    <img src="img/logo.png" >
  </div>
  <div class="col-md-8 col-xs-12 hidden-xs">
  <p><b>Claro,</b> Temos qualidade acadêmica com preço acessível</p>
</div>
</div>
</div>

</header> -->
<section class="">
  <div class="container">
    <div class="form_csv col-sm-8 col-sm-offset-2">
      <div class="col-sm-12 text-center">
        <img src="../img/logoUVA.png" alt="">
        <h3>Cadastre aqui o CSV</h3>
        <form class="" action="../control/controlCadastrarCsv.php" method="post" enctype="multipart/form-data">
          <div class="form-group col-sm-12">
            <input type="file" name="csv" class="form-control">
          </div>
	  <div class="form-group col-sm-6">
		<input class="form-control" type="password" name="pwd" required />
	  </div>
          <div class="form-group col-sm-6">
            <input type="submit"  value="CARREGAR CSV" class="form-control btn btn-danger">
          </div>
        </form>
      </div>
    </div>
  </section>



  <!-- JS -->
  <script src="https://code.jquery.com/jquery-3.2.1.js"></script>
  <script src="../_js/jquery.browser.min.js?<?php echo microtime();?>"></script>
  <script src="../_js/jquery.validate.js?<?php echo microtime();?>" type="text/javascript"></script>
  <script src="../_js/validadores.js?<?php echo microtime();?>"></script>
  <script src="../_js/jquery.mask.min.js?<?php echo microtime();?>"></script>
  <script type="text/javascript" charset="utf8" src="../_js/functions.js?<?php echo microtime();?>"></script>
  <script type="text/javascript" charset="utf8" src="../_js/script.js?<?php echo microtime();?>"></script>
  <script type="text/javascript" src="../_js/hover.js?<?php echo microtime();?>"></script>
</body>
</html>
