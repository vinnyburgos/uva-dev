<?php
/**
 * Registro dos campos ACF da página "Parceiros Nova".
 *
 * Cada área do layout corresponde a um grupo de campos populáveis no
 * WordPress (via ACF). Os valores atuais do design (Figma) já estão
 * definidos como "default_value", de modo que a página já venha preenchida
 * e possa ser alterada diretamente no admin.
 *
 * @package ParceirosNova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Helper para montar um campo ACF de forma enxuta.
 *
 * @param string $name    Nome/chave do campo.
 * @param string $label   Rótulo.
 * @param string $type    Tipo ACF.
 * @param mixed  $default Valor padrão (conteúdo atual do design).
 * @param array  $extra   Configurações extras.
 */
function ujpn_field( $name, $label, $type = 'text', $default = '', $extra = array() ) {
	return array_merge(
		array(
			'key'           => 'field_' . $name,
			'name'          => $name,
			'label'         => $label,
			'type'          => $type,
			'default_value' => $default,
			'instructions'  => '',
			'required'      => 0,
		),
		$extra
	);
}

/**
 * Helper: obtém um campo com fallback para o valor padrão.
 */
function ujpn_get( $name, $default = '' ) {
	$value = function_exists( 'get_field' ) ? get_field( $name ) : null;
	if ( null === $value || '' === $value ) {
		return $default;
	}
	return $value;
}

/**
 * Botão visível por padrão. Só some quando o editor deixa o interruptor em Oculto.
 *
 * @param string $name Campo ACF true/false.
 * @return bool
 */
function ujpn_show( $name ) {
	$post_id = get_the_ID();
	if ( ! $post_id ) {
		$post_id = get_queried_object_id();
	}
	if ( ! $post_id || ! metadata_exists( 'post', $post_id, $name ) ) {
		return true;
	}
	$raw = get_post_meta( $post_id, $name, true );
	return in_array( (string) $raw, array( '1', 'true' ), true );
}

function ujpn_register_fields() {
	static $done = false;

	if ( $done || ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$done = true;

	$location = array(
		array(
			array(
				'param'    => 'page_template',
				'operator' => '==',
				'value'    => 'parceiro/template-parceiros-nova.php',
			),
		),
		array(
			array(
				'param'    => 'page_template',
				'operator' => '==',
				'value'    => 'template-parceiros-nova.php',
			),
		),
	);

	/* ---------------------------------------------------------------
	 * 1. HERO
	 * --------------------------------------------------------------- */
	acf_add_local_field_group( array(
		'key'   => 'group_ujpn_hero',
		'title' => 'Hero',
		'fields' => array(
			// ujpn_field( 'ujpn_hero_eyebrow', 'Selo acima do título', 'text', 'Parceria EAD' ),
			// ujpn_field( 'ujpn_hero_titulo_destaque', 'Título — parte destacada (verde)', 'text', 'Unijorge e cresça' ),
			ujpn_field(
				'ujpn_hero_titulo',
				'Título completo (use {destaque} para a parte destacada)',
				'text',
				'Seja um parceiro {destaque} com a gente'
			),
			ujpn_field(
				'ujpn_hero_texto',
				'Texto de apoio',
				'textarea',
				'Leve a excelência de uma das maiores instituições de ensino da Bahia para a sua cidade. Modelo de negócio rentável, suporte completo e alta demanda.',
				array( 'rows' => 4 )
			),
			ujpn_field( 'ujpn_hero_feature_1', 'Diferencial 1', 'text', 'Marca Consolidada' ),
			ujpn_field( 'ujpn_hero_feature_2', 'Diferencial 2', 'text', 'Modelo Flexível' ),
			ujpn_field( 'ujpn_hero_feature_3', 'Diferencial 3', 'text', 'Suporte Total' ),
			ujpn_field( 'ujpn_hero_imagem', 'Imagem do hero', 'image', '', array( 'return_format' => 'url' ) ),
			ujpn_field( 'ujpn_hero_bg', 'Imagem de fundo do hero (opcional)', 'image', '', array( 'return_format' => 'url' ) ),
		),
		'location' => $location,
		'menu_order' => 20,
	) );

	/* ---------------------------------------------------------------
	 * 2. POR QUE SER PARCEIRO (3 cards)
	 * --------------------------------------------------------------- */
	acf_add_local_field_group( array(
		'key'   => 'group_ujpn_porque',
		'title' => 'Por que ser parceiro',
		'fields' => array(
			ujpn_field( 'ujpn_porque_titulo', 'Título da seção', 'text', 'Porque ser um parceiro?' ),
			ujpn_field(
				'ujpn_porque_subtitulo',
				'Subtítulo',
				'textarea',
				'Ao escolher ser parceiro da Unijorge, você se conecta a uma instituição que muda destinos e amplia oportunidades.',
				array( 'rows' => 3 )
			),
			// Card 1
			ujpn_field( 'ujpn_card1_titulo', 'Card 1 — Título', 'text', 'Excelência reconhecida pelo MEC' ),
			ujpn_field( 'ujpn_card1_texto', 'Card 1 — Texto', 'textarea', 'Cursos reconhecidos e bem avaliados pelo Ministério da Educação, garantindo qualidade acadêmica.', array( 'rows' => 3 ) ),
			// Card 2
			ujpn_field( 'ujpn_card2_titulo', 'Card 2 — Título', 'text', 'Tradição e inovação na Bahia' ),
			ujpn_field( 'ujpn_card2_texto', 'Card 2 — Texto', 'textarea', 'Mais de 25 anos de história, aliando tradição acadêmica com as mais novas tecnologias educacionais.', array( 'rows' => 3 ) ),
			// Card 3
			ujpn_field( 'ujpn_card3_titulo', 'Card 3 — Título', 'text', 'Crescimento do EAD na região' ),
			ujpn_field( 'ujpn_card3_texto', 'Card 3 — Texto', 'textarea', 'Aposte no segmento que mais cresce no Brasil, com alta demanda por formação flexível e de qualidade.', array( 'rows' => 3 ) ),
		),
		'location' => $location,
		'menu_order' => 30,
	) );

	/* ---------------------------------------------------------------
	 * 3. MODELO FLEXÍVEL / MARCA FORTE (2 cards)
	 * --------------------------------------------------------------- */
	// acf_add_local_field_group( array(
	// 	'key'   => 'group_ujpn_diferenciais',
	// 	'title' => 'Parceiros Nova — Diferenciais (Modelo / Marca)',
	// 	'fields' => array(
	// 		ujpn_field( 'ujpn_diff1_titulo', 'Card 1 — Título', 'text', 'Modelo flexível de parceria' ),
	// 		ujpn_field( 'ujpn_diff1_texto', 'Card 1 — Texto', 'textarea', 'Opções de parceria adaptáveis ao seu perfil e estrutura atual, seja exclusiva ou compartilhada.', array( 'rows' => 4 ) ),
	// 		ujpn_field( 'ujpn_diff2_titulo', 'Card 2 — Título', 'text', 'Marca forte e reconhecida' ),
	// 		ujpn_field( 'ujpn_diff2_texto', 'Card 2 — Texto', 'textarea', 'Associe seu negócio a uma das marcas mais respeitadas e lembradas da Bahia.', array( 'rows' => 4 ) ),
	// 	),
	// 	'location' => $location,
	// 	'menu_order' => 40,
	// ) );

	/* ---------------------------------------------------------------
	 * 4. MODELO DE NEGÓCIO (texto + etapas)
	 * --------------------------------------------------------------- */
	acf_add_local_field_group( array(
		'key'   => 'group_ujpn_modelo',
		'title' => 'Modelo de Negócio',
		'fields' => array(
			ujpn_field( 'ujpn_modelo_titulo', 'Título', 'text', 'Modelo de negócio' ),
			ujpn_field(
				'ujpn_modelo_texto',
				'Texto introdutório',
				'textarea',
				'A Unijorge oferece modelos de parceria para operação de polos EAD com baixo investimento inicial e suporte completo para implantação, gestão e expansão. Dependendo do perfil do parceiro e da região, é possível optar por modelos mais exclusivos ou compartilhados, sempre com foco em sustentabilidade e crescimento contínuo.',
				array( 'rows' => 6 )
			),
			ujpn_field( 'ujpn_modelo_imagem', 'Foto de fundo', 'image', '', array(
				'return_format' => 'url',
				'preview_size'  => 'medium',
				'instructions'  => 'Foto atrás da caixa Modelos Flexíveis. Se ficar vazia, a página usa a imagem padrão.',
			) ),
			ujpn_field( 'ujpn_modelo_box_titulo', 'Caixa — Título', 'text', 'Modelos Flexíveis' ),
			ujpn_field( 'ujpn_modelo_box_texto', 'Caixa — Texto', 'textarea', 'Oferecemos opções de polos exclusivos ou compartilhados (store-in-store) para se adequar ao seu investimento.', array( 'rows' => 4 ) ),
			// Etapas
			ujpn_field( 'ujpn_etapa1_titulo', 'Etapa 1 — Título', 'text', 'Implantação' ),
			ujpn_field( 'ujpn_etapa1_texto', 'Etapa 1 — Texto', 'textarea', 'Suporte completo na escolha do local, padronização visual e treinamento inicial da equipe.', array( 'rows' => 3 ) ),
			ujpn_field( 'ujpn_etapa2_titulo', 'Etapa 2 — Título', 'text', 'Gestão' ),
			ujpn_field( 'ujpn_etapa2_texto', 'Etapa 2 — Texto', 'textarea', 'Acompanhamento próximo com consultores regionais e ferramentas de gestão acadêmica e comercial.', array( 'rows' => 3 ) ),
			ujpn_field( 'ujpn_etapa3_titulo', 'Etapa 3 — Título', 'text', 'Expansão' ),
			ujpn_field( 'ujpn_etapa3_texto', 'Etapa 3 — Texto', 'textarea', 'Estratégias conjuntas de marketing para captação de alunos e crescimento da base ativa.', array( 'rows' => 3 ) ),
			ujpn_field( 'ujpn_modelo_cta_texto', 'Texto do botão "Saiba mais"', 'text', 'Saiba mais' ),
			ujpn_field( 'ujpn_modelo_cta_link', 'Link do botão', 'text', '#' ),
			ujpn_field( 'ujpn_modelo_cta_exibir', 'Exibir botão "Saiba mais"', 'true_false', 1, array(
				'ui'          => 1,
				'ui_on_text'  => 'Visível',
				'ui_off_text' => 'Oculto',
			) ),
		),
		'location' => $location,
		'menu_order' => 50,
	) );

	/* ---------------------------------------------------------------
	 * 5. PERFIL DOS PARCEIROS (2 perfis)
	 * --------------------------------------------------------------- */
	acf_add_local_field_group( array(
		'key'   => 'group_ujpn_perfis',
		'title' => 'Perfil dos Parceiros',
		'fields' => array(
			ujpn_field( 'ujpn_perfis_titulo', 'Título', 'text', 'Perfil dos parceiros' ),
			ujpn_field(
				'ujpn_perfis_subtitulo',
				'Subtítulo',
				'textarea',
				'Identificamos dois perfis principais que possuem grande sinergia com o nosso modelo de negócio.',
				array( 'rows' => 3 )
			),
			ujpn_field( 'ujpn_perfil1_imagem', 'Perfil 1 — Imagem', 'image', '', array( 'return_format' => 'url' ) ),
			ujpn_field( 'ujpn_perfil1_titulo', 'Perfil 1 — Título', 'text', 'Profissionais da Educação' ),
			ujpn_field( 'ujpn_perfil1_texto', 'Perfil 1 — Texto', 'textarea', 'que desejam abrir o próprio negócio.', array( 'rows' => 2 ) ),
			ujpn_field( 'ujpn_perfil2_imagem', 'Perfil 2 — Imagem', 'image', '', array( 'return_format' => 'url' ) ),
			ujpn_field( 'ujpn_perfil2_titulo', 'Perfil 2 — Título', 'text', 'Empreendedores' ),
			ujpn_field( 'ujpn_perfil2_texto', 'Perfil 2 — Texto', 'textarea', 'com aderência a área de educação.', array( 'rows' => 2 ) ),
		),
		'location' => $location,
		'menu_order' => 60,
	) );

	/* ---------------------------------------------------------------
	 * 6. ATUAÇÃO / SOBRE A UNIJORGE
	 * --------------------------------------------------------------- */
	acf_add_local_field_group( array(
		'key'   => 'group_ujpn_sobre',
		'title' => 'Atuação / Sobre a Unijorge',
		'fields' => array(
			ujpn_field( 'ujpn_atuacao_titulo', 'Bloco Atuação — Título', 'text', 'Atuação' ),
			ujpn_field(
				'ujpn_atuacao_texto',
				'Bloco Atuação — Texto',
				'textarea',
				'A Unijorge é uma Instituição de Ensino Superior com mais de 25 anos de história, reconhecida pelo MEC entre as melhores do Brasil. Com presença consolidada em Salvador e no interior, estamos em plena expansão por meio de polos parceiros, levando ensino de qualidade, inovação e acesso à formação superior para novas regiões do Estado.',
				array( 'rows' => 6 )
			),
			ujpn_field( 'ujpn_atuacao_destaque', 'Bloco Atuação — Destaque', 'text', 'Bahia: Nosso território, nossa gente.' ),
			ujpn_field( 'ujpn_atuacao_imagem', 'Bloco Atuação — Foto', 'image', '', array(
				'return_format' => 'url',
				'preview_size'  => 'medium',
				'instructions'  => 'Foto à direita do texto. A legenda do destaque fica sobre ela. Se ficar vazia, a página usa a imagem padrão.',
			) ),
			ujpn_field( 'ujpn_sobre_titulo', 'Bloco Sobre — Título', 'text', 'Sobre a Unijorge' ),
			ujpn_field(
				'ujpn_sobre_texto',
				'Bloco Sobre — Texto',
				'textarea',
				'Na Unijorge, a educação é pensada para abrir caminhos. Há mais de 25 anos, formamos profissionais preparados para o mundo real, com cursos presenciais, semipresenciais e EAD, além de pós-graduação e MBA. Somos reconhecidos pelo MEC como uma das melhores Instituições de Ensino Superior do Brasil e, com orgulho, fazemos parte do patrimônio da Bahia.',
				array( 'rows' => 6 )
			),
			ujpn_field(
				'ujpn_sobre_texto2',
				'Bloco Sobre — Texto secundário',
				'textarea',
				'Com foco em inovação, qualidade e experiência do aluno, a Unijorge investe constantemente em tecnologia educacional, prática profissional e formação humanizada. Aqui, Mudamos Destinos.',
				array( 'rows' => 4 )
			),
			ujpn_field( 'ujpn_sobre_destaque', 'Bloco Sobre — Destaque', 'text', 'A Unijorge é uma marca consolidada no mercado' ),
			ujpn_field(
				'ujpn_sobre_capitulos',
				'Bloco Sobre — Capítulos (uma linha por item)',
				'textarea',
				"Todo o sucesso é resultado de uma história escrita em vários capítulos. Conheça alguns deles.",
				array( 'rows' => 4 )
			),
			array(
				'key'          => 'field_ujpn_midia_acc',
				'label'        => 'Foto e vídeo',
				'name'         => '',
				'type'         => 'accordion',
				'open'         => 1,
				'multi_expand' => 1,
				'instructions' => 'Os dois lados do mesmo bloco: a foto grande e o vídeo ao lado.',
			),
			ujpn_field( 'ujpn_sobre_imagem', 'Foto', 'image', '', array(
				'return_format' => 'url',
				'preview_size'  => 'medium',
				'instructions'  => 'Lado esquerdo. Se ficar vazia, a página usa a imagem padrão.',
				'wrapper'       => array( 'width' => '50' ),
			) ),
			ujpn_field( 'ujpn_video_thumb', 'Capa do vídeo', 'image', '', array(
				'return_format' => 'url',
				'preview_size'  => 'medium',
				'instructions'  => 'Lado direito, atrás do botão de reproduzir. Se ficar vazia, a página usa a capa do YouTube.',
				'wrapper'       => array( 'width' => '50' ),
			) ),
			ujpn_field( 'ujpn_video_url', 'URL do YouTube', 'url', '', array(
				'instructions' => 'Link que toca ao clicar em reproduzir.',
				'wrapper'      => array( 'width' => '70' ),
			) ),
			ujpn_field( 'ujpn_video_exibir', 'Botão de reproduzir', 'true_false', 1, array(
				'ui'          => 1,
				'ui_on_text'  => 'Visível',
				'ui_off_text' => 'Oculto',
				'wrapper'     => array( 'width' => '30' ),
			) ),
			array(
				'key'      => 'field_ujpn_midia_acc_end',
				'label'    => 'Fim da foto e do vídeo',
				'name'     => '',
				'type'     => 'accordion',
				'endpoint' => 1,
			),
		),
		'location' => $location,
		'menu_order' => 70,
	) );

	/* ---------------------------------------------------------------
	 * 7. DEPOIMENTOS (repetidor)
	 * --------------------------------------------------------------- */
	acf_add_local_field_group( array(
		'key'   => 'group_ujpn_depoimentos',
		'title' => 'Depoimentos',
		'fields' => array(
			ujpn_field( 'ujpn_dep_setas', 'Exibir setas do slide de depoimentos', 'true_false', 1, array(
				'ui'           => 1,
				'ui_on_text'   => 'Visível',
				'ui_off_text'  => 'Oculto',
				'instructions' => 'As setas só aparecem quando os cards estão em slide. Ocultar ainda permite arrastar.',
			) ),
			ujpn_field( 'ujpn_dep_titulo', 'Título da seção', 'text', 'Junte-se a um grupo de empreendedores de sucesso' ),
			ujpn_field( 'ujpn_dep_subtitulo', 'Subtítulo', 'text', 'São mais de 10 anos caminhando ao lado da Unijorge' ),
			ujpn_field(
				'ujpn_depoimentos',
				'Depoimentos',
				'repeater',
				'',
				array(
					'layout'       => 'block',
					'collapsed'    => 'field_ujpn_dep_item_nome',
					'button_label' => 'Adicionar depoimento',
					'instructions' => 'Cada pessoa abre em um acordeão. No desktop, o 4º depoimento em diante vira slide. No celular, o 2º em diante já vira slide.',
					'sub_fields'   => array(
						array(
							'key'   => 'field_ujpn_dep_item_nome',
							'label' => 'Nome',
							'name'  => 'nome',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_ujpn_dep_item_local',
							'label' => 'Local',
							'name'  => 'local',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_ujpn_dep_item_texto',
							'label' => 'Texto',
							'name'  => 'texto',
							'type'  => 'textarea',
							'rows'  => 5,
						),
						array(
							'key'           => 'field_ujpn_dep_item_foto',
							'label'         => 'Foto',
							'name'          => 'foto',
							'type'          => 'image',
							'return_format' => 'url',
							'preview_size'  => 'thumbnail',
						),
					),
				)
			),
		),
		'location' => $location,
		'menu_order' => 80,
	) );

	/* ---------------------------------------------------------------
	 * 8. FORMULÁRIO (CTA)
	 * --------------------------------------------------------------- */
	acf_add_local_field_group( array(
		'key'   => 'group_ujpn_form',
		'title' => 'Formulário (Captação)',
		'fields' => array(
			ujpn_field( 'ujpn_form_titulo', 'Título', 'text', 'Comece sua jornada de sucesso agora' ),
			ujpn_field(
				'ujpn_form_subtitulo',
				'Subtítulo',
				'textarea',
				'Não perca a oportunidade de ser um parceiro da Unijorge. Preencha o formulário abaixo e nossa equipe entrará em contato para tirar todas as suas dúvidas.',
				array( 'rows' => 3 )
			),
			ujpn_field( 'ujpn_form_email_destino', 'E-mail que recebe os leads', 'email', '' ),
			ujpn_field( 'ujpn_form_botao', 'Texto do botão enviar', 'text', 'Enviar' ),
			ujpn_field( 'ujpn_form_botao_hero', 'Exibir botão Enviar do formulário do topo', 'true_false', 1, array(
				'ui'          => 1,
				'ui_on_text'  => 'Visível',
				'ui_off_text' => 'Oculto',
			) ),
			ujpn_field( 'ujpn_form_botao_rodape', 'Exibir botão Enviar da faixa final', 'true_false', 1, array(
				'ui'          => 1,
				'ui_on_text'  => 'Visível',
				'ui_off_text' => 'Oculto',
			) ),
		),
		'location' => $location,
		'menu_order' => 90,
	) );

}

/**
 * O bloco do editor esconde os metaboxes do ACF neste tema. A página usa
 * só os campos, então o editor clássico deixa os grupos visíveis.
 *
 * @param bool    $use  Se o editor de blocos seria usado.
 * @param WP_Post $post Post sendo editado.
 * @return bool
 */
function ujpn_use_classic_editor( $use, $post ) {
	if ( ! ( $post instanceof WP_Post ) || 'page' !== $post->post_type ) {
		return $use;
	}

	$template = (string) get_page_template_slug( $post->ID );
	if ( $template && 'template-parceiros-nova.php' === basename( $template ) ) {
		return false;
	}

	return $use;
}

/**
 * A regra de template precisa bater com o arquivo mesmo quando o WordPress
 * guarda o caminho com a pasta (parceiro/template-parceiros-nova.php).
 *
 * @param bool  $match  Resultado original da regra.
 * @param array $rule   Regra de localização.
 * @param array $screen Contexto da tela.
 * @return bool
 */
function ujpn_match_template_rule( $match, $rule, $screen ) {
	$value = isset( $rule['value'] ) ? (string) $rule['value'] : '';
	if ( 'template-parceiros-nova.php' !== basename( $value ) || ! isset( $rule['operator'] ) || '==' !== $rule['operator'] ) {
		return $match;
	}

	$template = '';
	if ( ! empty( $screen['page_template'] ) ) {
		$template = (string) $screen['page_template'];
	} elseif ( ! empty( $screen['post_id'] ) ) {
		$template = (string) get_page_template_slug( (int) $screen['post_id'] );
	}

	if ( $template && 'template-parceiros-nova.php' === basename( wp_normalize_path( $template ) ) ) {
		return true;
	}

	return $match;
}

/**
 * Garante que o grupo local fique ativo e logo abaixo do título.
 *
 * @param array $group Grupo ACF.
 * @return array
 */
function ujpn_prepare_field_group( $group ) {
	if ( empty( $group['key'] ) || 0 !== strpos( (string) $group['key'], 'group_ujpn_' ) ) {
		return $group;
	}

	$group['active']         = true;
	$group['position']       = 'acf_after_title';
	$group['style']          = 'default';
	$group['show_in_rest']   = 1;
	$group['hide_on_screen'] = array();

	return $group;
}

/**
 * Se o editor de blocos ainda abrir, a área dos metaboxes precisa de altura.
 * Sem isso o ACF fica carregado, mas a faixa de baixo nasce com altura zero.
 */
function ujpn_admin_editor_layout() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'post' !== $screen->base || 'page' !== $screen->post_type ) {
		return;
	}

	$post_id = isset( $_GET['post'] ) ? (int) $_GET['post'] : 0;
	if ( ! $post_id ) {
		return;
	}

	$template = (string) get_page_template_slug( $post_id );
	if ( ! $template || 'template-parceiros-nova.php' !== basename( $template ) ) {
		return;
	}

	echo '<style>
		body.block-editor-page .interface-interface-skeleton__footer,
		body.block-editor-page .edit-post-layout__metaboxes,
		body.block-editor-page .edit-post-meta-boxes-area {
			flex: 1 1 auto !important;
			height: auto !important;
			min-height: 40vh !important;
			overflow: auto !important;
		}
	</style>';
}

/**
 * Os três depoimentos do layout, no texto do frame Desk.
 *
 * @return array<int, array<string, string>>
 */
function ujpn_depoimentos_padrao() {
	$rows = array(
		array(
			'nome'  => 'Monica Fernandes',
			'local' => 'Polo Salvador - Cajazeiras',
			'texto' => 'São mais de 10 anos caminhando ao lado da Unijorge, uma marca forte e de credibilidade. Mais que uma parceria, construímos uma história de apoio, confiança e vidas transformadas. Trabalhar com um suporte presente faz toda a diferença na nossa missão de educar e realizar sonhos.',
			'foto'  => '',
		),
		array(
			'nome'  => 'Nalva Araújo',
			'local' => 'Polo Serrinha',
			'texto' => '"Ser parceira da Unijorge me fez evoluir como gestora, como líder e como ser humano. Desenvolvi meu potencial, ampliei minha visão estratégica e, acima de tudo, tive a honra de contribuir com toda a Rede, fortalecendo o propósito de transformar vidas por meio da educação."',
			'foto'  => '',
		),
		array(
			'nome'  => 'Roberto Santos',
			'local' => 'Polo Camaçari',
			'texto' => '"Sou gestor educacional há 15 anos e nunca vi um suporte tão próximo. A Unijorge realmente se preocupa com o sucesso do parceiro."',
			'foto'  => '',
		),
	);

	$keyed = array();
	foreach ( $rows as $row ) {
		$keyed[] = array(
			'field_ujpn_dep_item_nome'  => $row['nome'],
			'field_ujpn_dep_item_local' => $row['local'],
			'field_ujpn_dep_item_texto' => $row['texto'],
			'field_ujpn_dep_item_foto'  => $row['foto'],
			'nome'                      => $row['nome'],
			'local'                     => $row['local'],
			'texto'                     => $row['texto'],
			'foto'                      => $row['foto'],
		);
	}
	return $keyed;
}

/**
 * Há pelo menos um depoimento com nome ou texto.
 *
 * @param mixed $value Valor do repetidor.
 * @return bool
 */
function ujpn_depoimentos_tem_conteudo( $value ) {
	if ( ! is_array( $value ) ) {
		return false;
	}
	foreach ( $value as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$nome  = isset( $row['nome'] ) ? $row['nome'] : ( isset( $row['field_ujpn_dep_item_nome'] ) ? $row['field_ujpn_dep_item_nome'] : '' );
		$texto = isset( $row['texto'] ) ? $row['texto'] : ( isset( $row['field_ujpn_dep_item_texto'] ) ? $row['field_ujpn_dep_item_texto'] : '' );
		if ( '' !== trim( (string) $nome ) || '' !== trim( (string) $texto ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Preenche o repetidor com os três depoimentos do layout enquanto não houver
 * linhas com conteúdo.
 *
 * @param mixed $value   Valor salvo.
 * @param int   $post_id ID do post.
 * @return mixed
 */
function ujpn_depoimentos_default_rows( $value, $post_id ) {
	unset( $post_id );
	if ( is_numeric( $value ) && (int) $value > 0 ) {
		return $value;
	}
	if ( ujpn_depoimentos_tem_conteudo( $value ) ) {
		return $value;
	}
	return ujpn_depoimentos_padrao();
}
add_filter( 'acf/load_value/name=ujpn_depoimentos', 'ujpn_depoimentos_default_rows', 10, 2 );

add_filter( 'acf/location/rule_match/page_template', 'ujpn_match_template_rule', 20, 3 );
add_filter( 'acf/location/rule_match/post_template', 'ujpn_match_template_rule', 20, 3 );
add_filter( 'acf/load_field_group', 'ujpn_prepare_field_group' );
add_filter( 'use_block_editor_for_post', 'ujpn_use_classic_editor', PHP_INT_MAX, 2 );
add_action( 'admin_head', 'ujpn_admin_editor_layout' );
add_action( 'acf/include_fields', 'ujpn_register_fields' );
add_action( 'acf/init', 'ujpn_register_fields' );

if ( did_action( 'acf/include_fields' ) || did_action( 'acf/init' ) ) {
	ujpn_register_fields();
}
