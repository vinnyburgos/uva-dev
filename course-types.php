<?php
$categoriesCourse = get_categories($courseId);
?>
<div class="course-intro">
  <div class="course-intro__discount">
    <p>Matricule-se esta semana<br /> e garanta 70% de desconto</p>
  </div>

  <div class="course-intro__banner">
    <div class="course-intro__image">
      <picture>
        <source media="(min-width:900px)" srcset="<?php echo $pathToImages . 'course-mock/banner.png'?>">
        <img src="<?php echo $pathToImages . 'course-mock/banner-mobile.png'?>" alt="tag">
      </picture>
    </div>

    <p class="course-intro__status">Inscrições Abertas</p>

    <span class="course-intro__label">Graduação em</span>
    <p class="course-intro__title">Design Gráfico</p>
    <p class="course-intro__subtitle">Saia direto para o mercado de trabalho.</p>
  </div>

  <?php include 'course-types.php'; ?>

  <p class="course-intro__text">Toda a qualidade UVA com a experiência que a convivência nos Campi possibilita.</p>

  <div class="course-intro__tags">
    <div class="course-intro__tag">
      <picture>
        <source media="(min-width:900px)" srcset="<?php echo $pathToImages . 'course-mock/tag.png'?>">
        <img src="<?php echo $pathToImages . 'course-mock/tag-mobile.png'?>" alt="tag">
      </picture>
    </div>

    <div class="course-intro__tag">
      <picture>
        <source media="(min-width:900px)" srcset="<?php echo $pathToImages . 'course-mock/tag.png'?>">
        <img src="<?php echo $pathToImages . 'course-mock/tag-mobile.png'?>" alt="tag">
      </picture>
    </div>

    <div class="course-intro__tag">
      <picture>
        <source media="(min-width:900px)" srcset="<?php echo $pathToImages . 'course-mock/tag-2.png'?>">
        <img src="<?php echo $pathToImages . 'course-mock/tag-2-mobile.png'?>" alt="tag">
      </picture>
    </div>
  </div>
</div>
<div class="course-intro">
  <div class="course-intro__discount">
    <p>Matricule-se esta semana<br /> e garanta 70% de desconto</p>
  </div>

  <div class="course-intro__banner">
    <div class="course-intro__image">
      <picture>
        <source media="(min-width:900px)" srcset="<?php echo $pathToImages . 'course-mock/banner.png'?>">
        <img src="<?php echo $pathToImages . 'course-mock/banner-mobile.png'?>" alt="tag">
      </picture>
    </div>

    <p class="course-intro__status">Inscrições Abertas</p>

    <span class="course-intro__label">Graduação em</span>
    <p class="course-intro__title">Design Gráfico</p>
    <p class="course-intro__subtitle">Saia direto para o mercado de trabalho.</p>
  </div>

  <?php include 'course-types.php'; ?>

  <p class="course-intro__text">Toda a qualidade UVA com a experiência que a convivência nos Campi possibilita.</p>

  <div class="course-intro__tags">
    <div class="course-intro__tag">
      <picture>
        <source media="(min-width:900px)" srcset="<?php echo $pathToImages . 'course-mock/tag.png'?>">
        <img src="<?php echo $pathToImages . 'course-mock/tag-mobile.png'?>" alt="tag">
      </picture>
    </div>

    <div class="course-intro__tag">
      <picture>
        <source media="(min-width:900px)" srcset="<?php echo $pathToImages . 'course-mock/tag.png'?>">
        <img src="<?php echo $pathToImages . 'course-mock/tag-mobile.png'?>" alt="tag">
      </picture>
    </div>

    <div class="course-intro__tag">
      <picture>
        <source media="(min-width:900px)" srcset="<?php echo $pathToImages . 'course-mock/tag-2.png'?>">
        <img src="<?php echo $pathToImages . 'course-mock/tag-2-mobile.png'?>" alt="tag">
      </picture>
    </div>
  </div>
</div>
<div class="course-intro">
  <div class="course-intro__discount">
    <p>Matricule-se esta semana<br /> e garanta 70% de desconto</p>
  </div>

  <div class="course-intro__banner">
    <div class="course-intro__image">
      <picture>
        <source media="(min-width:900px)" srcset="<?php echo $pathToImages . 'course-mock/banner.png'?>">
        <img src="<?php echo $pathToImages . 'course-mock/banner-mobile.png'?>" alt="tag">
      </picture>
    </div>

    <p class="course-intro__status">Inscrições Abertas</p>

    <span class="course-intro__label">Graduação em</span>
    <p class="course-intro__title">Design Gráfico</p>
    <p class="course-intro__subtitle">Saia direto para o mercado de trabalho.</p>
  </div>

  <?php include 'course-types.php'; ?>

  <p class="course-intro__text">Toda a qualidade UVA com a experiência que a convivência nos Campi possibilita.</p>

  <div class="course-intro__tags">
    <div class="course-intro__tag">
      <picture>
        <source media="(min-width:900px)" srcset="<?php echo $pathToImages . 'course-mock/tag.png'?>">
        <img src="<?php echo $pathToImages . 'course-mock/tag-mobile.png'?>" alt="tag">
      </picture>
    </div>

    <div class="course-intro__tag">
      <picture>
        <source media="(min-width:900px)" srcset="<?php echo $pathToImages . 'course-mock/tag.png'?>">
        <img src="<?php echo $pathToImages . 'course-mock/tag-mobile.png'?>" alt="tag">
      </picture>
    </div>

    <div class="course-intro__tag">
      <picture>
        <source media="(min-width:900px)" srcset="<?php echo $pathToImages . 'course-mock/tag-2.png'?>">
        <img src="<?php echo $pathToImages . 'course-mock/tag-2-mobile.png'?>" alt="tag">
      </picture>
    </div>
  </div>
</div>

<script>
  document.querySelectorAll('.course-types__tab').forEach(tab => {
    tab.addEventListener('click', function () {
        // Remove a classe "ativa" de todas as abas
        document.querySelectorAll('.course-types__tab').forEach(t => t.classList.remove('ativa'));
        
        // Adiciona a classe "ativa" à aba clicada
        this.classList.add('ativa');
    });
});
</script>

<style>
  .course-types__tab.ativa {
    border: 2px solid #007BFF; /* Exemplo de estilo */
    background-color: #f0f0f0;
}
  </style>