<?php
// # Informa qual o conjunto de caracteres será usado.
// header('Content-type: application/json; charset="ISO-8859-1"', true);
header('Access-Control-Allow-Origin: *');

//define a hora do servidor
date_default_timezone_set("America/Sao_Paulo");
// $con = mysqli_connect('localhost', 'usulab', '#lab#2018prd', 'db_lab');

include '../persistence/conexao.php';

$flag = 0;
$csv = $_FILES['csv'];
$ext = explode(".", $csv['name']);
$ext = end($ext);

//echo $ext;
//exit();

// SÓ SALVA SE FOR EM csv
if($ext != "csv"){
  $flag = 1;
  $msg = "Favor cadastrar um arquivo com extensão CSV";
}

if($_POST['pwd'] != "Uva*2020#"){
  $flag = 1;
  $msg = "Senha Incorreta!";
}

if($flag == 0){

  // POSSO GRAVAR

  // DEFININDO NOME DO ARQUIVO 
  $nomecsv = "csvsimulador" . date("dmY"). "." . $ext;
  // var_dump($csv);
  // die();

    $uploaddir = '/bitnami/wordpress/wp-content/themes/uva-theme/simulador/tradicional/base/';
    $uploadfile = $uploaddir . basename($nomecsv);

     /*var_dump($csv["tmp_name"]);
     var_dump($csv["name"]);
     die();*/

  if(copy($csv["tmp_name"],$uploadfile)){

    chmod($csv["tmp_name"],$uploadfile, 0777);
    
    // DELETANDO LINHAS EXISTENTES NA TABELA
    $sql_delete = 'delete from descontosimulador where id >= 1';
    //$sql_delete = 'delete from descontosimulador where false';
    
    $wpdb->query($sql_delete);
      
    // SE O ARQUIVO FOI GRAVADO NA PASTA BASE ATUALIZAR TABELA
    $caminhoArquivo = "../base/".$nomecsv;
    $arquivo = fopen($caminhoArquivo, 'r');
      
    while(!feof($arquivo)){

      $linha = fgets($arquivo);
      $dados = explode(';', $linha);
      $limite = count($dados);
	
	  // ESTIPULANDO LIMITE DE LINHAS PARA A TABELA
      if($limite > 27){
        $msg = "Arquivo contém mais de 18 colunas, favor revisar";
      }else{
         
        if(!empty($linha)){
	    
       
          $curso = utf8_encode($dados[2]);
          $sql_insert = "insert into descontosimulador (tipo, tipoOp, curso, modal, campus, turno, agendado, valoragendado, transferencia, valortransferencia, portador, valorportador, enem, valorenem,carta, valorcarta, b2b, valorb2b, idsistema, forma_ingresso, total_parcelas) VALUES
          ('".$dados[0]."','".$dados[1]."','".$curso."','".$dados[3]."','".$dados[4]."','".$dados[5]."','".$dados[6]."','".$dados[7]."','".$dados[8]."','".$dados[9]."','".$dados[10]."','".$dados[11]."','".$dados[12]."','".$dados[13]."','".$dados[14]."','".$dados[15]."','".$dados[16]."','".$dados[17]."','".$dados[18]."','".$dados[22]."','".$dados[20]."#".$dados[21]."')";
            
	  //echo $sql_insert;	    
	  //die();
	    
        }
        //var_dump($sql_insert);
        if($result_insert = $wpdb->query($sql_insert)){
          $msg = "Cadastrado na base de dados com sucesso";
        }else{
          $msg = "Erro ao cadastrar na base";
            
        }
      }

    }
    fclose($arquivo);
    
  }else{
    //var_dump(copy($csv["tmp_name"],$uploadfile));
    $msg = "Erro ao gravar";
  }
}
?>

<script type="text/javascript">
alert('<?php echo $msg?>');
location.href = '../';
</script> 
