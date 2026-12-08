<?php
  global $wpdb;
  $rows = $wpdb->get_results("SELECT DISTINCT tipo_ingresso_codigo, tipo_ingresso_descricao FROM wp_uva_lyceum");

  echo "<option></option>";
  foreach( $rows as $row ) {
    echo "<option value='". $row->tipo_ingresso_codigo ."'>" . $row->tipo_ingresso_descricao . "</option>";
  }
?>
