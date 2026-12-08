<?php
/**
 * Conteúdo editável no WordPress pelo Advanced Custom Fields.
 * O functions.php do tema precisa carregar este arquivo para os campos
 * aparecerem no admin (a marcação só é impressa na página):
 *
 * require_once get_theme_file_path('template-pos-graduacao-e-mba.php');
 *
 * Imagens originais, usadas quando o campo de imagem fica vazio
 * (em /dist/images/):
 * area-direito.jpg, area-educacao.jpg, area-gestao-ti.jpg, area-saude.jpg,
 * area-engenharias.jpg, area-medicina.jpg, area-odontologia.jpg,
 * area-psicologia.jpg, area-medicina-veterinaria.jpg
 */

if (!defined('ABSPATH')) {
  exit;
}

if (!function_exists('uva_pos_mba_defaults')) {
  function uva_pos_mba_defaults($path_to_images) {
    return array(
      'pos_voltar_texto' => 'Voltar',
      'pos_voltar_url' => '',
      'pos_titulo' => 'PÓS-GRADUAÇÃO E MBA',
      'pos_introducao' => 'Escolher fazer sua Pós-Graduação ou MBA na UVA é escolher investir em você e dar o próximo passo que sua carreira precisa, aprendendo com professores extremamente qualificados e desenvolvendo habilidades e competências alinhadas pelo mercado de trabalho, através do verdadeiro ensino de qualidade, em uma das melhores universidades particulares do país, segundo o MEC.',
      'pos_diferenca_titulo' => 'Qual a diferença entre Pós e MBA?',
      'pos_diferenca_texto' => "A Pós é voltada para formar especialistas em áreas específicas de seu setor de formação e são muito valorizadas no mercado, pois agregam as habilidades necessárias para que o profissional exerça cargos e posições estratégicas nas empresas e instituições.\n\nJá o MBA (Master in Business Administration) é voltado para a área de Negócios, onde vai atuar na especialização de profissionais graduados em Administração, Marketing, Recursos Humanos, entre outros, mas pode ser incorporado à gestão de qualquer área de atuação, além de auxiliar no desenvolvimento das soft skills.",
      'pos_motivos_titulo' => 'Por que a Pós on-line da UVA?',
      'pos_motivos' => array(
        array(
          'titulo' => 'Conteúdo 100% on-line',
          'texto' => 'Atualize seus conhecimentos com total comodidade e flexibilidade, sem abrir mão da qualidade acadêmica.',
        ),
        array(
          'titulo' => '+ de 11 mil alunos',
          'texto' => 'Escolheram fazer a Pós-Graduação 100% on-line na UVA com os melhores cursos do mercado de trabalho.',
        ),
      ),
      'pos_portfolio_titulo' => 'Portfólio com mais de 50 cursos',
      'pos_portfolio_texto' => 'Os cursos de Pós-Graduação e MBA on-line da UVA são divididos entre as áreas de Educação, Saúde, TI, Direito, Gestão e Negócios, fornecendo um amplo leque de possibilidades dentro de sua área de atuação, seja qual for seu objetivo profissional, tal como se tornar referência no mercado ou desenvolver seus conhecimentos gerenciais.',
      'pos_areas_1' => array(
        array(
          'titulo' => 'Direito',
          'link' => '#informacoes',
          'imagem_url' => $path_to_images . 'area-direito.jpg',
          'imagem_alt' => 'Profissionais da área de Direito',
        ),
        array(
          'titulo' => 'Educação',
          'link' => '#informacoes',
          'imagem_url' => $path_to_images . 'area-educacao.jpg',
          'imagem_alt' => 'Professora em sala de aula',
        ),
        array(
          'titulo' => 'Gestão e TI',
          'link' => '#informacoes',
          'imagem_url' => $path_to_images . 'area-gestao-ti.jpg',
          'imagem_alt' => 'Equipe de gestão e tecnologia',
        ),
        array(
          'titulo' => 'Saúde',
          'link' => '#informacoes',
          'imagem_url' => $path_to_images . 'area-saude.jpg',
          'imagem_alt' => 'Profissional da área da saúde',
        ),
      ),
      'pos_areas_2' => array(
        array(
          'titulo' => 'Engenharias',
          'link' => '#informacoes',
          'imagem_url' => $path_to_images . 'area-engenharias.jpg',
          'imagem_alt' => 'Profissionais de engenharia',
        ),
        array(
          'titulo' => 'Medicina',
          'link' => '#informacoes',
          'imagem_url' => $path_to_images . 'area-medicina.jpg',
          'imagem_alt' => 'Médica em atendimento',
        ),
        array(
          'titulo' => 'Odontologia',
          'link' => '#informacoes',
          'imagem_url' => $path_to_images . 'area-odontologia.jpg',
          'imagem_alt' => 'Atendimento de odontologia',
        ),
        array(
          'titulo' => 'Psicologia',
          'link' => '#informacoes',
          'imagem_url' => $path_to_images . 'area-psicologia.jpg',
          'imagem_alt' => 'Sessão de psicologia',
        ),
        array(
          'titulo' => 'Medicina Veterinária',
          'link' => '#informacoes',
          'imagem_url' => $path_to_images . 'area-medicina-veterinaria.jpg',
          'imagem_alt' => 'Atendimento de medicina veterinária',
        ),
      ),
      'pos_passos' => array(
        array(
          'rotulo' => 'PASSO 1',
          'titulo' => 'Dados Pessoais',
          'texto' => 'Preencha suas informações básicas e selecione a área de interesse.',
          'icone_url' => 'data:image/png;base64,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',
        ),
        array(
          'rotulo' => 'PASSO 2',
          'titulo' => 'Endereço',
          'texto' => 'Informe o CEP, rua, número, complemento, bairro, cidade e estado.',
          'icone_url' => 'data:image/png;base64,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',
        ),
        array(
          'rotulo' => 'PASSO 3',
          'titulo' => 'Plano de pagamento',
          'texto' => 'Escolha a melhor opção para o seu perfil, com parcelas mensais fixas.',
          'icone_url' => 'data:image/png;base64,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',
        ),
        array(
          'rotulo' => 'PASSO 4',
          'titulo' => 'Aceite de Contrato',
          'texto' => 'Confirme a leitura e aceite o contrato, que contém os detalhes e condições do curso, antes de finalizar a compra.',
          'icone_url' => 'data:image/png;base64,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',
        ),
        array(
          'rotulo' => 'PASSO 5',
          'titulo' => 'Forma de Pagamento',
          'texto' => 'Selecione entre Pix ou cartão de crédito para realizar o pagamento da primeira mensalidade.',
          'icone_url' => 'data:image/png;base64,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',
        ),
      ),
      'pos_rodape_texto' => 'Saiba como garantir sua vaga:',
      'pos_botao_texto' => 'Conheça todos os cursos on-line de Pós e MBA',
      'pos_botao_link' => '#portfolio',
    );
  }

  function uva_pos_mba_register_fields() {
    static $done = false;
    if ($done || !function_exists('acf_add_local_field_group')) {
      return;
    }
    $done = true;

    $link = array(
      'type' => 'text',
      'placeholder' => 'https://',
      'instructions' => 'Endereço da página do curso.',
    );

    acf_add_local_field_group(array(
      'key' => 'group_uva_pos_mba',
      'title' => 'Pós-Graduação e MBA',
      'fields' => array(
        array(
          'key' => 'field_uva_pos_intro_msg',
          'label' => 'Como editar',
          'name' => '',
          'type' => 'message',
          'message' => 'Estes campos são o conteúdo da página. Salve para publicar. Imagem vazia mantém a arte original daquela posição.',
          'new_lines' => 'wpautop',
          'esc_html' => 1,
        ),
        array(
          'key' => 'field_uva_pos_tab_intro',
          'label' => 'Introdução',
          'name' => '',
          'type' => 'tab',
          'placement' => 'top',
        ),
        array(
          'key' => 'field_uva_pos_voltar_texto',
          'label' => 'Texto do link Voltar',
          'name' => 'pos_voltar_texto',
          'type' => 'text',
          'default_value' => 'Voltar',
        ),
        array(
          'key' => 'field_uva_pos_voltar_url',
          'label' => 'Link Voltar',
          'name' => 'pos_voltar_url',
          'type' => 'text',
          'instructions' => 'Vazio volta para a página anterior do navegador.',
          'placeholder' => 'https://',
        ),
        array(
          'key' => 'field_uva_pos_titulo',
          'label' => 'Título',
          'name' => 'pos_titulo',
          'type' => 'text',
          'default_value' => 'PÓS-GRADUAÇÃO E MBA',
        ),
        array(
          'key' => 'field_uva_pos_introducao',
          'label' => 'Introdução',
          'name' => 'pos_introducao',
          'type' => 'textarea',
          'rows' => 5,
          'new_lines' => 'wpautop',
        ),
        array(
          'key' => 'field_uva_pos_diferenca_titulo',
          'label' => 'Título — diferença entre Pós e MBA',
          'name' => 'pos_diferenca_titulo',
          'type' => 'text',
          'default_value' => 'Qual a diferença entre Pós e MBA?',
        ),
        array(
          'key' => 'field_uva_pos_diferenca_texto',
          'label' => 'Texto — diferença entre Pós e MBA',
          'name' => 'pos_diferenca_texto',
          'type' => 'textarea',
          'rows' => 8,
          'new_lines' => 'wpautop',
          'instructions' => 'Separe os parágrafos com uma linha em branco.',
        ),
        array(
          'key' => 'field_uva_pos_motivos_titulo',
          'label' => 'Título — por que a Pós on-line',
          'name' => 'pos_motivos_titulo',
          'type' => 'text',
          'default_value' => 'Por que a Pós on-line da UVA?',
        ),
        array(
          'key' => 'field_uva_pos_motivos',
          'label' => 'Motivos',
          'name' => 'pos_motivos',
          'type' => 'repeater',
          'layout' => 'block',
          'button_label' => 'Adicionar motivo',
          'collapsed' => 'field_uva_pos_motivo_titulo',
          'sub_fields' => array(
            array(
              'key' => 'field_uva_pos_motivo_titulo',
              'label' => 'Título',
              'name' => 'titulo',
              'type' => 'text',
            ),
            array(
              'key' => 'field_uva_pos_motivo_texto',
              'label' => 'Texto',
              'name' => 'texto',
              'type' => 'textarea',
              'rows' => 3,
              'new_lines' => 'br',
            ),
          ),
        ),
        array(
          'key' => 'field_uva_pos_tab_portfolio',
          'label' => 'Portfólio',
          'name' => '',
          'type' => 'tab',
          'placement' => 'top',
        ),
        array(
          'key' => 'field_uva_pos_portfolio_titulo',
          'label' => 'Título',
          'name' => 'pos_portfolio_titulo',
          'type' => 'text',
          'default_value' => 'Portfólio com mais de 50 cursos',
        ),
        array(
          'key' => 'field_uva_pos_portfolio_texto',
          'label' => 'Texto',
          'name' => 'pos_portfolio_texto',
          'type' => 'textarea',
          'rows' => 5,
          'new_lines' => 'wpautop',
        ),
        array(
          'key' => 'field_uva_pos_acc_areas_1',
          'label' => 'Slider de cima',
          'name' => '',
          'type' => 'accordion',
          'open' => 1,
          'multi_expand' => 1,
          'endpoint' => 0,
        ),
        array(
          'key' => 'field_uva_pos_areas_1',
          'label' => 'Cursos',
          'name' => 'pos_areas_1',
          'type' => 'repeater',
          'layout' => 'block',
          'button_label' => 'Adicionar curso',
          'instructions' => 'Cards do slider de cima. Cada item leva imagem, nome do curso e link da página. A faixa mostra 4 cards por vez.',
          'sub_fields' => array(
            array(
              'key' => 'field_uva_pos_area1_imagem',
              'label' => 'Imagem',
              'name' => 'imagem',
              'type' => 'image',
              'return_format' => 'array',
              'preview_size' => 'medium',
              'library' => 'all',
              'mime_types' => 'jpg, jpeg, png, webp',
            ),
            array(
              'key' => 'field_uva_pos_area1_titulo',
              'label' => 'Nome do curso',
              'name' => 'titulo',
              'type' => 'text',
            ),
            array_merge($link, array(
              'key' => 'field_uva_pos_area1_link',
              'label' => 'Link da página do curso',
              'name' => 'link',
            )),
          ),
        ),
        array(
          'key' => 'field_uva_pos_acc_areas_2',
          'label' => 'Slider de baixo',
          'name' => '',
          'type' => 'accordion',
          'open' => 1,
          'multi_expand' => 1,
          'endpoint' => 0,
        ),
        array(
          'key' => 'field_uva_pos_areas_2',
          'label' => 'Cursos',
          'name' => 'pos_areas_2',
          'type' => 'repeater',
          'layout' => 'block',
          'button_label' => 'Adicionar curso',
          'instructions' => 'Cards do slider de baixo. Cada item leva imagem, nome do curso e link da página. A faixa mostra 5 cards por vez.',
          'sub_fields' => array(
            array(
              'key' => 'field_uva_pos_area2_imagem',
              'label' => 'Imagem',
              'name' => 'imagem',
              'type' => 'image',
              'return_format' => 'array',
              'preview_size' => 'medium',
              'library' => 'all',
              'mime_types' => 'jpg, jpeg, png, webp',
            ),
            array(
              'key' => 'field_uva_pos_area2_titulo',
              'label' => 'Nome do curso',
              'name' => 'titulo',
              'type' => 'text',
            ),
            array_merge($link, array(
              'key' => 'field_uva_pos_area2_link',
              'label' => 'Link da página do curso',
              'name' => 'link',
            )),
          ),
        ),
        array(
          'key' => 'field_uva_pos_acc_areas_end',
          'label' => '',
          'name' => '',
          'type' => 'accordion',
          'endpoint' => 1,
        ),
        array(
          'key' => 'field_uva_pos_tab_passos',
          'label' => 'Passos da inscrição',
          'name' => '',
          'type' => 'tab',
          'placement' => 'top',
        ),
        array(
          'key' => 'field_uva_pos_passos',
          'label' => 'Passos',
          'name' => 'pos_passos',
          'type' => 'repeater',
          'layout' => 'block',
          'button_label' => 'Adicionar passo',
          'collapsed' => 'field_uva_pos_passo_titulo',
          'instructions' => 'Sem ícone, o passo mantém o ícone original daquela posição.',
          'sub_fields' => array(
            array(
              'key' => 'field_uva_pos_passo_rotulo',
              'label' => 'Rótulo',
              'name' => 'rotulo',
              'type' => 'text',
              'placeholder' => 'PASSO 1',
            ),
            array(
              'key' => 'field_uva_pos_passo_icone',
              'label' => 'Ícone',
              'name' => 'icone',
              'type' => 'image',
              'return_format' => 'array',
              'preview_size' => 'thumbnail',
              'library' => 'all',
              'mime_types' => 'jpg, jpeg, png, webp, svg',
            ),
            array(
              'key' => 'field_uva_pos_passo_titulo',
              'label' => 'Título',
              'name' => 'titulo',
              'type' => 'text',
            ),
            array(
              'key' => 'field_uva_pos_passo_texto',
              'label' => 'Texto',
              'name' => 'texto',
              'type' => 'textarea',
              'rows' => 3,
              'new_lines' => 'br',
            ),
          ),
        ),
        array(
          'key' => 'field_uva_pos_rodape_texto',
          'label' => 'Texto acima do botão',
          'name' => 'pos_rodape_texto',
          'type' => 'text',
          'default_value' => 'Saiba como garantir sua vaga:',
        ),
        array(
          'key' => 'field_uva_pos_botao_texto',
          'label' => 'Texto do botão',
          'name' => 'pos_botao_texto',
          'type' => 'text',
          'default_value' => 'Conheça todos os cursos on-line de Pós e MBA',
        ),
        array(
          'key' => 'field_uva_pos_botao_link',
          'label' => 'Link do botão',
          'name' => 'pos_botao_link',
          'type' => 'text',
          'default_value' => '#portfolio',
          'placeholder' => '#portfolio',
          'instructions' => 'URL completa ou âncora. Exemplo: #portfolio',
        ),
      ),
      'location' => array(
        array(
          array(
            'param' => 'page_template',
            'operator' => '==',
            'value' => 'template-pos-graduacao-e-mba.php',
          ),
        ),
      ),
      'menu_order' => 0,
      'position' => 'acf_after_title',
      'style' => 'default',
      'label_placement' => 'top',
      'instruction_placement' => 'label',
      'active' => true,
      'description' => 'Conteúdo da página de Pós-Graduação e MBA.',
    ));
  }

  function uva_pos_mba_match_page_template($match, $rule, $screen) {
    $value = isset($rule['value']) ? basename((string) $rule['value']) : '';
    if ($value !== 'template-pos-graduacao-e-mba.php' || !isset($rule['operator']) || $rule['operator'] !== '==') {
      return $match;
    }
    $post_id = isset($screen['post_id']) ? (int) $screen['post_id'] : 0;
    if (!$post_id) {
      return false;
    }
    if ((string) get_post_field('post_name', $post_id) === 'pos-graduacao-e-mba') {
      return true;
    }
    return basename((string) get_page_template_slug($post_id)) === 'template-pos-graduacao-e-mba.php';
  }

  function uva_pos_mba_targets_post($post_id) {
    $post = get_post($post_id);
    if (!$post || $post->post_type !== 'page') {
      return false;
    }
    if ($post->post_name === 'pos-graduacao-e-mba') {
      return true;
    }
    $template = get_page_template_slug($post_id);
    return $template && basename($template) === 'template-pos-graduacao-e-mba.php';
  }

  function uva_pos_mba_seed_rows($rows, $keys) {
    $clean = array();
    foreach ($rows as $row) {
      $item = array();
      foreach ($keys as $key) {
        if (array_key_exists($key, $row)) {
          $item[$key] = $row[$key];
        }
      }
      $clean[] = $item;
    }
    return $clean;
  }

  function uva_pos_mba_import_theme_image($filename, $alt) {
    $filename = basename((string) $filename);
    if ($filename === '') {
      return 0;
    }

    $existing = get_posts(array(
      'post_type' => 'attachment',
      'post_status' => 'inherit',
      'posts_per_page' => 1,
      'fields' => 'ids',
      'meta_key' => '_uva_pos_mba_source',
      'meta_value' => $filename,
    ));
    if (!empty($existing[0])) {
      return (int) $existing[0];
    }

    $path = get_theme_file_path('dist/images/' . $filename);
    if (!$path || !is_readable($path)) {
      return 0;
    }

    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';

    $tmp = wp_tempnam($filename);
    if (!$tmp || !copy($path, $tmp)) {
      return 0;
    }

    $attachment_id = media_handle_sideload(array(
      'name' => $filename,
      'tmp_name' => $tmp,
    ), 0, $alt);

    if (is_wp_error($attachment_id)) {
      @unlink($tmp);
      return 0;
    }

    update_post_meta($attachment_id, '_uva_pos_mba_source', $filename);
    if ($alt !== '') {
      update_post_meta($attachment_id, '_wp_attachment_image_alt', $alt);
    }

    return (int) $attachment_id;
  }

  function uva_pos_mba_area_rows_with_images($rows) {
    $ready = array();
    foreach ($rows as $row) {
      $item = array(
        'titulo' => isset($row['titulo']) ? $row['titulo'] : '',
        'link' => isset($row['link']) ? $row['link'] : '',
      );
      if (!empty($row['imagem'])) {
        $item['imagem'] = is_array($row['imagem']) && !empty($row['imagem']['ID']) ? (int) $row['imagem']['ID'] : $row['imagem'];
      } elseif (!empty($row['imagem_url'])) {
        $image_id = uva_pos_mba_import_theme_image(basename($row['imagem_url']), isset($row['imagem_alt']) ? $row['imagem_alt'] : $item['titulo']);
        if ($image_id) {
          $item['imagem'] = $image_id;
        }
      }
      $ready[] = $item;
    }
    return $ready;
  }

  function uva_pos_mba_attach_area_images($post_id) {
    if (get_post_meta($post_id, '_uva_pos_mba_images_ready', true)) {
      return;
    }

    $defaults = uva_pos_mba_defaults(get_template_directory_uri() . '/dist/images/');
    $catalog = array();
    foreach (array('pos_areas_1', 'pos_areas_2') as $field_name) {
      foreach ($defaults[$field_name] as $item) {
        $catalog[$item['titulo']] = $item;
      }
    }

    $pending = false;
    foreach (array('pos_areas_1', 'pos_areas_2') as $field_name) {
      $rows = get_field($field_name, $post_id);
      if (!is_array($rows) || !$rows) {
        $rows = $defaults[$field_name];
      }

      $changed = false;
      foreach ($rows as $index => $row) {
        if (!empty($row['imagem'])) {
          continue;
        }
        $title = isset($row['titulo']) ? $row['titulo'] : '';
        $source = isset($catalog[$title]) ? $catalog[$title] : (isset($defaults[$field_name][$index]) ? $defaults[$field_name][$index] : null);
        if (!$source || empty($source['imagem_url'])) {
          continue;
        }
        $image_id = uva_pos_mba_import_theme_image(basename($source['imagem_url']), isset($source['imagem_alt']) ? $source['imagem_alt'] : $title);
        if (!$image_id) {
          $pending = true;
          continue;
        }
        $rows[$index]['imagem'] = $image_id;
        $changed = true;
      }

      if ($changed || !metadata_exists('post', $post_id, $field_name)) {
        update_field($field_name, uva_pos_mba_area_rows_with_images($rows), $post_id);
      }
    }

    if (!$pending) {
      update_post_meta($post_id, '_uva_pos_mba_images_ready', '1');
    }
  }

  function uva_pos_mba_maybe_seed() {
    if (empty($_GET['post']) || !function_exists('update_field')) {
      return;
    }
    $post_param = wp_unslash($_GET['post']);
    if (!is_scalar($post_param)) {
      return;
    }
    $post_id = absint($post_param);
    if (!$post_id || !current_user_can('edit_post', $post_id)) {
      return;
    }
    if (get_post_meta($post_id, '_uva_pos_mba_seeded', true)) {
      return;
    }
    if (!uva_pos_mba_targets_post($post_id)) {
      return;
    }
    if (!get_post_meta($post_id, '_uva_pos_mba_seeded', true)) {
      uva_pos_mba_seed($post_id);
    }
    uva_pos_mba_attach_area_images($post_id);
  }

  function uva_pos_mba_seed($post_id) {
    $defaults = uva_pos_mba_defaults(get_template_directory_uri() . '/dist/images/');
    $title_written = update_field('pos_titulo', $defaults['pos_titulo'], $post_id);
    if (!$title_written && !metadata_exists('post', $post_id, 'pos_titulo')) {
      return;
    }

    $simple = array(
      'pos_voltar_texto',
      'pos_voltar_url',
      'pos_introducao',
      'pos_diferenca_titulo',
      'pos_diferenca_texto',
      'pos_motivos_titulo',
      'pos_portfolio_titulo',
      'pos_portfolio_texto',
      'pos_rodape_texto',
      'pos_botao_texto',
      'pos_botao_link',
    );
    foreach ($simple as $name) {
      update_field($name, $defaults[$name], $post_id);
    }

    update_field('pos_motivos', uva_pos_mba_seed_rows($defaults['pos_motivos'], array('titulo', 'texto')), $post_id);
    update_field('pos_areas_1', uva_pos_mba_area_rows_with_images($defaults['pos_areas_1']), $post_id);
    update_field('pos_areas_2', uva_pos_mba_area_rows_with_images($defaults['pos_areas_2']), $post_id);
    update_field('pos_passos', uva_pos_mba_seed_rows($defaults['pos_passos'], array('rotulo', 'titulo', 'texto')), $post_id);
    update_post_meta($post_id, '_uva_pos_mba_seeded', '1');
  }

  function uva_pos_mba_uses_saved($name, $post_id) {
    if (!$post_id || !function_exists('get_field')) {
      return false;
    }
    if (metadata_exists('post', $post_id, $name)) {
      return true;
    }
    return (bool) get_post_meta($post_id, '_uva_pos_mba_seeded', true);
  }

  function uva_pos_mba_field($name, $post_id, $default = '') {
    if (!uva_pos_mba_uses_saved($name, $post_id)) {
      return $default;
    }
    $value = get_field($name, $post_id);
    if ($value === null || $value === false) {
      return '';
    }
    return $value;
  }

  function uva_pos_mba_rows($name, $post_id, $defaults) {
    if (!uva_pos_mba_uses_saved($name, $post_id)) {
      return $defaults;
    }
    $rows = get_field($name, $post_id);
    return is_array($rows) ? $rows : array();
  }

  function uva_pos_mba_paragraphs($value, $class = '') {
    $value = trim((string) $value);
    if ($value === '') {
      return '';
    }
    if (strpos($value, '<') !== false) {
      $html = wp_kses_post($value);
      if ($class !== '') {
        $html = preg_replace('/<p(\s[^>]*)?>/', '<p class="' . esc_attr($class) . '">', $html);
      }
      return $html;
    }
    $html = '';
    $class_attr = $class !== '' ? ' class="' . esc_attr($class) . '"' : '';
    foreach (preg_split("/\n\s*\n/", $value) as $block) {
      $block = trim($block);
      if ($block === '') {
        continue;
      }
      $html .= '<p' . $class_attr . '>' . nl2br(esc_html($block)) . '</p>';
    }
    return $html;
  }

  function uva_pos_mba_inline($value) {
    $value = trim((string) $value);
    if ($value === '') {
      return '';
    }
    if (strpos($value, '<') !== false) {
      return wp_kses_post($value);
    }
    return nl2br(esc_html($value));
  }

  function uva_pos_mba_href($url) {
    $url = trim((string) $url);
    if ($url === '') {
      return '';
    }
    if ($url[0] === '#' || $url[0] === '/') {
      return esc_attr($url);
    }
    return esc_url($url);
  }

  function uva_pos_mba_src($src) {
    $src = (string) $src;
    if (strpos($src, 'data:image/') === 0) {
      return esc_attr($src);
    }
    return esc_url($src);
  }

  function uva_pos_mba_image($image, $fallback_url, $fallback_alt) {
    $url = (string) $fallback_url;
    $alt = (string) $fallback_alt;
    if (is_array($image) && !empty($image['url'])) {
      $url = $image['url'];
      if (!empty($image['alt'])) {
        $alt = $image['alt'];
      }
    } elseif (is_numeric($image) && (int) $image > 0) {
      $attachment_id = (int) $image;
      $src = wp_get_attachment_image_url($attachment_id, 'large');
      if ($src) {
        $url = $src;
        $media_alt = get_post_meta($attachment_id, '_wp_attachment_image_alt', true);
        if (is_string($media_alt) && $media_alt !== '') {
          $alt = $media_alt;
        }
      }
    } elseif (is_string($image) && $image !== '') {
      $url = $image;
    }
    return array($url, $alt);
  }

  function uva_pos_mba_areas($name, $post_id, $defaults) {
    $items = array();
    foreach (uva_pos_mba_rows($name, $post_id, $defaults) as $index => $row) {
      if (!is_array($row)) {
        continue;
      }
      $fallback = isset($defaults[$index]) && is_array($defaults[$index]) ? $defaults[$index] : array();
      $titulo = isset($row['titulo']) ? (string) $row['titulo'] : '';
      $link = (isset($row['link']) && $row['link'] !== '') ? (string) $row['link'] : (isset($fallback['link']) ? $fallback['link'] : '#informacoes');
      $fallback_url = isset($fallback['imagem_url']) ? $fallback['imagem_url'] : '';
      $fallback_alt = isset($fallback['imagem_alt']) ? $fallback['imagem_alt'] : $titulo;
      list($url, $alt) = uva_pos_mba_image(isset($row['imagem']) ? $row['imagem'] : null, $fallback_url, $fallback_alt);
      if ($alt === '') {
        $alt = $titulo;
      }
      if ($titulo === '' && $url === '') {
        continue;
      }
      $items[] = array(
        'titulo' => $titulo,
        'link' => $link,
        'imagem_url' => $url,
        'imagem_alt' => $alt,
      );
    }
    return $items;
  }

  function uva_pos_mba_steps($post_id, $defaults) {
    $items = array();
    foreach (uva_pos_mba_rows('pos_passos', $post_id, $defaults) as $index => $row) {
      if (!is_array($row)) {
        continue;
      }
      $fallback = isset($defaults[$index]) && is_array($defaults[$index]) ? $defaults[$index] : array();
      $icon = '';
      if (!empty($row['icone'])) {
        list($icon) = uva_pos_mba_image($row['icone'], '', '');
      }
      if ($icon === '' && !empty($fallback['icone_url'])) {
        $icon = $fallback['icone_url'];
      }
      $titulo = isset($row['titulo']) ? (string) $row['titulo'] : '';
      $texto = isset($row['texto']) ? (string) $row['texto'] : '';
      $rotulo = isset($row['rotulo']) ? (string) $row['rotulo'] : '';
      if ($rotulo === '' && $titulo === '' && $texto === '') {
        continue;
      }
      $items[] = array(
        'rotulo' => $rotulo,
        'titulo' => $titulo,
        'texto' => $texto,
        'icone_url' => $icon,
      );
    }
    return $items;
  }

  function uva_pos_mba_slider($areas, $visible) {
    if (!$areas) {
      return;
    }
    $visible = (int) $visible;
    $arrow = '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    ?>
    <div class="pos-band">
      <div class="pos-swiper" data-pos-swiper data-pos-desktop="<?php echo esc_attr($visible); ?>">
        <button class="pos-slider__btn pos-slider__btn--prev" type="button" data-pos-prev aria-label="Cursos anteriores"><?php echo $arrow; ?></button>
        <div class="swiper">
          <div class="swiper-wrapper">
            <?php foreach ($areas as $area) : ?>
              <div class="swiper-slide">
                <a class="pos-area" href="<?php echo uva_pos_mba_href($area['link']); ?>">
                  <div class="pos-area__photo">
                    <?php if ($area['imagem_url'] !== '') : ?>
                      <img src="<?php echo uva_pos_mba_src($area['imagem_url']); ?>" alt="<?php echo esc_attr($area['imagem_alt']); ?>">
                    <?php endif; ?>
                  </div>
                  <span><?php echo esc_html($area['titulo']); ?></span>
                </a>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        <button class="pos-slider__btn pos-slider__btn--next" type="button" data-pos-next aria-label="Próximos cursos"><?php echo $arrow; ?></button>
      </div>
    </div>
    <?php
  }

  function uva_pos_mba_use_classic_editor($use, $post) {
    if (!($post instanceof WP_Post) || !uva_pos_mba_targets_post($post->ID)) {
      return $use;
    }
    return false;
  }

  function uva_pos_mba_admin_editor_layout() {
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen || $screen->base !== 'post') {
      return;
    }
    echo '<style>
      body.block-editor-page .interface-interface-skeleton__footer {
        flex: 0 0 42vh !important;
        height: 42vh !important;
        max-height: 42vh !important;
        overflow: hidden !important;
      }
      body.block-editor-page .edit-post-meta-boxes-main {
        height: 100% !important;
        max-height: 100% !important;
        overflow: hidden !important;
      }
      body.block-editor-page .edit-post-layout__metaboxes,
      body.block-editor-page .edit-post-meta-boxes-area {
        flex: 1 1 auto !important;
        height: auto !important;
        min-height: 0 !important;
        max-height: 100% !important;
        overflow: auto !important;
      }
    </style>';
  }

  add_filter('acf/location/rule_match/page_template', 'uva_pos_mba_match_page_template', 20, 3);
  add_action('acf/init', 'uva_pos_mba_register_fields');
  add_action('load-post.php', 'uva_pos_mba_maybe_seed');
  add_filter('use_block_editor_for_post', 'uva_pos_mba_use_classic_editor', PHP_INT_MAX, 2);
  add_action('admin_head', 'uva_pos_mba_admin_editor_layout');
  if (did_action('acf/init')) {
    uva_pos_mba_register_fields();
  }
}

if (did_action('wp') === 0) {
  return;
}

$path_to_images = get_template_directory_uri() . '/dist/images/';
$post_id = (int) get_queried_object_id();
$defaults = uva_pos_mba_defaults($path_to_images);

$voltar_texto = uva_pos_mba_field('pos_voltar_texto', $post_id, $defaults['pos_voltar_texto']);
$voltar_url = trim((string) uva_pos_mba_field('pos_voltar_url', $post_id, $defaults['pos_voltar_url']));
$titulo = uva_pos_mba_field('pos_titulo', $post_id, $defaults['pos_titulo']);
$introducao = uva_pos_mba_field('pos_introducao', $post_id, $defaults['pos_introducao']);
$diferenca_titulo = uva_pos_mba_field('pos_diferenca_titulo', $post_id, $defaults['pos_diferenca_titulo']);
$diferenca_texto = uva_pos_mba_field('pos_diferenca_texto', $post_id, $defaults['pos_diferenca_texto']);
$motivos_titulo = uva_pos_mba_field('pos_motivos_titulo', $post_id, $defaults['pos_motivos_titulo']);
$motivos = uva_pos_mba_rows('pos_motivos', $post_id, $defaults['pos_motivos']);
$portfolio_titulo = uva_pos_mba_field('pos_portfolio_titulo', $post_id, $defaults['pos_portfolio_titulo']);
$portfolio_texto = uva_pos_mba_field('pos_portfolio_texto', $post_id, $defaults['pos_portfolio_texto']);
$areas_1 = uva_pos_mba_areas('pos_areas_1', $post_id, $defaults['pos_areas_1']);
$areas_2 = uva_pos_mba_areas('pos_areas_2', $post_id, $defaults['pos_areas_2']);
$passos = uva_pos_mba_steps($post_id, $defaults['pos_passos']);
$rodape_texto = uva_pos_mba_field('pos_rodape_texto', $post_id, $defaults['pos_rodape_texto']);
$botao_texto = uva_pos_mba_field('pos_botao_texto', $post_id, $defaults['pos_botao_texto']);
$botao_link = uva_pos_mba_field('pos_botao_link', $post_id, $defaults['pos_botao_link']);
$tem_intro = ($voltar_texto !== '' || $titulo !== '' || $introducao !== '' || $diferenca_titulo !== '' || $diferenca_texto !== '' || $motivos_titulo !== '' || $motivos);
$tem_portfolio = ($portfolio_titulo !== '' || $portfolio_texto !== '' || $areas_1 || $areas_2);
$tem_passos = ($passos || $rodape_texto !== '' || $botao_texto !== '');
?>

<style>
  .pos-page {
    --blue: #004b78;
    --pink: #e60073;
    --ink: #383838;
    --muted: #6b6b6b;
    --mint: #8cd5be;
    --measure: 1230px;
    color: var(--ink);
    font-family: futura-pt, sans-serif;
    background: #fff;
  }

  .pos-page *,
  .pos-page *::before,
  .pos-page *::after { box-sizing: border-box; }

  .pos-page .template__content {
    width: min(var(--measure), calc(100% - 40px));
    margin: 0 auto;
    padding: 8px 0 48px;
  }

  .pos-page .template__title {
    text-transform: none;
    font-size: 40px;
    line-height: 1.05;
    letter-spacing: -0.02em;
    margin-bottom: 18px;
  }

  .pos-page .template__paragraph {
    max-width: 920px;
    margin: 0 0 14px;
  }

  .pos-subtitle {
    margin: 28px 0 10px;
    color: var(--blue);
    font-family: futura-pt, sans-serif;
    font-size: 28px;
    line-height: 1.2;
    font-weight: 700;
  }

  .pos-feature { margin-top: 16px; }

  .pos-feature strong {
    display: block;
    margin-bottom: 4px;
    color: var(--blue);
    font-size: 18px;
    font-weight: 700;
  }

  .pos-feature p {
    margin: 0;
    max-width: 760px;
    font-size: 18px;
    line-height: 23px;
    color: var(--ink);
  }

  .pos-page .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-top: 18px;
    text-decoration: none;
    border-radius: 4px;
   
  }

  .btn:after {
    width: 0;
    height: 0;
    border-right: 0;
    border-top: 0;
  }

  .wfaq {
    padding: 10px;
    font-weight: 500;
  }

  .btn--pink:after {
    right: 0;
    display: none;
  }

  .btnCursos {
    position: relative;
    top: -93px;
    
  }
  .btnCursos a {
    padding: 0 45px 0 45px !important;
    text-transform: uppercase;
  }

  .pos-portfolio__intro {
    width: min(var(--measure), calc(100% - 40px));
    margin: 0 auto;
    padding: 8px 0 28px;
    text-align: center;
  }

  .pos-portfolio__intro h2 {
    margin: 0 0 8px;
    color: var(--blue);
    font-size: 30px;
    line-height: 1.2;
    font-weight: 700;
  }

  .pos-portfolio__intro p {
    margin: 0 auto;
    max-width: 980px;
    font-size: 16px;
    line-height: 22px;
    color: var(--muted);
  }

  .pos-band {
    background: var(--blue);
    color: #fff;
    padding: 34px 0 30px;
  }
  .pos-band:nth-child(3) {
    padding-bottom: 30px;
  }

  .pos-band + .pos-band { 
    margin-top: 0;
    margin-bottom: 50px; 
  }

  .pos-swiper {
    position: relative;
    width: min(var(--measure), calc(100% - 40px));
    margin: 0 auto;
  }

  .pos-page .pos-swiper .swiper {
    overflow: hidden;
    width: 100%;
    margin: 0;
  }

  .pos-page .pos-swiper .swiper-wrapper {
    display: flex;
    flex-wrap: nowrap;
    box-sizing: border-box;
  }

  .pos-page .pos-swiper .swiper-slide {
    height: auto;
    flex-shrink: 0;
    box-sizing: border-box;
  }

  .pos-page .pos-swiper .pos-area {
    display: block;
    width: 100%;
    max-width: none;
  }

  .pos-page .pos-swiper > .pos-slider__btn {
    position: absolute !important;
    z-index: 3;
    top: calc((100% - 32px) / 2);
    transform: translateY(-50%);
    width: 42px !important;
    height: 42px !important;
    min-width: 0;
    margin: 0;
    padding: 0;
    border: 0;
    border-radius: 12px;
    background: #3eb4ef;
    color: #fff;
    display: grid;
    place-items: center;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(0, 30, 60, 0.22);
    appearance: none;
  }

  .pos-page .pos-slider__btn::before,
  .pos-page .pos-slider__btn::after {
    content: none !important;
    display: none !important;
  }

  .pos-page .pos-slider__btn svg {
    display: block;
    width: 18px;
    height: 18px;
  }

  .pos-page .pos-swiper > .pos-slider__btn--prev {
    left: -8px;
    transform: translateY(-50%) scaleX(-1);
  }

  .pos-page .pos-swiper > .pos-slider__btn--next { right: -8px; }

  .pos-page .pos-swiper > .pos-slider__btn--prev.is-off,
  .pos-page .pos-swiper > .pos-slider__btn--prev.swiper-button-disabled {
    opacity: 0;
    pointer-events: none;
  }

  .pos-page .pos-swiper > .pos-slider__btn--next.is-off,
  .pos-page .pos-swiper > .pos-slider__btn--next.swiper-button-disabled {
    opacity: 0.4;
    pointer-events: none;
  }

  .pos-slider__btn:focus-visible {
    outline: 2px solid #fff;
    outline-offset: 2px;
  }

  .pos-area {
    color: #fff;
    text-align: center;
    text-decoration: none;
  }

  .pos-area__photo {
    aspect-ratio: 16 / 10.2;
    border-radius: 16px;
    overflow: hidden;
    background: #d5e4f2 center / cover no-repeat;
  }

  .pos-area__photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: all .4s;
  }

  .pos-area__photo:hover  img{
    width: 110%;
    left: -2.5%;
    transition: all .4s;
  }

  .pos-area span {
    display: block;
    margin-top: 12px;
    font-size: 16px;
    font-weight: 500;
  }

  .pos-band__cta {
    display: flex;
    justify-content: center;
  }

  .pos-band__cta .btn { margin-top: 26px; }

  .pos-steps {
    width: min(var(--measure), calc(100% - 40px));
    margin: 0 auto;
    padding: 56px 0 36px;
  }

  .pos-steps__box {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    column-gap: 48px;
    row-gap: 34px;
    max-width: 1080px;
    margin: 0 auto;
  }

  .pos-step {
    display: grid;
    grid-template-columns: 48px minmax(0, 1fr);
    column-gap: 12px;
    align-items: start;
  }

  .pos-page .pos-step__kicker {
    grid-column: 2;
    grid-row: 1;
    justify-self: start;
    display: inline-flex;
    align-items: center;
    height: 22px;
    margin: 0 0 14px;
    padding: 0 12px;
    border-radius: 3px;
    background: #98c6b4;
    color: #fff;
    font-family: futura-pt, sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.06em;
    line-height: 1;
    text-transform: uppercase;
  }

  .pos-step__head { display: contents; }

  .pos-page .pos-step__head img {
    grid-column: 1;
    grid-row: 2;
    width: 44px;
    height: 44px;
    align-self: center;
    object-fit: contain;
    display: block;
  }

  .pos-page .pos-step h3 {
    grid-column: 2;
    grid-row: 2;
    align-self: center;
    margin: 0;
    font-family: futura-pt, sans-serif;
    font-size: 18px;
    line-height: 1.15;
    font-weight: 700;
    letter-spacing: 0;
    text-transform: none;
    color: #2c2c2c;
  }

  .pos-page .pos-step p {
    grid-column: 2;
    grid-row: 3;
    margin: 6px 0 0;
    max-width: 250px;
    font-family: futura-pt, sans-serif;
    font-size: 13px;
    line-height: 1.4;
    font-weight: 400;
    color: #a0a0a0;
  }

  .pos-steps__foot {
    margin-top: 42px;
    text-align: center;
  }

  .pos-page .pos-steps__foot p {
    margin: 0 0 14px;
    max-width: none;
    color: #004b78;
    font-family: futura-pt, sans-serif;
    font-size: 18px;
    line-height: 1.3;
    font-weight: 700;
  }

  .pos-page .pos-steps__foot .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: auto;
    min-height: 0;
    margin: 0;
    padding: 9px 16px;
    border: 0;
    border-radius: 2px;
    background: #e60073;
    color: #fff;
    font-family: futura-pt, sans-serif;
    font-size: 14px;
    font-weight: 600;
    line-height: 1.2;
    text-transform: none !important;
    letter-spacing: 0;
    text-decoration: none;
    box-shadow: none;
  }

  .pos-page .pos-steps__foot .btn::before,
  .pos-page .pos-steps__foot .btn::after {
    content: none !important;
    display: none !important;
  }

  @media (prefers-reduced-motion: reduce) {
    .pos-page .pos-swiper .swiper-wrapper { transition: none !important; }
  }

  @media (max-width: 860px) {
    .pos-page .template__title { font-size: 32px; }
    .pos-steps__box { grid-template-columns: 1fr; }
    .pos-slider__btn--prev { left: 0; }
    .pos-slider__btn--next { right: 0; }
  }
</style>

<div class="pos-page">
  <?php if ($tem_intro) : ?>
    <section class="template">
      <div class="template__content">
        <?php if ($voltar_texto !== '') : ?>
          <?php if ($voltar_url === '') : ?>
            <a class="template__back" href="javascript:history.back()"><?php echo esc_html($voltar_texto); ?></a>
          <?php else : ?>
            <a class="template__back" href="<?php echo uva_pos_mba_href($voltar_url); ?>"><?php echo esc_html($voltar_texto); ?></a>
          <?php endif; ?>
        <?php endif; ?>

        <?php if ($titulo !== '') : ?>
          <h1 class="template__title"><?php echo esc_html($titulo); ?></h1>
        <?php endif; ?>
        <?php echo uva_pos_mba_paragraphs($introducao, 'template__paragraph'); ?>

        <?php if ($diferenca_titulo !== '') : ?>
          <h2 class="pos-subtitle"><?php echo esc_html($diferenca_titulo); ?></h2>
        <?php endif; ?>
        <?php echo uva_pos_mba_paragraphs($diferenca_texto, 'template__paragraph'); ?>

        <?php if ($motivos_titulo !== '') : ?>
          <h2 class="pos-subtitle"><?php echo esc_html($motivos_titulo); ?></h2>
        <?php endif; ?>
        <?php foreach ($motivos as $motivo) :
          if (!is_array($motivo)) {
            continue;
          }
          $motivo_titulo = isset($motivo['titulo']) ? (string) $motivo['titulo'] : '';
          $motivo_texto = isset($motivo['texto']) ? (string) $motivo['texto'] : '';
          if ($motivo_titulo === '' && $motivo_texto === '') {
            continue;
          }
          ?>
          <article class="pos-feature">
            <?php if ($motivo_titulo !== '') : ?>
              <strong><?php echo esc_html($motivo_titulo); ?></strong>
            <?php endif; ?>
            <?php if ($motivo_texto !== '') : ?>
              <p><?php echo uva_pos_mba_inline($motivo_texto); ?></p>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
        <!-- <a class="btn btn--blue wfaq" href="/faq">F.A.Q</a> -->
      </div>
    </section>
  <?php endif; ?>

  <?php if ($tem_portfolio) : ?>
    <section class="pos-portfolio" id="portfolio">
      <?php if ($portfolio_titulo !== '' || $portfolio_texto !== '') : ?>
        <div class="pos-portfolio__intro">
          <?php if ($portfolio_titulo !== '') : ?>
            <h2><?php echo esc_html($portfolio_titulo); ?></h2>
          <?php endif; ?>
          <?php echo uva_pos_mba_paragraphs($portfolio_texto); ?>
        </div>
      <?php endif; ?>

      <?php uva_pos_mba_slider($areas_1, 4); ?>
      <?php uva_pos_mba_slider($areas_2, 5); ?>
      <!-- <div class="pos-band__cta btnCursos">
        <a class="btn btn--pink" href="#inscricao" onclick="if (window.turnDropdownEditalOn) turnDropdownEditalOn();">Inscreva-se</a>
      </div> -->
    </section>
  <?php endif; ?>

  <script>
    (function () {
      var roots = document.querySelectorAll('[data-pos-swiper]');
      if (!roots.length) return;

      function viewFor(root) {
        var desktop = parseInt(root.getAttribute('data-pos-desktop'), 10) || 4;
        if (window.innerWidth < 1024) return 1;
        return desktop;
      }

      function mountSwiper(root) {
        var desktop = parseInt(root.getAttribute('data-pos-desktop'), 10) || 4;
        var instance = new Swiper(root.querySelector('.swiper'), {
          slidesPerView: 1,
          slidesPerGroup: 1,
          spaceBetween: 16,
          speed: 500,
          grabCursor: true,
          watchOverflow: true,
          resistanceRatio: 0.7,
          navigation: {
            nextEl: root.querySelector('[data-pos-next]'),
            prevEl: root.querySelector('[data-pos-prev]')
          },
          breakpoints: {
            1024: { slidesPerView: desktop, slidesPerGroup: 1, spaceBetween: 18 }
          }
        });
        window.addEventListener('load', function () {
          instance.update();
        });
      }

      function mountFallback(root) {
        var track = root.querySelector('.swiper-wrapper');
        var viewport = root.querySelector('.swiper');
        var prev = root.querySelector('[data-pos-prev]');
        var next = root.querySelector('[data-pos-next]');
        var slides = track.children;
        var index = 0;
        var gap = 18;
        var suppressClick = false;
        var dragging = false;
        var originX = 0;

        function maxIndex() {
          return Math.max(0, slides.length - viewFor(root));
        }

        function paint() {
          var view = viewFor(root);
          var width = viewport.getBoundingClientRect().width;
          var slideW = (width - gap * (view - 1)) / view;
          var i;
          for (i = 0; i < slides.length; i++) {
            slides[i].style.width = slideW + 'px';
            slides[i].style.flex = '0 0 ' + slideW + 'px';
            slides[i].style.maxWidth = 'none';
          }
          track.style.gap = gap + 'px';
          index = Math.max(0, Math.min(index, maxIndex()));
          track.style.transform = 'translate3d(' + (-index * (slideW + gap)) + 'px,0,0)';
          prev.classList.toggle('is-off', index <= 0);
          next.classList.toggle('is-off', index >= maxIndex() - 0.01);
        }

        prev.addEventListener('click', function () {
          index -= 1;
          paint();
        });
        next.addEventListener('click', function () {
          index += 1;
          paint();
        });
        viewport.addEventListener('pointerdown', function (event) {
          if (event.pointerType === 'mouse' && event.button !== 0) return;
          dragging = true;
          originX = event.clientX;
        });
        viewport.addEventListener('pointerup', function (event) {
          if (!dragging) return;
          dragging = false;
          var delta = event.clientX - originX;
          if (Math.abs(delta) < 40) return;
          suppressClick = true;
          index += delta < 0 ? 1 : -1;
          paint();
        });
        viewport.addEventListener('click', function (event) {
          if (!suppressClick) return;
          event.preventDefault();
          suppressClick = false;
        }, true);
        window.addEventListener('resize', paint);
        paint();
      }

      function start() {
        var useSwiper = typeof window.Swiper === 'function';
        Array.prototype.forEach.call(roots, function (root) {
          if (useSwiper) mountSwiper(root);
          else mountFallback(root);
        });
      }

      if (typeof window.Swiper === 'function') {
        start();
        return;
      }

      var link = document.createElement('link');
      link.rel = 'stylesheet';
      link.href = 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css';
      document.head.appendChild(link);

      var script = document.createElement('script');
      script.src = 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js';
      script.onload = start;
      script.onerror = function () {
        Array.prototype.forEach.call(roots, mountFallback);
      };
      document.head.appendChild(script);
    })();
  </script>

<!--   <?php if ($tem_passos) : ?>
    <section class="pos-steps">
      <?php if ($passos) : ?>
        <div class="pos-steps__box">
          <?php foreach ($passos as $passo) : ?>
            <article class="pos-step">
              <?php if ($passo['rotulo'] !== '') : ?>
                <span class="pos-step__kicker"><?php echo esc_html($passo['rotulo']); ?></span>
              <?php endif; ?>
              <div class="pos-step__head">
                <?php if ($passo['icone_url'] !== '') : ?>
                  <img src="<?php echo uva_pos_mba_src($passo['icone_url']); ?>" alt="" width="40" height="40">
                <?php endif; ?>
                <?php if ($passo['titulo'] !== '') : ?>
                  <h3><?php echo esc_html($passo['titulo']); ?></h3>
                <?php endif; ?>
              </div>
              <?php if ($passo['texto'] !== '') : ?>
                <p><?php echo uva_pos_mba_inline($passo['texto']); ?></p>
              <?php endif; ?>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if ($rodape_texto !== '' || $botao_texto !== '') : ?>
        <div class="pos-steps__foot">
          <?php if ($rodape_texto !== '') : ?>
            <p><?php echo esc_html($rodape_texto); ?></p>
          <?php endif; ?>
          <?php if ($botao_texto !== '') : ?>
            <a class="btn btn--pink" href="<?php echo uva_pos_mba_href($botao_link !== '' ? $botao_link : '#'); ?>"><?php echo esc_html($botao_texto); ?></a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </section>
  <?php endif; ?> -->

</div>
