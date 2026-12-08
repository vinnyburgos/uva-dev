<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php
   $groupBanner = get_field('banner');
   $titleBanner = $groupBanner['titulo_banner'];
   $imagemDesktopUrl = $groupBanner['banner_desktop']['url'];
   $imagemDesktopAlt = $groupBanner['banner_desktop']['alt'];
   $imagemMobileUrl = $groupBanner['banner_mobile']['url'];
   $imagemMobileAlt = $groupBanner['banner_mobile']['alt'];
?>
<section class="template">
  <div class="banner">
    <h1 class="banner__title">
      <?php echo $titleBanner; ?>
    </h1>

    <img class="banner__image desktop-only" src="<?php echo $imagemDesktopUrl; ?>" alt="<?php echo $imagemDesktopAlt; ?>"/>
    <img class="banner__image mobile-only" src="<?php echo $imagemMobileUrl; ?>" alt="<?php echo $imagemMobileAlt; ?>"/>
  </div>

  <div class="template__content">
    <a href="javascript:history.back()" class="template__back">Voltar</a>

    <?php
      $titlePage = get_field("titulo_pagina");
      $groupContent = get_field("informacoes");
      $listInfo = $groupContent['lista_informacoes'];
      $titleTable = $groupContent['titulo_tabela'];
    ?>
    <p class="template__title">
      <?php echo $titlePage; ?>
    </p>

    <?php foreach($listInfo as $info) : ?>
      <?php
        $titleInfo =  $info['titulo_informacao'];
        $descripionInfo =  $info['descricao_informacao'];
      ?>
      <p class="template__paragraph template__paragraph--blue">
        <?php echo $titleInfo; ?>
      </p>

      <p class="template__paragraph">
        <?php echo $descripionInfo; ?>
      </p>
    <?php endforeach; ?>

    <?php
      $titleParticipar = $groupContent['titulo_participar'];
      $listLinksParticipar = $groupContent['lista_links'];
    ?>
    <p class="template__paragraph template__paragraph--blue">
      <?php echo $titleParticipar; ?>
    </p>

    <?php foreach($listLinksParticipar as $link) : ?>
      <?php
        $destaque = $link['destaque'];
        $btnUrlParticipar =  $link['url_do_link'];
        $btnTextParticipar =  $link['texto_do_link'];
      ?>
      <?php if($destaque) { ?>
        <a href="<?php echo $btnUrlParticipar; ?>" target="_blank" class="template__link" >
          <?php echo $btnTextParticipar; ?>
        </a>
      <?php } else { ?>
        <a href="<?php echo $btnUrlParticipar; ?>" target="_blank" class="template__link template__link--blue" >
          <?php echo $btnTextParticipar; ?>
        </a>
      <?php } ?>
    <?php endforeach; ?>

    <?php
      $listDocMetas = $groupContent['lista_informacoes_documentos_metas'];
    ?>

    <?php foreach($listDocMetas as $infoDoc) : ?>
      <?php
        $titleDocMetas =  $infoDoc['titulo_informacao_documentos_metas'];
        $descripionDocMetas =  $infoDoc['descricao_informacao_documentos_metas'];
      ?>
      <p class="template__paragraph template__paragraph--blue">
        <?php echo $titleDocMetas; ?>
      </p>

      <p class="template__paragraph">
        <?php echo $descripionDocMetas; ?>
      </p>
    <?php endforeach; ?>

    <p class="template__paragraph template__paragraph--blue">
      <?php echo $titleTable; ?>  
    </p>

    <?php
      $groupTable = get_field("tabela");
      $listTrTable = $groupTable['lista_conteudo_linha'];
    ?>
    <div class="template__table">
    <table>
        <?php foreach($listTrTable as $itemLinha) : ?> <!-- Repetidor da tag <tr>-->
          <?php
            $typeContent = $itemLinha['tipo_de_conteudo'];
          ?>
          <?php if($typeContent === "titulo") : ?>
            <?php 
              $listLinhaTable = $itemLinha['lista_linha_tabela'];
            ?>
            <tr>
              <?php foreach($listLinhaTable as $itemColunaTh) : ?> <!-- Repetidor da tag <th> - TÍTULO-->
                <?php
                  $titleThTable = $itemColunaTh['titulo'];
                ?>
                <th colspan="2">
                  <?php echo $titleThTable; ?>
                </th>
              <?php endforeach; ?>
            </tr>

          <?php endif; ?>

          <?php if($typeContent === "colocacao") : ?>
            <?php 
              $listLinhaTableResult = $itemLinha['lista_linha_tabela_resultados'];
            ?>
            <tr>
              <?php foreach($listLinhaTableResult as $itemColunaTdResult) : ?> <!-- Repetidor da tag <th> - TÍTULO-->
                <?php
                  $titleTdTableResult = $itemColunaTdResult['colocacao'];
                ?>
                  <td colspan="2">
                    <?php echo $titleTdTableResult; ?>
                  </td>
              <?php endforeach; ?>
            </tr>

          <?php endif; ?>

          <?php if($typeContent === "corpo") : ?>
            <?php
              $listLinhaTableBody = $itemLinha['lista_linha_tabela_corpo']; 
            ?>      
            <tr>
              <?php foreach($listLinhaTableBody as $itemColunaTd) : ?> <!-- Repetidor da tag <td> linha da tabela sem destaque-->
                <?php
                  $textoColuna = $itemColunaTd['texto_corpo'];
                ?>
                <td>
                  <?php echo $textoColuna; ?>
                </td>
              <?php endforeach; ?>
            </tr>
          <?php endif; ?>
        <?php endforeach; ?>
      </table>

    </div>
  </div>
</section>
