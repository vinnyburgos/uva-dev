<div class="course-suggestions course-suggestions--simulator">
  <?php 
    $groupDifferencials = get_field("diferenciais");
    $titleDifferencials = $groupDifferencials['titulo_diferenciais'];
    $textoDifferencials = $groupDifferencials['texto_diferenciais'];
    $btnTextoDifferencials = $groupDifferencials['texto_do_botao'];
    $btnUrlDifferencials = $groupDifferencials['url_do_botao'];
    $listaDifferencials = $groupDifferencials['lista_diferenciais'];
  ?>
  <div class="course-suggestions__descriptions">
    <h2 class="course-suggestions__title">
      <?php echo $titleDifferencials; ?>
    </h2>

    <p class="course-suggestions__paragraph">
      <?php echo $textoDifferencials; ?>
    </p>
  </div>


  <div class="course-suggestions__slider">
    <div class="course-suggestions__wrapper">
      <?php foreach($listaDifferencials as $itemDifferencials) : ?>
        <?php
          $imageDifferencialUrl = $itemDifferencials['imagem_diferencial']['url'];
          $imageDifferencialAlt = $itemDifferencials['imagem_diferencial']['alt'];
          $titleDifferencial = $itemDifferencials['titulo_diferencial'];
          $descriptionDiferencial = $itemDifferencials['descricao_diferencial'];
          $linkDiferencial = $itemDifferencials['link_diferencial'];
        ?>
        <div class="course-suggestions__slide-item">
        <?php if ( strlen($linkDiferencial) > 0 ) : ?>
          <a target="_blank" href="<?php echo $linkDiferencial; ?>" class="course-suggestions__course">
            <img class="course__image" src="<?php echo $imageDifferencialUrl; ?>" alt="<?php echo $imageDifferencialAlt; ?>">
            <p class="course__name">
              <?php echo $titleDifferencial; ?>
              <br/>
              <span class="course__description">
                <?php echo $descriptionDiferencial; ?>
              </span>
            </p>
          </a>
        <?php endif; ?>
        <?php if ( strlen($linkDiferencial) == 0 ) : ?>
          <div class="course-suggestions__course">
            <img class="course__image" src="<?php echo $imageDifferencialUrl; ?>" alt="<?php echo $imageDifferencialAlt; ?>">
            <p class="course__name">
              <?php echo $titleDifferencial; ?>
              <br/>
              <span class="course__description">
                <?php echo $descriptionDiferencial; ?>
              </span>
            </p>
          </div>
        <?php endif; ?>
        </div>
      <?php endforeach; ?> 
    </div>
  </div>

  <div class="course-suggestions__links">
    <a href="<?php echo $btnUrlDifferencials; ?>" class="course-suggestions__link btn btn--pink"><?php echo $btnTextoDifferencials; ?></a>
  </div>
</div>