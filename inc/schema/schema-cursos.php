<?php
/**
 * Schema para páginas do CPT "cursos"
 * - Gera Course + CourseInstance (por modalidade) com Offer (BRL),
 * - Usa ACF: campos de modalidade e o texto_de_apoio_inscricoes_abertas para extrair preço.
 */

namespace DigLab\SchemaCursos;

if (!defined('ABSPATH')) exit;

// Helpers
if (!function_exists(__NAMESPACE__.'\extract_price_from_text')) {
  function extract_price_from_text($html_or_text) {
    $txt = wp_strip_all_tags($html_or_text);
    if (preg_match('/R\$\s*([\d\.\,]+)/u', $txt, $m)) {
      $num = str_replace(['.', ','], ['', '.'], $m[1]);
      return is_numeric($num) ? $num : null;
    }
    return null;
  }
}

if (!function_exists(__NAMESPACE__.'\duration_to_iso8601')) {
  function duration_to_iso8601($txt) {
    $t = mb_strtolower(trim(wp_strip_all_tags($txt)), 'UTF-8');
    if (preg_match('/(\d+)\s*anos?/', $t, $m)) return 'P'.intval($m[1]).'Y';
    if (preg_match('/(\d+)\s*semestres?/', $t, $m)) {
      $s = intval($m[1]); return ($s % 2 === 0) ? 'P'.($s/2).'Y' : 'P'.($s*6).'M';
    }
    if (preg_match('/(\d+)\s*mes(es)?/', $t, $m)) return 'P'.intval($m[1]).'M';
    return null;
  }
}

namespace DigLab\SchemaCursos;

if (!function_exists(__NAMESPACE__.'\get_best_values_map')) {
  function get_best_values_map(): array {
    // 1) tenta REST (mesmo domínio)
    $url = home_url('/wp-json/uva/v1/best-values');
    $t0  = microtime(true);
    $res = wp_remote_get($url, ['timeout' => 8, 'redirection' => 3]);
    $dt  = round((microtime(true) - $t0) * 1000);

    if (!is_wp_error($res) && wp_remote_retrieve_response_code($res) === 200) {
      $body = wp_remote_retrieve_body($res);
      $data = json_decode($body, true);

      // Aceita três formatos:
      // A) {"data":[{"id":210043,"menor_valor":149},...], "_meta": {...}}
      // B) [{"id":210043,"menor_valor":149}, ...]   (array puro)
      // C) {"210043":149, "210001":134, ...}        (mapa plano)
      $map = [];

      if (is_array($data)) {
        if (isset($data['data']) && is_array($data['data'])) {
          foreach ($data['data'] as $r) {
            if (isset($r['id'], $r['menor_valor'])) {
              $map[(int)$r['id']] = (float)$r['menor_valor'];
            }
          }
        } elseif (isset($data[0]) && is_array($data[0]) && isset($data[0]['id'])) {
          foreach ($data as $r) {
            if (isset($r['id'], $r['menor_valor'])) {
              $map[(int)$r['id']] = (float)$r['menor_valor'];
            }
          }
        } else {
          // mapa plano?
          $allScalar = true;
          foreach ($data as $k => $v) {
            if (!is_scalar($v)) { $allScalar = false; break; }
          }
          if ($allScalar) {
            foreach ($data as $k => $v) {
              $map[(int)$k] = (float)$v;
            }
          }
        }
      }

      if ($map) {
        error_log('[schema-cursos] REST OK ('.$dt.'ms), itens: '.count($map));
        return $map;
      }

      error_log('[schema-cursos] REST JSON inesperado ('.$dt.'ms). Trecho: '.substr($body,0,200));
    } else {
      $err = is_wp_error($res) ? $res->get_error_message() : ('HTTP '.wp_remote_retrieve_response_code($res));
      error_log('[schema-cursos] REST FAIL: '.$err.' em '.$url);
    }

    // 2) fallback: lê direto do banco (mesma query do endpoint)
    global $wpdb;
    $sql = "
      SELECT idsistema,
             MIN(LEAST(
               NULLIF(CAST(REPLACE(SUBSTRING_INDEX(valoragendado,      '-', -1), ' ', '') AS UNSIGNED), 0),
               NULLIF(CAST(REPLACE(SUBSTRING_INDEX(valortransferencia, '-', -1), ' ', '') AS UNSIGNED), 0),
               NULLIF(CAST(REPLACE(SUBSTRING_INDEX(valorportador,      '-', -1), ' ', '') AS UNSIGNED), 0),
               NULLIF(CAST(REPLACE(SUBSTRING_INDEX(valorenem,         '-', -1), ' ', '') AS UNSIGNED), 0)
             )) AS menor_valor
      FROM descontosimulador
      WHERE LOWER(modal) IN ('presencial','mix','virtual')
      GROUP BY idsistema
    ";
    $rows = $wpdb->get_results($sql, ARRAY_A);
    $map  = [];
    foreach ($rows ?: [] as $r) {
      if ($r['menor_valor'] !== null) {
        $map[(int)$r['idsistema']] = (float)$r['menor_valor'];
      }
    }
    error_log('[schema-cursos] Fallback DB, itens: '.count($map));
    return $map;
  }
}

add_action('wp_head', __NAMESPACE__.'\print_course_schema', 99);
function print_course_schema() {
  if (!is_singular('cursos') || is_admin() || wp_doing_ajax()) return;

  $post_id = get_the_ID();

  // provider / base do Course (mantive seu código)
  $org = [
    '@type' => 'CollegeOrUniversity',
    'name'  => (strpos(home_url(), 'unijorge') !== false) ? 'Unijorge' : 'Universidade Veiga de Almeida',
    'url'   => home_url('/'),
  ];

  $curso = [
    '@context' => 'https://schema.org',
    '@type'    => 'Course',
    '@id'      => get_permalink($post_id) . '#course',
    'name'     => get_the_title($post_id),
    'url'      => get_permalink($post_id),
    'description' => wp_strip_all_tags(get_the_excerpt($post_id) ?: ''),
    'provider' => $org,
  ];

  // === coleta DURAÇÃO (mantive igual) ===
  $duracoes = [];
  foreach (['campos_modalidade_presencial','campos_modalidade_semipresencial','campos_modalidade_ead'] as $group) {
    $g = get_field($group, $post_id);
    if (!empty($g['duracao'])) $duracoes[] = $g['duracao'];
  }
  if ($duracoes) {
    $dur_txt = $duracoes[0];
    if ($iso = duration_to_iso8601($dur_txt)) $curso['timeRequired'] = $iso;
    $curso['additionalProperty'][] = ['@type'=>'PropertyValue','name'=>'Duração','value'=>$dur_txt];
  }

  // === COLETA OS 3 GRUPOS ANTES DO LOOP ===
  $g_pres = get_field('campos_modalidade_presencial', $post_id) ?: [];
  $g_sp   = get_field('campos_modalidade_semipresencial', $post_id) ?: [];
  $g_ead  = get_field('campos_modalidade_ead', $post_id) ?: [];

  // junte os possíveis IDs (filtra vazios)
  $all_ids = array_filter([
    $g_pres['id_curso_presencial'] ?? null,
    $g_sp['id_curso_semipresencial'] ?? null,
    $g_ead['id_curso_ead'] ?? null,
  ]);

  // === busca o JSON UMA ÚNICA VEZ (se houver ids) ===
  $precos = [];
  if ($all_ids) {
    $map = get_best_values_map();  // <- robusto e com logs
    foreach ($all_ids as $id) {
      $iid = (int)$id;
      if (isset($map[$iid])) {
        $precos[(string)$iid] = $map[$iid];
      }
    }
  }

  // calcula menor preço entre os ids encontrados (ou null)
  $menorPreco = null;
  if (!empty($precos)) {
    $menorPreco = min($precos);
  }
  // debug rápido (ver no debug.log ou error log)
  error_log('[schema-cursos] ids: ' . implode(',', $all_ids));
  error_log('[schema-cursos] precos obtidos: ' . json_encode($precos));
  error_log('[schema-cursos] menorPreco: ' . var_export($menorPreco, true));

  // === monta as CourseInstances (usa seu map original) ===
  $map = [
    'presencial'     => ['acf'=>'campos_modalidade_presencial',     'mode'=>'onsite'],
    'semipresencial' => ['acf'=>'campos_modalidade_semipresencial', 'mode'=>'hybrid'],
    'ead'            => ['acf'=>'campos_modalidade_ead',            'mode'=>'online'],
  ];

  $instances = [];
  foreach ($map as $slug => $def) {
    $g = get_field($def['acf'], $post_id);
    if (!$g) continue;
    if (isset($g['inscricoes_abertas']) && !$g['inscricoes_abertas']) continue;

    $texto = $g['texto_de_apoio_inscricoes_abertas'] ?? '';

    // Determina ID desta modalidade específica (se existir)
    $mod_id = '';
    if ($slug === 'presencial') $mod_id = $g_pres['id_curso_presencial'] ?? '';
    if ($slug === 'semipresencial') $mod_id = $g_sp['id_curso_semipresencial'] ?? '';
    if ($slug === 'ead') $mod_id = $g_ead['id_curso_ead'] ?? '';

    // Decide preço a ser usado no Offer:
    // -> aqui eu uso o MENOR entre os 3 (como você pediu). Se preferir o preço específico da modalidade,
    //    substitua por: $offer_price = $precos[(string)$mod_id] ?? null;
    $offer_price = $precos[(string)$mod_id] ?? null;
    error_log('[schema-cursos] mod='.$slug.' mod_id='.$mod_id.' priceFromMap='.var_export($offer_price,true));
    // Fallback: se não encontrou no JSON, tenta extrair do texto de apoio
    /*
    if ($offer_price === null) {
      $ext = extract_price_from_text($texto);
      if ($ext) $offer_price = $ext;
    }
    */
    $offer = [
      '@type'         => 'Offer',
      'priceCurrency' => 'BRL',
      'availability'  => 'https://schema.org/InStock',
      'url'           => get_permalink($post_id) . '#inscricao-' . $slug,
      'description'   => wp_strip_all_tags($texto),
    ];
    if ($offer_price !== null) {
      // padroniza para string com ponto decimal (JSON-LD aceita string ou number)
      $offer['price'] = number_format((float)$offer_price, 2, '.', '');
    }

    $instances[] = [
      '@type'      => 'CourseInstance',
      'name'       => get_the_title($post_id) . ' — ' . ucfirst($slug),
      'courseMode' => $def['mode'],
      'offers'     => $offer,
    ];
  }

  if ($instances) $curso['hasCourseInstance'] = $instances;

  echo '<script type="application/ld+json">' .
       wp_json_encode($curso, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) .
       '</script>';
}