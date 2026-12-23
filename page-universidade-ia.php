<?php
/**
 * Template Name: Universidade IA UVA
 * Template Post Type: page
 *
 * Landing page da Universidade IA UVA.
 * O conteúdo é lido dos campos ACF gravados no plugin
 * (ACF > Grupos de campos > Universidade IA UVA – Conteúdo da página).
 * O grupo é importado para o banco pelo arquivo
 * inc/universidade-ia-acf.php, incluído no functions.php.
 */

if (!function_exists('uia_field')) {
  function uia_field($name, $default = '') {
    if (!function_exists('get_field')) {
      return $default;
    }
    $value = get_field($name);
    if ($value === null || $value === false || $value === '') {
      return $default;
    }
    return $value;
  }
}

if (!function_exists('uia_text')) {
  function uia_text($value, $default = '') {
    $value = is_string($value) ? trim($value) : '';
    return $value !== '' ? $value : $default;
  }
}

if (!function_exists('uia_image')) {
  function uia_image($value, $fallbackUrl = '', $fallbackAlt = '') {
    if (is_array($value) && !empty($value['url'])) {
      return array(
        'url' => $value['url'],
        'alt' => uia_text($value['alt'] ?? '', $fallbackAlt),
      );
    }
    if (is_numeric($value) && function_exists('wp_get_attachment_image_url')) {
      $url = wp_get_attachment_image_url((int) $value, 'large');
      if ($url) {
        return array(
          'url' => $url,
          'alt' => uia_text(get_post_meta((int) $value, '_wp_attachment_image_alt', true), $fallbackAlt),
        );
      }
    }
    return array(
      'url' => $fallbackUrl,
      'alt' => $fallbackAlt,
    );
  }
}

if (!function_exists('uia_rows')) {
  function uia_rows($name, $fallback) {
    $rows = function_exists('get_field') ? get_field($name) : null;
    if (is_array($rows) && count($rows) > 0) {
      return $rows;
    }
    return $fallback;
  }
}

if (!function_exists('uia_icon_svg')) {
  function uia_icon_svg($slug) {
    $icons = array(
      'dados' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="4" y="4" width="7" height="7" rx="1"/><rect x="13" y="4" width="7" height="7" rx="1"/><rect x="4" y="13" width="7" height="7" rx="1"/><rect x="13" y="13" width="7" height="7" rx="1"/></svg>',
      'agentes' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M12 3v3M12 18v3M3 12h3M18 12h3M5.6 5.6l2.1 2.1M16.3 16.3l2.1 2.1M18.4 5.6l-2.1 2.1M7.7 16.3l-2.1 2.1"/></svg>',
      'gestao' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 19V9M10 19V5M16 19v-7M22 19H2"/></svg>',
      'spark' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3l1.6 5.2L19 10l-5.4 1.8L12 17l-1.6-5.2L5 10l5.4-1.8L12 3z"/></svg>',
      'diamond' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3l8 9-8 9-8-9 8-9z"/></svg>',
      'arrow' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8"/></svg>',
      'check' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12l4 4 10-10"/></svg>',
      'target' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3"/></svg>',
      'plus' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>',
    );
    return $icons[$slug] ?? $icons['spark'];
  }
}

if (!function_exists('uia_normalize_url')) {
  function uia_normalize_url($url) {
    $url = is_string($url) ? trim($url) : '';
    if ($url === '#informacoes' || $url === '#informacoes-cursos') {
      return '#informacoes-cursos';
    }
    return $url;
  }
}

if (!function_exists('uia_link_attrs')) {
  function uia_link_attrs($url, $newTab = false) {
    $url = uia_normalize_url($url);
    $attrs = 'href="' . esc_url($url !== '' ? $url : '#') . '"';
    if ($newTab && ($url === '' || $url[0] !== '#')) {
      $attrs .= ' target="_blank" rel="noopener noreferrer"';
    }
    return $attrs;
  }
}

if (!function_exists('uia_plain')) {
  function uia_plain($value) {
    $value = is_string($value) ? $value : '';
    $value = wp_strip_all_tags($value);
    $value = html_entity_decode($value, ENT_QUOTES, 'UTF-8');
    return trim(preg_replace('/\s+/u', ' ', $value));
  }
}

if (!function_exists('uia_course_catalog')) {
  function uia_course_catalog() {
    $subscribe = 'https://www7.uva.br/inscricao/Home/IndexLab?origem=UVA%20%7C%20Site%20%7C%20Listagem%20de%20Cursos';

    return array(
      array(
        'keys' => array('ciencias de dados', 'ciencia de dados'),
        'slugs' => array(
          'graduacao-em-ciencias-de-dados-e-inteligencia-artificial',
          'ciencias-de-dados-e-inteligencia-artificial',
          'ciencia-de-dados-e-inteligencia-artificial',
        ),
        'fallback' => array(
          'titulo' => 'Ciências de Dados e Inteligência Artificial',
          'tipo' => 'Graduação',
          'descricao' => 'Acesse o simulador de descontos e consulte o valor das mensalidades.',
          'descricao_html' => 'Acesse o <a href="https://uva.br/simulador-de-desconto/" target="_blank" rel="noopener">simulador de descontos</a> e consulte o valor das mensalidades.',
          'modalidades' => 'A Distância, Presencial, Semipresencial',
          'duracao' => '4 anos',
          'proxima_turma' => '3 de Agosto',
          'diferencial_01' => 'NOVO CURSO!',
          'diferencial_02' => '',
          'conhecer_url' => 'https://www.uva.br/cursos/graduacao-em-ciencias-de-dados-e-inteligencia-artificial/',
          'inscricao_url' => $subscribe,
        ),
      ),
      array(
        'keys' => array('aplicada e agentes', 'ia aplicada'),
        'slugs' => array(
          'inteligencia-artificial-aplicada-e-agentes',
          'ia-aplicada-e-agentes',
        ),
        'fallback' => array(
          'titulo' => 'Inteligência Artificial Aplicada e Agentes',
          'tipo' => 'Graduação',
          'descricao' => 'Aprenda a criar soluções com Inteligência Artificial: programação em Python, aprendizado de máquina, IA generativa, agentes inteligentes e RAG.',
          'modalidades' => 'Semipresencial',
          'duracao' => '2,5 anos',
          'proxima_turma' => 'Fevereiro de 2027',
          'diferencial_01' => '',
          'diferencial_02' => '',
          'conhecer_url' => 'https://www.uva.br/cursos/inteligencia-artificial-aplicada-e-agentes/',
          'inscricao_url' => $subscribe,
        ),
      ),
      array(
        'keys' => array('gestao de ia', 'gestao de inteligencia'),
        'slugs' => array(
          'gestao-de-inteligencia-artificial',
          'gestao-de-ia',
        ),
        'fallback' => array(
          'titulo' => 'Gestão de Inteligência Artificial',
          'tipo' => 'Graduação',
          'descricao' => 'Aprenda a liderar a adoção de Inteligência Artificial nas organizações: dados para decisão, automação de processos, projetos, governança e avaliação de resultados.',
          'modalidades' => 'Semipresencial',
          'duracao' => '2 anos',
          'proxima_turma' => 'Fevereiro de 2027',
          'diferencial_01' => '',
          'diferencial_02' => '',
          'conhecer_url' => 'https://www.uva.br/cursos/gestao-de-inteligencia-artificial/',
          'inscricao_url' => $subscribe,
        ),
      ),
    );
  }
}

if (!function_exists('uia_match_catalog')) {
  function uia_match_catalog($title, $url = '') {
    $haystack = strtolower(remove_accents(uia_plain($title) . ' ' . $url));
    foreach (uia_course_catalog() as $item) {
      foreach ($item['slugs'] as $slug) {
        if ($slug !== '' && strpos($haystack, $slug) !== false) {
          return $item;
        }
      }
      foreach ($item['keys'] as $key) {
        if ($key !== '' && strpos($haystack, $key) !== false) {
          return $item;
        }
      }
    }
    return null;
  }
}

if (!function_exists('uia_course_id_from_value')) {
  function uia_course_id_from_value($value) {
    if (is_object($value) && !empty($value->ID)) {
      return (int) $value->ID;
    }
    if (is_array($value) && !empty($value['ID'])) {
      return (int) $value['ID'];
    }
    if (is_numeric($value)) {
      return (int) $value;
    }
    return 0;
  }
}

if (!function_exists('uia_find_course_post')) {
  function uia_find_course_post($catalogItem, $title = '', $url = '') {
    $slugs = array();
    if (is_array($catalogItem) && !empty($catalogItem['slugs'])) {
      $slugs = $catalogItem['slugs'];
    }

    $path = is_string($url) ? wp_parse_url($url, PHP_URL_PATH) : '';
    if (is_string($path) && $path !== '') {
      $parts = array_values(array_filter(explode('/', trim($path, '/'))));
      if (!empty($parts)) {
        $slugs[] = end($parts);
      }
    }

    foreach (array_unique($slugs) as $slug) {
      if ($slug === '') {
        continue;
      }
      $posts = get_posts(array(
        'name' => $slug,
        'post_type' => 'cursos',
        'post_status' => 'publish',
        'numberposts' => 1,
      ));
      if (!empty($posts[0])) {
        return $posts[0];
      }
    }

    $search = uia_plain($title);
    if ($search === '' && is_array($catalogItem)) {
      $search = $catalogItem['fallback']['titulo'];
    }
    if ($search === '') {
      return null;
    }

    $query = new WP_Query(array(
      'post_type' => 'cursos',
      'post_status' => 'publish',
      's' => $search,
      'posts_per_page' => 8,
    ));

    $needle = strtolower(remove_accents($search));
    foreach ($query->posts as $post) {
      $postTitle = strtolower(remove_accents(uia_plain(get_the_title($post))));
      if ($postTitle === $needle || strpos($postTitle, $needle) !== false || strpos($needle, $postTitle) !== false) {
        wp_reset_postdata();
        return $post;
      }
    }
    wp_reset_postdata();
    return null;
  }
}

if (!function_exists('uia_course_modalities')) {
  function uia_course_modalities($courseId) {
    $parent = get_category_by_slug('modalidades');
    $names = array();
    foreach (get_the_category($courseId) as $category) {
      if ($parent && (int) $category->category_parent === (int) $parent->term_id) {
        $names[] = $category->name;
      }
    }
    return $names;
  }
}

if (!function_exists('uia_course_program_label')) {
  function uia_course_program_label($courseId) {
    $parent = get_category_by_slug('tipos-de-cursos');
    foreach (get_the_category($courseId) as $category) {
      if ($parent && (int) $category->category_parent === (int) $parent->term_id) {
        if ($category->name === 'Pós-graduação' && function_exists('get_field') && get_field('mba', $courseId)) {
          return 'MBA';
        }
        return $category->name;
      }
    }
    return 'Graduação';
  }
}

if (!function_exists('uia_course_modality_fields')) {
  function uia_course_modality_fields($courseId, $modalities) {
    $order = array(
      'Presencial' => 'campos_modalidade_presencial',
      'A Distância' => 'campos_modalidade_ead',
      'Semipresencial' => 'campos_modalidade_semipresencial',
    );
    foreach ($order as $label => $fieldName) {
      if (!in_array($label, $modalities, true)) {
        continue;
      }
      $fields = function_exists('get_field') ? get_field($fieldName, $courseId) : null;
      if (is_array($fields)) {
        return $fields;
      }
    }
    return array();
  }
}

if (!function_exists('uia_listing_course_data')) {
  function uia_listing_course_data($card) {
    $title = uia_text($card['titulo'] ?? '');
    $ctaUrl = uia_text($card['cta_url'] ?? '');
    $catalogItem = uia_match_catalog($title, $ctaUrl);
    $fallback = is_array($catalogItem) ? $catalogItem['fallback'] : array();
    $subscribe = 'https://www7.uva.br/inscricao/Home/IndexLab?origem=UVA%20%7C%20Site%20%7C%20Listagem%20de%20Cursos';

    $data = array(
      'titulo' => $title !== '' ? $title : uia_text($fallback['titulo'] ?? ''),
      'tipo' => uia_text($card['tipo'] ?? '', uia_text($fallback['tipo'] ?? '', 'Graduação')),
      'descricao' => uia_text($card['descricao'] ?? '', uia_text($fallback['descricao'] ?? '')),
      'descricao_html' => uia_text($fallback['descricao_html'] ?? ''),
      'modalidades' => uia_text($fallback['modalidades'] ?? ''),
      'duracao' => uia_text($fallback['duracao'] ?? ''),
      'proxima_turma' => uia_text($fallback['proxima_turma'] ?? ''),
      'diferencial_01' => uia_text($fallback['diferencial_01'] ?? ''),
      'diferencial_02' => uia_text($fallback['diferencial_02'] ?? ''),
      'conhecer_url' => uia_text($fallback['conhecer_url'] ?? '', $ctaUrl),
      'inscricao_url' => uia_text($fallback['inscricao_url'] ?? '', $subscribe),
      'inscricao_texto' => 'Inscreva-se',
    );

    $selectedId = uia_course_id_from_value($card['curso'] ?? 0);
    $post = $selectedId ? get_post($selectedId) : null;
    if ($post && ($post->post_type !== 'cursos' || $post->post_status !== 'publish')) {
      $post = null;
    }
    if (!$post) {
      $post = uia_find_course_post($catalogItem, $title, $ctaUrl);
    }
    if (!$post) {
      if ($data['conhecer_url'] === '' && !empty($fallback['conhecer_url'])) {
        $data['conhecer_url'] = $fallback['conhecer_url'];
      }
      return $data;
    }

    $courseId = (int) $post->ID;
    $fields = function_exists('get_field') ? get_field('campos_do_curso', $courseId) : array();
    $fields = is_array($fields) ? $fields : array();
    $modalities = uia_course_modalities($courseId);
    $modalityFields = uia_course_modality_fields($courseId, $modalities);

    $data['titulo'] = uia_plain(get_the_title($courseId));
    $data['tipo'] = uia_course_program_label($courseId);

    $supportHtml = '';
    if (!empty($modalityFields['inscricoes_abertas'])) {
      $supportHtml = trim((string) ($modalityFields['texto_de_apoio_inscricoes_abertas'] ?? ''));
    }

    $description = uia_plain($fields['descricao'] ?? '');
    if ($description === '') {
      $description = uia_plain($fields['frase_card_curso'] ?? '');
    }
    if ($supportHtml !== '') {
      $data['descricao_html'] = $supportHtml;
      $description = uia_plain($supportHtml);
    } elseif ($description === '') {
      $description = $data['descricao'];
    }
    if ($data['descricao_html'] === '' && function_exists('mb_strimwidth')) {
      $description = mb_strimwidth($description, 0, 200, '...');
    } elseif ($data['descricao_html'] === '' && strlen($description) > 200) {
      $description = substr($description, 0, 197) . '...';
    }
    $data['descricao'] = $description;

    if (!empty($modalities)) {
      $data['modalidades'] = implode(', ', $modalities);
    }
    $duration = uia_plain($modalityFields['duracao'] ?? '');
    if ($duration !== '') {
      $data['duracao'] = $duration;
    }
    $nextClass = uia_plain($modalityFields['proxima_turma'] ?? '');
    if ($nextClass !== '') {
      $data['proxima_turma'] = $nextClass;
    }

    $diff1 = uia_plain($fields['diferencial_01'] ?? '');
    $diff2 = uia_plain($fields['diferencial_02'] ?? '');
    if ($diff1 !== '') {
      $data['diferencial_01'] = $diff1;
    }
    if ($diff2 !== '') {
      $data['diferencial_02'] = $diff2;
    }

    $about = uia_text($fields['link_do_botao_conhecer_o_curso'] ?? '');
    $data['conhecer_url'] = $about !== '' ? $about : get_permalink($courseId);

    $subscribeAcf = uia_text($fields['link_do_botao_inscricao'] ?? '');
    if ($subscribeAcf !== '') {
      $data['inscricao_url'] = $subscribeAcf;
    }
    $subscribeText = uia_text($fields['texto_do_botao_inscricao'] ?? '');
    if ($subscribeText !== '') {
      $data['inscricao_texto'] = $subscribeText;
    }

    return $data;
  }
}

if (!function_exists('uia_graduation_cards')) {
  function uia_graduation_cards($fallbackCards) {
    $selected = function_exists('get_field') ? get_field('uia_grad_courses') : null;
    $cards = array();

    if (is_array($selected) && count($selected) > 0) {
      foreach ($selected as $item) {
        $courseId = uia_course_id_from_value($item);
        if (!$courseId) {
          continue;
        }
        $cards[] = uia_listing_course_data(array(
          'curso' => $courseId,
          'titulo' => get_the_title($courseId),
        ));
      }
      if (!empty($cards)) {
        return $cards;
      }
    }

    foreach ($fallbackCards as $card) {
      $title = uia_text($card['titulo'] ?? '');
      if ($title === '' && empty($card['curso'])) {
        continue;
      }
      $cards[] = uia_listing_course_data($card);
    }

    return $cards;
  }
}

if (!function_exists('uia_defaults')) {
  function uia_defaults() {
    $heroFallback = get_template_directory_uri() . '/template-part/universidade-ia/img/hero-fallback.jpg';

    return array(
      'seo_title' => 'Universidade IA UVA | Graduações e cursos de Inteligência Artificial',
      'seo_description' => 'Conheça a Universidade IA UVA: graduações em Inteligência Artificial, cursos gratuitos e benefícios para aprender, aplicar e criar com IA.',
      'nav' => array(
        array('rotulo' => 'Graduações em IA', 'ancora' => 'graduacoes'),
        array('rotulo' => 'Diferenciais', 'ancora' => 'diferenciais'),
        array('rotulo' => 'Cursos gratuitos', 'ancora' => 'cursos-gratuitos'),
        array('rotulo' => 'Benefícios', 'ancora' => 'beneficios'),
        array('rotulo' => 'Dúvidas frequentes', 'ancora' => 'faq'),
      ),
      'hero_kicker' => 'A UVA apresenta',
      'hero_title' => 'Universidade IA UVA:',
      'hero_title_highlight' => 'o futuro é feito por quem aprende.',
      'hero_text' => 'Uma iniciativa da Universidade Veiga de Almeida que reúne formações para aprender, aplicar e desenvolver novas competências em Inteligência Artificial.',
      'hero_cta_primary_text' => 'Conheça as graduações',
      'hero_cta_primary_url' => '#graduacoes',
      'hero_cta_secondary_text' => 'Cursos gratuitos',
      'hero_cta_secondary_url' => '#cursos-gratuitos',
      'hero_image' => array('url' => $heroFallback, 'alt' => 'Estudantes da UVA em atividade com Inteligência Artificial'),
      'hero_badge' => 'Inteligência Artificial aplicada a diferentes áreas do conhecimento.',
      'grad_kicker' => 'Escolha o seu próximo passo',
      'grad_title' => 'Graduações em Inteligência Artificial',
      'grad_text' => 'Cursos para quem quer trabalhar com dados, desenvolver soluções inteligentes ou aplicar Inteligência Artificial em negócios e gestão. Conheça as formações e escolha o caminho que combina com você.',
      'grad_pills' => array(
        array('texto' => '3 graduações no portfólio inicial'),
        array('texto' => '2 novidades previstas para 2027'),
      ),
      'grad_cards' => array(
        array(
          'selo' => 'Novo curso',
          'tipo' => 'Graduação',
          'icone' => 'dados',
          'categoria' => 'Graduação',
          'titulo' => 'Ciências de Dados e Inteligência Artificial',
          'descricao' => 'Aprenda a analisar dados e desenvolver soluções que usam inteligência artificial.',
          'cta_texto' => 'Saiba mais',
          'cta_url' => 'https://www.uva.br/cursos/graduacao-em-ciencias-de-dados-e-inteligencia-artificial/',
          'nova_aba' => 1,
        ),
        array(
          'selo' => 'Novo curso',
          'tipo' => 'Graduação',
          'icone' => 'agentes',
          'categoria' => 'Graduação',
          'titulo' => 'IA Aplicada e Agentes',
          'descricao' => 'Conheça aplicações e agentes inteligentes para resolver desafios do mundo real.',
          'cta_texto' => 'Saiba mais',
          'cta_url' => 'https://www.uva.br/cursos/inteligencia-artificial-aplicada-e-agentes/',
          'nova_aba' => 1,
        ),
        array(
          'selo' => 'Novo curso',
          'tipo' => 'Graduação',
          'icone' => 'gestao',
          'categoria' => 'Graduação',
          'titulo' => 'Gestão de IA',
          'descricao' => 'Conecte inteligência artificial, estratégia e gestão para liderar projetos e decisões.',
          'cta_texto' => 'Saiba mais',
          'cta_url' => 'https://www.uva.br/cursos/gestao-de-inteligencia-artificial/',
          'nova_aba' => 1,
        ),
      ),
      'grad_soon_title' => 'Novas graduações previstas para 2027',
      'grad_soon_hint' => 'Previsão de lançamento em abril de 2027',
      'grad_soon_cards' => array(
        array(
          'selo' => 'Em breve · Abril de 2027',
          'titulo' => 'Produção Audiovisual com IA',
          'descricao' => 'Use inteligência artificial em processos criativos e na produção de conteúdos audiovisuais.',
          'cta_texto' => 'Tenho interesse',
          'cta_url' => '#informacoes-cursos',
          'nova_aba' => 0,
        ),
        array(
          'selo' => 'Em breve · Abril de 2027',
          'titulo' => 'Automação e Robótica com IA',
          'descricao' => 'Explore aplicações de IA em automação, robótica e soluções inteligentes.',
          'cta_texto' => 'Tenho interesse',
          'cta_url' => '#informacoes-cursos',
          'nova_aba' => 0,
        ),
      ),
      'grad_note' => 'Os cursos, as modalidades, os prazos e as condições de inscrição estão sujeitos a confirmação institucional.',
      'diff_kicker' => 'Formação em Inteligência Artificial',
      'diff_title' => 'Aprenda a usar a IA para criar novas possibilidades.',
      'diff_text' => 'A Inteligência Artificial já participa de decisões, processos e criações em diferentes setores. A proposta é aproximar essa transformação do aprendizado, com aplicação prática e valorização do pensamento humano.',
      'diff_items' => array(
        array('icone' => 'check', 'titulo' => 'Aprendizagem prática', 'texto' => 'Aplicação dos conhecimentos em atividades, projetos e desafios.'),
        array('icone' => 'arrow', 'titulo' => 'IA aplicada a diferentes áreas', 'texto' => 'Tecnologia conectada a negócios, gestão, criação e inovação.'),
        array('icone' => 'target', 'titulo' => 'Tecnologia com protagonismo humano', 'texto' => 'Valorização do pensamento crítico, da autoria e da responsabilidade.'),
        array('icone' => 'plus', 'titulo' => 'Formação em diferentes níveis', 'texto' => 'Oportunidades para começar a aprender e continuar evoluindo academicamente.'),
      ),
      'free_kicker' => 'Dê o primeiro passo',
      'free_title' => 'Cursos gratuitos de Inteligência Artificial',
      'free_text' => 'Descubra como a IA pode ajudar no dia a dia, na criação de projetos e no desenvolvimento de novas habilidades. Conheça as oportunidades do portfólio de cursos gratuitos.',
      'free_cards' => array(
        array(
          'icone' => 'spark',
          'selo' => 'Curso gratuito',
          'titulo' => 'IA a seu favor',
          'descricao' => 'Aprenda melhor, crie soluções e prepare seus próximos passos profissionais.',
          'cta_texto' => 'Ver inscrição',
          'cta_url' => '#informacoes-cursos',
          'nova_aba' => 0,
        ),
        array(
          'icone' => 'diamond',
          'selo' => 'Curso gratuito',
          'titulo' => 'IA na Prática',
          'descricao' => 'Crie seu primeiro assistente digital.',
          'cta_texto' => 'Ver inscrição',
          'cta_url' => '#informacoes-cursos',
          'nova_aba' => 0,
        ),
        array(
          'icone' => 'arrow',
          'selo' => 'Curso gratuito',
          'titulo' => 'IA e Empreendedorismo',
          'descricao' => 'Transforme ideias em projetos.',
          'cta_texto' => 'Ver inscrição',
          'cta_url' => '#informacoes-cursos',
          'nova_aba' => 0,
        ),
      ),
      'free_soon_label' => 'Mais cursos gratuitos previstos para 2027',
      'free_soon_cards' => array(
        array(
          'titulo' => 'Criação Audiovisual com IA',
          'descricao' => 'Da ideia ao vídeo. Curso de IA e Audiovisual.',
          'previsao' => 'Previsão: abril de 2027',
        ),
        array(
          'titulo' => 'Automação e Robótica',
          'descricao' => 'Primeiros passos com projetos simples. Curso de IA e Robótica.',
          'previsao' => 'Previsão: abril de 2027',
        ),
      ),
      'free_note' => 'A abertura de inscrições, o formato e as condições de participação deverão ser confirmados nos canais oficiais.',
      'benefits_title' => 'Mais oportunidades para quem estuda na UVA.',
      'benefits_text' => 'Além dos cursos de IA, o planejamento da iniciativa contempla benefícios complementares para apoiar a jornada de aprendizagem.',
      'benefits_items' => array(
        array('titulo' => 'Curso gratuito de Liderança e Empreendedorismo', 'texto' => 'Da Ideia ao Impacto — Liderança, inovação e empreendedorismo para transformar ideias em ação.'),
        array('titulo' => 'Curso de Inglês gratuito', 'texto' => 'Formação complementar para desenvolver novas competências.'),
      ),
      'faq_kicker' => 'Tire suas dúvidas',
      'faq_title' => 'Perguntas frequentes sobre os cursos de IA',
      'faq_items' => array(
        array(
          'pergunta' => 'O que é a Universidade IA UVA?',
          'resposta' => 'A Universidade IA UVA é uma iniciativa de formação em Inteligência Artificial da Universidade Veiga de Almeida. Ela reúne graduações e cursos gratuitos, com previsão de ampliação do portfólio.',
        ),
        array(
          'pergunta' => 'Quais graduações em Inteligência Artificial fazem parte do portfólio?',
          'resposta' => 'O portfólio inicial reúne Ciências de Dados e Inteligência Artificial, IA Aplicada e Agentes e Gestão de IA. Produção Audiovisual com IA e Automação e Robótica com IA estão previstas para abril de 2027.',
        ),
        array(
          'pergunta' => 'Preciso saber programar para estudar IA?',
          'resposta' => 'Há opções voltadas a dados e tecnologia e outras relacionadas à gestão e à aplicação prática da IA. Os requisitos específicos devem ser consultados na página de cada curso.',
        ),
        array(
          'pergunta' => 'Existem cursos gratuitos de Inteligência Artificial?',
          'resposta' => 'O portfólio contempla IA a seu favor, IA na Prática e IA e Empreendedorismo, além de cursos previstos para abril de 2027. Verifique a disponibilidade de inscrição em cada oferta.',
        ),
        array(
          'pergunta' => 'Como faço a inscrição?',
          'resposta' => 'Selecione o curso de interesse e consulte a página da formação para verificar modalidade, condições de ingresso e orientações de inscrição.',
        ),
      ),
      'cta_title' => 'O conhecimento que transforma o seu futuro.',
      'cta_text' => 'Conheça as graduações em Inteligência Artificial e descubra novas oportunidades de formação.',
      'cta_button_text' => 'Explorar graduações',
      'cta_button_url' => '#graduacoes',
    );
  }
}

$uia = uia_defaults();
$uiaCss = get_template_directory_uri() . '/template-part/universidade-ia/css/universidade-ia.css';
$uiaJs = get_template_directory_uri() . '/template-part/universidade-ia/js/universidade-ia.js';

$seoTitle = uia_text(uia_field('uia_seo_title'), $uia['seo_title']);
$seoDescription = uia_text(uia_field('uia_seo_description'), $uia['seo_description']);

add_action('wp_head', function () use ($seoTitle, $seoDescription) {
  echo '<meta name="description" content="' . esc_attr($seoDescription) . '" />' . "\n";
  echo '<meta property="og:title" content="' . esc_attr($seoTitle) . '" />' . "\n";
  echo '<meta property="og:description" content="' . esc_attr($seoDescription) . '" />' . "\n";
  echo '<meta property="og:type" content="website" />' . "\n";
}, 1);

add_filter('pre_get_document_title', function () use ($seoTitle) {
  return $seoTitle;
}, 20);

get_header();

$navItems = uia_rows('uia_nav', $uia['nav']);
$uiaSectionOrder = array('graduacoes', 'diferenciais', 'cursos-gratuitos', 'beneficios', 'faq');
usort($navItems, function ($a, $b) use ($uiaSectionOrder) {
  $anchorA = sanitize_title($a['ancora'] ?? '');
  $anchorB = sanitize_title($b['ancora'] ?? '');
  $posA = array_search($anchorA, $uiaSectionOrder, true);
  $posB = array_search($anchorB, $uiaSectionOrder, true);
  $posA = $posA === false ? 999 : $posA;
  $posB = $posB === false ? 999 : $posB;
  return $posA <=> $posB;
});
$heroImage = uia_image(uia_field('uia_hero_image', null), $uia['hero_image']['url'], $uia['hero_image']['alt']);
$gradCards = uia_rows('uia_grad_cards', $uia['grad_cards']);
$gradCourseCards = uia_graduation_cards($gradCards);
$gradSoon = uia_rows('uia_grad_soon_cards', $uia['grad_soon_cards']);
$gradPills = uia_rows('uia_grad_pills', $uia['grad_pills']);
$diffItems = uia_rows('uia_diff_items', $uia['diff_items']);
$freeCards = uia_rows('uia_free_cards', $uia['free_cards']);
$freeSoon = uia_rows('uia_free_soon_cards', $uia['free_soon_cards']);
$benefitItems = array_values(array_filter(
  uia_rows('uia_benefits_items', $uia['benefits_items']),
  function ($item) {
    $title = uia_text($item['titulo'] ?? '');
    return $title !== '' && stripos($title, 'gemini') === false;
  }
));
$benefitCount = count($benefitItems);
$faqItems = uia_rows('uia_faq_items', $uia['faq_items']);

$homeUrl = home_url('/');
$pageTitle = get_the_title() ?: 'Universidade IA UVA';
?>

<link rel="stylesheet" nowprocket href="<?php echo esc_url($uiaCss); ?>?ver=1.0.20">

<main class="uia-page" id="conteudo-universidade-ia">
  <nav class="uia-crumb" aria-label="Você está em">
    <div class="uia-wrap">
      <ol class="uia-crumb__list">
        <li><a href="<?php echo esc_url($homeUrl); ?>">Início</a></li>
        <li class="uia-crumb__sep" aria-hidden="true">&gt;</li>
        <li>Cursos e formação</li>
        <li class="uia-crumb__sep" aria-hidden="true">&gt;</li>
        <li class="uia-crumb__current"><?php echo esc_html($pageTitle); ?></li>
      </ol>
    </div>
  </nav>

  <section class="uia-hero" aria-labelledby="uia-hero-title">
    <div class="uia-wrap uia-hero__grid">
      <div>
        <h1 class="uia-hero__title" id="uia-hero-title">
          <?php echo esc_html(uia_text(uia_field('uia_hero_title'), $uia['hero_title'])); ?>
          <span><?php echo esc_html(uia_text(uia_field('uia_hero_title_highlight'), $uia['hero_title_highlight'])); ?></span>
        </h1>
        <p class="uia-hero__text"><?php echo esc_html(uia_text(uia_field('uia_hero_text'), $uia['hero_text'])); ?></p>
        <div class="uia-hero__actions">
          <?php
            $heroPrimaryText = uia_text(uia_field('uia_hero_cta_primary_text'), $uia['hero_cta_primary_text']);
            $heroPrimaryUrl = uia_text(uia_field('uia_hero_cta_primary_url'), $uia['hero_cta_primary_url']);
            $heroSecondaryText = uia_text(uia_field('uia_hero_cta_secondary_text'), $uia['hero_cta_secondary_text']);
            $heroSecondaryUrl = uia_text(uia_field('uia_hero_cta_secondary_url'), $uia['hero_cta_secondary_url']);
          ?>
          <?php if ($heroPrimaryText !== '') : ?>
            <a class="uia-btn uia-btn--primary" data-uia-cta="hero-graduacoes" <?php echo uia_link_attrs($heroPrimaryUrl); ?>>
              <?php echo esc_html($heroPrimaryText); ?> →
            </a>
          <?php endif; ?>
          <?php if ($heroSecondaryText !== '') : ?>
            <a class="uia-btn uia-btn--ghost" data-uia-cta="hero-gratuitos" <?php echo uia_link_attrs($heroSecondaryUrl); ?>>
              <?php echo esc_html($heroSecondaryText); ?> →
            </a>
          <?php endif; ?>
        </div>
      </div>
      <div class="uia-hero__media">
        <?php if (!empty($heroImage['url'])) : ?>
          <img class="uia-hero__photo" src="<?php echo esc_url($heroImage['url']); ?>" alt="<?php echo esc_attr($heroImage['alt']); ?>" width="640" height="420">
        <?php endif; ?>
        <?php $heroBadge = uia_text(uia_field('uia_hero_badge'), $uia['hero_badge']); ?>
        <?php if ($heroBadge !== '') : ?>
          <p class="uia-hero__badge"><?php echo esc_html($heroBadge); ?></p>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <nav class="uia-nav" aria-label="Seções da página">
    <div class="uia-wrap">
      <ul class="uia-nav__list">
        <?php foreach ($navItems as $item) :
          $label = uia_text($item['rotulo'] ?? '');
          $anchor = sanitize_title($item['ancora'] ?? '');
          if ($label === '' || $anchor === '') {
            continue;
          }
        ?>
          <li><a class="uia-nav__link" href="#<?php echo esc_attr($anchor); ?>"><?php echo esc_html($label); ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </nav>

  <section class="uia-section" id="graduacoes" aria-labelledby="uia-grad-title">
    <div class="uia-wrap">
      <div class="uia-section__head">
        <p class="uia-kicker"><?php echo esc_html(uia_text(uia_field('uia_grad_kicker'), $uia['grad_kicker'])); ?></p>
        <h2 class="uia-title" id="uia-grad-title"><?php echo esc_html(uia_text(uia_field('uia_grad_title'), $uia['grad_title'])); ?></h2>
        <p class="uia-lead"><?php echo esc_html(uia_text(uia_field('uia_grad_text'), $uia['grad_text'])); ?></p>
      </div>

      <?php if (!empty($gradPills)) : ?>
        <div class="uia-pills">
          <?php foreach ($gradPills as $pill) :
            $pillText = uia_text($pill['texto'] ?? '');
            if ($pillText === '') {
              continue;
            }
          ?>
            <span class="uia-pill"><?php echo esc_html($pillText); ?></span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div class="uia-courses-slider" data-uia-courses-slider data-count="<?php echo esc_attr((string) count($gradCourseCards)); ?>">
        <div class="swiper uia-courses-swiper">
          <div class="swiper-wrapper uia-courses">
        <?php foreach ($gradCourseCards as $course) :
          $courseTitle = uia_text($course['titulo'] ?? '');
          if ($courseTitle === '') {
            continue;
          }
        ?>
          <div class="swiper-slide">
          <article class="uia-course">
            <a class="uia-course__head" <?php echo uia_link_attrs($course['conhecer_url']); ?>>
              <span class="uia-course__label"><?php echo esc_html($course['tipo']); ?></span>
              <h3 class="uia-course__title"><?php echo esc_html($courseTitle); ?></h3>
            </a>
            <?php if (!empty($course['descricao_html'])) : ?>
              <div class="uia-course__desc"><?php echo wp_kses_post($course['descricao_html']); ?></div>
            <?php elseif ($course['descricao'] !== '') : ?>
              <p class="uia-course__desc"><?php echo esc_html($course['descricao']); ?></p>
            <?php endif; ?>
            <div class="uia-course__meta">
              <?php if ($course['modalidades'] !== '') : ?>
                <p class="uia-course__meta-item">
                  <span class="uia-course__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="8" r="3"/><circle cx="16" cy="9" r="2.4"/><path d="M3.5 19c.6-3 2.8-4.6 5.5-4.6S14 16 14.6 19"/><path d="M14.2 14.8c1.8.3 3.3 1.5 3.8 4.2"/></svg>
                  </span>
                  <?php echo esc_html($course['modalidades']); ?>
                </p>
              <?php endif; ?>
              <?php if ($course['duracao'] !== '') : ?>
                <p class="uia-course__meta-item">
                  <span class="uia-course__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/></svg>
                  </span>
                  <?php echo esc_html($course['duracao']); ?>
                </p>
              <?php endif; ?>
            </div>
            <?php if ($course['proxima_turma'] !== '') : ?>
              <div class="uia-course__next">
                <p class="uia-course__next-label">
                  <span class="uia-course__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="5" width="16" height="15" rx="2"/><path d="M8 3v4M16 3v4M4 10h16"/></svg>
                  </span>
                  Próxima Turma
                </p>
                <p class="uia-course__next-value"><?php echo esc_html($course['proxima_turma']); ?></p>
              </div>
            <?php endif; ?>
            <?php if ($course['diferencial_01'] !== '' || $course['diferencial_02'] !== '') : ?>
              <div class="uia-course__diffs">
                <?php if ($course['diferencial_01'] !== '') : ?>
                  <p><?php echo esc_html($course['diferencial_01']); ?></p>
                <?php endif; ?>
                <?php if ($course['diferencial_02'] !== '') : ?>
                  <p><?php echo esc_html($course['diferencial_02']); ?></p>
                <?php endif; ?>
              </div>
            <?php endif; ?>
            <div class="uia-course__actions">
              <a class="uia-course__btn uia-course__btn--ghost" data-uia-cta="grad-conhecer-<?php echo esc_attr(sanitize_title($courseTitle)); ?>" <?php echo uia_link_attrs($course['conhecer_url']); ?>>
                Conhecer curso
              </a>
              <a class="uia-course__btn uia-course__btn--pink" data-uia-cta="grad-inscrever-<?php echo esc_attr(sanitize_title($courseTitle)); ?>" <?php echo uia_link_attrs($course['inscricao_url'], true); ?>>
                <?php echo esc_html($course['inscricao_texto']); ?>
              </a>
            </div>
          </article>
          </div>
        <?php endforeach; ?>
          </div>
        </div>
        <button class="uia-courses-nav uia-courses-nav--prev" type="button" aria-label="Cursos anteriores">‹</button>
        <button class="uia-courses-nav uia-courses-nav--next" type="button" aria-label="Próximos cursos">›</button>
      </div>

      <div class="uia-soon">
        <div class="uia-soon__head">
          <h3 class="uia-soon__title"><?php echo esc_html(uia_text(uia_field('uia_grad_soon_title'), $uia['grad_soon_title'])); ?></h3>
          <p class="uia-soon__hint"><?php echo esc_html(uia_text(uia_field('uia_grad_soon_hint'), $uia['grad_soon_hint'])); ?></p>
        </div>
        <div class="uia-soon__grid">
          <?php foreach ($gradSoon as $card) :
            $title = uia_text($card['titulo'] ?? '');
            if ($title === '') {
              continue;
            }
            $ctaText = uia_text($card['cta_texto'] ?? '', 'Tenho interesse');
            $ctaUrl = uia_text($card['cta_url'] ?? '', '#informacoes-cursos');
          ?>
            <article class="uia-soon-card">
              <span class="uia-tag"><?php echo esc_html(uia_text($card['selo'] ?? '', 'Em breve')); ?></span>
              <h3 class="uia-soon-card__title"><?php echo esc_html($title); ?></h3>
              <p class="uia-soon-card__text"><?php echo esc_html(uia_text($card['descricao'] ?? '')); ?></p>
              <a class="uia-link" data-uia-cta="grad-soon-<?php echo esc_attr(sanitize_title($title)); ?>" <?php echo uia_link_attrs($ctaUrl, !empty($card['nova_aba'])); ?>>
                <?php echo esc_html($ctaText); ?> →
              </a>
            </article>
          <?php endforeach; ?>
        </div>
        <p class="uia-note"><?php echo esc_html(uia_text(uia_field('uia_grad_note'), $uia['grad_note'])); ?></p>
      </div>
    </div>
  </section>

  <section class="uia-section uia-section--muted" id="diferenciais" aria-labelledby="uia-diff-title">
    <div class="uia-wrap uia-diff">
      <div>
        <p class="uia-kicker"><?php echo esc_html(uia_text(uia_field('uia_diff_kicker'), $uia['diff_kicker'])); ?></p>
        <h2 class="uia-title" id="uia-diff-title"><?php echo esc_html(uia_text(uia_field('uia_diff_title'), $uia['diff_title'])); ?></h2>
        <p class="uia-lead"><?php echo esc_html(uia_text(uia_field('uia_diff_text'), $uia['diff_text'])); ?></p>
      </div>
      <div class="uia-diff__grid">
        <?php foreach ($diffItems as $item) :
          $title = uia_text($item['titulo'] ?? '');
          if ($title === '') {
            continue;
          }
        ?>
          <article class="uia-diff-item">
            <span class="uia-icon"><?php echo uia_icon_svg($item['icone'] ?? 'check'); ?></span>
            <h3 class="uia-diff-item__title"><?php echo esc_html($title); ?></h3>
            <p class="uia-diff-item__text"><?php echo esc_html(uia_text($item['texto'] ?? '')); ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="uia-section" id="cursos-gratuitos" aria-labelledby="uia-free-title">
    <div class="uia-wrap">
      <div class="uia-section__head">
        <p class="uia-kicker"><?php echo esc_html(uia_text(uia_field('uia_free_kicker'), $uia['free_kicker'])); ?></p>
        <h2 class="uia-title" id="uia-free-title"><?php echo esc_html(uia_text(uia_field('uia_free_title'), $uia['free_title'])); ?></h2>
        <p class="uia-lead"><?php echo esc_html(uia_text(uia_field('uia_free_text'), $uia['free_text'])); ?></p>
      </div>

      <div class="uia-cards">
        <?php foreach ($freeCards as $card) :
          $title = uia_text($card['titulo'] ?? '');
          if ($title === '') {
            continue;
          }
          $ctaText = uia_text($card['cta_texto'] ?? '', 'Ver inscrição');
          $ctaUrl = uia_text($card['cta_url'] ?? '', '#informacoes-cursos');
        ?>
          <article class="uia-card uia-free-card">
            <span class="uia-icon"><?php echo uia_icon_svg($card['icone'] ?? 'spark'); ?></span>
            <span class="uia-tag"><?php echo esc_html(uia_text($card['selo'] ?? '', 'Curso gratuito')); ?></span>
            <h3 class="uia-card__title"><?php echo esc_html($title); ?></h3>
            <p class="uia-card__text"><?php echo esc_html(uia_text($card['descricao'] ?? '')); ?></p>
            <div class="uia-card__foot">
              <a class="uia-link" data-uia-cta="free-<?php echo esc_attr(sanitize_title($title)); ?>" <?php echo uia_link_attrs($ctaUrl, !empty($card['nova_aba'])); ?>>
                <?php echo esc_html($ctaText); ?>
              </a>
              <span class="uia-link__arrow" aria-hidden="true">→</span>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <div class="uia-upcoming">
        <p class="uia-upcoming__label"><?php echo esc_html(uia_text(uia_field('uia_free_soon_label'), $uia['free_soon_label'])); ?></p>
        <?php foreach ($freeSoon as $item) :
          $title = uia_text($item['titulo'] ?? '');
          if ($title === '') {
            continue;
          }
        ?>
          <div class="uia-upcoming__item">
            <h3><?php echo esc_html($title); ?></h3>
            <p><?php echo esc_html(uia_text($item['descricao'] ?? '')); ?></p>
            <small><?php echo esc_html(uia_text($item['previsao'] ?? '')); ?></small>
          </div>
        <?php endforeach; ?>
      </div>
      <p class="uia-note"><?php echo esc_html(uia_text(uia_field('uia_free_note'), $uia['free_note'])); ?></p>
    </div>
  </section>

  <section class="uia-benefits" id="beneficios" aria-labelledby="uia-benefits-title">
    <div class="uia-wrap uia-benefits__grid" style="--uia-benefit-cols: <?php echo esc_attr((string) max(1, $benefitCount)); ?>">
      <div class="uia-benefits__intro">
        <h2 class="uia-benefits__title" id="uia-benefits-title"><?php echo esc_html(uia_text(uia_field('uia_benefits_title'), $uia['benefits_title'])); ?></h2>
        <p class="uia-benefits__text"><?php echo esc_html(uia_text(uia_field('uia_benefits_text'), $uia['benefits_text'])); ?></p>
      </div>
      <?php foreach ($benefitItems as $item) : ?>
        <article class="uia-benefit">
          <h3 class="uia-benefit__title"><?php echo esc_html(uia_text($item['titulo'] ?? '')); ?></h3>
          <p class="uia-benefit__text"><?php echo esc_html(uia_text($item['texto'] ?? '')); ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="uia-section" id="faq" aria-labelledby="uia-faq-title">
    <div class="uia-wrap">
      <div class="uia-section__head">
        <p class="uia-kicker"><?php echo esc_html(uia_text(uia_field('uia_faq_kicker'), $uia['faq_kicker'])); ?></p>
        <h2 class="uia-title" id="uia-faq-title"><?php echo esc_html(uia_text(uia_field('uia_faq_title'), $uia['faq_title'])); ?></h2>
      </div>
      <div class="uia-faq">
        <?php foreach ($faqItems as $index => $item) :
          $question = uia_text($item['pergunta'] ?? '');
          $answer = uia_text($item['resposta'] ?? '');
          if ($question === '') {
            continue;
          }
          $faqId = 'uia-faq-' . ((int) $index + 1);
        ?>
          <div class="uia-faq__item">
            <button class="uia-faq__button" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr($faqId); ?>">
              <span><?php echo esc_html($question); ?></span>
              <span class="uia-faq__icon" aria-hidden="true">+</span>
            </button>
            <div class="uia-faq__panel" id="<?php echo esc_attr($faqId); ?>" hidden>
              <?php echo esc_html($answer); ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

</main>

<div id="informacoes-cursos">
  <?php include get_template_directory() . '/doubts.php'; ?>
</div>
<?php include get_template_directory() . '/modais.php'; ?>

<?php
$faqSchema = array();
foreach ($faqItems as $item) {
  $question = uia_text($item['pergunta'] ?? '');
  $answer = uia_text($item['resposta'] ?? '');
  if ($question === '' || $answer === '') {
    continue;
  }
  $faqSchema[] = array(
    '@type' => 'Question',
    'name' => $question,
    'acceptedAnswer' => array(
      '@type' => 'Answer',
      'text' => $answer,
    ),
  );
}

$schema = array(
  '@context' => 'https://schema.org',
  '@graph' => array(
    array(
      '@type' => 'BreadcrumbList',
      'itemListElement' => array(
        array('@type' => 'ListItem', 'position' => 1, 'name' => 'Início', 'item' => $homeUrl),
        array('@type' => 'ListItem', 'position' => 2, 'name' => $pageTitle, 'item' => get_permalink()),
      ),
    ),
    array(
      '@type' => 'FAQPage',
      'mainEntity' => $faqSchema,
    ),
  ),
);
?>
<script type="application/ld+json"><?php echo wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script nowprocket src="<?php echo esc_url($uiaJs); ?>?ver=1.0.20"></script>

<?php get_footer(); ?>
