<?php

#
# BANCO DE DADOS
#
/* credenciais homolog */ $link = mysqli_connect("localhost", "wordpress", "W0rdPr3ss#uv4", "wordpress");
/* credenciais homolog people */ //$link = mysqli_connect("mysql.uva.peopleinteractive.com.br", "adminuva", "adminuva12", "uvapeopleinteractive");
/* credenciais develop */ //$link = mysqli_connect("localhost", "root", "root", "local");
// limpando tabela processada
$result8 = mysqli_query($link, "TRUNCATE integrador_all");

#
# COLETANDO O ARQUIVO
#
$files = file_get_contents( __DIR__ . '/api-mock.json' );
$json = json_decode( $files, true );


#
# INICIANDO O PROCESSO VARRENDO TERMS
#
for( $i = 0; $i < count($json["return"]["terms"]); $i++ ) {
  $year = $json["return"]["terms"][$i]["year"];
  $term = $json["return"]["terms"][$i]["term"];

  $result1 = mysqli_query($link, "SELECT id_term FROM integrador_terms WHERE year like '$year' and term like '$term'") or die('result 1');

  if (mysqli_num_rows($result1) == 0 ) {
    $result1 =  mysqli_query($link, "INSERT INTO integrador_terms (year, term) VALUES ('$year', '$term')");
  }


  #
  # AGORA VAMOS PROCESSAR AS MODALIDADES
  #
  for( $j = 0; $j < count($json["return"]["terms"][$i]["modalities"]); $j++ ) {
    $mod_code =  $json["return"]["terms"][$i]["modalities"][$j]["code"];
    $mod_name =  $json["return"]["terms"][$i]["modalities"][$j]["name"];

    $result2 = mysqli_query($link, "SELECT id_modalities FROM integrador_modalities WHERE code like '$mod_code' and name like '$mod_name'") or die('result 2');

    if (mysqli_num_rows($result2) == 0 ) {
      $result2 =  mysqli_query($link, "INSERT INTO integrador_modalities (code, name) VALUES ('$mod_code', '$mod_name')");
    }


    #
    # AGORA VAMOS PROCESSAR OS TIPOS DE CURSOS
    #
    for( $l = 0; $l < count($json["return"]["terms"][$i]["modalities"][$j]["courseTypes"]); $l++ ) {
      $types_code =  $json["return"]["terms"][$i]["modalities"][$j]["courseTypes"][$l]["code"];
      $types_name =  $json["return"]["terms"][$i]["modalities"][$j]["courseTypes"][$l]["name"];

      $result3 = mysqli_query($link, "SELECT id_courseTypes FROM integrador_coursetypes WHERE code like '$types_code' and name like '$types_name'") or die('result 3 - '. mysqli_error($link));

      if (mysqli_num_rows($result3) == 0 ) {
        $result3 =  mysqli_query($link, "INSERT INTO integrador_coursetypes (code, name) VALUES ('$types_code', '$types_name')");
      }


      #
      # AGORA VAMOS PROCESSAR OS REQUISITOS DE INSCRIÇÃO
      #
      for( $m = 0; $m < count($json["return"]["terms"][$i]["modalities"][$j]["courseTypes"][$l]["entranceWays"]); $m++ ) {
        $entry_code = $json["return"]["terms"][$i]["modalities"][$j]["courseTypes"][$l]["entranceWays"][$m]["code"];
        $entry_name = $json["return"]["terms"][$i]["modalities"][$j]["courseTypes"][$l]["entranceWays"][$m]["name"];

        $result4 = mysqli_query($link, "SELECT id_entranceWays FROM integrador_entranceways WHERE code like '$entry_code' and name like '$entry_name'") or die('result 4');

        if (mysqli_num_rows($result4) == 0 ) {
          $result4 =  mysqli_query($link, "INSERT INTO integrador_entranceways (code, name) VALUES ('$entry_code', '$entry_name')");
        }


        #
        # AGORA VAMOS PROCESSAR OS CAMPUS
        #
        for( $n = 0; $n < count($json["return"]["terms"][$i]["modalities"][$j]["courseTypes"][$l]["entranceWays"][$m]['campi']); $n++ ) {
          $campi_code = $json["return"]["terms"][$i]["modalities"][$j]["courseTypes"][$l]["entranceWays"][$m]['campi'][$n]["code"];
          $campi_name = $json["return"]["terms"][$i]["modalities"][$j]["courseTypes"][$l]["entranceWays"][$m]['campi'][$n]["name"];

          $result5 = mysqli_query($link, "SELECT id_campi FROM integrador_campi WHERE code like '$campi_code' and name like '$campi_name'") or die('result 5');

          if (mysqli_num_rows($result5) == 0 ) {
            $result5 =  mysqli_query($link, "INSERT INTO integrador_campi (code, name) VALUES ('$campi_code', '$campi_name')");
          }


          #
          # AGORA VAMOS PROCESSAR OS CURSOS
          #
          for( $o = 0; $o < count($json["return"]["terms"][$i]["modalities"][$j]["courseTypes"][$l]["entranceWays"][$m]['campi'][$n]["courses"]); $o++ ) {
            $courses_code             = $json["return"]["terms"][$i]["modalities"][$j]["courseTypes"][$l]["entranceWays"][$m]['campi'][$n]["courses"][$o]["code"];
            $courses_name             = $json["return"]["terms"][$i]["modalities"][$j]["courseTypes"][$l]["entranceWays"][$m]['campi'][$n]["courses"][$o]["name"];
            $courses_year             = $json["return"]["terms"][$i]["modalities"][$j]["courseTypes"][$l]["entranceWays"][$m]['campi'][$n]["courses"][$o]["year"];
            $courses_term             = $json["return"]["terms"][$i]["modalities"][$j]["courseTypes"][$l]["entranceWays"][$m]['campi'][$n]["courses"][$o]["term"];
            $crm_data_campaign        = $json["return"]["terms"][$i]["modalities"][$j]["courseTypes"][$l]["entranceWays"][$m]['campi'][$n]["courses"][$o]["crm_data"]["campaign"];
            $crm_data_code            = $json["return"]["terms"][$i]["modalities"][$j]["courseTypes"][$l]["entranceWays"][$m]['campi'][$n]["courses"][$o]["crm_data"]["code"];
            $crm_data_faciltyCode     = $json["return"]["terms"][$i]["modalities"][$j]["courseTypes"][$l]["entranceWays"][$m]['campi'][$n]["courses"][$o]["crm_data"]["faciltyCode"];
            $crm_data_ally            = $json["return"]["terms"][$i]["modalities"][$j]["courseTypes"][$l]["entranceWays"][$m]['campi'][$n]["courses"][$o]["crm_data"]["ally"];
            $crm_data_loadCode        = $json["return"]["terms"][$i]["modalities"][$j]["courseTypes"][$l]["entranceWays"][$m]['campi'][$n]["courses"][$o]["crm_data"]["loadCode"];
            $crm_data_modal           = $json["return"]["terms"][$i]["modalities"][$j]["courseTypes"][$l]["entranceWays"][$m]['campi'][$n]["courses"][$o]["crm_data"]["modal"];
            $crm_data_opportunityType = $json["return"]["terms"][$i]["modalities"][$j]["courseTypes"][$l]["entranceWays"][$m]['campi'][$n]["courses"][$o]["crm_data"]["opportunityType"];
            $crm_data_programType     = $json["return"]["terms"][$i]["modalities"][$j]["courseTypes"][$l]["entranceWays"][$m]['campi'][$n]["courses"][$o]["crm_data"]["programType"];

            $result6 = mysqli_query($link, "SELECT id_courses FROM integrador_courses WHERE code like '$courses_code' and name like '$courses_code' and year like '$courses_year' and term like '$courses_term' and crm_data_campaign like '$crm_data_campaign' and crm_data_code like '$crm_data_code' and crm_data_faciltyCode like '$crm_data_faciltyCode' and crm_data_ally like '$crm_data_ally' and crm_data_loadCode like '$crm_data_loadCode' and crm_data_modal like '$crm_data_modal' and crm_data_opportunityType like '$crm_data_opportunityType' and crm_data_programType like '$crm_data_programType';") or die('result 6');

            if (mysqli_num_rows($result6) == 0 ) {
              $result6 =  mysqli_query($link, "INSERT INTO integrador_courses (code, name, year, term, crm_data_campaign, crm_data_code, crm_data_faciltyCode, crm_data_ally, crm_data_loadCode, crm_data_modal, crm_data_opportunityType, crm_data_programType) VALUES ('$courses_code', '$courses_name', '$courses_year', '$courses_term', '$crm_data_campaign', '$crm_data_code', '$crm_data_faciltyCode', '$crm_data_ally', '$crm_data_loadCode', '$crm_data_modal', '$crm_data_opportunityType', '$crm_data_programType')");
            }


            #
            # AGORA VAMOS PROCESSAR OS SHIFTS
            #
            for( $p = 0; $p < count($json["return"]["terms"][$i]["modalities"][$j]["courseTypes"][$l]["entranceWays"][$m]['campi'][$n]["courses"][$o]["shifts"]); $p++ ) {
              $shifts_code = $json["return"]["terms"][$i]["modalities"][$j]["courseTypes"][$l]["entranceWays"][$m]['campi'][$n]["courses"][$o]["shifts"][$p]["code"];
              $shifts_name = $json["return"]["terms"][$i]["modalities"][$j]["courseTypes"][$l]["entranceWays"][$m]['campi'][$n]["courses"][$o]["shifts"][$p]["name"];

              $result7 = mysqli_query($link, "SELECT id_shifts FROM integrador_shifts WHERE code like '$shifts_code' and name like '$shifts_name'") or die('result 7');

              if (mysqli_num_rows($result7) == 0 ) {
                $result7 =  mysqli_query($link, "INSERT INTO integrador_shifts (code, name) VALUES ('$shifts_code', '$shifts_name')");
              }




              #
              # AGORA VAMOS CRIAR O TABELÃO
              #

              $result8 = mysqli_query($link,
                "INSERT INTO integrador_all
                  (year, term, mod_code, mod_name, types_code, types_name, entry_code, entry_name, campi_code, campi_name, courses_code, courses_name, courses_year, courses_term, crm_data_campaign, crm_data_code, crm_data_faciltyCode, crm_data_ally, crm_data_loadCode, crm_data_modal, crm_data_opportunityType, crm_data_programType, shifts_code, shifts_name)
                VALUES
                  ('$year', '$term', '$mod_code', '$mod_name', '$types_code', '$types_name', '$entry_code', '$entry_name', '$campi_code', '$campi_name', '$courses_code', '$courses_name', '$courses_year', '$courses_term', '$crm_data_campaign', '$crm_data_code', '$crm_data_faciltyCode', '$crm_data_ally', '$crm_data_loadCode', '$crm_data_modal', '$crm_data_opportunityType', '$crm_data_programType', '$shifts_code', '$shifts_name')
                "
              );
            }
          }
        }
      }
    }
  }
  echo '.<br/>';
}

mysqli_close($link);
