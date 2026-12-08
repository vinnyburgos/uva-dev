<?php
  require_once 'init.php';
  global $wpdb;

  $csv = $_FILES['csv'];
  $ext = explode(".", $csv['name']);
  $ext = end($ext);

  if($ext != "csv"){
    echo "Favor cadastrar um arquivo com extensão CSV";
    echo "<br /><br /><a href='lyceum.php'>Voltar</a>";
    die;
  }

  if (!file_exists('csvlyceum')) {
    mkdir('csvlyceum', 0777, true);
}

  $nomecsv = "cargalyceum" . date("YmdHis"). "." . $ext;

  $uploadfile = 'csvlyceum/' . basename($nomecsv);

  if(copy($csv["tmp_name"],$uploadfile)){

    chmod($uploadfile, 0777);

    $wpdb->query('TRUNCATE TABLE wp_uva_lyceum');

    $row = 0;

    if (($handle = fopen($uploadfile, "r")) !== FALSE) {
      while (($data = fgetcsv($handle, 3000, ";")) !== FALSE) {
        if ($row > 0){
          $wpdb->insert('wp_uva_lyceum', array(
            'tipo_ingresso_codigo' => $data[0],
            'tipo_ingresso_descricao' => $data[1],
            'modalidade_codigo' => $data[2], 
            'modalidade_descicao' => $data[3], 
            'campus_codigo' => $data[4], 
            'campus_descricao' => $data[5], 
            'curso_codigo' => $data[6], 
            'curso_descricao' => $data[7], 
            'turno_codigo' => $data[8],
            'turno_descricao' => $data[9],
            'oferta_de_curso' => $data[10]
          ));
        }
        $row++;
      }
      fclose($handle);
    }

    echo $row . " registros importados!";
    echo "<br /><br /><a href='lyceum.php'>Voltar</a>";
    die;
  }
  
?>

