<?php

namespace Drupal\professional_views;

/**
 * Retrieve pes entries for a state
 */
class StatePes {
  /**
   * Returns state pes entities
   */
  public function getStatePes($facility_state) {
    $pes_storage = \Drupal::entityTypeManager()->getStorage('pes');
    $state_pes_ids = $pes_storage->getQuery()
      ->condition('status', '1')
      ->condition('pes_state', $facility_state)
      ->condition('facility_rating', 0, '>=')
      ->sort('date_submitted', 'DESC')
      ->execute();

    $state_pes = $pes_storage->loadMultiple($state_pes_ids);

    return ($state_pes);
  }
}
