<?php

# Informa qual o conjunto de caracteres serÃ¡ usado.
header('Content-Type: text/html; charset=utf-8');
//header('Content-Type: application/json; charset=utf-8');

ini_set('display_startup_errors', 1);
ini_set('display_errors', 1);
error_reporting(-1);

set_include_path(
  get_include_path() . PATH_SEPARATOR .
  realpath(__DIR__) . "/../model" . PATH_SEPARATOR .
  realpath(__DIR__) . "/../persistence" . PATH_SEPARATOR
);

function __autoload($classe) {
  include_once $classe . ".php";
}

//include 'controlWebcallback.php';



/////////////////////////////////inicio/////////////////////////////

//$_POST['celular'] = "55".$_POST['celular'];

if($_POST['modal'] == "MIX"){
$_POST['modal'] = "SEMI";
}

if($_POST['modal'] == "presencial"){
	$_POST['modal']="PRES";
}

if($_POST['modal'] == "virtual"){
	$_POST['modal']="VIR";
}

if($_POST['tipo']=="grad"){
$_POST['tipo']="PRE";
}

if($_POST['tipo']=="pos"){
$_POST['tipo']="POS";
}

//ajusta dados

if($_POST['tipo']=="PRE"){

if($_POST['modal'] == "PRES"){
	$campana="7821";
}

if($_POST['modal'] == "VIR"){
	$campana="7542";
}

if($_POST['modal'] == "SEMI"){
	$campana="7542";
}

    
  }else{
	  
	  if($_POST['modal'] == "PRES"){
	$campana="7823";
}

if($_POST['modal'] == "VIR"){
	$campana="0";
}
}



//prepara disparo integração
//$url = "https://10.2.100.204/UvaApiPrd/v1/Candidate/Lead";
$url =   "https://www5.uva.br/UvaApiPrd/v1/Candidate/Lead";

$curl = curl_init($url);
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$headers = array(
   "Content-Type: application/json",
   "Accept: application/json",
);
curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

curl_setopt($curl, CURLOPT_DNS_USE_GLOBAL_CACHE, false );
curl_setopt($curl, CURLOPT_DNS_CACHE_TIMEOUT, 2 );




$cpf = $_POST['cpf'] = preg_replace('~\D~', '', $_POST['cpf']);
$_POST['celular'] = preg_replace('~\D~', '', $_POST['celular']);

$nome_c = explode(" ",$_POST['nome']);

$nome = $nome_c[0];
$sobrenome = end($nome_c);
$city = "BR-|N/A";

$hoje = date('Y-m-d');

echo $_POST['tipo'];

$data = <<<DATA
{
"id": "{$cpf}",  
   "firstName": "$nome",  
   "lastName": "$sobrenome",  
   "country": "BR",
   "city": "$city",
   "program": "{$_POST['curso']}",  
   "phoneNumber1": "{$_POST['celular']}",  
   "phoneNumber2": "{$_POST['celular']}", 
   "mail": "{$_POST['email']}", 
   "origin": "{$_POST['origem']}",  
   "campaign": $campana,  
   "universityCode": "UVA",  
   "modality": "{$_POST['modal']}", 
   "priority": 1,  
   "priorityDetail": 1,  
   "consultant": "N/A", 
   "idType": "CPF",  
   "address": "N/A",  
   "programType": "{$_POST['tipoOp']}",  
   "oportunityType": "{$_POST['tipo']}",
   "description": "$hoje",
   "inbound": 1,  
   "site": "{$_POST['campus']}",  
   "temp": "$hoje", 
   "source": "{$_POST['landingSource']}",  
   "sourceDetail": "{$_POST['landingSource']}", 
   "landingContent": "{$_POST['landingContent']}",  
   "landingIp": "{$_POST['landingIP']}",  
   "landingMedium": "{$_POST['landingMedium']}",  
   "landingName": "Simulador_de_descontos",  
   "landingSource": "{$_POST['landingSource']}",  
   "landingTerm": "{$_POST['landingTerm']}", 
   "sites": "",  
   "habeasData": "1",  
   "originalIndexRow": "",  
   "candidateType": "",  
   "universitySource": "",  
   "agreement": {$_POST['empresa']},  
   "company": {$_POST['empresa']},  
   "digitalLabDetails": "$hoje",  
   "marketingCampaign": "N/A",  
   "scheduleDate": "N/A", 
   "interestPeriod": "N/A",  
   "genre": "N/A",  
   "btlConsultant": "N/A",  
   "strategy": "N/A",  
   "state": "strN/Aing",  
   "hours": "N/A",  
   "academicLevel": "N/A",  
   "interestLevel": "N/A",  
   "agreementType": "N/A",
   "FORMAINGRESO": "00",
   "loadCode": "00"  
 }
DATA;

curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

//for debug only!
curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

$resp = curl_exec($curl);

if (curl_errno($curl)) {
    echo 'Error:' . curl_error($curl);
}

curl_close($curl);
var_dump($resp);

?>
