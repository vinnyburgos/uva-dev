<?php
  $fieldsModality = $args['fieldsModality'];
  $fieldsCourse = $args['fieldsCourse'];
  $fieldPlanStudyDescription = $fieldsModality['plano_de_estudos']['descricao'];
  $fieldPlanStudyTitle = $fieldsModality['plano_de_estudos']['titulo'];
  $fieldCurriculumGrid = $fieldsModality['plano_de_estudos']['grade'];
  $fieldDurationCourse = $fieldsModality['duracao'];
  $fieldComplementaryHours = $fieldsModality['atividades_complementares'];
  $fieldTotalHours = $fieldsModality['carga_horaria_total'];
?>

<div class="course-plans">
  <h2 class="course-plans__title"><?php echo $fieldPlanStudyTitle ? $fieldPlanStudyTitle : 'Disciplinas'; ?></h2>
  <p class="course-plans__description"><?php echo $fieldPlanStudyDescription;?></p>
  <div class="course-plans__content">
    <?php if($fieldDurationCourse) : ?>
    <p class="course-plans__duration">
      <span>Duração estimada:</span>
      <?php echo $fieldDurationCourse;?>
    </p>
    <?php endif; ?>
    <?php if($fieldComplementaryHours) : ?>
    <p class="course-plans__duration">
      <span>Atividades complementares:</span>
      <?php echo $fieldComplementaryHours;?>
    </p>
    <?php endif; ?>
    <?php if($fieldTotalHours) : ?>
    <p class="course-plans__duration">
      <span>Carga horária total:</span>
      <?php echo $fieldTotalHours;?>
    </p>
    <?php endif; ?>
  </div>
  <style>
  .course-plans__content {
    display: flex;
    margin-bottom: 20px;
  }
  .course-plans__duration {
    margin-right: 100px;
  }
  </style>

  <div class="course-plans__grid">
    <?php if($fieldCurriculumGrid) : ?>
    <?php foreach ($fieldCurriculumGrid as $fieldCurriculumGrid) : ?>
    <?php
      $period = $fieldCurriculumGrid['periodo'];
      $subjects = $fieldCurriculumGrid['materias'];
    ?>
    <div class="course-plans__period">
      <p class="period__title"><span class="period__number"><?php echo $period;?>°</span>período</p>
      <ul class="period__list">
        <?php foreach($subjects as $subject) : ?>
        <?php
          $subjectTitle = $subject['titulo_da_materia'];?>
        <li>
          <p><?php echo $subjectTitle;?></p>
        </li>
        <?php endforeach;?>
      </ul>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>