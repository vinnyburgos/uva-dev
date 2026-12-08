<?php
// Define o cabeçalho com o conjunto de caracteres e controle de origem
header('Content-type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');

// Define o fuso horário do servidor
date_default_timezone_set("America/Sao_Paulo");

include '../persistence/conexao.php';

$flag = 0;
$msg = '';
$csv = $_FILES['csv'] ?? null;

if ($csv && isset($csv['name'])) {
    $ext = pathinfo($csv['name'], PATHINFO_EXTENSION);

    // Verifica se o arquivo é CSV
    if ($ext !== "csv") {
        $flag = 1;
        $msg = "Favor cadastrar um arquivo com extensão CSV";
    }

    // Verifica a senha
    if (!isset($_POST['pwd']) || $_POST['pwd'] !== "Uva*2020#") {
        $flag = 1;
        $msg = "Senha Incorreta!";
    }

    if ($flag === 0) {
        // Nome do arquivo
        $nomecsv = "csvsimulador_" . date("dmY") . "." . $ext;
        $uploaddir = '../base/';
        $uploadfile = $uploaddir . basename($nomecsv);

        // Copia o arquivo para o diretório especificado
        if (move_uploaded_file($csv["tmp_name"], $uploadfile)) {
            chmod($uploadfile, 0777);

            // Limpa os registros existentes
            $sql_delete = 'DELETE FROM descontosimuladorconvenios WHERE id >= 1';
            $wpdb->query($sql_delete);

            // Processa o arquivo CSV
            if (($arquivo = fopen($uploadfile, 'r')) !== false) {
                while (($linha = fgets($arquivo)) !== false) {
                    $dados = explode(';', trim($linha));
                    $limite = count($dados);

                    if ($limite > 27) {
                        $msg = "Arquivo contém mais de 18 colunas, favor revisar";
                        break;
                    }

                    if (!empty($linha)) {
                        $curso = isset($dados[2]) ? utf8_encode($dados[2]) : '';
                        $sql_insert = $wpdb->prepare(
                            "INSERT INTO descontosimuladorconvenios (tipo, tipoOp, curso, modal, campus, turno, agendado, valoragendado, transferencia, valortransferencia, portador, valorportador, enem, valorenem, carta, valorcarta, b2b, valorb2b, idsistema, forma_ingresso, total_parcelas) 
                            VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)",
                            $dados[0] ?? '', $dados[1] ?? '', $curso, $dados[3] ?? '', $dados[4] ?? '', $dados[5] ?? '',
                            $dados[6] ?? '', $dados[7] ?? '', $dados[8] ?? '', $dados[9] ?? '', $dados[10] ?? '',
                            $dados[11] ?? '', $dados[12] ?? '', $dados[13] ?? '', $dados[14] ?? '', $dados[15] ?? '',
                            $dados[16] ?? '', $dados[17] ?? '', $dados[18] ?? '', $dados[22] ?? '', ($dados[20] ?? '') . "#" . ($dados[21] ?? '')
                        );

                        if ($wpdb->query($sql_insert)) {
                            $msg = "Cadastrado na base de dados com sucesso";
                        } else {
                            $msg = "Erro ao cadastrar na base";
                        }
                    }
                }
                fclose($arquivo);
            } else {
                $msg = "Erro ao ler o arquivo";
            }
        } else {
            $msg = "Erro ao gravar o arquivo";
        }
    }
} else {
    $msg = "Erro: Nenhum arquivo foi enviado";
}
?>

<script type="text/javascript">
alert('<?php echo $msg; ?>');
location.href = '../';
</script>