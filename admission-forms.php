<?php
  $titleAdmission = get_field("titulo");
  $groupAdmission = get_field("formas_ingresso");
  $listAdmission= $groupAdmission["lista_formas_ingresso"];
?>
<section class="admission-forms">
  <h2 class="admission-forms__title">
    <?php echo $titleAdmission; ?>
  </h2>

  <div class="admission-forms__items">
    <?php foreach($listAdmission as $itemAdmission) : ?>
      <?php 
        $url = $itemAdmission['url'];
        $titleAdmissionBox = $itemAdmission['titulo_forma_ingresso'];
        $description = $itemAdmission['texto'];
      ?>
      <a href="<?php echo $url; ?>" class="admission-forms__item">
        <p class="item__title"><?php echo $titleAdmissionBox; ?></p>
        <p class="item__text">
          <?php echo $description; ?>
        </p>
      </a>
    <?php endforeach; ?>

  </div>
</section>