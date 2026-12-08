<?php
$courseID = $args['courseID'];
$categories = get_the_category($courseID);

$typeProgramCategoryId = get_category_by_slug('tipos-de-cursos')->term_id;
//$pageListCoursesId = get_page_by_title('Listagem de Cursos')->ID;
$page = get_posts([
  'post_type' => 'page',
  'title' => 'Listagem de Cursos',
  'numberposts' => 1
]);
$pageListCoursesId = $page ? $page[0]->ID : 0;
$pageListCoursesLink = get_permalink($pageListCoursesId);
$studyAreaCategoryId = get_category_by_slug('areas-de-estudo')->term_id;
$currentCategoryStudyArea = array_filter($categories, function ($category) {
  $studyAreaCategoryId = get_category_by_slug('areas-de-estudo')->term_id;
  if ($category->category_parent === $studyAreaCategoryId) {
    return $category;
  }
});
$arrValues = array_values($currentCategoryStudyArea);
$firstCategoryInArray = array_shift($arrValues);
$urlFilteredCourse = "{$pageListCoursesLink}?categoryId={$firstCategoryInArray->term_id}&parentCategory={$studyAreaCategoryId}";


$categoryStudyAreaFromCurrentCourse = array_filter($categories, function ($category) {
  $parentCategoryStudysAreaId = get_cat_ID('Áreas de Estudo');
  if ($category->category_parent === $parentCategoryStudysAreaId) {
    return $category;
  }
});
$arrValues = array_values($categoryStudyAreaFromCurrentCourse);
$firstCategoryInArrayStudyArea = array_shift($arrValues);
$parentCategoryFromCurrentCourseStudyAreaId = $firstCategoryInArrayStudyArea->term_id;

$categoryCourseType = array_filter($categories, function ($category) {
  $parentCategoryCourseTypeId = get_cat_ID('Tipos de Cursos');
  if ($category->category_parent === $parentCategoryCourseTypeId) {
    return $category;
  }
});
$arrValues = array_values($categoryCourseType);
$firstCategoryInArrayCourseType = array_shift($arrValues);
$parentCategoryFromCurrentCourseTypeId = $firstCategoryInArrayCourseType->term_id;

$argsCoursesFromParentCategory = array(
  'post_type' => 'cursos',
  'posts_per_page' => 4,
  'post_status' => 'publish',
  'category__and' => array($parentCategoryFromCurrentCourseStudyAreaId, $parentCategoryFromCurrentCourseTypeId)
);
$queryCoursesFromParentCategory = new WP_Query($argsCoursesFromParentCategory);
$coursesFromParentCategory = $queryCoursesFromParentCategory->get_posts();

$pathToImages = get_template_directory_uri() . '/dist/images/';

?>
<?php if ($queryCoursesFromParentCategory->found_posts > 0): ?>
  <div class="course-suggestions">
    <p class="course-suggestions__title">cursos que<br /> podem interessar</p>
    <div class="course-suggestions__slider">
      <div class="swiper">
        <div class="swiper-wrapper">
          <?php foreach ($coursesFromParentCategory as $course) : ?>
            <?php
            $categoriesCourseCard = get_the_category($course->ID);
            $courseFields = get_field('campos_do_curso', $course->ID);
            $courseThumbnail = $courseFields['thumbnail_do_curso']['url'];
            $isCourseActive = $courseFields['curso_ativo'];
            ?>
            <?php if ($isCourseActive) : ?>
              <div class="swiper-slide">
                <a href="<?php echo get_permalink($course->ID); ?>" class="course-suggestions__course">
                  <?php if ($courseThumbnail) : ?>
                    <div class="course__image">
                      <img src="<?php echo $courseThumbnail; ?>" alt="<?php echo $course->post_title; ?>">
                    </div>
                  <?php endif; ?>
                  <?php if (!$courseThumbnail) : ?>
                    <div class="course__image">
                      <img src="<?php echo $pathToImages . 'placeholder-images/310x360.png'; ?>"
                        alt="<?php echo $course->post_title; ?>">
                    </div>
                  <?php endif; ?>
                  <p class="course__name">
                    <?php foreach ($categoriesCourseCard as $category) : ?>
                      <?php if ($category->category_parent === $typeProgramCategoryId) : ?>
                        <?php
                        if ($category->name === 'Pós-graduação') :
                          $isMBA = get_field('mba');
                          if ($isMBA) :
                            echo 'MBA';
                          endif;
                          if (!$isMBA) :
                            echo $category->name;
                          endif;
                        endif;
                        ?>
                        <?php if ($category->name !== 'Pós-graduação') :
                          echo $category->name; ?>
                        <?php endif; ?>
                      <?php endif; ?>
                    <?php endforeach; ?> em <?php echo $course->post_title; ?></p>
                </a>
              </div>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      </div>

      <div class=" swiper-button-prev">
      </div>
      <div class="swiper-button-next"></div>
    </div>

    <div class="course-suggestions__links">
      <?php if ($firstCategoryInArray->term_id) : ?>
        <a href="<?php echo $urlFilteredCourse; ?>" class="course-suggestions__link">Ver outros cursos de
          <?php echo mb_strtolower($firstCategoryInArray->name, 'UTF-8'); ?></a>
      <?php endif; ?>
      <a href="<?php echo $pageListCoursesLink; ?>" class="course-suggestions__link">Ver todos os cursos</a>
    </div>
  </div>
<?php endif; ?>