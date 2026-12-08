<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Erro 404 ?>

<main class="page page--erro404">
  <?php //include 'work-us.php'; ?>


  <section class="error">
    <div class="error__wrapper">
      <h1 class="error__title">Ops! :(</h1>
      <!-- <p class="error__subtitle">Erro 404</p> -->
      <p class="error__paragraph">Não conseguimos encontrar<br/> a página que você está procurando.</p>

      <a href="" onClick="history.go(-1)" class="btn btn--blue error__btn">Voltar</a>
    </div>
  </section>
</main>
<?php get_footer(); ?>
