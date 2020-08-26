<?php

namespace Drupal\professional_views;

use Drupal\Core\StringTranslation\StringTranslationTrait;

/**
 * Calculates averages for facility pes entries
 */
class PesFacilityAverages {
  /**
   * Returns array of facility averages
   */
  public function calculatePesAverages($facility_pes) {
    $fields = [
      'staff_showed_respect' => 4
    ];

    // $field = 'staff_showed_respect';
    foreach($fields as $field_name => $optno) {

      $temp = array();

      foreach($facility_pes as $pes){
        $curr = $pes->get($field_name)->value;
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
      $percentages = array();
      for ($i = 1; $i <= $optno; $i++) {
        if(array_key_exists($i,$counts)){
          $percentages[$field_name][$i] = round($counts[$i]/$denominator*100);
        }else{
          $percentages[$field_name][$i] = 0;
        }
      }

    }

    return ($percentages['staff_showed_respect'][3]);
  }
}
