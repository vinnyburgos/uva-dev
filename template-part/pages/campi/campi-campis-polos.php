<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php
  $titleSection = get_field('titulo_da_secao');
?>
<section class="campi">
  <div class="campi__header">
    <h1 class="campi__title"><?php echo $titleSection;?></h1>
  </div> 

  <div class="campi__map">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d58805.59671332174!2d-43.254026125878724!3d-22.900465473489895!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x997e57963eedf3%3A0xaf52199fd71ffebb!2sUniversidade%20Veiga%20de%20Almeida!5e0!3m2!1spt-BR!2sbr!4v1715022518248!5m2!1spt-BR!2sbr" width="100%"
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