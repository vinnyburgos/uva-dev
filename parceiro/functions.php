<?php
/**
 * Parceiros Nova — bloco para o functions.php do tema.
 *
 * O WordPress não carrega este arquivo sozinho. Copie só o trecho entre
 * INÍCIO e FIM para o functions.php do tema ativo, depois do <?php que
 * já existe lá. Não copie a tag <?php deste arquivo.
 *
 * A pasta parceiro/ fica dentro do tema (filho ou pai):
 *   wp-content/themes/SEU-TEMA/parceiro/
 *
 * Esse bloco localiza a pasta e carrega o template inteiro: campos ACF,
 * CSS/JS e o envio do formulário.
 *
 * @package ParceirosNova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
 * INÍCIO — colar no functions.php do tema
 * ===================================================================== */

if ( ! function_exists( 'ujpn_load_template' ) ) {
	/**
	 * Puxa o template Parceiros Nova a partir da pasta parceiro/ do tema.
	 */
	function ujpn_load_template() {
		$candidates = array(
			get_stylesheet_directory() . '/parceiro/inc/bootstrap.php',
			get_template_directory() . '/parceiro/inc/bootstrap.php',
		);

		foreach ( $candidates as $bootstrap ) {
			if ( is_readable( $bootstrap ) ) {
				require_once $bootstrap;
				return;
			}
		}
	}
}

ujpn_load_template();

/* =====================================================================
 * FIM — Parceiros Nova
 * ===================================================================== */
