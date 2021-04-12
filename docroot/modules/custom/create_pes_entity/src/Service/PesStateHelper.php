<?php

namespace Drupal\create_pes_entity\Service;

/**
 * PES Entities Helper filtered by state.
 */
class PesStateHelper extends PesHelper {

  protected $stateId;

  public function __construct() {
    $this->pesStorage = \Drupal::entityTypeManager()->getStorage('pes');
  }

  public function use($stateId) {
    $this->stateId = $stateId;
    return $this;
  }

  /**
   * Returns filtered PES entities.
   *
   * @param \Drupal\create_facility_entity\Entity\FacilityEntityInterface $facility
   * @return \Drupal\create_pes_entity\Entity\PesEntityInterface[]
   */
  public function loadAll() {
    $pesIds = $this->getAll();
    return $this->pesStorage->loadMultiple($pesIds);
  }

  public function getQuery($column) {
    $database = \Drupal::database();
    $query = $database->select('pes', 'p');
    $query->addExpression('COUNT(' . $column . ')', 'pesCount');
    $query->addField('p', $column, 'pesColumn');
    $query->condition('pes_state', $this->stateId);
    $query->condition('facility_rating', 0, '>=');
    $query->condition('p.' . $column, 0, '>');
    $query->condition('p.' . $column, 77, '<>');
    $query->groupBy($column);
    return $query;
  }

  public function getAll() {
    $pesIds = \Drupal::entityQuery('pes')
      ->condition('status', '1')
      ->condition('pes_state', $this->stateId)
      ->condition('facility_rating', 0, '>=')
      ->execute();
    return $pesIds;
  }

  public function count() {
    $count = \Drupal::entityQuery('pes')
      ->condition('status', '1')
      ->condition('pes_state', $this->stateId)
      ->condition('facility_rating', 0, '>=')
      ->count()
      ->execute();
    return $count;
  }


  public function getAverages($column = '') {
    $total = $this->count();
    $query = $this->getQuery($column);
    $result = $query->execute();

    $averages = [];
    foreach ($result as $row) {
      $averages[$row->pesColumn] = round($row->pesCount / $total * 100);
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
    $query = $this->getQuery($column);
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
    $high = round(($temp['high'] / $totalCount) * 100);
    $med = round(($temp['med'] / $totalCount) * 100);
    $low = round(($temp['low'] / $totalCount) * 100);
    $avg = round($temp['avg'] / $totalCount);

    $temp['high'] = $high;
    $temp['med'] = $med;
    $temp['low'] = $low;
    $temp['avg'] = $avg;

    return $temp;
  }

}
