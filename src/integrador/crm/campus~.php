<?php

  $connect = new PDO("mysql:host=localhost; dbname=bitnami_wordpress", "bn_wordpress", "0feaf7b2cdaa77e27aa323687ae21f3d636efb42ee453c31db63ebe4f651b32c");
/* credenciais homolog */ // $connect = new PDO("mysql:host=localhost; dbname=wordpress", "wordpress", "W0rdPr3ss#uv4");
/* credenciais homolog people */ //$connect = new PDO("mysql:host=mysql.uva.peopleinteractive.com.br; dbname=uvapeopleinteractive", "adminuva", "adminuva12");
/* credenciais develop */ // $connect = new PDO("mysql:host=localhost; port=10011; dbname=local", "root", "root");
$data = array();
$typeCourseCode = $_GET['typeCourseCode'] ?? '';
$modalityCode = $_GET['modalityCode'] ?? '';
if($typeCourseCode && $modalityCode) {
  $queryGetCampus = "SELECT DISTINCT campus, label_campus FROM integrador_crm WHERE tipo = '$typeCourseCode' AND modalidade = '$modalityCode'";
  $statement = $connect->prepare($queryGetCampus);
  $codeCampusArray = array();
  $statement->execute();
  while($row = $statement->fetch(PDO::FETCH_ASSOC)) {
    $data[] = $row;
  }
} else {
  $defaultValue = (object) ['code' => null, 'name' => 'Indisponível'];
  $data = array($defaultValue);
}

echo json_encode($data);
