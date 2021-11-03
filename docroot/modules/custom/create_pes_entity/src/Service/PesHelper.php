<?php

namespace Drupal\create_pes_entity\Service;

use Drupal\create_pes_entity\Entity\PesEntityInterface;

/**
 * PES Helper.
 */
class  PesHelper {

  /**
   * Constructor.
   */
  public function __construct() {
    $this->pesStorage = \Drupal::entityTypeManager()->getStorage('pes');
  }

  public function load($pesId) {
    return $this->pesStorage->load($pesId);
  }

  /**
   * Returns the average of the values of the given field.
   *
   * @param PesEntityInterface[] $peses
   * @param string $field
   * @param int $optno
   * @return int
   */
  public function findAverage(array $peses, $field, $optno) {
    //build an array of the values for this field
    $temp = array();
    foreach ($peses as $pes) {
      $curr = $pes->get($field)->value;
      //we only want the ones that are not -7
      if ($curr >= 0) {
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
      if (array_key_exists($i, $counts)) {
        $percentages[$i] = round($counts[$i] / $denominator * 100);
      } else {
        $percentages[$i] = 0;
      }
    }

    return $percentages;
  }


  function facilityRatings($peses, $denominator) {
    $temp = array(
      'high' => 0,
      'med' => 0,
      'low' => 0,
      'avg' => 0
    );
    foreach ($peses as $pes) {
      $curr = $pes->get('facility_rating')->value;
      //sort the ratings into the three categories
      if ($curr == 9 || $curr == 10) {
        $temp['high'] += 1;
      } elseif ($curr == 7 || $curr == 8) {
        $temp['med'] += 1;
      } elseif ($curr <= 6) {
        $temp['low'] += 1;
      }
      //get a running total for the average
      if ($curr < 11) {
        $temp['avg'] = $temp['avg'] + $curr;
      }
    }
    //get the percentages/average
    $high = round(($temp['high'] / $denominator) * 100);
    $med = round(($temp['med'] / $denominator) * 100);
    $low = round(($temp['low'] / $denominator) * 100);
    $avg = round($temp['avg'] / $denominator);

    $temp['high'] = $high;
    $temp['med'] = $med;
    $temp['low'] = $low;
    $temp['avg'] = $avg;

    return $temp;
  } //end facilityRatings

  public function getLastId() {
    $pesIds = $this->pesStorage->getQuery()
      ->sort('id', 'DESC')
      ->range(0, 1)
      ->execute();
    $pesId = reset($pesIds);
    return $pesId;
  }
}
