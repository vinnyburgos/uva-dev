<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Ebooks ?>
<?php
  $groupBanner = get_field('banner');
  $titleBanner = $groupBanner['titulo'];
  $bannerImageDesktopUrl = $groupBanner['banner_desktop']['url'];
  $bannerImageMobileUrl = $groupBanner['banner_mobile']['url'];
  $bannerImageDesktopAltText = $groupBanner['banner_desktop']['alt'];
  $bannerImageMobileAltText = $groupBanner['banner_mobile']['alt'];
?>
<main class="page">
  <section class="banner banner--simple">
    <h1 class="banner__title">
      <?php echo $titleBanner; ?>
    </h1>
    <img class="banner__image desktop-only" src="<?php echo $bannerImageDesktopUrl; ?>"
      alt="<?php echo $bannerImageDesktopAltText; ?>" />
    <img class="banner__image mobile-only" src="<?php echo $bannerImageMobileUrl;?>"
      alt="<?php echo $bannerImageMobileAltText; ?>" />
  </section>
  <?php
    $groupAboutEbooks = get_field('sobre_os_e_books');
    $titleAboutEbooks = $groupAboutEbooks['titulo'];
    $descriptionAboutEbooks = $groupAboutEbooks['descricao'];
  ?>
  <section class="ebooks-title ebooks-title--padding">
    <div class="ebooks-title__wrapper">
      <h1 class="ebooks-title__title">
        <?php echo $titleAboutEbooks; ?>
      </h1>
      <p>
        <?php echo $descriptionAboutEbooks; ?>
      </p>
    </div>
  </section>
  <?php
    $ebooksList = get_field('e-books');
  ?>
  <section class="ebooks">
    <?php if($ebooksList) : ?>
    <div class="ebooks__grid-containter">
      <?php foreach($ebooksList as $ebookItem) : ?>
      <?php
        $ebookImageUrl = $ebookItem['imagem']['url'];
        $ebookImageAltText = $ebookItem['imagem']['alt'];
        $ebookTitle = $ebookItem['titulo'];
        $ebookSubtitle = $ebookItem['subtitulo'];
        $ebookDescription = $ebookItem['descricao'];
        $ebookLink = $ebookItem['link_ebook'];
      ?>
      <div class="ebooks__item">
        <div class="ebooks__chart">
          <div class="ebooks__img">
            <img src="<?php echo $ebookImageUrl; ?>" alt="<?php echo $ebookImageAltText; ?>" />
            <h2 class="ebooks__title">
              <?php echo $ebookTitle; ?>
            </h2>
          </div>
          <h3 class="ebooks__subtitle">
            <?php echo $ebookSubtitle; ?>
          </h3>
          <p>
            <?php echo $ebookDescription; ?>
          </p>
        </div>
        <div class="ebooks__buttonarea">
          <a href="<?php echo $ebookLink; ?>"
            class="ebooks__download">Download do E-book</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </section>

  <div id="ebooks" class="ebooks__modal modal modal--blue">
    <a href="#ebooks" rel="modal:close" class="modal__close desktop-only">&times;</a>
    <h2 class="modal__title">FAÇA O DOWNLOAD GRÁTIS!</h2>
    <p class="modal__text">Tem dúvidas ou precisa de ajuda?</p>

    <form class="modal__form">
      <div class="modal__input">
        <select required name="info-type-course">
          <option>Forma de ingresso</option>
        </select>
      </div>

      <div class="modal__input">
        <select required name="info-modality">
          <option>Modalidade</option>
        </select>
      </div>

      <div class="modal__input">
        <select required name="info-campus">
          <option>Campus</option>
        </select>
      </div>

      <div class="modal__input">
        <select required name="info-course">
          <option>Curso</option>
        </select>
      </div>

      <div class="modal__input">
        <input required type="text" name="name" placeholder="Nome" />
      </div>

      <div class="modal__input">
        <input required type="text" name="surname" placeholder="Sobrenome" />
      </div>

      <div class="modal__input">
        <input required id="info-cpf" type="text" name="cpf" placeholder="CPF" />
      </div>

      <div class="modal__input">
        <input required type="email" name="email" placeholder="E-mail" />
      </div>

      <div class="modal__input modal__input--pais">
        <input required type="text" name="pais" placeholder="País" />
      </div>

      <div class="modal__input modal__input--ddd">
        <input required id="info-dd" type="text" name="ddd" placeholder="DDD" />
      </div>

      <div class="modal__input modal__input--tel">
        <input required id="info-phone" type="text" name="tel" placeholder="Telefone Celular" />
      </div>
    </form>

    <div class="modal__buttons">
      <a href="#informacoes" rel="modal:close" class="modal__back">Voltar</a>
      <a href="#" class="btn btn--pink">Solicitar informação</a>
    </div>
    <p class="section-duvidas__message">Perfeito! Em breve entraremos em contato com você!</p>
  </div>

  <?php include 'components/project-work-us.php'; ?>
  <?php include 'doubts.php'; ?>

  <?php include 'modais.php'; ?>



</main>
<?php get_footer(); ?>
