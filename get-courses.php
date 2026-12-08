<?php
// Descobre a versão do MySQL para ajustar a estratégia:
$mysqlVersion = $wpdb->get_var("SELECT VERSION()");
$isMySQL8 = version_compare($mysqlVersion, '8.0.0', '>=');

// Escolhe a collation: no 8.0 use a AI (accent-insensitive) moderna.
$collation = $isMySQL8 ? 'utf8mb4_0900_ai_ci' : 'utf8_general_ci';

// Monta a expressão de ordenação:
// - No MySQL 8: tira pontuação inicial com REGEXP_REPLACE, TRIM e ignora acento/caixa.
// - No MySQL < 8: faz TRIM + UPPER e usa collation compatível.
if ($isMySQL8) {
  $orderExpr = "
    REGEXP_REPLACE(TRIM(courses_name), '^[^[:alnum:]]+', '') COLLATE $collation ASC,
    UPPER(courses_name) COLLATE $collation ASC
  ";
} else {
  $orderExpr = "
    UPPER(TRIM(courses_name)) COLLATE $collation ASC
  ";
}

// ... seus parâmetros $_GET aqui ...

if ($typeCourseCode) {
  $statement = $wpdb->prepare("
    SELECT DISTINCT(courses_code),
           UPPER(courses_name) AS courses_name,
           crm_data_programType,
           crm_data_code,
           crm_data_modal
    FROM `integrador_all`
    WHERE types_code = %s
      AND mod_code   = %s
      AND campi_code = %s
    ORDER BY $orderExpr
  ", array($typeCourseCode, $modalityCode, $campiCode));
} else {
  $statement = $wpdb->prepare("
    SELECT DISTINCT(courses_code),
           UPPER(courses_name) AS courses_name,
           crm_data_programType,
           crm_data_code,
           crm_data_modal
    FROM `integrador_all`
    WHERE entry_code = %s
      AND mod_code   = %s
      AND campi_code = %s
      $comp
    ORDER BY $orderExpr
  ", array($entryCode, $modalityCode, $campiCode));
}
?>