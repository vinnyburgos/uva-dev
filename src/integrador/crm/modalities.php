<?php
  $wp_load = '../../../../../../wp-load.php';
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
  $typeCourseCode = $_GET['typeCourseCode'] ?? '';

  if($typeCourseCode) {
    $query = "SELECT DISTINCT modalidade, REPLACE(label_modalidade, 'À Dis', 'A Dis') as label_modalidade FROM integrador_crm WHERE tipo = %s ORDER BY (CASE WHEN label_modalidade = 'Presencial' THEN 1 WHEN label_modalidade LIKE '%emipre%' THEN 2 ELSE 3 END)";
    $statement = $wpdb->prepare($query, array($typeCourseCode));

    $rows = $wpdb->get_results($statement);
    foreach( $rows as $row ) {
      $data[] = $row;
    }
  } else {
    $defaultValue = (object) ['modalidade' => null, 'label_modalidade' => 'Indisponível'];
    $data = array($defaultValue);
  }

  echo json_encode($data);
?>
