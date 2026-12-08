<section class="banner banner--simple">
  <div class="banner__wrapper">
    <ul class="banner__breadcrumb">
      <!-- <li><a href="#">breadcrumbs</a></li> -->
    </ul>
    <h1 class="banner__title">Clippings</h1>
  </div>

  <img class="banner__image desktop-only" src="<?php echo $pathToImages . 'clipping-mock/banner.png'?>"
    alt="" />
  <img class="banner__image mobile-only" src="<?php echo $pathToImages . 'clipping-mock/banner-mobile.png'?>"
    alt="" />
</section>

<div class="releases__wrapper releases__wrapper--clippings">
  <section class="releases releases--about">
      <h2 class="releases__title">
        <?php the_title(); ?>
      </h2>
      <p class="releases__description">
        <?php the_content(); ?>
      </p>
  </section>

  <?php
    $allCategories = get_categories();

    function filterCategoryClippings($category) {
      $categoryClippings = get_category_by_slug('clippings');
      $categoryClippingsId = $categoryClippings->term_id;
      return $category->category_parent === $categoryClippingsId;
    }

    $allChildrensClippings = array_filter($allCategories, "filterCategoryClippings");
  ?>

  <?php foreach ( $allChildrensClippings as $category ) { ?>
    <div class="releases__section">
      <p class="releases__accordion-title"><?php echo $category->cat_name ?></p>

      <section class="releases releases--list">
        <?php
        $args = array(
            'post_type'      => 'clippings',
            'cat' => $category->term_id
        );
        $loop = new WP_Query($args);
        while ( $loop->have_posts() ) {
          $loop->the_post();
          ?>
          <div class="releases--list__item clipping">
            <h3><?php the_title(); ?></h3>
            <a href="<?php the_permalink(); ?>">Ver clipping completo</a>
          </div>
        <?php } ?>
      </section>
    </div>
  <?php } ?>

  <!-- <?php include 'news-list.php';?> -->
  <!-- <?php include 'more-events-list.php';?> -->
</div>
