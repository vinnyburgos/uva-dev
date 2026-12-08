<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php
  $titleSection = get_field('titulo_da_secao');
?>
<section class="campi">
  <div class="campi__header">
    <h1 class="campi__title"><?php echo $titleSection;?></h1>
  </div> 

  <div class="campi__map">
    <iframe src="https://www.google.com/maps/d/u/0/embed?mid=1DAFHQQKBdkXGjOpRYdAbAQ_lomr4W4sv" width="100%"
      height="100%" frameborder="0"></iframe>
  </div> 

  <div class="campi__filters">
    <div  class="campi__filter"> 
      <p style="display: none;">Ordenar por</p>
      <select style="display: none;" name="order-by">
        <!--<option value="">Qualquer</option>-->
        <option value="ASC" selected>Ordem Alfabética</option>
      </select>
    </div>

    <div class="campi__filter">
      <input name="city" id="campi-search" type="text" placeholder="Busque aqui o campi ou unidade" />
      <div class="filter__button filter__button--search active"></div>
      <div class="filter__button filter__button--clear"></div>
    </div>
  </div>

  <div class="campi__body">
    <div class="campi__loader loader loader--hide"></div>
    <div class="campi__grid">

    </div>
  </div>
</section>