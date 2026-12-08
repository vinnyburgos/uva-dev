<?php
header('Access-Control-Allow-Origin: *');
date_default_timezone_set("America/Sao_Paulo");

include '../persistence/conexao.php';

$flag = false;
$msg = "";

// Verifica se o arquivo foi enviado
if (!isset($_FILES['csv']) || !is_uploaded_file($_FILES['csv']['tmp_name'])) {
    $flag = true;
    $msg = "Arquivo não encontrado. Por favor, envie um arquivo CSV.";
} else {
    $csv = $_FILES['csv'];
    $ext = pathinfo($csv['name'], PATHINFO_EXTENSION);

    // Verifica a extensão do arquivo
    if ($ext !== "csv") {
        $flag = true;
        $msg = "Favor cadastrar um arquivo com extensão CSV.";
    }

    // Verifica a senha
    if ($_POST['pwd'] !== "Uva*2020#") {
        $flag = true;
        $msg = "Senha Incorreta!";
    }
}

if (!$flag) {
    // Pode prosseguir com a gravação
    $nomecsv = "csvsimulador" . date("dmY") . "." . $ext;
    $uploaddir = '/bitnami/wordpress/wp-content/themes/uva-theme/simulador/tradicional/base/';
    $uploadfile = $uploaddir . basename($nomecsv);

    if (move_uploaded_file($csv["tmp_name"], $uploadfile)) {
        chmod($uploadfile, 0777);

        // Deletando linhas existentes na tabela
        $sql_delete = 'DELETE FROM descontosimulador WHERE id >= 1';
        $wpdb->query($sql_delete);

        // Processa o arquivo CSV
        $caminhoArquivo = "../base/" . $nomecsv;
        $arquivo = fopen($caminhoArquivo, 'r');

        while (($linha = fgetcsv($arquivo, 0, ';')) !== false) {
            $dados = array_map('trim', $linha);
            $limite = count($dados);

            // Verifica o limite de colunas
            if ($limite > 28) {
                $msg = "Arquivo contém mais de 18 colunas, favor revisar";
                break;
            } else {
                if (!empty($dados[0])) {
                    $curso = utf8_encode($dados[2] ?? '');
                    $sql_insert = $wpdb->prepare(
                        "INSERT INTO descontosimulador 
                        (tipo, tipoOp, curso, modal, campus, turno, agendado, valoragendado, transferencia, valortransferencia, portador, valorportador, enem, valorenem, carta, valorcarta, b2b, valorb2b, idsistema, forma_ingresso, total_parcelas, link, ri, valorreingresso) 
                        VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)",
                        $dados[0], $dados[1], $curso, $dados[3], $dados[4], $dados[5], $dados[6], $dados[7], $dados[8], $dados[9], $dados[10], $dados[11], $dados[12], $dados[13], $dados[14], $dados[15], $dados[16], $dados[17], $dados[18], $dados[22], $dados[20] . "#" . $dados[21], $dados[23], $dados[24], $dados[25]
                    );

                    if ($wpdb->query($sql_insert)) {
                        $msg = "Cadastrado na base de dados com sucesso";
                    } else {
                        $msg = "Erro ao cadastrar na base";
                    }
                }
            }
        }
        fclose($arquivo);
    } else {
        $msg = "Erro ao gravar o arquivo.";
    }
}
?>

<script type="text/javascript">
alert('<?php echo addslashes($msg); ?>');
location.href = '../';
</script>