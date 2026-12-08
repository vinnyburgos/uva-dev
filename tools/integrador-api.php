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
      $wpdb->delete('integrador_crm', array( 'id' => $id ) );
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

    $wpdb->insert('integrador_crm', array(
      'tipo' => $_POST['tipo'],
      'label_tipo' => $_POST['label_tipo'],
      'tipo_de_oportunidade' => $_POST['tipo_de_oportunidade'], 
      'curso' => $_POST['curso'], 
      'modalidade' => $_POST['modalidade'], 
      'label_modalidade' => $_POST['label_modalidade'], 
      'campus' => $_POST['campus'], 
      'id_sistema' => $_POST['id_sistema'], 
      'label_campus' => $_POST['label_campus']
    ));
    $data = array('success' => true, id => $wpdb->insert_id);
    header('Content-Type: application/json');
    echo json_encode($data);
    die;
  }

  function update(){
    global $wpdb;
    $id = (int)$_POST['id'];

    $wpdb->update('integrador_crm', array(
      'tipo' => $_POST['tipo'],
      'label_tipo' => $_POST['label_tipo'],
      'tipo_de_oportunidade' => $_POST['tipo_de_oportunidade'], 
      'curso' => $_POST['curso'], 
      'modalidade' => $_POST['modalidade'], 
      'label_modalidade' => $_POST['label_modalidade'], 
      'campus' => $_POST['campus'], 
      'id_sistema' => $_POST['id_sistema'], 
      'label_campus' => $_POST['label_campus']
    ), array('id'=>$id));

    $data = array('success' => true);
    header('Content-Type: application/json');
    echo json_encode($data);
    die;
  }
  
?>
