<?php
// Depoiments
//$idPageHome = get_page_by_title('Home')->ID;
$page = get_posts([
    'post_type' => 'page',
    'title' => 'Home',
    'numberposts' => 1
]);
$idPageHome = $page ? $page[0]->ID : 0;

$titleSectionDepoiments = get_field('titulo_da_secao', $idPageHome);
$arrayUrlVideosDepoiments = array();
?>

<section class="section-depoiments <?php echo $idPageHome !== get_the_ID() ? 'mt-3' : '';?>">
  <div class="wrapper section-depoiments__wrapper">
    <div class="section-depoiments__title">
      <h3 class="title title--depoiments circle-title circle-title--yellow">
        <?php echo $titleSectionDepoiments;?>
      </h1>
    </div>
    <div class=" depoiments__infos">
      <?php if( have_rows('depoimentos', $idPageHome) ): $count = 0; ?>
      <?php while( have_rows('depoimentos', $idPageHome) ): the_row();
            $backgroundColorInformations = get_sub_field('cor_de_fundo_informacoes');
            $ballColor = get_sub_field('cor_da_bolinha');
            $profession = get_sub_field('profissao');
            $name = get_sub_field('nome');
            $lineColor = get_sub_field('cor_da_linha');
            $entitlement = get_sub_field('entitulacao');
            $backgroundColorPhotoStudent = get_sub_field('cor_de_fundo_da_foto_do_aluno');
            $photoStudent = get_sub_field('foto_do_aluno');
            $photoStudentUrl = $photoStudent['url'];
            $linkVideo = get_sub_field('link_video');
            array_push($arrayUrlVideosDepoiments, $linkVideo);
          ?>
      <div style="background-color: <?php echo $backgroundColorInformations;?>"
        class="depoiments__content depoiments__content--description bg-green">
        <h4 class="depoiments__content--description-title">
          <div style="background-color: <?php echo $ballColor;?>" class="circle"></div>
          <?php echo $profession;?>
        </h1>
        <span class="depoiments__content--description-name">
          <?php echo $name;?>
          <hr style="background-color: <?php echo $lineColor;?>" class="line">
        </span>
        <span class="depoiments__content--description-student">
          <?php echo $entitlement; ?>
          <!-- <span class="student-university">uva</span> -->
        </span>
        <!-- <a href="#" data-thumbnail="<?php echo $count++;?>" class="btn btn--depoiments">Conhecer</a> -->
      </div>
      <div style="background-color: <?php echo $backgroundColorPhotoStudent; ?>"
        class="depoiments__content depoiments__content--img">
        <img src="<?php echo $photoStudentUrl; ?>" alt="Ex-Aluno UVA">
      </div>
      <?php endwhile;?>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php
  $count = 0;
  foreach($arrayUrlVideosDepoiments as &$urlVideo) :?>
<div class="depoiments__video__modal modal-video" data-video-modal="data-video-depoiments-<?php echo $count++;?>">
  <div class="depoiments__video__modal__header modal-video__header">
    <p class="depoiments__video__modal__header__name"></p>
    <button type="button" class="depoiments__video__modal__header__close modal-video__header__close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
  <div class="depoiments__video__modal__body modal-video__body">
    <iframe class="depoiments__video__modal__video modal-video__body__video" src="<?php echo $urlVideo;?>">
    </iframe>
  </div>
</div>
<?php endforeach;?>