<?php 
  $groupIntro = get_field("introducao_conceito");
  $titleIntro = $groupIntro['titulo_introducao'];
  $imagemIntroUrl = $groupIntro['imagem_introducao']['url'];
  $imagemIntroAlt = $groupIntro['imagem_introducao']['alt'];
  $groupIntroci = get_field("ci");
  $titleci = $groupIntroci['titulo_ci'];
  $textoci = $groupIntroci['texto_ci'];
  $groupIntrocc = get_field("cc");
  $titlecc = $groupIntrocc['titulo_cc'];
  $textocc = $groupIntrocc['texto_cc'];
  $listcc = $groupIntrocc['lista_cc'];
?>
<div class="reviews">
  <div class="reviews__top">
    <h1 class="reviews__title">
      <?php echo $titleIntro; ?>
    </h1>
    <img src="<?php echo $imagemIntroUrl; ?>" alt="<?php echo $imagemIntroAlt; ?>">
  </div>

<?php 
  $groupConcept = get_field("conceito_institucional");
  $titleConcept = $groupConcept['titulo_conceito'];
  $imagemConceptUrl = $groupConcept['imagem_selo']['url'];
  $imagemConceptAlt = $groupConcept['imagem_selo']['alt'];
  $descriptionConcept = $groupConcept['descricao_conceito'];
  $titleTableConcept = $groupConcept['titulo_conceito_tabela'];
  $textTableConcept = $groupConcept['texto_conceito_tabela'];

  $titleTableConcept2 = $groupConcept['titulo_conceito_tabela_2'];
  $textTableConcept2 = $groupConcept['texto_conceito_tabela_2'];
?>
  <div class="reviews__block">
    <p class="reviews__header">
      <?php echo $titleConcept; ?>
      <img src="<?php echo $imagemConceptUrl; ?>" alt="<?php echo $imagemConceptAlt; ?>">
    </p>

    <p class="reviews__text">
      <?php echo $descriptionConcept; ?>
    </p>
   <style>
    .reviews__block:nth-child(3) .reviews__text {
        max-width: 647px;
        margin-top: 34px;
        margin-left: -291px;
    }
    </style>

    <div class="reviews__table reviews__table--md">
      <p class="table__title">
        <?php echo $titleTableConcept; ?>
      </p>
      <p class="table__text">
        <?php echo $textTableConcept; ?>
      </p>

      <p class="table__toggle">Ver ranking de universidades</p>

      <?php 
        $groupTable = $groupConcept['tabela'];
        $listTrTable = $groupTable['lista_conteudo_linha'];
      ?>
      <div class="table__content">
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
                    <p><?php echo $titleThTable; ?></p>
                  </th>
                <?php endforeach; ?>
              </tr>

            <?php endif; ?>

            <?php if($typeContent === "corpo") : ?>
              <?php
                $listLinhaTableBody = $itemLinha['lista_linha_tabela_corpo'];
                $destaque = $itemLinha['destaque'];  
              ?>
              
              <?php if($destaque) { ?>  <!-- Verificando se ele quer que tenha o background amarelo   -->
                <tr class="spotlight">
                  <?php foreach($listLinhaTableBody as $itemColunaTdDestaque) : ?> <!-- Repetidor da tag <td> linha da tabela com destaque-->
                    <?php 
                      $textoColunaDestaque = $itemColunaTdDestaque['texto_corpo'];  
                    ?>
                    <td>
                      <p><?php echo $textoColunaDestaque; ?></p>
                      <!-- Universidade Veiga de Almeida (UVA) -->
                    </td>
                    <!-- <td><p>Rio de Janeiro</p></td> -->
                  <?php endforeach; ?>
                </tr>
              <?php } else { ?>
                <tr>
                  <?php foreach($listLinhaTableBody as $itemColunaTd) : ?> <!-- Repetidor da tag <td> linha da tabela sem destaque-->
                    <?php
                      $textoColuna = $itemColunaTd['texto_corpo'];
                    ?>
                    <td>
                      <p><?php echo $textoColuna; ?></p>
                      <!-- Universidade Cruzeiro do Sul (UNISUL) -->
                    </td>
                    <!-- <td><p>São Paulo</p></td> -->
                  <?php endforeach; ?>
                </tr>
              <?php } ?>

            <?php endif; ?>
          <?php endforeach; ?>
        </table>
      </div>
    </div>

    
    <div class="reviews__table reviews__table--md">
      <p class="table__title">
        <?php echo $titleTableConcept2; ?>
      </p>

      <p class="table__text">
        <?php echo $textTableConcept2; ?>
      </p>

      <p class="table__toggle">Ver ranking de universidades</p>
 
      <?php 
        $groupTable2 = $groupConcept['tabela_2'];
        $listTrTable = $groupTable2['lista_conteudo_linha'];
      ?>
      <div class="table__content">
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
                    <p><?php echo $titleThTable; ?></p>
                  </th>
                <?php endforeach; ?>
              </tr>

            <?php endif; ?>

            <?php if($typeContent === "corpo") : ?>
              <?php
                $listLinhaTableBody = $itemLinha['lista_linha_tabela_corpo'];
                $destaque = $itemLinha['destaque'];  
              ?>
              
              <?php if($destaque) { ?>  <!-- Verificando se ele quer que tenha o background amarelo   -->
                <tr class="spotlight">
                  <?php foreach($listLinhaTableBody as $itemColunaTdDestaque) : ?> <!-- Repetidor da tag <td> linha da tabela com destaque-->
                    <?php 
                      $textoColunaDestaque = $itemColunaTdDestaque['texto_corpo'];  
                    ?>
                    <td>
                      <p><?php echo $textoColunaDestaque; ?></p>
                      <!-- Universidade Veiga de Almeida (UVA) -->
                    </td>
                    <!-- <td><p>Rio de Janeiro</p></td> -->
                  <?php endforeach; ?>
                </tr>
              <?php } else { ?>
                <tr>
                  <?php foreach($listLinhaTableBody as $itemColunaTd) : ?> <!-- Repetidor da tag <td> linha da tabela sem destaque-->
                    <?php
                      $textoColuna = $itemColunaTd['texto_corpo'];
                    ?>
                    <td>
                      <p><?php echo $textoColuna; ?></p>
                      <!-- Universidade Cruzeiro do Sul (UNISUL) -->
                    </td>
                    <!-- <td><p>São Paulo</p></td> -->
                  <?php endforeach; ?>
                </tr>
              <?php } ?>

            <?php endif; ?>
          <?php endforeach; ?>
        </table>
      </div>   
    </div>
  </div>
  <!-- CI -->
  <div class="reviews__block">   
   <h1 style="font-size: 26px; color: #004b78; font-weight: 700;" class="reviews__ci">
      <?php echo $titleci; ?>
   </h1>
    <p class="reviews__text"><?php echo $textoci; ?></p>
  </div>
<?php 
  // >>> CPC (Cursos avaliados pelo MEC) ANTES DO ENADE <<<
  $groupAvailable = get_field("cursos_avaliados_pelo_mec");
  $titleAvailable = $groupAvailable['titulo_avaliacao'];
  $imagemAvailableUrl = $groupAvailable['imagem_selo_avaliacao']['url'];
  $imagemAvailableAlt = $groupAvailable['imagem_selo_avaliacao']['alt'];
  $descriptionAvailable = $groupAvailable['descricao_avaliacao'];
  $descriptionAvailableCpc = $groupAvailable['descricao_avaliacao_cpc'];
  $subtitleAvailable = $groupAvailable['subtitulo_igc'];
  $subtitleAvailableCpc = $groupAvailable['subtitulo_cpc'];

?>
  <div class="reviews__block">
    <div>
      <p class="reviews__header">
        <?php echo $subtitleAvailable; ?>
      </p>

      <p class="reviews__text">
        <?php echo $descriptionAvailable; ?>
      </p>

      <p class="reviews__header">
        <?php echo $subtitleAvailableCpc; ?>
        <!-- Conceito Preliminar de Curso (CPC) -->
      </p>

      <p class="reviews__text">
        <?php echo $descriptionAvailableCpc; ?>
        <!-- Para agregar ao processo de avaliação da educação superior critérios objetivos de qualidade e excelência dos cursos, o Inep criou um indicador: o Conceito Preliminar de Curso (CPC) – com classificação de 1 a 5 –, que, como o próprio nome diz, é um indicador prévio da situação dos cursos de graduação no país. Ele avalia o rendimento dos estudantes, a infraestrutura da instituição, a organização didático-pedagógica e o corpo docente.
        <br /><br />
        Para que os valores se consolidem e representem efetivamente o que se espera de um curso em termos de qualidade e excelência, comissões de avaliadores fazem visitas in loco para corroborar ou alterar o conceito obtido preliminarmente. O Conceito Preliminar de Curso é divulgado, anualmente, junto aos resultados do Exame Nacional de Desempenho dos Estudantes (Enade).
        <br /><br />
        A UVA foi considerada uma das melhores universidades privadas do Brasil, segundo o MEC, e passa nos últimos anos por um acentuado processo de crescimento acadêmico, com investimentos significativos em infraestrutura e inovação. -->
      </p>
    </div>

    <div>
      <p class="reviews__header">
        <?php echo $titleAvailable; ?>
        <!-- Conheça alguns dos cursos mais<br /> bem avaliados pelo MEC: -->
        <img src="<?php echo $imagemAvailableUrl; ?>" alt="<?php echo $imagemAvailableAlt; ?>">
      </p>

      <div class="reviews__table reviews__table--lg">
        <p class="table__toggle">Ver lista de cursos</p>

        <?php 
          $groupTableAvailable = $groupAvailable['tabela_avaliacao'];
          $listTrTable = $groupTableAvailable['lista_conteudo_linha'];
        ?>
        <div class="table__content">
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
                      <p><?php echo $titleThTable; ?></p>
                    </th>
                  <?php endforeach; ?>
                </tr>

              <?php endif; ?>

              <?php if($typeContent === "corpo") : ?>
                <?php
                  $listLinhaTableBody = $itemLinha['lista_linha_tabela_corpo'];
                  $destaque = $itemLinha['destaque'];  
                ?>
                
                <?php if($destaque) { ?>  <!-- Verificando se ele quer que tenha o background amarelo   -->
                  <tr>
                    <?php foreach($listLinhaTableBody as $itemColunaTdDestaque) : ?> <!-- Repetidor da tag <td> linha da tabela com destaque-->
                      <?php 
                        $textoColunaDestaque = $itemColunaTdDestaque['texto_corpo'];  
                      ?>
                      <td>
                        <p><?php echo $textoColunaDestaque; ?></p>
                        <!-- Universidade Veiga de Almeida (UVA) -->
                      </td>
                      <!-- <td><p>Rio de Janeiro</p></td> -->
                    <?php endforeach; ?>
                  </tr>
                <?php } else { ?>
                  <tr>
                    <?php foreach($listLinhaTableBody as $itemColunaTd) : ?> <!-- Repetidor da tag <td> linha da tabela sem destaque-->
                      <?php
                        $textoColuna = $itemColunaTd['texto_corpo'];
                      ?>
                      <td>
                        <p><?php echo $textoColuna; ?></p>
                        <!-- Universidade Cruzeiro do Sul (UNISUL) -->
                      </td>
                      <!-- <td><p>São Paulo</p></td> -->
                    <?php endforeach; ?>
                  </tr>
                <?php } ?>

              <?php endif; ?>
            <?php endforeach; ?>
          </table>
        </div>

      </div>
    </div>

  </div>


<?php 
  // ENADE (agora depois do CPC)
  $groupEnade = get_field("exame_nacional_de_desempenho_de_estudantes");
  $titleEnade = $groupEnade['titulo_enade'];
  $imagemConceptUrl = $groupEnade['imagem_selo_enade']['url'];
  $imagemConceptAlt = $groupEnade['imagem_selo_enade']['alt'];
  $descriptionConcept = $groupEnade['descricao_enade'];
?>
  <div class="reviews__block">
    <p class="reviews__header">
      <?php echo $titleEnade; ?>
      <img src="<?php echo $imagemConceptUrl; ?>" alt="<?php echo $imagemConceptAlt; ?>">
    </p>

    <p class="reviews__text"  >
      <?php echo $descriptionConcept; ?>
    </p>

    <div class="reviews__table reviews__table--lg">
      <p class="table__toggle">Ver lista de cursos</p>

      <?php 
        $groupTableEnade = $groupEnade['tabela_enade'];
        $listTrTable = $groupTableEnade['lista_conteudo_linha'];
      ?>
      <div class="table__content">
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
                    <p><?php echo $titleThTable; ?></p>
                  </th>
                <?php endforeach; ?>
              </tr>

            <?php endif; ?>

            <?php if($typeContent === "corpo") : ?>
              <?php
                $listLinhaTableBody = $itemLinha['lista_linha_tabela_corpo'];
                $destaque = $itemLinha['destaque'];  
              ?>
              
              <?php if($destaque) { ?>  <!-- Verificando se ele quer que tenha o background amarelo   -->
                <tr>
                  <?php foreach($listLinhaTableBody as $itemColunaTdDestaque) : ?> <!-- Repetidor da tag <td> linha da tabela com destaque-->
                    <?php 
                      $textoColunaDestaque = $itemColunaTdDestaque['texto_corpo'];  
                    ?>
                    <td>
                      <p><?php echo $textoColunaDestaque; ?></p>
                      <!-- Universidade Veiga de Almeida (UVA) -->
                    </td>
                    <!-- <td><p>Rio de Janeiro</p></td> -->
                  <?php endforeach; ?>
                </tr>
              <?php } else { ?>
                <tr>
                  <?php foreach($listLinhaTableBody as $itemColunaTd) : ?> <!-- Repetidor da tag <td> linha da tabela sem destaque-->
                    <?php
                      $textoColuna = $itemColunaTd['texto_corpo'];
                    ?>
                    <td>
                      <p><?php echo $textoColuna; ?></p>
                      <!-- Universidade Cruzeiro do Sul (UNISUL) -->
                    </td>
                    <!-- <td><p>São Paulo</p></td> -->
                  <?php endforeach; ?>
                </tr>
              <?php } ?>

            <?php endif; ?>
          <?php endforeach; ?>
        </table>
      </div>

    </div>
  </div>
<div  class="reviews__block" style="margin-top: -48px;">
  <div class="reviews__block">   
   <h1 style="font-size: 26px; color: #004b78; font-weight: 700; margin-left: -131px;" class="reviews__cc">
      <?php echo $titlecc; ?>
   </h1>
    <p class="reviews__text" style="margin-left: -130px; margin-top: 14px; margin-bottom: -76px;"><?php echo $textocc; ?></p>
    <div class="reviews__table reviews__table--lg">
      <?php echo $listcc; ?>
    </div>
  </div>
</div>

<?php 
  $groupGuia = get_field("guia_do_estudante");
  $titleGuia = $groupGuia['titulo_guia'];
  $imagemGuiaUrl = $groupGuia['imagem_selo_guia']['url'];
  $imagemGuiaAlt = $groupGuia['imagem_selo_guia']['alt'];
  $descriptionGuia = $groupGuia['descricao_guia'];

?>
  <div class="reviews__block">
    <p class="reviews__header">
      <!-- Guia do Estudante -->
      <?php echo $titleGuia; ?>
      <img src="<?php echo $imagemGuiaUrl; ?>" alt="<?php echo $imagemGuiaAlt; ?>">
    </p>

    <p class="reviews__text">
      <?php echo $descriptionGuia; ?>            
      <!-- Guia do Estudante realiza um ranking nacional que analisa a qualidade dos cursos de diversas instituições de ensino superior do país. A UVA continua sendo referência, com 11 cursos classificados como quatro estrelas (considerados muito bons) e garantindo a média de três estrelas em outras 23 graduações. -->
    </p>

    <!-- tabela full mobile -->
    <div class="mobile-only">
      <div class="reviews__table reviews__table--sm">
        <p class="table__toggle">Ver lista de cursos</p>

        <?php 
          $groupTableGuiaMobile = $groupGuia['tabela_guia_mobile'];
          $listTrTable = $groupTableGuiaMobile['lista_conteudo_linha'];
        ?>
        <div class="table__content">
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
                      <p><?php echo $titleThTable; ?></p>
                    </th>
                  <?php endforeach; ?>
                </tr>

              <?php endif; ?>

              <?php if($typeContent === "corpo") : ?>
                <?php
                  $listLinhaTableBody = $itemLinha['lista_linha_tabela_corpo'];
                  $destaque = $itemLinha['destaque'];  
                ?>
                
                <?php if($destaque) { ?>  <!-- Verificando se ele quer que tenha o background amarelo   -->
                  <tr class="spotlight">
                    <?php foreach($listLinhaTableBody as $itemColunaTdDestaque) : ?> <!-- Repetidor da tag <td> linha da tabela com destaque-->
                      <?php 
                        $textoColunaDestaque = $itemColunaTdDestaque['texto_corpo'];  
                      ?>
                      <td>
                        <p><?php echo $textoColunaDestaque; ?></p>
                        <!-- Universidade Veiga de Almeida (UVA) -->
                      </td>
                      <!-- <td><p>Rio de Janeiro</p></td> -->
                    <?php endforeach; ?>
                  </tr>
                <?php } else { ?>
                  <tr>
                    <?php foreach($listLinhaTableBody as $itemColunaTd) : ?> <!-- Repetidor da tag <td> linha da tabela sem destaque-->
                      <?php
                        $textoColuna = $itemColunaTd['texto_corpo'];
                      ?>
                      <td>
                        <p><?php echo $textoColuna; ?></p>
                        <!-- Universidade Cruzeiro do Sul (UNISUL) -->
                      </td>
                      <!-- <td><p>São Paulo</p></td> -->
                    <?php endforeach; ?>
                  </tr>
                <?php } ?>

              <?php endif; ?>
            <?php endforeach; ?>
          </table>
        </div>
      </div>
    </div>

    <!-- tabela dividida em 2 desktop -->
    <div class="desktop-only">
      <div class="reviews__table reviews__table--sm">
        <?php 
          $groupTableGuia = $groupGuia['tabela_guia'];
          $listTrTable = $groupTableGuia['lista_conteudo_linha'];
        ?>

        <div class="table__content">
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
                      <p><?php echo $titleThTable; ?></p>
                    </th>
                  <?php endforeach; ?>
                </tr>

              <?php endif; ?>

              <?php if($typeContent === "corpo") : ?>
                <?php
                  $listLinhaTableBody = $itemLinha['lista_linha_tabela_corpo'];
                  $destaque = $itemLinha['destaque'];  
                ?>
                
                <?php if($destaque) { ?>  <!-- Verificando se ele quer que tenha o background amarelo   -->
                  <tr class="spotlight">
                    <?php foreach($listLinhaTableBody as $itemColunaTdDestaque) : ?> <!-- Repetidor da tag <td> linha da tabela com destaque-->
                      <?php 
                        $textoColunaDestaque = $itemColunaTdDestaque['texto_corpo'];  
                      ?>
                      <td>
                        <p><?php echo $textoColunaDestaque; ?></p>
                        <!-- Universidade Veiga de Almeida (UVA) -->
                      </td>
                      <!-- <td><p>Rio de Janeiro</p></td> -->
                    <?php endforeach; ?>
                  </tr>
                <?php } else { ?>
                  <tr>
                    <?php foreach($listLinhaTableBody as $itemColunaTd) : ?> <!-- Repetidor da tag <td> linha da tabela sem destaque-->
                      <?php
                        $textoColuna = $itemColunaTd['texto_corpo'];
                      ?>
                      <td>
                        <p><?php echo $textoColuna; ?></p>
                        <!-- Universidade Cruzeiro do Sul (UNISUL) -->
                      </td>
                      <!-- <td><p>São Paulo</p></td> -->
                    <?php endforeach; ?>
                  </tr>
                <?php } ?>

              <?php endif; ?>
            <?php endforeach; ?>
          </table>
        </div>
      </div>

      <div class="reviews__table reviews__table--sm">
        <p class="table__toggle">Ver lista de cursos</p>

        <?php 
          $groupTableGuia2 = $groupGuia['tabela_guia_2'];
          $listTrTable = $groupTableGuia2['lista_conteudo_linha'];
        ?>

        <div class="table__content">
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
                      <p><?php echo $titleThTable; ?></p>
                    </th>
                  <?php endforeach; ?>
                </tr>

              <?php endif; ?>

              <?php if($typeContent === "corpo") : ?>
                <?php
                  $listLinhaTableBody = $itemLinha['lista_linha_tabela_corpo'];
                  $destaque = $itemLinha['destaque'];  
                ?>
                
                <?php if($destaque) { ?>  <!-- Verificando se ele quer que tenha o background amarelo   -->
                  <tr class="spotlight">
                    <?php foreach($listLinhaTableBody as $itemColunaTdDestaque) : ?> <!-- Repetidor da tag <td> linha da tabela com destaque-->
                      <?php 
                        $textoColunaDestaque = $itemColunaTdDestaque['texto_corpo'];  
                      ?>
                      <td>
                        <p><?php echo $textoColunaDestaque; ?></p>
                        <!-- Universidade Veiga de Almeida (UVA) -->
                      </td>
                      <!-- <td><p>Rio de Janeiro</p></td> -->
                    <?php endforeach; ?>
                  </tr>
                <?php } else { ?>
                  <tr>
                    <?php foreach($listLinhaTableBody as $itemColunaTd) : ?> <!-- Repetidor da tag <td> linha da tabela sem destaque-->
                      <?php
                        $textoColuna = $itemColunaTd['texto_corpo'];
                      ?>
                      <td>
                        <p><?php echo $textoColuna; ?></p>
                        <!-- Universidade Cruzeiro do Sul (UNISUL) -->
                      </td>
                      <!-- <td><p>São Paulo</p></td> -->
                    <?php endforeach; ?>
                  </tr>
                <?php } ?>

              <?php endif; ?>
            <?php endforeach; ?>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>