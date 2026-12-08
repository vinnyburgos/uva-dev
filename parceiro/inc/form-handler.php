<?php
/**
 * Handler do formulário de captação de parceiros (AJAX).
 *
 * Replica o disparo da página no ar (seja-nosso-parceiro-ead):
 * o mesmo admin-ajax, a ação send_be_our_partner e o e-mail
 * parceriaead@unijorge.edu.br.
 *
 * @package ParceirosNova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * O site no ar, onde o handler original já funciona.
 */
function ujpn_partner_endpoint() {
	return 'https://www.unijorge.edu.br/wp-admin/admin-ajax.php';
}

/**
 * Esta instalação é o WordPress da Unijorge.
 */
function ujpn_is_live_unijorge() {
	$host = strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	return in_array( $host, array( 'unijorge.edu.br', 'www.unijorge.edu.br' ), true );
}

/**
 * Mesmo e-mail enviado por send_be_our_partner_request() no tema.
 *
 * @param array $lead Campos name, email, tel, city, has_experience.
 */
function ujpn_send_partner_mail( $lead ) {
	$headers = array(
		'From: contato.unijorge@unijorge.edu.br',
		'Content-Type: text/html; charset=UTF-8',
	);

	$body  = '<br /><br />';
	$body .= 'Nome: ' . esc_html( $lead['name'] ) . '<br />';
	$body .= 'Email: ' . esc_html( $lead['email'] ) . '<br />';
	$body .= 'Responsável: <br />';
	$body .= 'Telefone:  ' . esc_html( $lead['tel'] ) . '<br />';
	$body .= 'Celular:  <br />';
	$body .= 'CEP:  <br />';
	$body .= 'Cidade:  ' . esc_html( $lead['city'] ) . '<br />';
	$body .= 'Experiência na área educacional:  ' . esc_html( $lead['has_experience'] ) . '<br /><br />';

	return wp_mail( 'parceriaead@unijorge.edu.br', 'Nova solicitação de parceiro EAD', $body, $headers );
}

/**
 * Encaminha o POST para o admin-ajax da página que já está no ar.
 *
 * @param array $lead Campos do formulário.
 */
function ujpn_forward_partner( $lead ) {
	$response = wp_remote_post(
		ujpn_partner_endpoint(),
		array(
			'timeout' => 20,
			'body'    => array(
				'action'          => 'send_be_our_partner',
				'name'            => $lead['name'],
				'email'           => $lead['email'],
				'tel'             => $lead['tel'],
				'mobile'          => '',
				'postcode'        => '',
				'city'            => $lead['city'],
				'has_experience'  => $lead['has_experience'],
				'responsavel'     => '',
			),
		)
	);

	if ( is_wp_error( $response ) ) {
		return false;
	}

	$code = (int) wp_remote_retrieve_response_code( $response );
	if ( $code < 200 || $code >= 300 ) {
		return false;
	}

	$body = trim( (string) wp_remote_retrieve_body( $response ) );
	$json = json_decode( $body, true );

	return 'ok' === $json || 'ok' === $body;
}

/**
 * Processa o envio do formulário de captação de parceiros.
 */
add_action( 'wp_ajax_ujpn_submit_form', 'ujpn_handle_form' );
add_action( 'wp_ajax_nopriv_ujpn_submit_form', 'ujpn_handle_form' );
function ujpn_handle_form() {
	$name = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	if ( '' === $name && isset( $_POST['nome'] ) ) {
		$name = sanitize_text_field( wp_unslash( $_POST['nome'] ) );
	}

	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';

	$tel = isset( $_POST['tel'] ) ? sanitize_text_field( wp_unslash( $_POST['tel'] ) ) : '';
	if ( '' === $tel && isset( $_POST['telefone'] ) ) {
		$tel = sanitize_text_field( wp_unslash( $_POST['telefone'] ) );
	}

	$city = isset( $_POST['city'] ) ? sanitize_text_field( wp_unslash( $_POST['city'] ) ) : '';
	if ( '' === $city && isset( $_POST['cidade'] ) ) {
		$city = sanitize_text_field( wp_unslash( $_POST['cidade'] ) );
	}

	$experience = isset( $_POST['has_experience'] ) ? sanitize_text_field( wp_unslash( $_POST['has_experience'] ) ) : '';
	if ( '' === $experience && isset( $_POST['experiencia'] ) ) {
		$experience = sanitize_text_field( wp_unslash( $_POST['experiencia'] ) );
	}
	if ( 'Não' === $experience ) {
		$experience = 'Nao';
	}

	if ( '' === $name || ! is_email( $email ) || '' === $city || '' === $experience ) {
		wp_send_json_error( array( 'message' => 'Preencha nome, e-mail, local e experiência.' ) );
	}

	$lead = array(
		'name'           => $name,
		'email'          => $email,
		'tel'            => $tel,
		'city'           => $city,
		'has_experience' => $experience,
	);

	$sent = false;

	if ( ujpn_is_live_unijorge() ) {
		$sent = ujpn_send_partner_mail( $lead );
	} else {
		$sent = ujpn_forward_partner( $lead );
		if ( ! $sent ) {
			$sent = ujpn_send_partner_mail( $lead );
		}
	}

	if ( $sent ) {
		wp_send_json_success( array( 'message' => 'Solicitação enviada com sucesso!' ) );
	}

	wp_send_json_error( array( 'message' => 'Ocorreu um erro. Por favor, tente novamente mais tarde.' ) );
}
