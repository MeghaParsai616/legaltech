<?php

namespace Drupal\create_pes_entity\Service;

/**
 * PES Entities Helper.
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
    $database = \Drupal::database();
    $query = $database->select('pes', 'p');
    $query->addExpression('COUNT(' . $column . ')', 'pesCount');
    $query->addField('p', $column, 'pesColumn');
    $query->condition('pes_state', $this->stateId);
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

}
