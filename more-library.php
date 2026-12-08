<?php
  $titleMore = get_field("titulo");
  $groupMore = get_field("mais_uva");
  $listMore = $groupMore["lista_mais_sobre"];
?>

<?php if($listMore) : ?>
  <section class="more more--library">
    <h1 class="more__title">
      <?php echo $titleMore; ?>
    </h1>

    <div class="more__grid">
      <?php foreach($listMore as $itemMore) : ?>
        <?php
          $destaque = $itemMore['destaque'];
          $urlBox = $itemMore['url'];
        ?>
        <?php if($destaque) { ?>
          <?php
            $titleDestaque = $itemMore['titulo_destaque'];
            $descriptionDestaque = $itemMore['texto_destaque'];
          ?>
          <a href="<?php echo $urlBox; ?>" class="more__box more__box--diff">
            <p class="more__box__title">
              <?php echo $titleDestaque; ?>
            </p>

            <p class="more__box__text">
              <?php echo $descriptionDestaque; ?>
            </p>
          </a>
        <?php } else { ?>
          <?php
            $title = $itemMore['titulo'];
          ?>
          <a href="<?php echo $urlBox; ?>" class="more__box">
            <?php echo $title; ?>
          </a>
        <?php } ?>
      <?php endforeach; ?>
    </div>
  </section>

  <br/><br/><br/>
<?php endif; ?>


<!-- trocar direcionamento de /sedes para /campus VIN -->

<script>
document.querySelectorAll('a').forEach(function (sedes) {
    var links = sedes.matches('[href]') ? [sedes] : sedes.querySelectorAll('[href]');

    links.forEach(function (link) {
        var href = link.getAttribute('href') || '';

        if (href.indexOf('/sedes') !== -1) {
            link.setAttribute('href', 'https://uva.br/campus/');
        }
    });
});
</script>
