<?php
/**
 * Universidade IA UVA — campos no plugin ACF
 *
 * Este arquivo grava o grupo de campos no banco do WordPress.
 * Depois disso o grupo aparece em:
 *   WP Admin > ACF > Grupos de campos
 *   (em algumas versões: Campos personalizados > Grupos de campos)
 *
 * A partir daí, um usuário administrador pode abrir o grupo no plugin
 * e alterar rótulos, instruções, opções e a estrutura dos campos.
 *
 * Os valores de conteúdo (textos, imagens, links) são preenchidos
 * na edição da página que usa o modelo "Universidade IA UVA".
 */

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

if ( ! function_exists( 'uia_acf_json_paths' ) ) {
  function uia_acf_json_paths() {
    return array(
      get_stylesheet_directory() . '/acf-json/group_universidade_ia_uva.json',
      get_template_directory() . '/acf-json/group_universidade_ia_uva.json',
      get_stylesheet_directory() . '/acf-export-universidade-ia.json',
      get_template_directory() . '/acf-export-universidade-ia.json',
    );
  }
}

if ( ! function_exists( 'uia_acf_load_group_array' ) ) {
  function uia_acf_load_group_array() {
    foreach ( uia_acf_json_paths() as $path ) {
      if ( ! is_readable( $path ) ) {
        continue;
      }

      $decoded = json_decode( (string) file_get_contents( $path ), true );
      if ( ! is_array( $decoded ) ) {
        continue;
      }

      if ( isset( $decoded['key'] ) ) {
        return $decoded;
      }

      if ( isset( $decoded[0] ) && is_array( $decoded[0] ) && isset( $decoded[0]['key'] ) ) {
        return $decoded[0];
      }
    }

    return null;
  }
}

if ( ! function_exists( 'uia_acf_group_id_in_db' ) ) {
  function uia_acf_group_id_in_db() {
    $posts = get_posts(
      array(
        'post_type'      => 'acf-field-group',
        'name'           => 'group_universidade_ia_uva',
        'posts_per_page' => 1,
        'post_status'    => array( 'publish', 'acf-disabled', 'draft', 'pending', 'private' ),
        'fields'         => 'ids',
      )
    );

    if ( ! empty( $posts ) ) {
      return (int) $posts[0];
    }

    if ( function_exists( 'acf_get_field_group' ) ) {
      $group = acf_get_field_group( 'group_universidade_ia_uva' );
      if ( is_array( $group ) && ! empty( $group['ID'] ) ) {
        return (int) $group['ID'];
      }
    }

    return 0;
  }
}

if ( ! function_exists( 'uia_acf_import_group_to_plugin' ) ) {
  /**
   * Importa o grupo para o plugin ACF apenas se ele ainda não existir no banco.
   * Não sobrescreve edições feitas depois pelo usuário no painel do ACF.
   */
  function uia_acf_import_group_to_plugin() {
    if ( ! function_exists( 'acf_import_field_group' ) ) {
      return;
    }

    if ( uia_acf_group_id_in_db() ) {
      return;
    }

    $group = uia_acf_load_group_array();
    if ( ! is_array( $group ) ) {
      return;
    }

    acf_import_field_group( $group );
  }
}

add_action( 'acf/init', 'uia_acf_import_group_to_plugin', 20 );

if ( ! function_exists( 'uia_acf_ensure_grad_courses_field' ) ) {
  /**
   * O importador não sobrescreve um grupo que já existe no banco.
   * Esta função só acrescenta o seletor de cursos, se ele ainda não estiver no plugin.
   */
  function uia_acf_ensure_grad_courses_field() {
    if ( ! function_exists( 'acf_get_field' ) || ! function_exists( 'acf_update_field' ) || ! function_exists( 'acf_get_fields' ) ) {
      return;
    }

    $groupId = uia_acf_group_id_in_db();
    if ( ! $groupId ) {
      return;
    }

    $existing = acf_get_field( 'field_uia_grad_courses' );
    if ( is_array( $existing ) && ! empty( $existing['ID'] ) ) {
      return;
    }

    $fields = acf_get_fields( $groupId );
    if ( is_array( $fields ) ) {
      foreach ( $fields as $field ) {
        if ( ! empty( $field['name'] ) && $field['name'] === 'uia_grad_courses' ) {
          return;
        }
      }
    }

    $insertAt = 0;
    if ( is_array( $fields ) ) {
      foreach ( $fields as $field ) {
        if ( ! empty( $field['name'] ) && $field['name'] === 'uia_grad_cards' ) {
          $insertAt = isset( $field['menu_order'] ) ? (int) $field['menu_order'] : 0;
          break;
        }
      }

      foreach ( $fields as $field ) {
        if ( isset( $field['menu_order'] ) && (int) $field['menu_order'] >= $insertAt && ! empty( $field['ID'] ) ) {
          $field['menu_order'] = (int) $field['menu_order'] + 1;
          acf_update_field( $field );
        }
      }
    }

    acf_update_field(
      array(
        'key'               => 'field_uia_grad_courses',
        'label'             => 'Cursos da listagem',
        'name'              => 'uia_grad_courses',
        'type'              => 'relationship',
        'instructions'      => 'Selecione os cursos publicados em Cursos. Cada curso vira um card com os dados da listagem. A ordem da seleção é a ordem dos cards. Com mais de 3 cursos no desktop, ou mais de 1 no celular, a área vira um carrossel.',
        'required'          => 0,
        'parent'            => $groupId,
        'menu_order'        => $insertAt,
        'post_type'         => array( 'cursos' ),
        'taxonomy'          => '',
        'filters'           => array( 'search' ),
        'elements'          => '',
        'min'               => 0,
        'max'               => '',
        'return_format'     => 'id',
      )
    );
  }
}

add_action( 'acf/init', 'uia_acf_ensure_grad_courses_field', 30 );

/**
 * Permite sincronizar o JSON do tema em ACF > Ferramentas / Grupos de campos,
 * caso o plugin mostre o aviso de sincronização.
 */
add_filter( 'acf/settings/load_json', function ( $paths ) {
  $paths[] = get_stylesheet_directory() . '/acf-json';
  $paths[] = get_template_directory() . '/acf-json';
  return array_unique( $paths );
} );

/**
 * Evita que o WP Rocket sirva CSS/JS antigos desta página.
 * Sem isso, o menu interno pode marcar Diferenciais enquanto
 * a seção visível é Cursos gratuitos.
 */
add_filter( 'rocket_exclude_css', function ( $excluded ) {
  $excluded[] = '/wp-content/themes/uva-theme/template-part/universidade-ia/css/universidade-ia.css';
  return $excluded;
} );

add_filter( 'rocket_exclude_js', function ( $excluded ) {
  $excluded[] = '/wp-content/themes/uva-theme/template-part/universidade-ia/js/universidade-ia.js';
  return $excluded;
} );

add_filter( 'rocket_delay_js_exclusions', function ( $excluded ) {
  $excluded[] = 'universidade-ia.js';
  return $excluded;
} );

add_filter( 'rocket_exclude_defer_js', function ( $excluded ) {
  $excluded[] = 'universidade-ia.js';
  return $excluded;
} );

add_filter( 'rocket_rucss_safelist', function ( $safelist ) {
  $safelist[] = 'universidade-ia.css';
  $safelist[] = '.uia-(.*)';
  $safelist[] = '#conteudo-universidade-ia';
  return $safelist;
} );
