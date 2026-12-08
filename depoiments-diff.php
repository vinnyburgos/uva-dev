<?php
// Depoiments
$titleSectionDepoiments = get_field('titulo_da_secao');
?>

<section class="depoiments depoiments--diff">
  <div class="depoiments__wrapper">
    <p class="depoiments__title">
      <!-- <?php echo $titleSectionDepoiments;?> -->
      histórias de sucesso
    </p>

    <div class="depoiments__list">
      <?php if( have_rows('depoimentos') ): ?>
      <?php while( have_rows('depoimentos') ): the_row();
            $backgroundColorInformations = get_sub_field('cor_de_fundo_informacoes');
            $ballColor = get_sub_field('cor_da_bolinha');
            $profession = get_sub_field('profissao');
            $name = get_sub_field('nome');
            $entitlement = get_sub_field('entitulacao');
            $backgroundColorPhotoStudent = get_sub_field('cor_de_fundo_da_foto_do_aluno');
            $photoStudent = get_sub_field('foto_do_aluno');
            $photoStudentUrl = $photoStudent['url'];
          ?>
      <div class="depoiments__item">
        <a href="#" class="depoiments__content" style="background-color: <?php echo $backgroundColorInformations;?>">
          <div class="depoiments__text">
            <svg class="depoiments__mark" xmlns="http://www.w3.org/2000/svg" width="51" height="53" viewBox="0 0 51 53" fill="none">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M11.8763 24.7927V26.6569C11.8763 36.1017 7.91754 41.2591 0 42.129V52.6613C8.1593 52.6613 14.2334 50.5486 18.2224 46.3233C22.2114 42.0358 24.2059 35.4182 24.2059 26.4704V0H0V24.7927H11.8763ZM38.6701 24.7927V26.6569C38.6701 36.1017 34.7113 41.2591 26.7938 42.129V52.6613C34.9531 52.6613 41.0272 50.5486 45.0162 46.3233C49.0052 42.0358 50.9997 35.4182 50.9997 26.4704V0H26.7938V24.7927H38.6701Z" fill="<?php echo $ballColor;?>"/>
            </svg>

            <!-- <?php echo $profession;?> -->
            Durante o curso adquiri conhecimentos práticos que impulsionaram minha carreira.

            <svg class="depoiments__mark2" xmlns="http://www.w3.org/2000/svg" width="9" height="9" viewBox="0 0 9 9" fill="none">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M2.00345 4.18236V4.49682C2.00345 6.0901 1.33563 6.96012 0 7.10687V8.88358C1.37642 8.88358 2.40108 8.52719 3.07399 7.81441C3.74691 7.09114 4.08337 5.9748 4.08337 4.46538V0H0V4.18236H2.00345ZM6.52371 4.18236V4.49682C6.52371 6.0901 5.8559 6.96012 4.52026 7.10687V8.88358C5.89668 8.88358 6.92134 8.52719 7.59426 7.81441C8.26717 7.09114 8.60363 5.9748 8.60363 4.46538V0H4.52026V4.18236H6.52371Z" fill="<?php echo $ballColor;?>"/>
            </svg>
          </div>

          <p class="depoiments__name">
            <?php echo $name;?>
          </p>

          <p class="depoiments__student">
            <?php echo $entitlement; ?>
          </p>

          <!-- <p class="depoiments__link">Conhecer</p> -->
        </a>

        <div class="depoiments__image" style="background-color: <?php echo $backgroundColorPhotoStudent; ?>">
          <img src="<?php echo $photoStudentUrl; ?>" alt="Ex-Aluno UVA">
        </div>
      </div>
      <?php endwhile;?>
      <?php endif; ?>
    </div>
  </div>
</section>
