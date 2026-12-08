<?php
/**
 * Bootstrap do template "Parceiros Nova".
 *
 * Centraliza tudo que precisa ser registrado no carregamento do tema:
 *   - helpers + campos ACF;
 *   - enfileiramento de CSS/JS (apenas em páginas com o template);
 *   - handler do formulário de captação (AJAX).
 *
 * Este arquivo é carregado pelo bloco ujpn_load_template() colado no
 * functions.php do tema ativo (veja parceiro/functions.php).
 *
 * @package ParceirosNova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * Helpers e campos ACF
 * ------------------------------------------------------------------------- */
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/acf-parceiros-nova.php';

/* -------------------------------------------------------------------------
 * Enfileiramento de assets (somente quando o template é usado)
 * ------------------------------------------------------------------------- */
if ( ! function_exists( 'ujpn_enqueue_assets' ) ) {
	function ujpn_enqueue_assets() {
		if ( ! ujpn_is_template() ) {
			return;
		}

		$style_deps = array( 'ujpn-swiper', 'ujpn-adobe' );
		wp_enqueue_style( 'ujpn-adobe', 'https://use.typekit.net/wbz3xtw.css', array(), null );

		wp_enqueue_style( 'ujpn-swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), '11' );
		wp_enqueue_style( 'ujpn-style', ujpn_asset_url( 'assets/css/parceiros-nova.css' ), $style_deps, '1.20.0' );
		wp_enqueue_script( 'ujpn-swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), '11', true );
		wp_enqueue_script( 'ujpn-script', ujpn_asset_url( 'assets/js/parceiros-nova.js' ), array( 'ujpn-swiper' ), '1.4.1', true );
		wp_localize_script(
			'ujpn-script',
			'ujpnConfig',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'ujpn_form' ),
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'ujpn_enqueue_assets' );

add_filter( 'body_class', 'ujpn_body_class' );
function ujpn_body_class( $classes ) {
	if ( function_exists( 'ujpn_is_template' ) && ujpn_is_template() ) {
		$classes[] = 'ujpn-landing';
	}
	return $classes;
}

/* -------------------------------------------------------------------------
 * Handler do formulário de captação (AJAX)
 * ------------------------------------------------------------------------- */
require_once __DIR__ . '/form-handler.php';
