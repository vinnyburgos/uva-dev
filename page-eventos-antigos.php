<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Eventos - Passados ?>

<main class="page page--template">

  <?php get_template_part('components/header', 'page', array('titleHeader' => $titleHeader)); ?>

  <section class="events">
    <div class="events__container">
      <div class="events__filters">
        <div class="events__filter-container input-container input-container--search">
          <input name="event-name" id="event-search" type="text" class="input-search"
            placeholder="Você pode começar buscando pelo termo que desejar">
          <div class="input-container__button input-container__button--search input-container__button--search-active"></div>
          <div class="input-container__button input-container__button--clear input-container__button--clear">X</div>
        </div>
      </div>
    </div>
  </section>

  <div class="event-list">
    <div class="event-list__container">
      <div class="event-list__all">

<?php
function format_to_brazilian_date($date_string) {
    if (!$date_string) return 'N/A';
    $date_string = str_replace('-', '/', $date_string);
    $date = DateTime::createFromFormat('d/m/Y', $date_string);
    if (!$date) {
        $date = DateTime::createFromFormat('d-m-Y', str_replace('/', '-', $date_string));
    }
    return $date ? $date->format('d/m/Y') : $date_string;
}

function get_portuguese_month($month_number) {
    $months = [
        '01' => 'Janeiro', '02' => 'Fevereiro', '03' => 'Março', '04' => 'Abril',
        '05' => 'Maio', '06' => 'Junho', '07' => 'Julho', '08' => 'Agosto',
        '09' => 'Setembro', '10' => 'Outubro', '11' => 'Novembro', '12' => 'Dezembro',
    ];
    return $months[$month_number] ?? '';
}

$args = [
    'post_type'      => 'evento',
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'ASC',
];

$eventos = new WP_Query($args);
$hoje = new DateTime(); // Data e hora atual
$hoje->setTime(0, 0, 0); // Zera o horário para comparar apenas os dias

if ($eventos->have_posts()) {
    $grouped_events = [];

    while ($eventos->have_posts()) {
        $eventos->the_post();
        $post_id = get_the_ID();
        $tipo_data = get_field('tipo_de_data_de_evento', $post_id);
        $permalink = get_permalink($post_id);

        $raw_date = null;
        if ($tipo_data === 'single') {
            $raw_date = get_field('dia_do_evento', $post_id);
        } elseif ($tipo_data === 'many') {
            // Para eventos passados, checamos a data de TÉRMINO. 
            // Se o evento termina hoje ou no futuro, ele não é um evento passado.
            $raw_date = get_field('termino_do_evento', $post_id);
        }

        if (!$raw_date) continue;

        $date_clean = str_replace('/', '-', $raw_date);
        $date = DateTime::createFromFormat('d-m-Y', $date_clean);
        
        if (!$date) continue;
        $date->setTime(0, 0, 0);

        // --- FILTRO DE DATAS PASSADAS ---
        // Se a data do evento for MAIOR ou IGUAL a hoje, ignora (não entra na lista de passados)
        if ($date >= $hoje) {
            continue;
        }

        $year_key = $date->format('Y');
        $month_key = $date->format('m');
        $month_label = get_portuguese_month($month_key);

        $formatted_start = format_to_brazilian_date(get_field($tipo_data === 'single' ? 'dia_do_evento' : 'inicio_do_evento', $post_id));
        $info = "<strong><a href=\"$permalink\" target=\"_blank\">" . get_the_title() . "</a></strong><br>";

        if ($tipo_data === 'single') {
            $info .= "Dia do evento: " . $formatted_start . "<br>";
        } elseif ($tipo_data === 'many') {
            $end_date = get_field('termino_do_evento', $post_id);
            $formatted_end = format_to_brazilian_date($end_date);
            $info .= "Início: $formatted_start<br>";
            $info .= "Término: $formatted_end<br>";
        }

        $grouped_events[$year_key][$month_key]['label'] = $month_label;
        $grouped_events[$year_key][$month_key]['events'][] = $info;
    }

    if (empty($grouped_events)) {
        echo "<p>Nenhum evento passado encontrado.</p>";
    } else {
        krsort($grouped_events); // Anos mais recentes primeiro

        echo "<div class='accordion-container'>";
        foreach ($grouped_events as $year => $months) {
            echo "
            <div class='accordion'>
                <button class='accordion__header' type='button'>$year</button>
                <div class='accordion__body'>";
            
            krsort($months); // Meses mais recentes primeiro
            foreach ($months as $month_data) {
                echo "<h3>{$month_data['label']}</h3><ul>";
                foreach ($month_data['events'] as $event_info) {
                    echo "<li>$event_info</li>";
                }
                echo "</ul><hr>";
            }
            echo "</div></div>";
        }
        echo "</div>";
    }
    wp_reset_postdata();
} else {
    echo "<p>Nenhum evento encontrado.</p>";
}
?>

      </div>
    </div>
  </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const headers = document.querySelectorAll('.accordion__header');
    const searchInput = document.getElementById('event-search');
    const clearButton = document.querySelector('.input-container__button--clear');
    const accordionContainer = document.querySelector('.event-list__all');

    headers.forEach(header => {
        header.addEventListener('click', function () {
            const body = this.nextElementSibling;
            body.style.display = body.style.display === 'block' ? 'none' : 'block';
        });
    });

    function performSearch() {
        const query = searchInput.value.toLowerCase();
        let anyVisible = false;

        document.querySelectorAll('.accordion').forEach(accordion => {
            const body = accordion.querySelector('.accordion__body');
            const months = Array.from(body.querySelectorAll('h3'));
            let monthHasMatch = false;

            months.forEach(month => {
                const ul = month.nextElementSibling;
                const lis = Array.from(ul.querySelectorAll('li'));
                const matches = lis.filter(li => li.textContent.toLowerCase().includes(query));
                
                // Limpa e re-adiciona apenas os que batem com a busca
                // Nota: Esta lógica de manipulação direta de DOM pode ser agressiva
                // em listas longas, mas mantém a funcionalidade original solicitada.
                lis.forEach(li => li.style.display = li.textContent.toLowerCase().includes(query) ? '' : 'none');
                
                if (matches.length > 0) {
                    month.style.display = '';
                    monthHasMatch = true;
                } else {
                    month.style.display = 'none';
                }
            });

            accordion.style.display = monthHasMatch ? '' : 'none';
            if (monthHasMatch) anyVisible = true;
        });

        let msg = document.getElementById('no-results-message');
        if (!anyVisible && query !== '') {
            if (!msg) {
                msg = document.createElement('p');
                msg.id = 'no-results-message';
                msg.textContent = 'Nenhum evento encontrado.';
                msg.style.marginTop = '1rem';
                msg.style.fontWeight = 'bold';
                accordionContainer.appendChild(msg);
            }
        } else if (msg) {
            msg.remove();
        }
    }

    if (searchInput) searchInput.addEventListener('input', performSearch);
    if (clearButton) clearButton.addEventListener('click', function () {
        searchInput.value = '';
        performSearch();
    });
});
</script>

<style>
.accordion-container { margin-bottom: 2rem; }
.accordion { border: 1px solid #ccc; border-radius: 4px; margin-bottom: 1rem; overflow: hidden; }
.accordion__header { width: 100%; text-align: left; padding: 1rem; background: #eee; border: none; font-weight: bold; cursor: pointer; }
.accordion__body { display: none; padding: 1rem; background: #f9f9f9; border: 1px solid #ddd; }
.input-container__button--clear { cursor: pointer; }
h3 { margin-top: 1rem; font-size: 1.2rem; color: #5b5b5b;}
hr { border: none; border-top: 1px solid #ddd; margin: 0.5rem 0; }
</style>

<?php get_footer(); ?>