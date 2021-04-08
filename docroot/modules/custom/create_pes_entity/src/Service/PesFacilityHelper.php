<?php

namespace Drupal\create_pes_entity\Service;

use Drupal\create_facility_entity\Entity\FacilityEntityInterface;

/**
 * PES Entities Helper.
 */
class PesFacilityHelper extends PesHelper {

  protected $facility;

  /**
   * Sets the facility entity to be used on filters
   *
   * @param FacilityEntityInterface $facility
   */
  public function use(FacilityEntityInterface $facility) {
    $this->facility = $facility;
    return $this;
  }

  /**
   * Returns PES entities filtered by facility.
   */
  public function loadAll() {
    $pesIds = $this->getAll();
    return $this->pesStorage->loadMultiple($pesIds);
  }

  public function getAll() {
    $sfid = $this->facility->salesforce_id->value;
    $pesIds = $this->pesStorage->getQuery()
      ->condition('status', '1')
      ->condition('facility_salesforce_id', $sfid)
      ->condition('facility_rating', 0, '>=')
      ->sort('date_submitted', 'DESC')
      ->execute();
    return $pesIds;
  }

  public function getLast() {
    $sfid = $this->facility->salesforce_id->value;
    $pesIds = $this->pesStorage->getQuery()
      ->condition('status', '1')
      ->condition('facility_salesforce_id', $sfid)
      ->condition('facility_rating', 0, '>=')
      ->sort('date_submitted', 'DESC')
      ->range(0, 1)
      ->execute();
    $pesId = reset($pesIds);
    return $pesId;
  }

  public function count() {
    $sfid = $this->facility->salesforce_id->value;
    $count = $this->pesStorage->getQuery()
      ->condition('status', '1')
      ->condition('facility_salesforce_id', $sfid)
      ->condition('facility_rating', 0, '>=')
      ->count()
      ->execute();
    return $count;
  }

  public function getAverages($column = '') {
    $total = $this->count();
    $salesforceId = $this->facility->salesforce_id->value;
    $database = \Drupal::database();
    $query = $database->select('pes', 'p');
    $query->addExpression('COUNT(' . $column . ')', 'pesCount');
    $query->addField('p', $column, 'pesColumn');
    $query->condition('p.facility_salesforce_id', $salesforceId);
    $query->condition('facility_rating', 0, '>=');
    $query->condition('p.' . $column, 0, '>');
    $query->condition('p.' . $column, 77, '<>');
    $query->groupBy($column);
    $result = $query->execute();

    $averages = [];
    foreach ($result as $row) {
      $averages[$row->pesColumn] = round($row->pesCount / $total * 100);
    }
    return $averages;
  }

  public function getRating() {
    $temp = array(
      'high' => 0,
      'med' => 0,
      'low' => 0,
      'avg' => 0
    );

    $averages = $this->getAverages('facility_rating');
    dump($averages);
    foreach ($averages as $average) {
      $curr = $average->column;
      //sort the ratings into the three categories
      if ($curr == 9 || $curr == 10) {
        $temp['high'] += $average->count;
      } elseif ($curr == 7 || $curr == 8) {
        $temp['med'] += $average->count;
      } elseif ($curr <= 6) {
        $temp['low'] += $average->count;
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


}
