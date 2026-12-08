<?php
  require_once 'init.php';

  $function = $_POST['function'];

  if ($function === 'delete') { delete(); }
  if ($function === 'insert') { insert(); }
  if ($function === 'update') { update(); }

  function delete(){
    global $wpdb;
    $id = (int)$_POST['id'];

    if ($id > 0){
      $wpdb->delete('wp_uva_lyceum', array( 'id' => $id ) );
      $data = array('success' => true);
      
    }else{
      $data = array('success' => false);
    }

    header('Content-Type: application/json');
    echo json_encode($data);
    die;
  }

  function insert(){
    global $wpdb;

    $wpdb->insert('wp_uva_lyceum', array(
      'tipo_ingresso_codigo' => $_POST['tipo_ingresso_codigo'],
      'tipo_ingresso_descricao' => $_POST['tipo_ingresso_descricao'],
      'modalidade_codigo' => $_POST['modalidade_codigo'], 
      'modalidade_descicao' => $_POST['modalidade_descicao'], 
      'campus_codigo' => $_POST['campus_codigo'], 
      'campus_descricao' => $_POST['campus_descricao'], 
      'curso_codigo' => $_POST['curso_codigo'], 
      'curso_descricao' => $_POST['curso_descricao'], 
      'turno_codigo' => $_POST['turno_codigo'],
      'turno_descricao' => $_POST['turno_descricao'],
      'oferta_de_curso' => $_POST['oferta']
    ));
    $data = array('success' => true, id => $wpdb->insert_id);
    header('Content-Type: application/json');
    echo json_encode($data);
    die;
  }

  function update(){
    global $wpdb;
    $id = (int)$_POST['id'];

    $wpdb->update('wp_uva_lyceum', array(
      'tipo_ingresso_codigo' => $_POST['tipo_ingresso_codigo'],
      'tipo_ingresso_descricao' => $_POST['tipo_ingresso_descricao'],
      'modalidade_codigo' => $_POST['modalidade_codigo'], 
      'modalidade_descicao' => $_POST['modalidade_descicao'], 
      'campus_codigo' => $_POST['campus_codigo'], 
      'campus_descricao' => $_POST['campus_descricao'], 
      'curso_codigo' => $_POST['curso_codigo'], 
      'curso_descricao' => $_POST['curso_descricao'], 
      'turno_codigo' => $_POST['turno_codigo'],
      'turno_descricao' => $_POST['turno_descricao'],
      'oferta_de_curso' => $_POST['oferta']
    ), array('id'=>$id));

    $data = array('success' => true);
    header('Content-Type: application/json');
    echo json_encode($data);
    die;
  }
  
?>
