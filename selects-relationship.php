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
  $fieldTypeCourse = $_GET['type-course'] ?? '';
  $fieldCampus = $_GET['campus'] ?? '';
  $fieldModality = $_GET['modality'] ?? '';
  $fieldCourse = $_GET['course'] ?? '';
  $fieldAnd = $_GET['and'];
  $objectRelationship = (object) [
    'types_name' => $fieldTypeCourse,
    'campi_name' => $fieldCampus,
    'mod_name' => $fieldModality,
    'courses_name' => $fieldCourse
  ];
  $query = "SELECT mod_name, types_name, entry_name, campi_name, courses_name FROM integrador_all WHERE ";
  $count = 0;
  foreach($objectRelationship as $field => $value) {
    if (!function_exists('str_contains')) {
      function str_contains(string $haystack, string $needle): bool
      {
          return '' === $needle || false !== strpos($haystack, $needle);
      }
    }
    if($objectRelationship->$field) {
      if($fieldAnd) {
        $query .= "AND {$field} LIKE '%{$value}%' ";
      } else {
        $query .= "{$field} LIKE '%{$value}%' ";
      }
    }
    $count++;
  }
  $posAND = strpos($query, 'AND');
  if($posAND !== false) {
    $query = substr_replace($query,'',$posAND,strlen('AND'));
  }
  $statement = $wpdb->prepare($query);
  $rows = $wpdb->get_results($statement);
  foreach( $rows as $row ) {
    $data[] = $row;
  }

  echo json_encode($data);
?>
