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
      $tiltePage = get_field("titulo_pagina");
    ?>
    <p class="template__title">
      <?php echo $tiltePage; ?>
    </p>

    <?php
      $groupsearchHuman = get_field("pesquisa_seres_humanos");
      $titleSearchHuman = $groupsearchHuman['titulo_pesquisa'];
      $titleSecretary = $groupsearchHuman['titulo_secretaria'];
      $informationSecretary = $groupsearchHuman['informacoes_secretaria'];
      $titleobjetiveSearchHuman = $groupsearchHuman['titulo_objetivos'];
      $descriptionSearchHuman = $groupsearchHuman['descricao_objetivos'];

    ?>
    <p class="template__subtitle">
      <?php echo $titleSearchHuman; ?>
    </p>

    <div class="template__spotlight">
      <p class="template__paragraph template__paragraph--blue">
        <?php echo $titleSecretary; ?>
      </p>

      <?php echo $informationSecretary; ?>
    </div>

    <p class="template__paragraph template__paragraph--blue">
      <?php echo $titleobjetiveSearchHuman; ?>
    </p>

    <p class="template__paragraph" data-hide-text>
      <?php echo $descriptionSearchHuman; ?>
      <span data-show-text>Leia +</span>
    </p>

    <?php 
      $groupDocuments = get_field("documentacao_download");
      $titleDocuments = $groupDocuments['titulo_documentacao'];
      $listDocuments = $groupDocuments['lista_documentos'];
    ?>
    <p class="template__paragraph template__paragraph--blue">
      <?php echo $titleDocuments; ?>
    </p>

    <?php foreach($listDocuments as $itemList) : ?>
      <?php
        $urlDocument = $itemList['url_documentacao'];
        $textDocument = $itemList['texto_documentacao'];
      ?>
      <a href="<?php echo $urlDocument; ?>" target="_blank" class="template__link template__link--simple">
        <?php echo $textDocument; ?>
      </a>
    <?php endforeach; ?>
    
    <?php 
      $groupMembers = get_field("membros_comite");
      $titleMembers = $groupMembers['titulo_membros'];
      $listMembers = $groupMembers['lista_membros'];
    ?>
    <p class="template__paragraph template__paragraph--blue">
      <?php echo $titleMembers; ?>
    </p>

    <div class="template__wisiwig">
      <?php echo $listMembers; ?>
    </div>

    <?php
      $groupTable = get_field('tabela');
      $listTrTable = $groupTable['lista_conteudo_linha'];
    ?>
    <div class="template__table template__table--diff">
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
                <th>
                  <?php echo $titleThTable; ?>
                </th>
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

    <?php
      $titleRepresetant = get_field("representante_usuario");
    ?>
    <p class="template__paragraph">
      <?php echo $titleRepresetant; ?>
    </p>
  </div>
</section>
