<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Evento ?>

<main class="page page--template">
  <?php get_template_part('template-part/pages/event/event', 'internal', null); ?>

  <?php
    $relatedEvents = get_field('eventos_relacionados', get_post()->ID);
  ?>
  <?php get_template_part('events', 'cta', array('relatedEvents' => $relatedEvents));?>
  <?php
    $relatedNews = get_field('noticias_relacionadas', get_post()->ID);
  ?>
  <?php get_template_part('components/news', 'cta', array('relatedNews' => $relatedNews));?>
  <?php
    $listCourseSuggestions = get_field('sugestoes_de_curso', get_post()->ID);
  ?>
  <?php if($listCourseSuggestions) : ?>
  <?php get_template_part('template-part/projects-uva/projects-uva', 'course-suggestions', array('listCourse' => $listCourseSuggestions)); ?>
  <?php endif;?>

  <section class="newsletter news--newsletter" data-fase="1" style="margin-top: 70px;margin-bottom: 0px">
    <div class="newsletter__wrapper">
      <div class="area-1">
        <p class="newsletter__title">Receba todo o conteúdo<br class="desktop-only" /> UVA<br class="mobile-only" /> em seu e-mail</p>
        <p class="newsletter__subtitle">Receba a programação completa da UVA, novidades, ofertas<br
            class="desktop-only" /> e informações exclusivas.</p>
      </div>

      <div class="area-2">
        <div class="newsletter__register">
          <input class="newsletter__input" type="text" placeholder="Nome" name="newsletter-name" />
          <input class="newsletter__input" type="email" placeholder="E-mail" name="newsletter-email" />

          <label for="newsletter-checkbox" class="newsletter__check">
            <input type="checkbox" id="newsletter-checkbox" />
            Eu concordo em receber comunicações da UVA
          </label>

          <button class="btn btn--pink newsletter__button">Quero ser avisado</button>
        </div>

        <p class="newsletter__success">
          <span>Obrigado por ser cadastrar na UVA</span>
          Agora você vai ficar mais perto da gente!
        </p>
      </div>
    </div>
  </section>

  <?php include 'doubts.php'; ?>

  <?php include 'modais.php'; ?>

  <?php get_footer(); ?>
