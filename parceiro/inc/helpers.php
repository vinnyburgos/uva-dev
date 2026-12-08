<?php
/**
 * Funções auxiliares e ícones SVG (inline) para o template.
 *
 * @package ParceirosNova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Diretório base do template (sem barra final).
 *
 * @return string Caminho absoluto do diretório do template.
 */
function ujpn_dir() {
	return rtrim( dirname( __DIR__ ), '/' );
}

/**
 * URL base do template (sem barra final).
 *
 * Deriva a URL a partir da localização física do arquivo, considerando que o
 * template está dentro do diretório do tema ativo (stylesheet).
 *
 * @return string URL absoluta do diretório do template.
 */
function ujpn_asset_url( $path = '' ) {
	$dir = wp_normalize_path( ujpn_dir() );

	$candidates = array(
		array(
			'dir' => wp_normalize_path( untrailingslashit( get_stylesheet_directory() ) ),
			'uri' => untrailingslashit( get_stylesheet_directory_uri() ),
		),
		array(
			'dir' => wp_normalize_path( untrailingslashit( get_template_directory() ) ),
			'uri' => untrailingslashit( get_template_directory_uri() ),
		),
	);

	$base = '';
	foreach ( $candidates as $candidate ) {
		if ( 0 === strpos( $dir, $candidate['dir'] ) ) {
			$rel  = ltrim( substr( $dir, strlen( $candidate['dir'] ) ), '/' );
			$base = $rel ? $candidate['uri'] . '/' . $rel : $candidate['uri'];
			break;
		}
	}

	if ( '' === $base ) {
		$base = untrailingslashit( get_stylesheet_directory_uri() );
	}

	return $path ? $base . '/' . ltrim( $path, '/' ) : $base;
}

/**
 * Verifica se a página atual usa o template "Parceiros Nova".
 *
 * @return bool
 */
function ujpn_is_template() {
	return is_page_template( 'parceiro/template-parceiros-nova.php' )
		|| is_page_template( 'template-parceiros-nova.php' );
}

/**
 * Ícones SVG usados nos diferenciais do hero.
 *
 * @param string $name Nome do ícone.
 * @return string SVG inline.
 */
function ujpn_icon( $name ) {
	$s = 'class="uj-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"';
	$icons = array(
		'check'    => '<svg ' . $s . '><circle cx="12" cy="12" r="9"/><path d="m8.5 12.2 2.4 2.4 4.6-5"/></svg>',
		'shield'   => '<svg ' . $s . '><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>',
		'award'    => '<svg ' . $s . '><circle cx="12" cy="8" r="6"/><path d="M8.21 13.89 7 22l5-3 5 3-1.21-8.12"/></svg>',
		'trend'    => '<svg ' . $s . '><path d="M16 7h6v6"/><path d="m22 7-8.5 8.5-5-5L2 17"/></svg>',
		'building' => '<svg ' . $s . '><path d="M9 3.5h6a1.5 1.5 0 0 1 1.5 1.5v5H19a1.5 1.5 0 0 1 1.5 1.5v8a1.5 1.5 0 0 1-1.5 1.5H5A1.5 1.5 0 0 1 3.5 19.5v-8A1.5 1.5 0 0 1 5 10h2.5V5A1.5 1.5 0 0 1 9 3.5z"/><path d="M10.2 7.4h3.6M10.2 11.2h3.6M10.2 15h3.6"/></svg>',
		'layout'   => '<svg ' . $s . '><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>',
		'cap'      => '<svg ' . $s . '><path d="M21.42 10.92a1 1 0 0 0-.02-1.84L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.83l8.57 3.91a2 2 0 0 0 1.66 0z"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/></svg>',
		'case'     => '<svg ' . $s . '><rect x="3.5" y="8" width="17" height="12" rx="2"/><path d="M8.5 8v12M15.5 8v12"/><path d="M9 8V6.2A1.7 1.7 0 0 1 10.7 4.5h2.6A1.7 1.7 0 0 1 15 6.2V8"/></svg>',
		'settings' => '<svg ' . $s . '><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>',
		'users'    => '<svg ' . $s . '><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
		'chart'    => '<svg ' . $s . '><path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="m19 9-5 5-4-4-3 3"/></svg>',
		'quote'    => '<svg class="uj-icon" width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M7.17 6C4.87 7.55 3.5 9.9 3.5 13.1V18h5.8v-5.6H6.7c.1-1.7.8-3 2.2-3.9L7.17 6zm9.5 0c-2.3 1.55-3.67 3.9-3.67 7.1V18h5.8v-5.6h-2.6c.1-1.7.8-3 2.2-3.9L16.67 6z"/></svg>',
		'arrow'    => '<svg ' . $s . ' width="16" height="16"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>',
		'chevron-left'  => '<svg ' . $s . ' width="18" height="18"><path d="m15 18-6-6 6-6"/></svg>',
		'chevron-right' => '<svg ' . $s . ' width="18" height="18"><path d="m9 18 6-6-6-6"/></svg>',
		'play'     => '<svg class="uj-icon" width="26" height="26" viewBox="0 0 24 24" fill="currentColor"><path d="M8.2 5.4a1.4 1.4 0 0 1 2.14-1.19l9.2 5.6a1.4 1.4 0 0 1 0 2.38l-9.2 5.6A1.4 1.4 0 0 1 8.2 16.6z"/></svg>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : $icons['check'];
}

/**
 * Imprime uma imagem ACF com fallback e alt opcional.
 *
 * @param string $field Nome do campo ACF (url) ou vazio.
 * @param string $alt   Texto alternativo.
 */
/**
 * Capa pública do YouTube quando o editor não enviou uma imagem.
 *
 * @param string $url Link do vídeo.
 * @return string
 */
function ujpn_youtube_thumb( $url ) {
	if ( ! is_string( $url ) || ! preg_match( '#(?:youtu\.be/|youtube\.com/(?:embed/|shorts/|live/)|[?&]v=)([\w-]{6,})#', $url, $match ) ) {
		return '';
	}
	return 'https://i.ytimg.com/vi/' . $match[1] . '/hqdefault.jpg';
}

function ujpn_default_image( $file ) {
	$path = ujpn_dir() . '/assets/img/' . ltrim( $file, '/' );
	if ( ! is_readable( $path ) ) {
		return '';
	}
	return ujpn_asset_url( 'assets/img/' . ltrim( $file, '/' ) );
}

function ujpn_image( $field, $alt = '' ) {
	$field = (string) $field;
	if ( $field && '' !== $field ) {
		echo '<img src="' . esc_url( $field ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy" />';
	}
}
