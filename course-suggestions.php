<div class="course-suggestions">
  <h3 class="course-suggestions__title">cursos que<br /> podem interessar</h3>

  <div class="course-suggestions__slider">
    <div class="swiper">
      <div class="swiper-wrapper">
        <?php for ($i=1; $i <= 3 ; $i++) { ?>
          <div class="swiper-slide">
            <a href="#" class="course-suggestions__course">
              <img class="course__image" src="<?php echo $pathToImages . 'course-mock/suggestions1.png'?>" alt="Curso Imagem">
              <p class="course__name">Design de<br /> modas</p>
            </a>
          </div>

          <div class="swiper-slide">
            <a href="#" class="course-suggestions__course">
              <img class="course__image" src="<?php echo $pathToImages . 'course-mock/suggestions2.png'?>" alt="Curso Imagem">
              <p class="course__name">Publicidade e<br /> propaganda</p>
            </a>
          </div>
        <?php } ?>
      </div>
    </div>

    <div class="swiper-button-prev"></div>
    <div class="swiper-button-next"></div>
  </div>

  <div class="course-suggestions__links">
    <a href="#" class="course-suggestions__link">Ver outros cursos de comunicação,<br /> design e Arquitetura</a>
    <a href="#" class="course-suggestions__link">Ver todos os cursos</a>
  </div>
</div>
