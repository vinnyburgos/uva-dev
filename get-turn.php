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
  $campiCode = $_GET['campiCode'] ?? '';
  $courseCode = $_GET['courseCode'] ?? '';

  $label = $_GET['label'] ?? '';
  $comp = '';
  if ($label == 'Pós-Graduação') {
    $comp = ' AND types_code NOT IN (3, 1)';
  }

  $statement = $wpdb->prepare("SELECT DISTINCT(shifts_code), REPLACE(shifts_name, 'Manha', 'Manhã') as shifts_name FROM `integrador_all` WHERE entry_code = %s AND mod_code = %s AND campi_code = %s AND courses_code = %s $comp", array( $entryCode, $modalityCode, $campiCode, $courseCode));

  $rows = $wpdb->get_results($statement);
  foreach( $rows as $row ) {
    $data[] = $row;
  }
  echo json_encode($data);
?>
