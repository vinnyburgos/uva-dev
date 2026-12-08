<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Eventos ?>
<?php
  $titleHeader = get_field('titulo');
?>
<main class="page page--events">
  <?php get_template_part('components/header', 'page', array('titleHeader' => $titleHeader)); ?>
  <section class="events">
    <div class="events__container">
      <div class="events__filters">
        <div class="events__filter-container input-container">
          <label for="theme">Tema</label>
          <select name="" id="theme">
            <option class="desktop-only" value="">Qualquer</option>
            <option class="mobile-only" value="">Tema</option>
            <?php
              $idCategoryTheme = get_category_by_slug('tema')->cat_ID;
              $parentCatArgsTheme = array('hide_empty' => false, 'parent' => $idCategoryTheme);
              $childrensCategoriesTheme = get_terms('category', $parentCatArgsTheme);
            ?>
            <?php foreach($childrensCategoriesTheme as $childCategory) : ?>
            <?php
              $idCategory = $childCategory->term_id;
              $nameCategory = $childCategory->name;
            ?>
            <option value="<?php echo $idCategory; ?>">
              <?php echo $nameCategory; ?>
            </option>
            <?php endforeach; ?>
          </select>

        </div>
        <div class="events__filter-container input-container">
          <label for="location">Campus</label>
          <select name="" id="location">
            <option class="desktop-only" value="">Qualquer</option>
            <option class="mobile-only" value="">Campus</option>
            <?php
              $argsCampiPolo = array(
                'post_type' => 'campi-polos',
                'posts_per_page' => -1
              );
              $result = new WP_Query($argsCampiPolo);
            ?>
            <?php while ( $result->have_posts() ) : $result->the_post(); ?>
            <option value="<?php the_ID(); ?>"><?php the_title(); ?></option>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
          </select>
        </div>
        <div class="events__filter-container input-container">
          <label for="tipo-de-evento">Tipo de evento</label>
          <select name="" id="tipo-de-evento">
            <option class="desktop-only" value="">Qualquer</option>
            <option class="mobile-only" value="">Ordernar por</option>
            <?php
              $idCategoryFormat = get_category_by_slug('tipo-de-evento')->cat_ID;
              $parentCatArgsFormat = array('hide_empty' => false, 'parent' => $idCategoryFormat);
              $childrensCategoriesFormat = get_terms('category', $parentCatArgsFormat);
            ?>
            <?php foreach($childrensCategoriesFormat as $childCategory) : ?>
            <?php
              $idCategory = $childCategory->term_id;
              $nameCategory = $childCategory->name;
            ?>
            <option value="<?php echo $idCategory; ?>">
              <?php echo $nameCategory; ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="events__filter-container input-container input-container--search">
          <input name="event-name" id="event-search" type="text" class="input-search"
            placeholder="Você pode começar buscando pelo termo que desejar">
          <div class="input-container__button input-container__button--search input-container__button--search-active">
          </div>
          <div class="input-container__button input-container__button--clear input-container__button--clear">
          </div>
        </div>
        <div class="events__filter-container input-container input-container--calendar" style="padding-top: 13%;">
          <div><button onclick="window.location.href = 'https://www.uva.br/eventos-todos/'" class="event-list__view-more btn btn--pink" style="margin-top: 0;">Ver eventos antigos</button></div>
          <!--div class="calendar-accordion">
            <p class="calendar-accordion__text">Ver Calendário</p>
            <img class="calendar-accordion__arrow-down" src="<-?php echo $pathToImages . 'eventos/arrow-down.svg';?>"
              alt="Seta Para Baixo">
          </div>
          <div class="calendar">
            <div class="calendar__month">
              <div class="calendar__prev">
                <img src="<-?php echo $pathToImages . 'eventos/arrow-left.svg';?>" alt="Seta Esquerda">
              </div>
              <div class="calendar__date">
                <h1 class="calendar__month-name"></h1>
                <span class="calendar__year"></span>
              </div>
              <div class="calendar__next">
                <img src="<-?php echo $pathToImages . 'eventos/arrow-right.svg';?>" alt="Seta Esquerda">
              </div>
            </div>
            <div class="calendar__weekdays">
              <div>Dom</div>
              <div>Seg</div>
              <div>Ter</div>
              <div>Qua</div>
              <div>Qui</div>
              <div>Sex</div>
              <div>Sáb</div>
            </div>
            <div class="calendar__days"></div>
          </div-->
        </div>
      </div>
    </div>


  </section>
  <div class="event-list">
    <div class="event-list-debug"></div>
    <div class="event-list__container">
      <div class="event-list__loader loader loader--hide"></div>
      <div class="event-list__content">
        <div class="event-list__grid">
          
        </div>
      </div>
    </div>
  </div>
  </div>
</main>
<?php get_footer(); ?>