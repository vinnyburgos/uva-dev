<?php
// Ensure WordPress functions are available
if ( ! function_exists( 'get_page_by_title' ) ) {
    require_once( dirname( __FILE__, 3 ) . '/wp-load.php' );
}

$url = $_SERVER['REQUEST_URI'];

$por_que_a_uva = false;
$avaliacoes_mec = false;
$beneficios = false;
$metodologia_maker = false;
$carreiras = false;

if (strpos($url, 'por-que-a-uva') !== false) {
  $por_que_a_uva = true;
}
if (strpos($url, 'avaliacoes-mec') !== false) {
  $avaliacoes_mec = true;
}
if (strpos($url, 'beneficios') !== false) {
  $beneficios = true;
}
if (strpos($url, 'metodologia-maker') !== false) {
  $metodologia_maker = true;
}
if (strpos($url, 'carreiras') !== false) {
  $carreiras = true;
}
?>
<script>
  function limparEstilo(seletor) {
    var elements = document.querySelectorAll(seletor);

    for (var i = 0; i < elements.length; i++) {
      elements[i].removeAttribute('style');
    }
  }
  function redirecionar(event, url) {
    event.preventDefault();
    window.location.href = url;
  }
</script>

<section class="about">
  <div class="about__tabs" data-active-tab="about-why">
    <input type="radio" name="about-tab" id="about-why" checked <?php if($por_que_a_uva){ echo 'checked';}?> />
    <label class="about__tab" onclick="redirecionar(event, '<?php echo get_permalink(get_page_by_title('Por que a UVA')); ?>')" for="about-why">Por que<br /> a UVA?</label>

    <input type="radio" name="about-tab" id="about-reviews" <?php if($avaliacoes_mec){ echo 'checked';}?> />
    <label class="about__tab" onclick="redirecionar(event, '<?php echo get_permalink(get_page_by_title('Avaliações MEC')); ?>')" for="about-reviews">Avaliações<br /> MEC</label>

    <!--input type="radio" name="about-tab" id="about-benefits" <-?php if($beneficios){ echo 'checked';}?> />
    <label class="about__tab" onclick="redirecionar(event, '<-?php echo get_permalink(get_page_by_title('Benefícios')); ?>')" for="about-benefits">Benefícios</label-->

    <input type="radio" name="about-tab" id="about-methodology" <?php if($metodologia_maker){ echo 'checked';}?> />
    <label class="about__tab" onclick="redirecionar(event, '<?php echo get_permalink(get_page_by_title('Metodologia Maker')); ?>')" for="about-methodology">Metodologia<br /> Maker</label>

    <input type="radio" name="about-tab" id="about-employability" <?php if($carreiras){ echo 'checked';}?> />
    <label class="about__tab" onclick="redirecionar(event, '<?php echo get_permalink(get_page_by_title('Carreiras')); ?>')" for="about-employability">Carreiras</label>
  </div>

  <div data-tab-content="about-why" class="tab-content" style="<?php if(!$por_que_a_uva){ echo 'display: none !important;';}else{echo 'display: block !important;';}if(!$por_que_a_uva && !$avaliacoes_mec && !$beneficios && !$metodologia_maker && !$carreiras){echo 'display: block !important;';}?>">
    <?php include 'university.php'; ?>
    <?php include 'about-accordion.php'; ?>
    <?php include 'more-cta.php'; ?>
    <?php include 'values.php'; ?>
    <?php include 'history.php'; ?>
  </div>

  <div data-tab-content="about-reviews" class="tab-content" style="<?php if(!$avaliacoes_mec){ echo 'display: none !important;';}else{echo 'display: block !important;';}?>">
    <?php include 'reviews.php'; ?>
  </div>

  <!--div data-tab-content="about-benefits" class="tab-content" style="<-?php if(!$beneficios){ echo 'display: none !important;';}else{echo 'display: block !important;';}?>">
    <-?php include 'benefits.php'; ?>
  </div-->

  <div data-tab-content="about-methodology" class="tab-content" style="<?php if(!$metodologia_maker){ echo 'display: none !important;';}else{echo 'display: block !important;';}?>">
    <?php include 'maker.php'; ?>
    <?php include 'maker-features.php'; ?>
    <?php include 'questions.php'; ?>
  </div>

  <div data-tab-content="about-employability" class="tab-content" style="<?php if(!$carreiras){ echo 'display: none !important;';}else{echo 'display: block !important;';}?>">
    <?php include 'employability.php'; ?>
  </div>
</section>