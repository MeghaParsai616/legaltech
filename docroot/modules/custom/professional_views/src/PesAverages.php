<?php

namespace Drupal\professional_views;

/**
 * Calculates averages for facility pes entries
 */
class PesAverages {
  /**
   * Returns array of pes averages
   */
  public function calculatePesAverages($fields, $peses) {
    $percentages = array();
    foreach($fields as $field_name => $optno) {

      $temp = array();

      foreach($peses as $pes){
        $curr = intval($pes->get($field_name)->value);
        //we only want the ones that are not -7
        if($curr >= 0){
          $temp[] = $curr;
        }
      }
      //get the number to divide by
      $denominator = count($temp);
      //find out how many of each
      $counts = array_count_values($temp);
      //make sure any 77s are at the end of the array since we don't care about them
      ksort($counts);
      //build up percentage array
      for ($i = 1; $i <= $optno; $i++) {
        if(array_key_exists($i,$counts)){
          $percentages[$field_name][$i] = round($counts[$i]/$denominator*100);
        }else{
          $percentages[$field_name][$i] = 0;
        }
      }
    }

    return ($percentages);
  }

  public function calculatePesRating($peses) {
  $temp = array(
    'high' => 0,
    'med' => 0,
    'low' => 0,
    'avg' => 0
  );

  $denominator = count($peses);

  foreach($peses as $pes){
    $curr = $pes->get('facility_rating')->value;
    //sort the ratings into the three categories
    if($curr == 9 || $curr == 10){
      $temp['high'] += 1;
    }elseif($curr == 7 || $curr == 8){
      $temp['med'] += 1;
    }elseif($curr <= 6){
      $temp['low'] += 1;
    }
    //get a running total for the average
    if($curr < 11){
      $temp['avg'] = $temp['avg']+$curr;
    }
  }

  //get the percentages/average
  if($denominator > 0){
    $high = round(($temp['high']/$denominator)*100);
    $med = round(($temp['med']/$denominator)*100);
    $low = round(($temp['low']/$denominator)*100);
    $avg = round($temp['avg']/$denominator);
  }else{
    $high = 'Data Not Available';
    $med = 'Data Not Available';
    $low = 'Data Not Available';
    $avg = 'Data Not Available';
  }

  $temp['high'] = $high;
  $temp['med'] = $med;
  $temp['low'] = $low;
  $temp['avg'] = $avg;

  return $temp;
  }
}
