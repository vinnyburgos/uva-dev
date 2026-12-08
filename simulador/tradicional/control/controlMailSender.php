<?php
header("Content-type: text/html; charset=utf-8");
// header('Access-Control-Allow-Origin: *');

function sendEmail(SendMail $dest){

  include_once '../lib/PHPMailer/PHPMailerAutoload.php';

  $textGradPres =   '<p><b>Parab&eacute;ns, ' . utf8_decode($dest->nome) .' </b></p><p>Por meio do(a) '. utf8_decode($dest->forma) .' voc&ecirc; pode estudar ' . utf8_decode($dest->curso) .' no '.utf8_decode($dest->campus).', '.utf8_decode($dest->turno).', '.utf8_decode($dest->modal).', com um desconto exclusivo: </p>';
  $textGradGead =  '<p><b>Parab&eacute;ns, ' . utf8_decode($dest->nome) .' </b></p><p>Por meio do(a) '. utf8_decode($dest->forma) .' voc&ecirc; pode estudar ' . utf8_decode($dest->curso) .' a dist&acirc;ncia no '.utf8_decode($dest->campus).', com um desconto exclusivo: </p>';

  $textPosPres = '<p><b>Parab&eacute;ns, ' . utf8_decode($dest->nome) .' </b></p><p>Voc&ecirc; pode estudar '.utf8_decode($dest->curso).' no '.utf8_decode($dest->campus).', '.utf8_decode($dest->turno).', '.utf8_decode($dest->modal).' com um desconto exclusivo: </p>';
  $textPosGead = '<p><b>Parab&eacute;ns, ' . utf8_decode($dest->nome) .' </b></p><p>Voc&ecirc; pode estudar '.utf8_decode($dest->curso).' a dist&acirc;ncia no '.utf8_decode($dest->campus).' com um desconto exclusivo: </p>';



  if($dest->tipo == "grad" && $dest->modal == "presencial"){
    $mensagem_grad =
    '<body style="margin:0px; padding:0px;">'
    .'<table width="600" align="center" border="0">'
    .'<tr style="background-color:white;">'
    .'<td>'
    .'<div style="margin:auto;width: 600px; padding: 0px; font-family:Arial; margin-bottom:20px;">'
    .'<div>'
    .'<img src="cid:back" alt="Aproveite o desconto e invista em sua carreira.">'
    .'</div>'
    .'<div id="texto" style="padding:15px; color:#5f5f5f; font-size:19px;">'.$textGradPres.'</div>'
    .'<div style="background-color: #e60073; text-align:center; padding: 10px;">'
    .'<h2 style="color:#f6ca42; margin:0px;">'.$dest->desc.' em todo curso</h2>'
    .'<p style="margin:0px; color:white;">VALOR DA MENSALIDADE COM DESCONTO: R$'.$dest->valorDesc.',00</p>'
    .'</div>'
    .'<p style="padding:10px 15px; margin:15px 0px; color:#5f5f5f;font-size:19px;">Voc&ecirc; tem at&eacute; a pr&oacute;xima semana para finalizar a sua matr&iacute;cula e aproveitar esta oferta.</p>'
    .'<div style="text-align:center;">'
    .'<a href="'. $dest->link .'" type="button" name="button" style="padding: 5px 15px; color:white;" target="blank"><img src="cid:btn"></a>'
    .'</div>'
    .'</div>'
    .'</td>'
    .'</tr>'
    .'<tr>'
    .'<td height="44" bgcolor="#f2f2f2" align="center">'
    .'<img src="http://www.uva.br/znewsletter/2018/comunicado/colaboradores/uva_comunicado_rodape_2018.1.jpg" alt=" " width="600" height="44" usemap="#Map" style="display:block; border:0px;" title=" " border="0">'
    .'</td></tr>'
    .'<tr>'
    .'<td>'
    .'<map name="Map" id="Map">'
    .'<area shape="circle" coords="378,21,14" href="https://www.facebook.com/veigadealmeida" target="_blank" />'
    .'<area shape="circle" coords="416,22,13" href="https://twitter.com/uva_veiga" target="_blank" />'
    .'<area shape="circle" coords="265,22,15" href="https://www.instagram.com/uva_oficial/" target="_blank" />'
    .'<area shape="circle" coords="230,23,13" href="https://www.youtube.com/user/UVAveigadealmeida" target="_blank" />'
    .'<area shape="circle" coords="340,22,14" href="https://plus.google.com/+veigadealmeida" target="_blank" />'
    .'<area shape="circle" coords="302,22,13" href="https://www.linkedin.com/school/universidade-veiga-de-almeida/" target="_blank" />'
    .'</map>'
    .'</td>'
    .'</tr>'
    .'</table>';

  }else if($dest->tipo == "pos"){

    if($dest->modal == "virtual"){
      $text = $textPosGead;
    }else{
      $text = $textPosPres;
    }

    $mensagem_grad = '<body style="padding: 10px 0;">'
    .'<table width="600" align="center" border="0">'
    .'<tr style="background-color:white;">'
    .'<td>'
    .'<div style="margin:auto;width: 600px; padding: 0px; font-family:Arial; margin-bottom:20px;">'
    .'<div>'
    .'<img src="cid:backPos" alt="Aproveite o desconto e invista em sua carreira.">'
    .'</div>'
    .'<div id="texto" style="padding:15px; color:#5f5f5f; font-size:19px;">'.$text.'</div>'
    .'<div style="background-color: #8cd5be; text-align:center; padding: 10px;">'
    .'<h2 style="color:#004b78; margin:0px; font-size:18px;">'.$dest->desc.' na primeira mensalidade + '.$dest->desc2.' no restante do curso</h2>'
    .'<p style="margin:0px; color:white;">VALOR DA 1&ordf; MENSALIDADE COM DESCONTO: R$'.$dest->valorDesc.'</p>'
    .'<p style="margin:0px; color:white;">VALOR DAS DEMAIS MENSALIDADE COM DESCONTO: R$'.$dest->valorDesc2.'</p>'
    .'</div>'
    .'<p style="padding:10px 15px; margin:15px 0px; color:#5f5f5f;font-size:19px;">Voc&ecirc; tem at&eacute; a pr&oacute;xima semana para finalizar a sua matr&iacute;cula e aproveitar esta oferta.</p>'
    .'<div style="text-align:center;">'
    .'<a href="'.$dest->link.'" type="button" name="button" style="padding: 5px 15px; color:white;" target="blank"><img src="cid:btnPos"></a>'
    .'</div>'
    .'</div>'
    .'</td>'
    .'</tr>'
    .'<tr>'
    .'<td height="44" bgcolor="#f2f2f2" align="center">'
    .'<img src="http://www.uva.br/znewsletter/2018/comunicado/colaboradores/uva_comunicado_rodape_2018.1.jpg" alt=" " width="600" height="44" usemap="#Map" style="display:block; border:0px;" title=" " border="0">'
    .'</td></tr>'
    .'<tr>'
    .'<td>'
    .'<map name="Map" id="Map">'
    .'<area shape="circle" coords="378,21,14" href="https://www.facebook.com/veigadealmeida" target="_blank" />'
    .'<area shape="circle" coords="416,22,13" href="https://twitter.com/uva_veiga" target="_blank" />'
    .'<area shape="circle" coords="265,22,15" href="https://www.instagram.com/uva_oficial/" target="_blank" />'
    .'<area shape="circle" coords="230,23,13" href="https://www.youtube.com/user/UVAveigadealmeida" target="_blank" />'
    .'<area shape="circle" coords="340,22,14" href="https://plus.google.com/+veigadealmeida" target="_blank" />'
    .'<area shape="circle" coords="302,22,13" href="https://www.linkedin.com/school/universidade-veiga-de-almeida/" target="_blank" />'
    .'</map>'
    .'</td>'
    .'</tr>'
    .'</table>'
    .'</body>';

  }else{
    $mensagem_grad = '<body style="padding: 10px 0;">'
    .'<table width="600" align="center" border="0">'
    .'<tr style="background-color:white;">'
    .'<td>'
    .'<div style="margin:auto;width: 600px; padding: 0px; font-family:Arial; margin-bottom:20px;">'
    .'<div>'
    .'<img src="cid:back" alt="Aproveite o desconto e invista em sua carreira.">'
    .'</div>'
    .'<div id="texto" style="padding:15px; color:#5f5f5f; font-size:19px;">'. $textGradGead .'</div>'
    .'<div style="background-color: #e60073; text-align:center; padding: 10px;">'
    .'<h2 style="color:#f6ca42; margin:0px; font-size:18px;">'.$dest->desc.' na primeira mensalidade + '.$dest->desc2.' no restante do curso</h2>'
    .'<p style="margin:0px; color:white;">VALOR DA 1&ordf; MENSALIDADE COM DESCONTO: R$'.$dest->valorDesc.'</p>'
    .'<p style="margin:0px; color:white;">VALOR DAS DEMAIS MENSALIDADE COM DESCONTO: R$'.$dest->valorDesc2.'</p>'
    .'</div>'
    .'<p style="padding:10px 15px; margin:15px 0px; color:#5f5f5f;font-size:19px;">Voc&ecirc; tem at&eacute; a pr&oacute;xima semana para finalizar a sua matr&iacute;cula e aproveitar esta oferta.</p>'
    .'<div style="text-align:center;">'
    .'<a href="'.$dest->link.'" type="button" name="button" style="padding: 5px 15px; color:white;" target="blank"><img src="cid:btn"></a>'
    .'</div>'
    .'</div>'
    .'</td>'
    .'</tr>'
    .'<tr>'
    .'<td height="44" bgcolor="#f2f2f2" align="center">'
    .'<img src="http://www.uva.br/znewsletter/2018/comunicado/colaboradores/uva_comunicado_rodape_2018.1.jpg" alt=" " width="600" height="44" usemap="#Map" style="display:block; border:0px;" title=" " border="0">'
    .'</td></tr>'
    .'<tr>'
    .'<td>'
    .'<map name="Map" id="Map">'
    .'<area shape="circle" coords="378,21,14" href="https://www.facebook.com/veigadealmeida" target="_blank" />'
    .'<area shape="circle" coords="416,22,13" href="https://twitter.com/uva_veiga" target="_blank" />'
    .'<area shape="circle" coords="265,22,15" href="https://www.instagram.com/uva_oficial/" target="_blank" />'
    .'<area shape="circle" coords="230,23,13" href="https://www.youtube.com/user/UVAveigadealmeida" target="_blank" />'
    .'<area shape="circle" coords="340,22,14" href="https://plus.google.com/+veigadealmeida" target="_blank" />'
    .'<area shape="circle" coords="302,22,13" href="https://www.linkedin.com/school/universidade-veiga-de-almeida/" target="_blank" />'
    .'</map>'
    .'</td>'
    .'</tr>'
    .'</table>'
    .'</body>';
  }


  if(!$dest->email == ""){
    $message = $mensagem_grad;

    $mail = new PHPMailer();
    $mail->isSMTP(true);
    $mail->IsHTML(true);
    // $mail->Charset = 'UTF-8';
    $mail->SMTPAuth = true;

    // SERVIDOR UVA
    $mail->SMTPSecure = 'tls';
    $mail->Host = 'smtp.office365.com';
    $mail->Port = '587';
    $mail->Username ='noreply@uva.br';
    $mail->Password = 'Ruva#123.';
    $mail->From = 'noreply@uva.br';

    // imgs
    if($dest->tipo == "pos"){
      $mail->AddEmbeddedImage('../img/backPos1.jpg', 'backPos');
      $mail->AddEmbeddedImage('../img/btnPos1.jpg', 'btnPos');
    }else{
      $mail->AddEmbeddedImage('../img/back.jpg', 'back');
      $mail->AddEmbeddedImage('../img/btn.jpg', 'btn');
    }

    $mail->FromName = "UVA";
    $mail->Subject = utf8_decode($dest->nome) . " agradecemos seu interesse na UVA.";
    $mail->addAddress($dest->email);
    $mail->Body = $message;
    $mail->SMTPDebug = 4;
    $enviar =$mail->Send();
  }
  return true;
}

?>
