<div class="list__top">
  <p data-courses-found="<?php echo $args['numberCourses'];?> " class="list__result">
    <?php echo $args['numberCourses'];?>
    cursos encontrados</p>
  <div class="list__filters">
    <?php if($args['categoryTypeProgram']) : ?>
    <p data-filter-name="type-program" class="list__filter"><?php echo get_cat_name($args['categoryTypeProgram']);?></p>
    <?php endif;?>
    <?php if($args['categoryModality']) : ?>
    <p data-filter-name="modality" class="list__filter"><?php echo get_cat_name($args['categoryModality']);?></p>
    <?php endif;?>
    <?php if($args['categoryCampiPolo']) : ?>
    <p data-filter-name="campi-polo" class="list__filter"><?php echo get_the_title($args['categoryCampiPolo']);?></p>
    <?php endif;?>
  </div>
</div>