<?php
/**
 * Template Name: Parceiros Nova
 *
 * Landing de captação de parceiros EAD, no desenho do frame Desk do Figma.
 *
 * @package ParceirosNova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/inc/bootstrap.php';

if ( ! function_exists( 'ujpn_depoimento_card' ) ) {
	/**
	 * Card de um depoimento.
	 *
	 * @param array $dep Texto, nome, local e foto.
	 */
	function ujpn_depoimento_card( $dep ) {
		?>
		<article class="uj-dep">
			<?php echo ujpn_icon( 'quote' ); ?>
			<blockquote><?php echo esc_html( $dep['texto'] ); ?></blockquote>
			<div class="uj-dep__who">
				<?php if ( ! empty( $dep['foto'] ) ) : ?>
					<img src="<?php echo esc_url( $dep['foto'] ); ?>" alt="<?php echo esc_attr( $dep['nome'] ); ?>" />
				<?php else : ?>
					<div class="uj-dep__avatar" aria-hidden="true"></div>
				<?php endif; ?>
				<strong><?php echo esc_html( $dep['nome'] ); ?></strong>
				<span><?php echo esc_html( $dep['local'] ); ?></span>
			</div>
		</article>
		<?php
	}
}

if ( ! function_exists( 'ujpn_form' ) ) {
	/**
	 * Formulário do hero (card) ou da faixa final (bar).
	 *
	 * @param string $prefix  Prefixo dos ids.
	 * @param string $variant card|bar.
	 */
	function ujpn_form( $prefix, $variant ) {
		$action = esc_url( admin_url( 'admin-ajax.php' ) );
		$page   = esc_attr( get_the_ID() );
		$nonce  = wp_nonce_field( 'ujpn_form', 'security', true, false );
		$grid   = 'bar' === $variant ? 'uj-fields uj-bar__grid' : 'uj-fields';
		$show   = ujpn_show( 'bar' === $variant ? 'ujpn_form_botao_rodape' : 'ujpn_form_botao_hero' );
		$label  = ujpn_get( 'ujpn_form_botao', 'Enviar' );
		?>
		<form class="<?php echo 'bar' === $variant ? 'uj-bar' : 'uj-panel'; ?>" method="post" action="<?php echo $action; ?>" data-ujpn-form>
			<?php if ( 'bar' === $variant ) : ?>
				<h3>Cadastre seus dados e entraremos em contato</h3>
			<?php else : ?>
				<h2>Cadastre seus dados e entraremos em contato</h2>
			<?php endif; ?>
			<div class="<?php echo esc_attr( $grid ); ?>">
				<input id="<?php echo esc_attr( $prefix ); ?>-nome" name="name" type="text" placeholder="Nome Completo" required />
				<input id="<?php echo esc_attr( $prefix ); ?>-email" name="email" type="email" placeholder="E-mail" required />
				<input id="<?php echo esc_attr( $prefix ); ?>-telefone" name="tel" type="tel" inputmode="tel" autocomplete="tel" placeholder="Número de telefone com DDD" />
				<input id="<?php echo esc_attr( $prefix ); ?>-cidade" name="city" type="text" placeholder="Local de interesse para abertura" required />
			</div>
			<div class="uj-ask">
				<span>Possui experiência na área educacional?</span>
				<label><input type="radio" name="has_experience" value="Sim" required /> Sim</label>
				<label><input type="radio" name="has_experience" value="Nao" /> Não</label>
			</div>
			<input type="hidden" name="action" value="ujpn_submit_form" />
			<input type="hidden" name="responsavel" value="" />
			<input type="hidden" name="mobile" value="" />
			<input type="hidden" name="postcode" value="" />
			<input type="hidden" name="ujpn_page_id" value="<?php echo $page; ?>" />
			<?php echo $nonce; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php if ( $show ) : ?>
				<button class="uj-btn uj-btn--teal" type="submit"><?php echo esc_html( $label ); ?> <?php echo ujpn_icon( 'arrow' ); ?></button>
			<?php endif; ?>
			<div class="uj-form__msg" data-ujpn-msg></div>
		</form>
		<?php
	}
}

get_header();

$hero_titulo = ujpn_get( 'ujpn_hero_titulo', "Seja um parceiro\nUnijorge e cresça\ncom a gente" );
$hero_destaque = ujpn_get( 'ujpn_hero_titulo_destaque', 'Unijorge e cresça' );
$hero_titulo = str_replace( '{destaque}', $hero_destaque, $hero_titulo );
$hero_texto = ujpn_get( 'ujpn_hero_texto', 'Leve a excelência de uma das maiores instituições de ensino da Bahia para a sua cidade. Modelo de negócio rentável, suporte completo e alta demanda.' );
$hero_f1 = ujpn_get( 'ujpn_hero_feature_1', 'Marca Consolidada' );
$hero_f2 = ujpn_get( 'ujpn_hero_feature_2', 'Modelo Flexível' );
$hero_f3 = ujpn_get( 'ujpn_hero_feature_3', 'Suporte Total' );
$hero_bg = ujpn_get( 'ujpn_hero_bg', '' );
if ( ! $hero_bg ) {
	$hero_bg = ujpn_get( 'ujpn_hero_imagem', '' );
}
if ( ! $hero_bg ) {
	$hero_bg = ujpn_default_image( 'hero.jpg' );
}

$porque_titulo = ujpn_get( 'ujpn_porque_titulo', 'Porque ser um parceiro?' );
$porque_subtitulo = ujpn_get( 'ujpn_porque_subtitulo', 'Ao escolher ser parceiro da Unijorge, você se conecta a uma instituição que muda destinos e amplia oportunidades.' );
$cards = array(
	array( 'award', ujpn_get( 'ujpn_card1_titulo', 'Excelência reconhecida pelo MEC' ), ujpn_get( 'ujpn_card1_texto', 'Cursos reconhecidos e bem avaliados pelo Ministério da Educação, garantindo qualidade acadêmica.' ) ),
	array( 'building', ujpn_get( 'ujpn_card2_titulo', 'Tradição e inovação na Bahia' ), ujpn_get( 'ujpn_card2_texto', 'Mais de 25 anos de história, aliando tradição acadêmica com as mais novas tecnologias educacionais.' ) ),
	array( 'trend', ujpn_get( 'ujpn_card3_titulo', 'Crescimento do EAD na região' ), ujpn_get( 'ujpn_card3_texto', 'Aposte no segmento que mais cresce no Brasil, com alta demanda por formação flexível e de qualidade.' ) ),
	array( 'layout', ujpn_get( 'ujpn_diff1_titulo', 'Modelo flexível de parceria' ), ujpn_get( 'ujpn_diff1_texto', 'Opções de parceria adaptáveis ao seu perfil e estrutura atual, seja exclusiva ou compartilhada.' ) ),
	array( 'shield', ujpn_get( 'ujpn_diff2_titulo', 'Marca forte e reconhecida' ), ujpn_get( 'ujpn_diff2_texto', 'Associe seu negócio a uma das marcas mais respeitadas e lembradas da Bahia.' ) ),
);

$m_titulo = ujpn_get( 'ujpn_modelo_titulo', 'Modelo de negócio' );
$m_texto = ujpn_get( 'ujpn_modelo_texto', 'A Unijorge oferece modelos de parceria para operação de polos EAD com baixo investimento inicial e suporte completo para implantação, gestão e expansão. Dependendo do perfil do parceiro e da região, é possível optar por modelos mais exclusivos ou compartilhados, sempre com foco em sustentabilidade e crescimento contínuo.' );
$m_img = ujpn_get( 'ujpn_modelo_imagem', '' ) ?: ujpn_default_image( 'campus.jpg' );
$m_box_t = ujpn_get( 'ujpn_modelo_box_titulo', 'Modelos Flexíveis' );
$m_box_x = ujpn_get( 'ujpn_modelo_box_texto', 'Oferecemos opções de polos exclusivos ou compartilhados (store-in-store) para se adequar ao seu investimento.' );
$steps = array(
	array( 'settings', ujpn_get( 'ujpn_etapa1_titulo', 'Implantação' ), ujpn_get( 'ujpn_etapa1_texto', 'Suporte completo na escolha do local, padronização visual e treinamento inicial da equipe.' ) ),
	array( 'users', ujpn_get( 'ujpn_etapa2_titulo', 'Gestão' ), ujpn_get( 'ujpn_etapa2_texto', 'Acompanhamento próximo com consultores regionais e ferramentas de gestão acadêmica e comercial.' ) ),
	array( 'chart', ujpn_get( 'ujpn_etapa3_titulo', 'Expansão' ), ujpn_get( 'ujpn_etapa3_texto', 'Estratégias conjuntas de marketing para captação de alunos e crescimento da base ativa.' ) ),
);
$m_cta_t = ujpn_get( 'ujpn_modelo_cta_texto', 'Saiba mais' );
$m_cta_l = ujpn_get( 'ujpn_modelo_cta_link', '#ujpn-form' );

$p_titulo = ujpn_get( 'ujpn_perfis_titulo', 'Perfil dos parceiros' );
$p_subtitulo = ujpn_get( 'ujpn_perfis_subtitulo', 'Identificamos dois perfis principais que possuem grande sinergia com o nosso modelo de negócio.' );
$pf1_img = ujpn_get( 'ujpn_perfil1_imagem', '' ) ?: ujpn_default_image( 'perfil-educacao.jpg' );
$pf1_t = ujpn_get( 'ujpn_perfil1_titulo', 'Profissionais da Educação' );
$pf1_x = ujpn_get( 'ujpn_perfil1_texto', 'que desejam abrir o próprio negócio.' );
$pf2_img = ujpn_get( 'ujpn_perfil2_imagem', '' ) ?: ujpn_default_image( 'perfil-empreendedor.jpg' );
$pf2_t = ujpn_get( 'ujpn_perfil2_titulo', 'Empreendedores' );
$pf2_x = ujpn_get( 'ujpn_perfil2_texto', 'com aderência à área de educação.' );

$atu_titulo = ujpn_get( 'ujpn_atuacao_titulo', 'Atuação' );
$atu_texto = ujpn_get( 'ujpn_atuacao_texto', 'A Unijorge é uma Instituição de Ensino Superior com mais de 25 anos de história, reconhecida pelo MEC entre as melhores do Brasil. Com presença consolidada em Salvador e no interior, estamos em plena expansão por meio de polos parceiros, levando ensino de qualidade, inovação e acesso à formação superior para novas regiões do Estado.' );
$atu_destaque = ujpn_get( 'ujpn_atuacao_destaque', 'Bahia: Nosso território, nossa gente.' );
$atu_img = ujpn_get( 'ujpn_atuacao_imagem', '' ) ?: ujpn_default_image( 'atuacao.jpg' );
$sobre_titulo = ujpn_get( 'ujpn_sobre_titulo', 'Sobre a Unijorge' );
$sobre_texto = ujpn_get( 'ujpn_sobre_texto', 'Na Unijorge, a educação é pensada para abrir caminhos. Há mais de 25 anos, formamos profissionais preparados para o mundo real, com cursos presenciais, semipresenciais e EAD, além de pós-graduação e MBA. Somos reconhecidos pelo MEC como uma das melhores Instituições de Ensino Superior do Brasil e, com orgulho, fazemos parte do patrimônio da Bahia.' );
$sobre_texto2 = ujpn_get( 'ujpn_sobre_texto2', 'Com foco em inovação, qualidade e experiência do aluno, a Unijorge investe constantemente em tecnologia educacional, prática profissional e formação humanizada. Aqui, Mudamos Destinos.' );
$sobre_destaque = ujpn_get( 'ujpn_sobre_destaque', 'A Unijorge é uma marca consolidada no mercado' );
$sobre_caps = ujpn_get( 'ujpn_sobre_capitulos', 'Todo o sucesso é resultado de uma história escrita em vários capítulos. Conheça alguns deles.' );
$campus = ujpn_default_image( 'campus.jpg' );
$sobre_img = ujpn_get( 'ujpn_sobre_imagem', '' ) ?: $campus;
$sobre_video = ujpn_get( 'ujpn_video_url', '' );
$sobre_thumb = ujpn_get( 'ujpn_video_thumb', '' );
if ( ! $sobre_thumb ) {
	$sobre_thumb = ujpn_youtube_thumb( $sobre_video );
}

$dep_titulo   = ujpn_get( 'ujpn_dep_titulo', 'Junte-se a um grupo de empreendedores de sucesso' );
$dep_rows     = function_exists( 'get_field' ) ? get_field( 'ujpn_depoimentos' ) : array();
if ( ! ujpn_depoimentos_tem_conteudo( $dep_rows ) ) {
	$dep_rows = ujpn_depoimentos_padrao();
}
$depoimentos  = array();
foreach ( $dep_rows as $row ) {
	if ( ! is_array( $row ) ) {
		continue;
	}
	$foto = isset( $row['foto'] ) ? $row['foto'] : ( isset( $row['field_ujpn_dep_item_foto'] ) ? $row['field_ujpn_dep_item_foto'] : '' );
	if ( is_array( $foto ) ) {
		$foto = isset( $foto['url'] ) ? $foto['url'] : '';
	}
	$texto = isset( $row['texto'] ) ? trim( (string) $row['texto'] ) : '';
	$nome  = isset( $row['nome'] ) ? trim( (string) $row['nome'] ) : '';
	$local = isset( $row['local'] ) ? (string) $row['local'] : '';
	if ( '' === $texto && isset( $row['field_ujpn_dep_item_texto'] ) ) {
		$texto = trim( (string) $row['field_ujpn_dep_item_texto'] );
	}
	if ( '' === $nome && isset( $row['field_ujpn_dep_item_nome'] ) ) {
		$nome = trim( (string) $row['field_ujpn_dep_item_nome'] );
	}
	if ( '' === $local && isset( $row['field_ujpn_dep_item_local'] ) ) {
		$local = (string) $row['field_ujpn_dep_item_local'];
	}
	if ( '' === $texto && '' === $nome ) {
		continue;
	}
	$depoimentos[] = array(
		'texto' => $texto,
		'nome'  => $nome,
		'local' => $local,
		'foto'  => (string) $foto,
	);
}
$dep_total = count( $depoimentos );
$dep_mode  = $dep_total > 3 ? 'slider' : 'grid';

$form_titulo = ujpn_get( 'ujpn_form_titulo', 'Comece sua jornada de sucesso agora' );
$form_subtitulo = ujpn_get( 'ujpn_form_subtitulo', 'Não perca a oportunidade de ser um parceiro da Unijorge. Preencha o formulário abaixo e nossa equipe entrará em contato para tirar todas as suas dúvidas.' );
?>

<div class="uj-page" id="topo">
	<section class="uj-hero"<?php echo $hero_bg ? ' style="background-image:url(' . esc_url( $hero_bg ) . ')"' : ''; ?>>
		<div class="uj-wrap uj-hero__inner">
			<div>
				<h1><?php echo nl2br( esc_html( $hero_titulo ) ); ?></h1>
				<p class="uj-hero__text"><?php echo esc_html( $hero_texto ); ?></p>
				<ul class="uj-checks">
					<li><span class="uj-dot"><?php echo ujpn_icon( 'check' ); ?></span><?php echo esc_html( $hero_f1 ); ?></li>
					<li><span class="uj-dot"><?php echo ujpn_icon( 'check' ); ?></span><?php echo esc_html( $hero_f2 ); ?></li>
					<li><span class="uj-dot"><?php echo ujpn_icon( 'check' ); ?></span><?php echo esc_html( $hero_f3 ); ?></li>
				</ul>
			</div>
			<?php ujpn_form( 'ujpn-hero', 'card' ); ?>
		</div>
	</section>

	<section class="uj-porque" id="porque">
		<div class="uj-wrap">
			<h2><?php echo esc_html( $porque_titulo ); ?></h2>
			<p class="uj-lead"><?php echo esc_html( $porque_subtitulo ); ?></p>
			<div class="uj-cards uj-cards--3">
				<?php foreach ( array_slice( $cards, 0, 3 ) as $card ) : ?>
					<article class="uj-info">
						<div class="uj-info__icon"><?php echo ujpn_icon( $card[0] ); ?></div>
						<h3><?php echo esc_html( $card[1] ); ?></h3>
						<p><?php echo esc_html( $card[2] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
			<div class="uj-cards uj-cards--2">
				<?php foreach ( array_slice( $cards, 3 ) as $card ) : ?>
					<article class="uj-info">
						<div class="uj-info__icon"><?php echo ujpn_icon( $card[0] ); ?></div>
						<h3><?php echo esc_html( $card[1] ); ?></h3>
						<p><?php echo esc_html( $card[2] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="uj-modelo" id="modelo">
		<div class="uj-wrap">
			<div class="uj-modelo__layout">
				<div class="uj-modelo__media">
					<div class="uj-modelo__photo"<?php echo $m_img ? ' style="background-image:url(' . esc_url( $m_img ) . ')"' : ''; ?>></div>
					<article class="uj-flex-card">
						<h3><?php echo esc_html( $m_box_t ); ?></h3>
						<p><?php echo esc_html( $m_box_x ); ?></p>
					</article>
				</div>
				<div>
					<h2><?php echo esc_html( $m_titulo ); ?></h2>
					<p class="uj-modelo__copy"><?php echo esc_html( $m_texto ); ?></p>
					<div class="uj-steps">
						<?php foreach ( $steps as $step ) : ?>
							<div class="uj-step">
								<div class="uj-step__icon"><?php echo ujpn_icon( $step[0] ); ?></div>
								<div>
									<h4><?php echo esc_html( $step[1] ); ?></h4>
									<p><?php echo esc_html( $step[2] ); ?></p>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
					<?php if ( ujpn_show( 'ujpn_modelo_cta_exibir' ) ) : ?>
						<a class="uj-btn uj-btn--navy" href="<?php echo esc_url( $m_cta_l ); ?>"><?php echo esc_html( $m_cta_t ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

	<section class="uj-perfis" id="perfil">
		<div class="uj-wrap">
			<h2><?php echo esc_html( $p_titulo ); ?></h2>
			<p class="uj-lead"><?php echo esc_html( $p_subtitulo ); ?></p>
			<div class="uj-perfil-grid">
				<article class="uj-perfil">
					<?php if ( $pf1_img ) : ?><img src="<?php echo esc_url( $pf1_img ); ?>" alt="<?php echo esc_attr( $pf1_t ); ?>" /><?php endif; ?>
					<div class="uj-perfil__body">
						<?php echo ujpn_icon( 'cap' ); ?>
						<div><h3><?php echo esc_html( $pf1_t ); ?></h3><p><?php echo esc_html( $pf1_x ); ?></p></div>
					</div>
				</article>
				<article class="uj-perfil">
					<?php if ( $pf2_img ) : ?><img src="<?php echo esc_url( $pf2_img ); ?>" alt="<?php echo esc_attr( $pf2_t ); ?>" /><?php endif; ?>
					<div class="uj-perfil__body">
						<?php echo ujpn_icon( 'case' ); ?>
						<div><h3><?php echo esc_html( $pf2_t ); ?></h3><p><?php echo esc_html( $pf2_x ); ?></p></div>
					</div>
				</article>
			</div>
		</div>
	</section>

	<section class="uj-atuacao">
		<div class="uj-wrap uj-split">
			<div>
				<h2><?php echo esc_html( $atu_titulo ); ?></h2>
				<p class="uj-prose"><?php echo esc_html( $atu_texto ); ?></p>
			</div>
			<figure class="uj-photo"<?php echo $atu_img ? ' style="background-image:url(' . esc_url( $atu_img ) . ')"' : ''; ?>>
				<figcaption><?php echo esc_html( $atu_destaque ); ?></figcaption>
			</figure>
		</div>
	</section>

	<section class="uj-sobre">
		<div class="uj-wrap">
			<div class="uj-split">
				<div>
					<h2><?php echo esc_html( $sobre_titulo ); ?></h2>
					<div class="uj-prose">
						<p><?php echo esc_html( $sobre_texto ); ?></p>
						<p><?php echo esc_html( $sobre_texto2 ); ?></p>
					</div>
				</div>
				<article class="uj-note">
					<h3><?php echo esc_html( $sobre_destaque ); ?></h3>
					<p><?php echo esc_html( $sobre_caps ); ?></p>
				</article>
			</div>
			<div class="uj-media-row">
				<div class="uj-photo"<?php echo $sobre_img ? ' style="background-image:url(' . esc_url( $sobre_img ) . ')"' : ''; ?>></div>
				<?php if ( ujpn_show( 'ujpn_video_exibir' ) ) : ?>
					<div class="uj-video" data-video="<?php echo esc_url( $sobre_video ); ?>">
						<?php if ( $sobre_thumb ) : ?>
							<img class="uj-video__thumb" src="<?php echo esc_url( $sobre_thumb ); ?>" alt="" />
						<?php endif; ?>
						<button class="uj-video__play" type="button" data-ujpn-play aria-label="Reproduzir vídeo"><?php echo ujpn_icon( 'play' ); ?></button>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="uj-deps">
		<div class="uj-wrap">
			<h2><?php echo esc_html( $dep_titulo ); ?></h2>
			<?php if ( $dep_total > 1 ) : ?>
				<div class="uj-dep-slider" data-ujpn-deps data-mode="<?php echo esc_attr( $dep_mode ); ?>" data-count="<?php echo esc_attr( $dep_total ); ?>" style="--uj-dep-count: <?php echo esc_attr( min( 3, $dep_total ) ); ?>">
					<div class="swiper">
						<div class="swiper-wrapper">
							<?php foreach ( $depoimentos as $dep ) : ?>
								<div class="swiper-slide">
									<?php ujpn_depoimento_card( $dep ); ?>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
					<?php if ( ujpn_show( 'ujpn_dep_setas' ) ) : ?>
						<div class="uj-dep-nav">
							<button class="uj-dep-nav__btn" type="button" data-ujpn-dep-prev aria-label="Depoimento anterior"><?php echo ujpn_icon( 'chevron-left' ); ?></button>
							<button class="uj-dep-nav__btn" type="button" data-ujpn-dep-next aria-label="Próximo depoimento"><?php echo ujpn_icon( 'chevron-right' ); ?></button>
						</div>
					<?php endif; ?>
				</div>
			<?php else : ?>
				<div class="uj-dep-single">
					<?php foreach ( $depoimentos as $dep ) : ?>
						<?php ujpn_depoimento_card( $dep ); ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section class="uj-cta" id="ujpn-form">
		<div class="uj-wrap">
			<h2><?php echo esc_html( $form_titulo ); ?></h2>
			<p class="uj-lead"><?php echo esc_html( $form_subtitulo ); ?></p>
			<?php ujpn_form( 'ujpn-bar', 'bar' ); ?>
		</div>
	</section>
</div>

<?php
get_footer();
