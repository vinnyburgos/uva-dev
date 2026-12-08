<?php

function sendWebcallback(Leads $f){

  include 'lib/nusoap.php';


    //homologacao
    //$client = new nusoap_client('http://10.60.51.13:8050/WS_Integration_Bra/WS_Integration.asmx?WSDL', 'WSDL');










    //producao
  $client = new nusoap_client('http://crm-integ.ilumno.com:8050/WS_Integrationuva/WS_Integration.asmx?WSDL', 'WSDL');








      /*producao
      $client = new nusoap_client('http://10.2.100.101/webcallback/uva_webcallback.asmx?WSDL', 'WSDL');
      homologacao
      $client = new nusoap_client('http://10.2.101.101/webcallback/uva_webcallback.asmx?WSDL', 'WSDL');*/


      if($f->getOportunidade()=="PRE"){

if($f->getModal() == "PRES"){
	$campana="7821";
}

if($f->getModal() == "VIR"){
	$campana="7542";
}

if($f->getModal() == "SEMI"){
	$campana="7542";
}





    
  }else{
	  
	  if($f->getModal() == "PRES"){
	$campana="7823";
}

if($f->getModal() == "VIR"){
	$campana="0";
}

  }

      $params = array(
        'objRequestWCB' => array(
          'TIPODOC'=>'CPF',
          'IDENTIFICACION'=>$f->getCpf(),
          'NOMBRE'=>$f->getNome(),
          'CIUDAD'=>'Rio de Janeiro',
          'PROGRAMA'=>trim($f->getPrograma()),
          'TEL1'=>"55".$f->getDddCel().$f->getCel(),
          'MAIL'=>$f->getEmail(),
          'ORIGEN'=>$f->getOrigem(),
          'MODALIDAD'=>$f->getModal(),
          'SEDE'=>$f->getCampus(),
          'LANDINGCONTENT'=>$f->landingContent,
          'LANDINGIP'=>$f->landingIP,
          'LANDINGMEDIUM'=>$f->landingMedium,
          'LANDINGSOURCE'=>$f->landingSource,
          'LANDINGTERM'=>$f->landingTerm,
          'FORMAINGRESOBR'=>$f->getFormaIngresso(),
          'CAMPANA'=>$campana,
          'CODIGOU'=>$f->getUniversidade(),
          'TIPOPROGRAMA'=>$f->getOportunidade(),
          'TIPOOPORTUNIDAD'=>$f->getOportunidade(),
          'HABEASDATA'=>'N/A'
        )
      );

	print_r($params);

        $result = $client->call('srvRegistroCallBack', array($params));
        $result2 = array_values($result);

        $msg = $result2[0]['Error'];

        $f->msgErro = $result2[0]['strGUID'];

        echo $msg;
        echo $f->msgErro;

	//var_dump($result);

        die();

        return $result;
        return $f->msgErro;
      }

?>
