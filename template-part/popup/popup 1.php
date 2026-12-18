<?php
/**
 * Plugin Name: Popup
 * Description: Enfileira HTML, CSS e JS globalmente para o tema.
 * Author: Equipe LAB-WEB
 * Version: 1.1
 */

function uva_exit_popup_is_active() {
    return get_option('ativar_exit_popup') === '1';
}

function uva_exit_popup() {
    // Garante que a opção exista
    if (get_option('ativar_exit_popup') === false) {
        add_option('ativar_exit_popup', '0');
    }

    // Só carrega CSS/JS se o popup estiver ativo
    if (!uva_exit_popup_is_active()) {
        return;
    }

    $css_path = get_template_directory() . '/template-part/popup/css/popup-exit.css';
    $js_path  = get_template_directory() . '/template-part/popup/js/popup-exit.js';

    $css_uri = get_template_directory_uri() . '/template-part/popup/css/popup-exit.css';
    $js_uri  = get_template_directory_uri() . '/template-part/popup/js/popup-exit.js';

    wp_enqueue_style(
        'popup-exit',
        $css_uri,
        [],
        file_exists($css_path) ? filemtime($css_path) : '1.1'
    );

    wp_enqueue_script(
        'popup-exit',
        $js_uri,
        [],
        file_exists($js_path) ? filemtime($js_path) : '1.1',
        true
    );
}
add_action('wp_enqueue_scripts', 'uva_exit_popup');

/**
 * Insere o markup do popup no rodapé.
 */
function uva_exit_popup_markup() {
    if (!uva_exit_popup_is_active()) {
        return;
    }

    get_template_part('template-part/popup/popup-exit');
}
add_action('wp_footer', 'uva_exit_popup_markup');