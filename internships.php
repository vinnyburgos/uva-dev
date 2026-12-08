<?php
  $groupSectionInternships = get_field('secao_estagio');
  $titleSection = $groupSectionInternships['titulo'];
  $descriptionSection = $groupSectionInternships['descricao'];
  $textButton = $groupSectionInternships['texto_do_botao'];
  $linkButton = $groupSectionInternships['link_do_botao'];
  $companysList = $groupSectionInternships['carrossel_de_empresas'];
?>
<!--section class="internships">
  <div class="internships__wrapper">
    <h1 class="internships__title"><-?php echo $titleSection;?></h1>

    <p class="internships__text" style="font-size: 22px;margin-bottom:25px;">
      <-?php echo $descriptionSection;?>
    </p>
    <-?php if($companysList) : ?>
    <div class="internships__list">
      <-?php foreach($companysList as $company) : ?>
      <-?php
        $companyLogoUrl = $company['logo_da_empresa']['url'];
        $companyLink = $company['link'];
      ?>
      <div class="internships__item">
        <img src="<-?php echo $companyLogoUrl;?>" alt="">
        <a href="<-?php echo $companyLink;?>">Saiba mais</a>
      </div>
      <-?php endforeach;?>
    </div>
    <-?php endif;?>

    <!--a style="display: none;" href="<-?php echo $linkButton;?>" target="_blank" class="internships__button btn btn--pink">
      <-?php echo $textButton;?>
    </a>
  </div>
</section-->