<?php

namespace Drupal\create_pes_entity\Service;

use Drupal\create_facility_entity\Entity\FacilityEntityInterface;

/**
 * PES Entities Helper filtered by facility.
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

  public function getColumnQuery($column) {
    $salesforceId = $this->facility->salesforce_id->value;
    $database = \Drupal::database();
    $query = $database->select('pes', 'p');
    $query->addExpression('COUNT(' . $column . ')', 'pesCount');
    $query->addField('p', $column, 'pesColumn');
    $query->condition('status', '1');
    $query->condition('p.facility_salesforce_id', $salesforceId);
    $query->condition('facility_rating', 0, '>=');
    $query->condition('p.' . $column, 0, '>');
    $query->condition('p.' . $column, 77, '<>');
    $query->groupBy($column);
    return $query;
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

  public function getGroupedCount($column) {
    $query = $this->getColumnQuery($column);
    $result = $query->execute();

    $count = [];
    foreach ($result as $row) {
      $count[$row->pesColumn] = $row->pesCount;
    }
    return $count;
  }

  public function getAverages($column = '') {
    $grouped_count = $this->getGroupedCount($column);
    // Get the total number of PES entities.
    $total = 0;
    foreach ($grouped_count as $key => $count) {
      $total += $count;
    }
    // Format averages.
    $averages = [];
    foreach ($grouped_count as $key => $count) {
      $averages[$key] = round($count / $total * 100);
    }
    return $averages;
  }

  public function getRating() {
    $temp = [
      'high' => 0,
      'med' => 0,
      'low' => 0,
      'avg' => 0
    ];

    $column = 'facility_rating';
    $query = $this->getColumnQuery($column);
    $result = $query->execute();
    $totalCount = 0;
    foreach ($result as $row) {
      $rating = (int) $row->pesColumn;
      $count = (int) $row->pesCount;
      //sort the ratings into the three categories
      if ($rating == 9 || $rating == 10) {
        $temp['high'] += $count;
      } elseif ($rating == 7 || $rating == 8) {
        $temp['med'] += $count;
      } elseif ($rating <= 6) {
        $temp['low'] += $count;
      }
      //get a running total for the average
      $totalCount += $row->pesCount;
      $temp['avg'] += $rating * $count;
    }

    // Get the percentages/average.
    $high = $totalCount > 0 ? round(($temp['high'] / $totalCount) * 100) : 0;
    $med = $totalCount > 0 ? round(($temp['med'] / $totalCount) * 100) : 0;
    $low = $totalCount > 0 ? round(($temp['low'] / $totalCount) * 100) : 0;
    $avg = $totalCount > 0 ? round($temp['avg'] / $totalCount) : 0;

    $temp['high'] = $high;
    $temp['med'] = $med;
    $temp['low'] = $low;
    $temp['avg'] = $avg;

    return $temp;
  }

}
