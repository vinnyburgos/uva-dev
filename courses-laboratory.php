<?php
  $laboratories = get_field('laboratorios');
  $studyAreas = $laboratories['areas_de_estudo'];
  $allCourses = array();
  if($studyAreas) :
    foreach($studyAreas as $studyArea) :
      $courses = $studyArea['cursolaboratorio'];
        if($courses) :
          foreach($courses as $course) :
            array_push($allCourses, $course);
          endforeach;
        endif;
    endforeach;
  endif;

function cmp($a, $b) {
    return $a['nome_do_curso'] > $b['nome_do_curso'];
}

 usort($allCourses, 'cmp');
 //print_r($allCourses);

?>
<section class="laboratory laboratory--courses">
  <div class="laboratory__wrapper">
    <div class="tabs" data-active-tab="0">
      <?php $count = 0;?>
      <?php if($studyAreas) : ?>
      <?php foreach($studyAreas as $studyArea) : ?>
      <?php
        $studyAreaName = $studyArea['nome_da_area_de_estudo'];
      ?>
      <?php if($count === 0) : ?>
      <div class="tab">
        <input type="radio" name="laboratory-tab" id="tab-<?php echo $count;?>" checked />
        <label for="tab-<?php echo $count++;?>">Todas as áreas</label>
      </div>
      <?php endif; ?>
      <?php if($count !== 0) : ?>
      <div class="tab">
        <input type="radio" name="laboratory-tab" id="tab-<?php echo $count;?>" />
        <label for="tab-<?php echo $count;?>">
          <?php echo $studyAreaName;?>
        </label>
      </div>
      <?php endif; ?>
      <?php $count++; endforeach; ?>
      <?php endif;?>
    </div>
    <?php $countTabContent = 0;?>
    <?php $countModalCourse = 0; ?>
    <?php if($studyAreas) : ?>
    <?php foreach($studyAreas as $studyArea) : ?>
    <?php
      $studyAreaName = $studyArea['nome_da_area_de_estudo'];
    ?>
    <?php if($countTabContent === 0) : ?>
    <div class="tab-content" data-tab-content="<?php echo $countTabContent++;?>">
      <p class="laboratory__wrapper--number-of-courses"><?php echo count($allCourses);?> cursos encontrados</p>
      <div class="laboratory__courses">
        <?php foreach ($allCourses as $course) : ?>
        <?php
          $courseLaboratoryName = $course['nome_do_curso'];
          $countLaboratories = $course['laboratorios'] ?? count($course['laboratorios']);

          $linkCourse = $course['link_do_curso'];
          $linkCourse = explode('/', $linkCourse);
          $linkCourse = $linkCourse[4];

        ?>
        <div class="item item--all">
          <p class="item__text">
            <?php echo $courseLaboratoryName;?>
          </p>
          
          <?php if($countLaboratories) :?>
          <!-- a class="item__link" rel="modal:open" href="#modal--<?php //echo $countModalCourse++;?>">Conhecer</a -->
          <a class="item__link" rel="modal:open" href="#modal--<?php echo $linkCourse;?>">Conhecer</a>
          <?php endif;?>
        </div>
        <?php  $count++; endforeach; $countModalCourse = 0; ?>
      </div>
      <!--a href="#" class="show-more-all-courses">Carregar mais cursos</a-->
    </div>
    <?php endif; ?>
    <?php if($countTabContent !== 0) : ?>
    <div class="tab-content" data-tab-content="<?php echo $countTabContent++;?>">
      <?php if($studyArea['cursolaboratorio']) : ?>
      <p class="laboratory__wrapper--number-of-courses"><?php echo count($studyArea['cursolaboratorio']);?> cursos
        encontrados</p>
      <?php endif;?>
      <div class="laboratory__courses">
        <?php
          $studyAreaCourseLaboratories = $studyArea['cursolaboratorio'];
          usort($studyAreaCourseLaboratories, 'cmp');
        ?>
        <?php if($studyAreaCourseLaboratories) : ?>
        <?php foreach($studyAreaCourseLaboratories as $courseLaboratory) : ?>
        <?php
          $courseLaboratoryName = $courseLaboratory['nome_do_curso'];
          $countLaboratories = $courseLaboratory['laboratorios'] ?? count($courseLaboratory['laboratorios']);

          $linkCourse = $courseLaboratory['link_do_curso'];

          $linkCourse3 = explode('/', $linkCourse);
          $linkCourse3 = $linkCourse3[4];

        ?>
        <div class="item item--all">
          <p class="item__text">
            <?php echo $courseLaboratoryName;?>
          </p>
          <?php if($countLaboratories) : ?>
          <p class="item__number"><?php echo count($countLaboratories);?> laboratórios</p>
          <?php endif;?>
          <?php if($countLaboratories) :?>
          <!-- a class="item__link" rel="modal:open" href="#modal--<?php echo $countModalCourse++;?>">Conhecer</a -->
          <a class="item__link" rel="modal:open" href="#modal--<?php echo $linkCourse3;?>">Conhecer</a>
          <?php endif;?>
        </div>
        <?php endforeach; ?>
        <?php endif;?>
      </div>
      <a href="#" class="show-more-all-courses ">Carregar mais cursos</a>
    </div>
    <?php endif;?>
    <?php endforeach; ?>
    <?php endif;?>
  </div>
</section>



<?php $count = 0;?>
<?php if($studyAreas) : ?>
<?php foreach($studyAreas as $studyArea) : ?>
<?php
  $studyAreaName = $studyArea['nome_da_area_de_estudo'];
?>
<?php
    
  $studyAreaCourseLaboratories = $studyArea['cursolaboratorio'];

  //usort($studyAreaCourseLaboratories, 'cmp');
  //print_r($studyAreaCourseLaboratories);

?>
<?php if($studyAreaCourseLaboratories) : ?>
<?php foreach($studyAreaCourseLaboratories as $courseLaboratory) : ?>
<?php
  // $count++;
  $courseLaboratoryName = $courseLaboratory['nome_do_curso'];
  $countLaboratories = $courseLaboratory['laboratorios'] ?? count($courseLaboratory['laboratorios']);
  $laboratories = $courseLaboratory['laboratorios'];
  $linkCourse = $courseLaboratory['link_do_curso'];

  $linkCourse2 = explode('/', $linkCourse);
  $linkCourse2 = $linkCourse2[4];
?>
<!-- div class="modal-laboratory modal--laboratory" id="modal--<?php //echo $count++;?>" -->
<div class="modal-laboratory modal--laboratory" id="modal--<?php echo $linkCourse2;?>">
  <div class="box-modal">
    <div class="header-modal">
      <h1 class="header-modal__title"><?php echo $courseLaboratory['nome_do_curso'];?></h1>
      <a class="header-modal__close" rel="modal:close"></a>
    </div>
    <div class="wrapper-infos">
      <?php if($laboratories) : ?>
      <?php foreach($laboratories as $laboratory) : ?>
      <?php
        $laboratoryName = $laboratory['nome_da_localizacao_do_laboratorio'];
        $linkCampus = $laboratory['link_para_o_campus'];
        $listLaboratories = $laboratory['laboratorio'];
      ?>
      <div class="wrapper-infos__item">
        <div class="wrapper-infos__title">
          <h3 class="wrapper-infos__campus"><?php echo $laboratoryName;?></h3>
          <a class="wrapper-infos__more desktop-only" href="<?php echo $linkCampus;?>" style="display: none!important;">Conheça o campus</a>
        </div>
        <div class="accordion-group">
          <?php $countLabAccordion = 1; ?>
          <?php if($listLaboratories) : ?>
          <?php foreach($listLaboratories as $laboratoryItem) : ?>
          <div class="accordion <?php echo $countLabAccordion === 1 ? 'accordion--active' : '';?>">
            <p class="accordion__title"><?php echo $laboratoryItem['localizacao_laboratorio'];?></p>
            <div class="accordion__content" style="<?php echo $countLabAccordion === 1 ? 'display: block;' : '';?>">
              <p class="accordion__text">
                <?php echo $laboratoryItem['descricao_do_laboratorio'];
              ?>
              </p>
            </div>
          </div>
          <?php $countLabAccordion++; ?>
          <?php endforeach;?>
          <?php endif;?>
        </div>
        <a class="wrapper-infos__more mobile-only" href="<?php echo $linkCampus;?>" style="display: none!important;">Conheça o campus</a>
      </div>
      <?php endforeach; ?>
      <?php endif;?>
      <div class="wrapper-infos__buttons">
        <a href="#" rel="modal:close" class="btn btn--back">Voltar</a>
        <a href="<?php echo $linkCourse;?>" class="btn">Conheça o curso</a>
      </div>
    </div>
  </div>
</div>
<?php endforeach;?>
<?php endif;?>
<?php endforeach;?>
<?php endif;?>