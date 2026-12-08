<?php
  $groupSimulation = get_field('simulacao');
  $titleSimulation = $groupSimulation['titulo_simulacao'];
  $listaSimulation = $groupSimulation['lista_de_informacoes'];
?>
<section class="simulation simulation--library">
  <div class="simulation__content">
    <h2 class="simulation__title">
      <?php echo $titleSimulation; ?>
    </h2>
  </div>

  <div class="simulation__infos">
    <?php foreach($listaSimulation as $itemSimulation): ?>
      <?php
          $titleSimulationItem = $itemSimulation['titulo_item'];
          $btnSimulationLink = $itemSimulation['botao_url'];
          $btnSimulationText = $itemSimulation['botao_texto'];
      ?>
      <div class="simulation__info">
        <p class="info__title">
          <?php echo $titleSimulationItem; ?>
        </p>

        <?php if($btnSimulationLink != "") {?>
        <a href="<?php echo $btnSimulationLink; ?>" target="" class="info__link"><?php echo $btnSimulationText; ?></a>
        <?php }?>
      </div>

    <?php endforeach; ?>
  </div>
</section>