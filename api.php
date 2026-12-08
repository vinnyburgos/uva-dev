<?php
if(!file_exists(__DIR__ . '/uva.json')) {
  $urlAPIUVA = 'http://hsrvwww5.uva.br/UvaApiPrd/v1/Charge';
  $request = curl_init($urlAPIUVA);
  curl_setopt($request, CURLOPT_RETURNTRANSFER, True);
  $returnRequest = curl_exec($request);
  curl_close($request);
  file_put_contents(__DIR__ . '/uva.json', $returnRequest);
}
$uvaJSONFilePath = __DIR__ . '/uva.json';
$uvaJSON = json_decode(file_get_contents($uvaJSONFilePath), true);
$arrTypeCourses = array();
for($i = 0; $i < count($uvaJSON['return']['terms']); $i++) {
  for ($j = 0; $j < count($uvaJSON['return']['terms'][$i]['modalities']); $j++) {
    for ($k = 0; $k < count($uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes']); $k++) {
      $typeCoursesObject= (object) [
        'id_typeCourses' => $uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['code'],
        'typeCourse'=> $uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['name']
      ];
      array_push($arrTypeCourses, $typeCoursesObject);
    }
  }
}
$arrTypeCourses = json_encode($arrTypeCourses, true);
file_put_contents(__DIR__ . '/src/mock/typeCourses.json', $arrTypeCourses);


// Create Array Modalities
$arrModalities = array();
var_dump(count($uvaJSON['return']['terms']));
for($i = 0; $i < count($uvaJSON['return']['terms']); $i++) {
  for ($j = 0; $j < count($uvaJSON['return']['terms'][$i]['modalities']); $j++) {
    $modalityObject = (object) [
      'id_modality' => $uvaJSON['return']['terms'][$i]['modalities'][$j]['code'],
      'modality'=> $uvaJSON['return']['terms'][$i]['modalities'][$j]['name']
    ];
    array_push($arrModalities, $modalityObject);
  }
}
function my_array_unique($array, $keep_key_assoc = false){
  $duplicate_keys = array();
  $tmp = array();

  foreach ($array as $key => $val){
      if (is_object($val))
          $val = (array)$val;

      if (!in_array($val, $tmp))
          $tmp[] = $val;
      else
          $duplicate_keys[] = $key;
  }

  foreach ($duplicate_keys as $key)
      unset($array[$key]);

  return $keep_key_assoc ? $array : array_values($array);
}
$arrModalities = my_array_unique($arrModalities);
$arrModalities = json_encode($arrModalities, true);
file_put_contents(__DIR__ . '/src/mock/modalities.json', $arrModalities);

// Create Array Entrance Wats
$arrEntranceWays = array();
for($i = 0; $i < count($uvaJSON['return']['terms']); $i++) {
  for ($j = 0; $j < count($uvaJSON['return']['terms'][$i]['modalities']); $j++) {
    for ($k = 0; $k < count($uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes']); $k++) {
      for ($m = 0; $m < count($uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['entranceWays']); $m++) {
        $entranceWaysObject = (object) [
          'code_entrance' => $uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['entranceWays'][$m]['code'],
          'name_entrance' => $uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['entranceWays'][$m]['name']
        ];
        array_push($arrEntranceWays, $entranceWaysObject);
      }
    }
  }
}
$arrEntranceWays = my_array_unique($arrEntranceWays);
// var_dump($arrCampus);
$arrEntranceWays = json_encode($arrEntranceWays, true);
file_put_contents(__DIR__ . '/src/mock/entrance-ways.json', $arrEntranceWays);
// Create Array Campus
$arrCampus = array();
for($i = 0; $i < count($uvaJSON['return']['terms']); $i++) {
  for ($j = 0; $j < count($uvaJSON['return']['terms'][$i]['modalities']); $j++) {
    for ($k = 0; $k < count($uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes']); $k++) {
      for ($m = 0; $m < count($uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['entranceWays']); $m++) {
        for($n = 0; $n < count($uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['entranceWays'][$m]['campi']); $n++) {
          $campusObject = (object) [
            'id_campus' =>  $uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['entranceWays'][$m]['campi'][$n]['id'],
            'name_campus' =>  $uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['entranceWays'][$m]['campi'][$n]['name']
          ];
          array_push($arrCampus, $campusObject);
        }
      }
    }
  }
}
$arrCampus = my_array_unique($arrCampus);
// var_dump($arrCampus);
$arrCampus = json_encode($arrCampus, true);
file_put_contents(__DIR__ . '/src/mock/campus.json', $arrCampus);

// Create Array Courses
$arrCourses = array();
for($i = 0; $i < count($uvaJSON['return']['terms']); $i++) {
  for ($j = 0; $j < count($uvaJSON['return']['terms'][$i]['modalities']); $j++) {
    for ($k = 0; $k < count($uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes']); $k++) {
      for ($m = 0; $m < count($uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['entranceWays']); $m++) {
        for($n = 0; $n < count($uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['entranceWays'][$m]['campi']); $n++) {
          for($l = 0; $l < count($uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['entranceWays'][$m]['campi'][$n]['courses']); $l++) {
            $coursesObject = (object) [
              'code_course' => $uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['entranceWays'][$m]['campi'][$n]['courses'][$l]['code'],
              'name_course' => $uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['entranceWays'][$m]['campi'][$n]['courses'][$l]['name'],
            ];
            array_push($arrCourses, $coursesObject);
          }
        }
      }
    }
  }
}
$arrCourses = my_array_unique($arrCourses);
// var_dump($arrCampus);
$arrCourses = json_encode($arrCourses, true);
file_put_contents(__DIR__ . '/src/mock/courses.json', $arrCourses);


// Create Relationship
$arrRelationship = array();
$objectRelationShip =  new StdClass();
for($i = 0; $i < count($uvaJSON['return']['terms']); $i++) {
  $objectRelationShipTmp = (object) [

  ];
  for ($j = 0; $j < count($uvaJSON['return']['terms'][$i]['modalities']); $j++) {
    $objectRelationShipTmp->id_modality = $uvaJSON['return']['terms'][$i]['modalities'][$j]['code'];
    // $objectRelationShip->modality = $uvaJSON['return']['terms'][$i]['modalities'][$j]['name'];
    for ($k = 0; $k < count($uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes']); $k++) {
      $objectRelationShipTmp->id_typeCourses = $uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['code'];
      var_dump($uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['code']);
      // $objectRelationShip->typeCourse = $uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['name'];
      for ($m = 0; $m < count($uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['entranceWays']); $m++) {
        $objectRelationShipTmp->id_entrance = $uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['entranceWays'][$m]['code'];
        $objectRelationShipTmp->name_entrance = $uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['entranceWays'][$m]['name'];
        array_push($arrRelationship, $objectRelationShipTmp);

        // for($n = 0; $n < count($uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['entranceWays'][$m]['campi']); $n++) {
        //   // $objectRelationShipTmp->id_campi = $uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['entranceWays'][$m]['campi'][$n]['code'];
        //   // $objectRelationShip->name_campi = $uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['entranceWays'][$m]['campi'][$n]['name'];
        //   for($l = 0; $l < count($uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['entranceWays'][$m]['campi'][$n]['courses']); $l++) {
        //     // $objectRelationShipTmp->id_course = $uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['entranceWays'][$m]['campi'][$n]['courses'][$l]['code'];
        //     // $objectRelationShip->name_course = $uvaJSON['return']['terms'][$i]['modalities'][$j]['courseTypes'][$k]['entranceWays'][$m]['campi'][$n]['courses'][$l]['name'];


        //   }
        // }
      }
    }
  }
}
// for($i = 0; $i < count($uvaJSON['return']['terms']); $i++) {
//   for ($j = 0; $j < count($uvaJSON['return']['terms'][$i]['modalities']); $j++) {
//     $objectRelationShipTmp = (object) [

//     ];
//     $objectRelationShipTmp->id_modality = $uvaJSON['return']['terms'][$i]['modalities'][$j]['code'];
//     array_push($arrRelationship, $objectRelationShipTmp);
//   }
// }
$arrRelationship = json_encode($arrRelationship, true);
file_put_contents(__DIR__ . '/src/mock/relationship.json', $arrRelationship);
?>
