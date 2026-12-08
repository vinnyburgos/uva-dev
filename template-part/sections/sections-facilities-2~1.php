<?php
$idPageCampiPolos = get_page_by_path('sedes');
$parentSectionFacilities = get_field('secao_facilidades', $idPageCampiPolos);
?>
<section class="facilities">
  <div class="facilities__wrapper">
    <div class="facilities__texts">
      <h2 class="facilities__title">
        <?php echo $parentSectionFacilities['titulo_da_secao'];?>
      </h2>

      <p class="facilities__subtitle">
        <?php echo $parentSectionFacilities['texto_da_secao'];?>
      </p>

      <a class="facilities__button btn btn--pink" href="<?php echo $parentSectionFacilities['link_do_botao'];?>"
        target="_blank">
        <?php echo $parentSectionFacilities['texto_do_botao'];?>
      </a>
    </div>

    <div class="facilities__boxes facilities__boxes--yellow">
      <p class="boxes__title">
        <?php echo $parentSectionFacilities['texto_de_facilidades_para_entrar_formas_de_ingresso']?>
      </p>

      <div class="boxes__grid">
        <?php
          $argsEntryWays = array(
            'post_type' => 'formas-de-ingresso',
            'posts_per_page' => -1,
          );
          $queryEntryWays = new WP_Query($argsEntryWays);
          $entranceWays = $queryEntryWays->get_posts();
        ?>
        <?php foreach ($entranceWays as &$entryWay) :?>
        <a target="_blank" href="/formas-de-ingresso/?type=admission-<?php echo strtolower($entryWay->post_title); ?>" class="facilities__box facilities__box--yellow">
          <p class="box__title"><?php echo $entryWay->post_title; ?></p>
          <p class="box__link">Conferir</p>
        </a>
        <?php endforeach;?>
      </div>
    </div>

    <div class="facilities__boxes facilities__boxes--green">
      <p class="boxes__title">
        <?php echo $parentSectionFacilities['texto_de_bolsas_e_financiamentos'];?>
      </p>
      <?php
          $argsFinancings = array(
            'post_type' => 'financiamentos',
            'posts_per_page' => -1,
          );
          $queryFinancings = new WP_Query($argsFinancings);
          $financings = $queryFinancings->get_posts();
        ?>
      <div class="boxes__grid">
        <?php foreach($financings as &$financing) : ?>
        <a target="_blank" href="/financiamento/?financingForm=payments-offers-<?php echo strtolower($financing->post_title); ?>" class="facilities__box facilities__box--green">
          <p class="box__title"><?php echo $financing->post_title; ?></p>
          <p class="box__link">Conferir</p>
        </a>
        <?php endforeach; ?>
        <?php
          $argsBags = array(
            'post_type' => 'bolsas',
            'posts_per_page' => -1,
          );
          $queryBags = new WP_Query($argsBags);
          $bags = $queryBags->get_posts();
        ?>
        <div class="boxes__grid">
          <?php foreach($bags as &$bag) : ?>
          <a target="_blank" href="/bolsas-de-estudo/?bagStudy=payments-offers-<?php echo strtolower($bag->post_title);?>" class="facilities__box facilities__box--green">
            <p class="box__title"><?php echo $bag->post_title; ?></p>
            <p class="box__link">Conferir</p>
          </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>