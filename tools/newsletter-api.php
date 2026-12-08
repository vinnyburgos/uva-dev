<?php
  require_once 'init.php';

  $function = $_REQUEST['function'];

  session_start();

  if ($function === 'setsession') { setsession(); }
  if ($function === 'delete') { delete(); }
  if ($function === 'export') { export(); }

  function setsession(){
    $_SESSION["newsletter_ids"] = $_POST['ids'];
    $data = array('success' => true);
    header('Content-Type: application/json');
    echo json_encode($data);
    die;
  }

  function delete(){
    global $wpdb;
    $ids = $_SESSION["newsletter_ids"];

    if (count($ids) > 0){
      $ids = implode( ',', array_map( 'absint', $ids ) );
      $wpdb->query( "DELETE FROM newsletter WHERE ID IN($ids)" );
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
    $ids = $_SESSION["newsletter_ids"];

    $ids = implode( ',', array_map( 'absint', $ids ) );
    $results = $wpdb->get_results( "SELECT * FROM newsletter WHERE id IN($ids)" );
    $filename = "mewsletter_" . date('Y-m-d') . ".csv";

    header('Content-Type: text/csv'); 
    header('Content-Disposition: attachment; filename="' . $filename . '";'); 
    header("Pragma: no-cache"); 
    header("Expires: 0");
    
    $delimiter = ","; 
    $f = fopen('php://memory', 'w'); 
    $fields = array('ID', 'NOME', 'EMAIL', 'DATA'); 
    fputcsv($f, $fields, $delimiter);

    foreach( $results as $item ) {
        $lineData = array($item->id, $item->name, $item->email, $item->created_at); 
        fputcsv($f, $lineData, $delimiter); 
    }
    fseek($f, 0);
    fpassthru($f); 
  }
?>
