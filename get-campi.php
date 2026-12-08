<?php
  $wp_load = '../../../wp-load.php';
  $wp_load_live = '/opt/bitnami/wordpress/wp-load.php';
  if ( file_exists( $wp_load ) ) {
      require_once( $wp_load );
  }else if ( file_exists( $wp_load_live ) ) {
      require_once( $wp_load_live );
  }else{
      die('no-load');
  }

  global $wpdb;


  $data = array();
  $entryCode = $_GET['entryCode'] ?? '';
  $modalityCode = $_GET['modalityCode'] ?? '';
  $typeCourseCode = $_GET['typeCourseCode'] ?? '';

  $label = $_GET['label'] ?? '';
  $comp = '';
  if ($label == 'Pós-Graduação') {
    $comp = ' AND types_code NOT IN (3, 1)';
  }

  if($typeCourseCode) {
    $statement = $wpdb->prepare("SELECT DISTINCT(campi_code), types_name, REPLACE(campi_name, 'Polo ', 'Unidade ') as campi_name  FROM `integrador_all` WHERE types_code = %s AND mod_code = %s", array( $typeCourseCode, $modalityCode)) ;
  } else {
    $statement = $wpdb->prepare("SELECT DISTINCT(campi_code), types_name, REPLACE(campi_name, 'Polo ', 'Unidade ') as campi_name FROM `integrador_all` WHERE entry_code = %s AND mod_code = %s $comp", array( $entryCode, $modalityCode)) ;
  }
  
  $rows = $wpdb->get_results($statement);
  foreach( $rows as $row ) {
    $data[] = $row;
  }
  echo json_encode($data);
?>