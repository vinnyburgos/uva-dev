<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/wp-load.php');

global $wpdb;

$q = isset($_POST['q']) ? sanitize_text_field($_POST['q']) : '';

if ($q !== '') {
    $results = $wpdb->get_results(
        $wpdb->prepare("SELECT * FROM empresas_convenio WHERE Nome LIKE %s", '%' . $wpdb->esc_like($q) . '%')
    );

    if ($results) {
        // Split into 3 columns
        $chunks = array_chunk($results, ceil(count($results) / 3));

        echo '<div class="columns">';
        for ($i = 0; $i < 3; $i++) {
            echo "<div class='column'>";
			if (!empty($chunks[$i])) {
                foreach ($chunks[$i] as $row) {
                    echo "<div class='card'>";
                    echo "<p> " . esc_html($row->Nome) . "</p>";
                    echo "</div>";
                }
            }
            echo "</div>";
        }
        echo '</div>';
    } else {
        echo "<p style='text-align:center;'>Nenhum resultado encontrado.</p>";
    }
}