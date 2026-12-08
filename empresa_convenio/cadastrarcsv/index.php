<?php
// Tela simples de upload (modelo simulador)
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Importar Empresas Conveniadas</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body{font-family:Arial,sans-serif;background:#f6f7f7;margin:0;padding:24px}
    .box{max-width:720px;background:#fff;border:1px solid #ddd;border-radius:8px;padding:20px}
    .row{margin:12px 0}
    label{display:block;font-weight:600;margin-bottom:6px}
    input[type=file], input[type=password]{width:100%;padding:10px}
    button{padding:10px 14px;border:0;border-radius:6px;background:#d63638;color:#fff;font-weight:700;cursor:pointer}
    small{color:#666}
  </style>
</head>
<body>
  <div class="box">
    <h2>Importar Empresas Conveniadas (B2B)</h2>

    <p style="display:none;">
      <small>
        Formato preferencial: <b>XLSX</b> (com coluna <b>EMPRESAS</b> ou, na falta, coluna B).<br>
        Fallback: <b>CSV UTF-8</b> com 1 coluna (nome) OU 2 colunas (QNT;EMPRESAS). Separador “;” ou “,”.
      </small>
    </p>

    <form action="../control/controlCadastrarCsv.php" method="post" enctype="multipart/form-data">
      <div class="row">
        <label>Arquivo (XLSX ou CSV)</label>
        <input type="file" name="arquivo" accept=".xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,.csv,text/csv" required style="padding-left: 0;">
      </div>

      <div class="row">
        <label>Senha</label>
        <input type="password" name="pwd" required style="width: fit-content;">
        <small style="display:none;">Proteção simples (mesma lógica do simulador). Se preferirem trocar por login WP, eu ajusto.</small>
      </div>

      <div class="row">
        <label>
          <input type="checkbox" name="truncate_first" value="1" checked>
          Limpar tabela antes de importar (recomendado)
        </label>
      </div>

      <button type="submit">CARREGAR ARQUIVO</button>
    </form>
  </div>
</body>
</html>
