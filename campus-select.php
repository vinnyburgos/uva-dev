<?php

  $data = array();
  

  $data[] = ['id_entranceWays' => '', 'code' => "32", 'name' => "Vestibular Online"];
  $data[] = ['id_entranceWays' => '', 'code' => "8", 'name' => "Enem"];
  $data[] = ['id_entranceWays' => '', 'code' => "1", 'name' => "Vestibular Presencial"];
  //$data[] = ['id_entranceWays' => '', 'code' => "31", 'name' => "Extensão"];
  $data[] = ['id_entranceWays' => '', 'code' => "11", 'name' => "Segunda Graduação"];
  $data[] = ['id_entranceWays' => '', 'code' => "11", 'name' => "Pós-Graduação"];
  $data[] = ['id_entranceWays' => '', 'code' => "2", 'name' => "Transferência"];

  echo json_encode($data);
?>
