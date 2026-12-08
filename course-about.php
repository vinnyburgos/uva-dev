<?php $temAudio = false; ?>
<?php $temVideo = true; ?>
<?php $pathToSrc = get_template_directory_uri() . '/dist/'; ?>

<div class="course-about read-more <?php if(!$temAudio && !$temVideo) { echo 'course-about--text-only'; }?>">
  <p class="course-about__title">Visão Geral do Curso</p>

  <?php if($temAudio || $temVideo) { ?>
    <div class="course-about__video">
      <div class="course-about__thumbnail">
        <picture>
          <source media="(min-width:900px)" srcset="<?php echo $pathToImages . 'course-mock/about.png'?>">
          <img src="<?php echo $pathToImages . 'course-mock/about-mobile.png'?>" alt="Sobre Banner">
        </picture>

        <?php if($temVideo) { ?>
          <p class="course-about__play">O coordenador te<br /> apresenta o curso</p>
        <?php } else if ($temAudio) { ?>
          <audio class="course-about__audio" controls="controls">
            <source src="<?php echo $pathToSrc . 'convite_reitora_bia_balena_2.mp3'?>" type="audio/mp3" />
          </audio>
        <?php } ?>
      </div>
    </div>
  <?php } ?>

  <a href="#" class="course-about__link">Fale direto com o coordenador</a>

  <p class="course-about__text">
    A UVA tem por objetivo formar profissionais com nível de excelência, dotados de uma visão abrangente do conhecimento, sensível e crítica da realidade e das demandas sociais do país. A UVA tem por objetivo formar profissionais com nível de excelência, dotados de uma visão abrangente do conhecimento, sensível e crítica da realidade e das demandas sociais do país. A UVA tem por objetivo formar profissionais com nível de excelência, dotados de uma visão abrangente do conhecimento, sensível e crítica da realidade e das demandas sociais do país. A UVA tem por objetivo formar profissionais com nível de excelência, dotados de uma visão abrangente do conhecimento, sensível e crítica da realidade e das demandas sociais do país. A UVA tem por objetivo formar profissionais com nível de excelência, dotados de uma visão abrangente do conhecimento, sensível e crítica da realidade e das demandas sociais do país. A UVA tem por objetivo formar profissionais com nível de excelência, dotados de uma visão abrangente do conhecimento, sensível e crítica da realidade e das demandas sociais do país.

    <span>Leia mais +</span>
  </p>

  <div class="course-about__testimony">
    <p class="testimony__text">Durante o curso adquiri conhecimentos práticos que impulsionaram minha carreira.</p>
    <p class="testimony__author">
      Natália Silva
      <span>Ex-Aluna</span>
    <p>
  </div>
</div>