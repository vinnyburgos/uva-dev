<?php
  require_once 'init.php';

  $function = $_REQUEST['function'];

  session_start();

  if ($function === 'setsession') { setsession(); }
  if ($function === 'delete') { delete(); }
  if ($function === 'export') { export(); }

  function setsession(){
    $_SESSION["lead_ids"] = $_POST['ids'];
    $data = array('success' => true);
    header('Content-Type: application/json');
    echo json_encode($data);
    die;
  }

  function delete(){
    global $wpdb;
    $ids = $_SESSION["lead_ids"];

    if (count($ids) > 0){
      $ids = implode( ',', array_map( 'absint', $ids ) );
      $wpdb->query( "DELETE FROM " . $wpdb->prefix . "uva_lead WHERE ID IN($ids)" );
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
    $ids = $_SESSION["lead_ids"];

    $ids = implode( ',', array_map( 'absint', $ids ) );
    $results = $wpdb->get_results( "SELECT * FROM " . $wpdb->prefix . "uva_lead WHERE id IN($ids)" );
    $filename = "leads" . date('Y-m-d') . ".csv";

    header('Content-Type: text/csv'); 
    header('Content-Disposition: attachment; filename="' . $filename . '";'); 
    header("Pragma: no-cache"); 
    header("Expires: 0");
    
    $delimiter = ","; 
    $f = fopen('php://memory', 'w'); 
    $fields = array('ID', 'Nome', 'Nome social', 'E-mail', 'Telefone', 'CPF', 'Forma de ingresso', 'Modalidade', 'Campus', 'Curso', 'Turno', 'Data');
    $fields = array_map("utf8_decode", $fields);
    fputcsv($f, $fields, $delimiter);
    foreach( $results as $item ) {
        $lineData = array($item->id, $item->name, $item->socialname, $item->email, $item->phone, $item->cpf, $item->wayform, $item->modality, $item->campus, $item->course, $item->turn, $item->created_at);
        $lineData = array_map("utf8_decode", $lineData);
        fputcsv($f, $lineData, $delimiter); 
    }
    fseek($f, 0);
    fpassthru($f); 
  }
?>
