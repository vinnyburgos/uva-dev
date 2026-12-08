<?php
  require_once 'init.php';

  $function = $_REQUEST['function'];

  session_start();

  if ($function === 'setsession') { setsession(); }
  if ($function === 'delete') { delete(); }
  if ($function === 'export') { export(); }

  function setsession(){
    $_SESSION["eadpartner_ids"] = $_POST['ids'];
    $data = array('success' => true);
    header('Content-Type: application/json');
    echo json_encode($data);
    die;
  }

  function delete(){
    global $wpdb;
    $ids = $_SESSION["eadpartner_ids"];

    if (count($ids) > 0){
      $ids = implode( ',', array_map( 'absint', $ids ) );
      $wpdb->query( "DELETE FROM " . $wpdb->prefix . "uva_ead_partner WHERE ID IN($ids)" );
      $data = array('success' => true);
      
    }else{
      $data = array('success' => false);
    }

    header('Content-Type: application/json');
    echo json_encode($data);
    die;
  }

  function export(){
    global $wpdb;
    $ids = $_SESSION["eadpartner_ids"];

    $ids = implode( ',', array_map( 'absint', $ids ) );
    $results = $wpdb->get_results( "SELECT * FROM " . $wpdb->prefix . "uva_ead_partner WHERE id IN($ids)" );
    $filename = "eadpartner_" . date('Y-m-d') . ".csv";

    header('Content-Type: text/csv'); 
    header('Content-Disposition: attachment; filename="' . $filename . '";'); 
    header("Pragma: no-cache"); 
    header("Expires: 0");
    
    $delimiter = ","; 
    $f = fopen('php://memory', 'w'); 
    $fields = array('ID', 'Nome', 'E-mail', 'Telefone', 'Local de interesse', 'Possui Curso/Escola/Sala?', 'Endereço', 'Disponibilidade', 'Data');
    $fields = array_map("utf8_decode", $fields);
    fputcsv($f, $fields, $delimiter);

    foreach( $results as $item ) {
        $lineData = array($item->id, $item->name, $item->email, $item->phone, $item->place, $item->place_detail_available == true ? "Sim" : "Não", $item->place_detail, $item->partner_availability, $item->created_at);
        $lineData = array_map("utf8_decode", $lineData);
        fputcsv($f, $lineData, $delimiter); 
    }
    fseek($f, 0);
    fpassthru($f); 
  }
?>
